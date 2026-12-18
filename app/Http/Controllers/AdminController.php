<?php

namespace App\Http\Controllers;

use App\Models\AdminSetting;
use App\Models\AssemblyPoint;
use App\Models\EmergencyAlert;
use App\Models\PushSubscription;
use App\Services\FcmService;
use App\Services\WebPushService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    protected WebPushService $webPush;
    protected FcmService $fcm;

    public function __construct(WebPushService $webPush, FcmService $fcm)
    {
        $this->webPush = $webPush;
        $this->fcm = $fcm;
    }

    public function dashboard()
    {
        $activeAlert = EmergencyAlert::getActiveAlert();
        $assemblyPoints = AssemblyPoint::orderBy('is_active', 'desc')->get();
        $recentAlerts = EmergencyAlert::with('assemblyPoint')->latest()->take(10)->get();
        $webPushCount = PushSubscription::count();
        $fcmCount = \App\Models\FcmToken::count();
        $subscriberCount = $webPushCount + $fcmCount;
        $emergencyPin = AdminSetting::get('emergency_pin', '9999');
        $sirenEnabled = AdminSetting::get('siren_sound_enabled', '1');
        $defaultTimerMinutes = (int) AdminSetting::get('evacuation_timer_minutes', '3');
        $apkDownloadUrl = AdminSetting::get('apk_download_url', 'https://bit.ly/fire-drill-adtec');

        $activeAssemblyPoint = AssemblyPoint::where('is_active', true)->first()
            ?? $assemblyPoints->first();

        // Check-ins for active alert or latest
        $checkInsQuery = \App\Models\EvacueeCheckIn::query();
        if ($activeAlert) {
            $checkInsQuery->where('emergency_alert_id', $activeAlert->id);
        }
        $recentCheckIns = (clone $checkInsQuery)->latest()->take(30)->get();
        $safeCount = (clone $checkInsQuery)->where('status', 'SAFE')->count();
        $injuredCount = (clone $checkInsQuery)->where('status', 'INJURED')->count();
        $trappedCount = (clone $checkInsQuery)->where('status', 'TRAPPED')->count();

        return view('admin.dashboard', compact(
            'activeAlert',
            'assemblyPoints',
            'activeAssemblyPoint',
            'recentAlerts',
            'subscriberCount',
            'fcmCount',
            'emergencyPin',
            'sirenEnabled',
            'defaultTimerMinutes',
            'apkDownloadUrl',
            'recentCheckIns',
            'safeCount',
            'injuredCount',
            'trappedCount'
        ));
    }

    public function triggerAlert(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:REAL,DRILL'],
            'severity' => ['required', 'in:CRITICAL,WARNING,INFO'],
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'assembly_point_id' => ['required', 'exists:assembly_points,id'],
            'duration_minutes' => ['nullable', 'integer', 'min:0', 'max:120'],
        ]);

        $minutes = array_key_exists('duration_minutes', $validated) && $validated['duration_minutes'] !== null
            ? (int) $validated['duration_minutes']
            : (int) AdminSetting::get('evacuation_timer_minutes', '3');
        $durationSeconds = $minutes > 0 ? $minutes * 60 : null;

        // Resolve any existing active alerts first
        EmergencyAlert::where('status', 'ACTIVE')->update([
            'status' => 'SUPERSEDED',
            'resolved_at' => now(),
        ]);

        $triggeredBy = Auth::user() ? Auth::user()->name : 'Pegawai Keselamatan';
        if (session('login_via') === 'PIN') {
            $triggeredBy .= ' (Akses PIN Pantas)';
        }

        $alert = EmergencyAlert::create([
            'status' => 'ACTIVE',
            'type' => $validated['type'],
            'severity' => $validated['severity'],
            'title' => $validated['title'],
            'message' => $validated['message'],
            'duration_seconds' => $durationSeconds,
            'assembly_point_id' => $validated['assembly_point_id'],
            'triggered_by' => $triggeredBy,
            'triggered_at' => now(),
        ]);

        // Set the chosen assembly point as active
        AssemblyPoint::query()->update(['is_active' => false]);
        AssemblyPoint::where('id', $validated['assembly_point_id'])->update(['is_active' => true]);

        // Broadcast Web Push to all devices
        $pushed = $this->webPush->sendNotification(
            title: '🚨 ' . $alert->title,
            message: $alert->message,
            url: route('evacuation.client'),
            extra: [
                'alert_id' => $alert->id,
                'type' => $alert->type,
                'assembly_point' => $alert->assemblyPoint?->name,
                'duration_seconds' => $durationSeconds,
            ]
        );

        // Broadcast FCM (data-only) to the Android app -> native siren
        $fcmSent = $this->fcm->broadcast(
            action: 'ALERT',
            title: $alert->title,
            body: $alert->message,
            data: [
                'alert_id' => $alert->id,
                'type' => $alert->type,
                'severity' => $alert->severity,
                'assembly_point' => $alert->assemblyPoint?->name ?? '',
                'duration_seconds' => (string) ($durationSeconds ?? 0),
                'url' => route('evacuation.client'),
            ]
        );

        $msg = "AMARAN KECEMASAN TELAH DIAKTIFKAN!";
        if ($pushed > 0) {
            $msg .= " Web Push dihantar ke {$pushed} peranti berdaftar.";
        }
        if ($fcmSent > 0) {
            $msg .= " Siren app dihantar ke {$fcmSent} telefon.";
        }

        return redirect()->route('admin.dashboard')->with('status_emergency', $msg);
    }

    public function resolveAlert(Request $request)
    {
        $activeAlerts = EmergencyAlert::where('status', 'ACTIVE')->get();

        foreach ($activeAlerts as $alert) {
            $alert->update([
                'status' => 'ALL_CLEAR',
                'resolved_at' => now(),
            ]);
        }

        // Send All-Clear Push notification
        $pushed = $this->webPush->sendNotification(
            title: '🟢 KEADAAN SELAMAT (ALL CLEAR)',
            message: 'Amaran kecemasan telah ditamatkan oleh pegawai keselamatan. Keadaan kembali terkawal.',
            url: route('evacuation.client')
        );

        // Stop the siren on Android app devices
        $this->fcm->broadcast(
            action: 'CLEAR',
            title: 'KEADAAN SELAMAT (ALL CLEAR)',
            body: 'Amaran kecemasan telah ditamatkan.',
            data: ['url' => route('evacuation.client')]
        );

        return redirect()->route('admin.dashboard')
            ->with('status', 'Amaran kecemasan telah berjaya dibatalkan/ditamatkan (All Clear).');
    }

    public function storeAssemblyPoint(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (!empty($validated['is_active'])) {
            AssemblyPoint::query()->update(['is_active' => false]);
        }

        AssemblyPoint::create([
            'name' => $validated['name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'description' => $validated['description'] ?? null,
            'is_active' => !empty($validated['is_active']),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('status', 'Titik Zon Berkumpul baharu berjaya ditambah.');
    }

    public function updateAssemblyPoint(Request $request, AssemblyPoint $point)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (!empty($validated['is_active'])) {
            AssemblyPoint::where('id', '!=', $point->id)->update(['is_active' => false]);
        }

        $point->update([
            'name' => $validated['name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'description' => $validated['description'] ?? null,
            'is_active' => !empty($validated['is_active']),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('status', "Titik Berkumpul '{$point->name}' berjaya dikemaskini.");
    }

    public function setActiveAssemblyPoint(AssemblyPoint $point)
    {
        AssemblyPoint::query()->update(['is_active' => false]);
        $point->update(['is_active' => true]);

        return redirect()->route('admin.dashboard')
            ->with('status', "Zon aktif ditukar kepada: '{$point->name}'.");
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'emergency_pin' => ['required', 'string', 'min:4', 'max:10'],
            'siren_sound_enabled' => ['nullable', 'boolean'],
            'evacuation_timer_minutes' => ['nullable', 'integer', 'min:0', 'max:120'],
            'apk_download_url' => ['nullable', 'url', 'max:500'],
        ]);

        AdminSetting::set('emergency_pin', $validated['emergency_pin']);
        AdminSetting::set('siren_sound_enabled', !empty($validated['siren_sound_enabled']) ? '1' : '0');
        if (isset($validated['evacuation_timer_minutes'])) {
            AdminSetting::set('evacuation_timer_minutes', (string) $validated['evacuation_timer_minutes']);
        }
        if (!empty($validated['apk_download_url'])) {
            AdminSetting::set('apk_download_url', $validated['apk_download_url']);
        }

        return redirect()->route('admin.dashboard')
            ->with('status', 'Konfigurasi sistem keselamatan berjaya dikemaskini.');
    }
}

