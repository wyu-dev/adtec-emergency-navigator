<?php

namespace App\Services;

use App\Models\FcmToken;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Contract\Messaging;

/**
 * Sends DATA-ONLY, high-priority FCM messages so the native Android app can
 * play the alarm siren itself (a "notification" block would bypass our code).
 */
class FcmService
{
    protected ?Messaging $messaging = null;

    public function __construct()
    {
        $path = config('services.firebase.credentials', env('FIREBASE_CREDENTIALS'));

        if (!$path) {
            return;
        }

        if (!is_file($path)) {
            $path = base_path($path);
        }

        if (!is_file($path)) {
            Log::warning('FCM credentials file not found: ' . $path);
            return;
        }

        try {
            $this->messaging = (new Factory)->withServiceAccount($path)->createMessaging();
        } catch (\Throwable $e) {
            Log::error('FCM initialization failed: ' . $e->getMessage());
        }
    }

    public function isConfigured(): bool
    {
        return $this->messaging !== null;
    }

    /**
     * @param array<string,string> $data  Must contain string values only.
     * @return int number of devices accepted by FCM
     */
    public function broadcast(string $action, string $title, string $body, array $data = []): int
    {
        if (!$this->messaging) {
            return 0;
        }

        $tokens = FcmToken::pluck('token')->all();
        if (empty($tokens)) {
            return 0;
        }

        $payload = array_map('strval', array_merge($data, [
            'action' => $action,   // ALERT | CLEAR
            'title' => $title,
            'body' => $body,
        ]));

        $message = CloudMessage::new()
            ->withData($payload)
            ->withAndroidConfig(AndroidConfig::fromArray([
                'priority' => 'high',
                'ttl' => '3600s',
            ]));

        $success = 0;

        foreach (array_chunk($tokens, 500) as $chunk) {
            try {
                $report = $this->messaging->sendMulticast($message, $chunk);
                $success += $report->successes()->count();

                $invalid = array_merge(
                    $report->unknownTokens(),
                    $report->invalidTokens()
                );
                if ($invalid) {
                    FcmToken::whereIn('token', $invalid)->delete();
                }
            } catch (\Throwable $e) {
                Log::error('FCM broadcast failed: ' . $e->getMessage());
            }
        }

        return $success;
    }
}
