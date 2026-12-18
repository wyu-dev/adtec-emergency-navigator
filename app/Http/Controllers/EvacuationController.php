<?php

namespace App\Http\Controllers;

use App\Models\AdminSetting;
use App\Models\AssemblyPoint;
use App\Models\EmergencyAlert;
use App\Models\PushSubscription;
use Illuminate\Http\Request;

class EvacuationController extends Controller
{
    public function index(Request $request)
    {
        // The Android app appends "EvacNavApp" to its user-agent (capacitor.config)
        $isNativeApp = str_contains((string) $request->userAgent(), 'EvacNavApp');
        $activeAlert = EmergencyAlert::getActiveAlert();
        $assemblyPoint = AssemblyPoint::where('is_active', true)->first()
            ?? AssemblyPoint::first();

        // Default fallback if no assembly point in DB
        if (!$assemblyPoint) {
            $assemblyPoint = new AssemblyPoint([
                'name' => 'Padang ADTEC Kuantan',
                'latitude' => 3.966437,
                'longitude' => 103.373426,
                'description' => 'Zon Berkumpul Utama',
            ]);
        }

        $vapidPublicKey = AdminSetting::get('vapid_public_key');
        $sirenEnabled = AdminSetting::get('siren_sound_enabled', '1') === '1';

        return view('client.navigator', compact('activeAlert', 'assemblyPoint', 'vapidPublicKey', 'sirenEnabled', 'isNativeApp'));
    }

    public function landing()
    {
        return view('landing', [
            'apkUrl' => AdminSetting::get('apk_download_url', 'https://bit.ly/fire-drill-adtec'),
            'apkSize' => AdminSetting::get('apk_size_label', '4.5 MB'),
        ]);
    }

    public function status()
    {
        $activeAlert = EmergencyAlert::getActiveAlert();
        $assemblyPoint = AssemblyPoint::where('is_active', true)->first()
            ?? AssemblyPoint::first();

        return response()->json([
            'is_emergency' => $activeAlert !== null,
            'alert' => $activeAlert ? [
                'id' => $activeAlert->id,
                'title' => $activeAlert->title,
                'message' => $activeAlert->message,
                'type' => $activeAlert->type,
                'severity' => $activeAlert->severity,
                'duration_seconds' => $activeAlert->duration_seconds,
                'remaining_seconds' => $activeAlert->remainingSeconds(),
                'triggered_at' => $activeAlert->triggered_at?->toIso8601String(),
            ] : null,
            'assembly_point' => [
                'name' => $assemblyPoint?->name ?? 'Padang ADTEC Kuantan',
                'latitude' => (float) ($assemblyPoint?->latitude ?? 3.966437),
                'longitude' => (float) ($assemblyPoint?->longitude ?? 103.373426),
                'description' => $assemblyPoint?->description ?? 'Zon Berkumpul ADTEC Kuantan',
            ],
            'timestamp' => now()->timestamp,
        ]);
    }

    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'string'],
            'keys.p256dh' => ['nullable', 'string'],
            'keys.auth' => ['nullable', 'string'],
            'encoding' => ['nullable', 'string'],
        ]);

        $sub = PushSubscription::updateOrCreate(
            ['endpoint' => $validated['endpoint']],
            [
                'public_key' => $validated['keys']['p256dh'] ?? null,
                'auth_token' => $validated['keys']['auth'] ?? null,
                'content_encoding' => $validated['encoding'] ?? 'aes128gcm',
                'user_agent' => $request->userAgent(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Langganan notifikasi kecemasan berjaya didaftarkan.',
            'id' => $sub->id,
        ]);
    }

    public function registerFcm(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:512'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'platform' => ['nullable', 'string', 'max:20'],
        ]);

        $token = \App\Models\FcmToken::updateOrCreate(
            ['token' => $validated['token']],
            [
                'device_id' => $validated['device_id'] ?? null,
                'platform' => $validated['platform'] ?? 'android',
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
                'last_seen_at' => now(),
            ]
        );

        return response()->json(['success' => true, 'id' => $token->id]);
    }

    public function unregisterFcm(Request $request)
    {
        $validated = $request->validate(['token' => ['required', 'string', 'max:512']]);
        \App\Models\FcmToken::where('token', $validated['token'])->delete();

        return response()->json(['success' => true]);
    }

    public function vapidPublicKey()
    {
        return response()->json([
            'publicKey' => AdminSetting::get('vapid_public_key'),
        ]);
    }

    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'matric_no' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:SAFE,INJURED,TRAPPED'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'device_id' => ['nullable', 'string', 'max:512'],
        ]);

        $activeAlert = EmergencyAlert::getActiveAlert();
        $rawDeviceId = $validated['device_id'] ?? $request->userAgent();

        $checkIn = \App\Models\EvacueeCheckIn::create([
            'emergency_alert_id' => $activeAlert?->id,
            'name' => $validated['name'] ?? 'Penghuni Tanpa Nama',
            'matric_no' => $validated['matric_no'] ?? null,
            'status' => $validated['status'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'device_id' => $rawDeviceId ? substr((string) $rawDeviceId, 0, 255) : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran keselamatan anda telah direkodkan. Sila tunggu arahan warden keselamatan.',
            'check_in' => $checkIn,
        ]);
    }
}

