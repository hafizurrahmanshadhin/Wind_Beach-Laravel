<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\AlertSettingResource;
use App\Models\AlertSetting;
use App\Models\Favorite;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;

class AlertSettingController extends Controller {
    /**
     * Store alert settings for a given favorite.
     */
    public function store(Request $request, $favoriteId) {
        Log::info('AlertSettingController@store called.', [
            'favoriteId'  => $favoriteId,
            'requestData' => $request->all(),
        ]);

        $validatedData = $request->validate([
            'wind_direction' => 'nullable|string',
            'wind_speed_min' => 'nullable|integer',
            'wind_speed_max' => 'nullable|integer',
            'planning_ahead' => 'nullable|boolean',
            'specific_day'   => 'nullable|date',
            'hours_of_day'   => 'nullable|string',
            'is_active'      => 'nullable|boolean',
        ]);

        try {
            $user = Auth::user();
            Log::info('User found.', ['userId' => $user->id]);

            // Ensure the favorite actually belongs to this user
            $favorite = Favorite::where('id', $favoriteId)
                ->where('user_id', $user->id)
                ->firstOrFail();

            Log::info('Favorite found.', ['favoriteId' => $favorite->id]);

            // New logic: if specific_day and hours_of_day are provided,
            // check if the user already has an active alert for that time range.
            if (!empty($validatedData['specific_day']) && !empty($validatedData['hours_of_day'])) {
                $existingAlert = AlertSetting::where('user_id', $user->id)
                    ->where('specific_day', $validatedData['specific_day'])
                    ->where('hours_of_day', $validatedData['hours_of_day'])
                    ->where('is_active', true)
                    ->first();
                if ($existingAlert) {
                    return Helper::jsonResponse(
                        false,
                        'An active alert already exists for this time range.',
                        422
                    );
                }
            }

            $alertSetting = AlertSetting::create([
                'user_id'        => $user->id,
                'favorite_id'    => $favorite->id,
                'wind_direction' => $validatedData['wind_direction'] ?? null,
                'wind_speed_min' => $validatedData['wind_speed_min'] ?? null,
                'wind_speed_max' => $validatedData['wind_speed_max'] ?? null,
                'planning_ahead' => $validatedData['planning_ahead'] ?? false,
                'specific_day'   => $validatedData['specific_day'] ?? null,
                'hours_of_day'   => $validatedData['hours_of_day'] ?? null,
                'is_active'      => $validatedData['is_active'] ?? true,
            ]);

            Log::info('Alert setting created successfully.', [
                'alertSettingId' => $alertSetting->id,
            ]);

            return Helper::jsonResponse(true, 'Alert setting created successfully.', 201, $alertSetting);
        } catch (Exception $e) {
            Log::error('Failed to create alert setting.', ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Failed to create alert setting.', 500, null, $e->getMessage());
        }
    }

    public function update(Request $request, $alertSettingId) {
        try {
            // Validate the incoming data
            $validatedData = $request->validate([
                'wind_direction' => 'nullable|string',
                'wind_speed_min' => 'nullable|integer',
                'wind_speed_max' => 'nullable|integer',
                'planning_ahead' => 'nullable|boolean',
                'specific_day'   => 'nullable|date',
                'hours_of_day'   => 'nullable|string',
                'is_active'      => 'nullable|boolean',
            ]);

            // Ensure the alert setting belongs to the currently authenticated user
            $alertSetting = AlertSetting::where('id', $alertSettingId)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            // Update fields
            $alertSetting->update([
                'wind_direction' => $validatedData['wind_direction'] ?? $alertSetting->wind_direction,
                'wind_speed_min' => $validatedData['wind_speed_min'] ?? $alertSetting->wind_speed_min,
                'wind_speed_max' => $validatedData['wind_speed_max'] ?? $alertSetting->wind_speed_max,
                'planning_ahead' => $validatedData['planning_ahead'] ?? $alertSetting->planning_ahead,
                'specific_day'   => $validatedData['specific_day'] ?? $alertSetting->specific_day,
                'hours_of_day'   => $validatedData['hours_of_day'] ?? $alertSetting->hours_of_day,
                'is_active'      => $validatedData['is_active'] ?? $alertSetting->is_active,
            ]);

            return Helper::jsonResponse(true, 'Alert setting updated successfully.', 200, $alertSetting);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to update alert setting.', 500, $e->getMessage());
        }
    }

    public function index(Request $request) {
        try {
            $alertSettings = AlertSetting::with('favorite')
                ->where('user_id', $request->user()->id)
                ->get();

            $transformed = AlertSettingResource::collection($alertSettings)->toArray($request);

            return Helper::jsonResponse(true, 'Fetched alert settings.', 200, $transformed);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to fetch alert settings.', 500, $e->getMessage());
        }
    }

    /**
     * Start or trigger an alert for a given alert setting immediately.
     */
    public function startAlert($alertSettingId) {
        Log::info('AlertSettingController@startAlert called.', [
            'alertSettingId' => $alertSettingId,
            'userId'         => Auth::id(),
        ]);

        try {
            $alertSetting = AlertSetting::with('favorite')
                ->where('id', $alertSettingId)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            Log::info('AlertSetting found for startAlert.', [
                'alertSettingId' => $alertSetting->id,
            ]);

            // Immediately send push notification (broadcast to all users)
            $title = 'Alert Started';
            $body  = "Your alert for favorite [{$alertSetting->favorite->name}] has been started.";

            $this->sendPushNotification($title, $body);

            return Helper::jsonResponse(true, 'Alert started, push sent.', 200);
        } catch (Exception $e) {
            Log::error('Failed to start alert.', ['error' => $e->getMessage()]);
            return Helper::jsonResponse(false, 'Failed to start alert.', 500, null, $e->getMessage());
        }
    }

    /**
     * Send push notification (broadcast to all users).
     */
    private function sendPushNotification($title, $body) {
        Log::info('sendPushNotification called (broadcast).', [
            'title' => $title,
            'body'  => $body,
        ]);

        try {
            $factory = (new Factory)
                ->withServiceAccount(storage_path('app/davidezaffo-69579-firebase-adminsdk-fbsvc-94a05d0bde.json'));
            $messaging = $factory->createMessaging();

            // Broadcast to all tokens (remove user filter)
            $tokens = \App\Models\FirebaseToken::pluck('token')->toArray();

            if (empty($tokens)) {
                Log::info("No active Firebase tokens found for broadcasting.");
                return;
            }

            $notification = FirebaseNotification::create($title, $body);
            $message      = CloudMessage::new ()->withNotification($notification);

            // Send to multiple registration tokens
            $messaging->sendMulticast($message, $tokens);

            Log::info("Push notification broadcast successfully.");
        } catch (Exception $e) {
            Log::error("Failed to send push notification broadcast. Error: {$e->getMessage()}");
        }
    }

    /**
     * Delete the specified alert setting.
     */
    public function destroy($alertSettingId) {
        try {
            $alertSetting = AlertSetting::where('id', $alertSettingId)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $alertSetting->delete();

            return Helper::jsonResponse(true, 'Alert setting deleted successfully.', 200);
        } catch (Exception $e) {
            return Helper::jsonResponse(false, 'Failed to delete alert setting.', 500, $e->getMessage());
        }
    }
}
