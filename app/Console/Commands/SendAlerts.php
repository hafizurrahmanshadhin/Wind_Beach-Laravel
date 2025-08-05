<?php

namespace App\Console\Commands;

use App\Models\AlertSetting;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;

class SendAlerts extends Command {
    protected $signature   = 'send:alerts';
    protected $description = 'Check all active alert settings and send push notifications if conditions match.';

    public function handle() {
        $now = Carbon::now();
        Log::info('Running SendAlerts command at ' . $now);

        // 1) Fetch all active alert settings
        $alertSettings = AlertSetting::where('is_active', true)->get();

        foreach ($alertSettings as $alert) {
            try {
                Log::info("Processing AlertSetting ID: {$alert->id} for user ID: {$alert->user_id}");

                // 2) Check conditions: e.g. day/time/wind speed etc.
                if ($this->conditionsMatch($alert)) {
                    // 3) Send push notification (broadcast to all users)
                    $title = "Alert for {$alert->favorite->name}";
                    $body  = "Weather conditions match your preference. Wind Dir: {$alert->wind_direction}";

                    $this->sendPushNotification($title, $body);
                } else {
                    Log::info("Conditions do not match for AlertSetting ID: {$alert->id}. No push sent.");
                }
            } catch (Exception $e) {
                Log::error("Failed to process alert ID: {$alert->id}, Error: {$e->getMessage()}");
            }
        }

        $this->info('SendAlerts command executed successfully.');
    }

    /**
     * Pseudo logic for checking the conditions (wind speed, direction, etc.).
     */
    private function conditionsMatch(AlertSetting $alert): bool {
        Log::info('Checking conditionsMatch.', [
            'alertSettingId' => $alert->id,
            'specific_day'   => $alert->specific_day,
            'hours_of_day'   => $alert->hours_of_day,
        ]);

        // If 'specific_day' is set, ensure it’s today.
        if ($alert->specific_day && $alert->specific_day !== Carbon::now()->toDateString()) {
            return false;
        }

        // If 'hours_of_day' is set, check that current time is within the range.
        if ($alert->hours_of_day) {
            [$start, $end] = explode('-', $alert->hours_of_day);
            $currentTime   = Carbon::now()->format('H:i');
            if (!($currentTime >= $start && $currentTime <= $end)) {
                return false;
            }
        }

        // For now, assume other conditions match.
        return true;
    }

    /**
     * Send push notification (broadcast to all users).
     */
    protected function sendPushNotification($title, $body) {
        Log::info('SendAlerts@sendPushNotification called (broadcast).', [
            'title' => $title,
            'body'  => $body,
        ]);

        try {
            $factory   = (new Factory)->withServiceAccount(storage_path('app/davidezaffo-69579-firebase-adminsdk-fbsvc-94a05d0bde.json'));
            $messaging = $factory->createMessaging();

            // Retrieve all tokens (broadcast to all users)
            $tokens = \App\Models\FirebaseToken::pluck('token')->toArray();
            if (empty($tokens)) {
                Log::info("No active Firebase tokens found for broadcasting.");
                return;
            }

            $notification = FirebaseNotification::create($title, $body);
            $message      = CloudMessage::new ()->withNotification($notification);

            $messaging->sendMulticast($message, $tokens);

            Log::info("Push notification broadcast successfully.");
        } catch (Exception $e) {
            Log::error("Failed to send push notification broadcast. Error: {$e->getMessage()}");
        }
    }
}
