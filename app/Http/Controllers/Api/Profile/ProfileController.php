<?php

namespace App\Http\Controllers\Api\Profile;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Profile\ProfileUpdateRequest;
use App\Http\Resources\Api\Profile\ProfileResource;
use App\Models\User;
use App\Services\Api\Profile\ProfileService;
use Exception;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller {
    private Helper $helper;
    private ProfileService $profileService;

    public function __construct(Helper $helper, ProfileService $profileService) {
        $this->helper         = $helper;
        $this->profileService = $profileService;
    }

    /**
     * Update user profile.
     */
    public function update(ProfileUpdateRequest $request): JsonResponse {
        try {
            $user = auth()->user();

            if (!$user instanceof User) {
                throw new Exception('Authenticated user not found.');
            }

            $data = $request->validated();

            // Call the service to update the profile
            $updatedUser = $this->profileService->updateProfile($user, $data);

            return $this->helper->jsonResponse(true, 'Profile updated successfully.', 200, new ProfileResource($updatedUser));
        } catch (Exception $e) {
            return $this->helper->jsonResponse(false, 'Failed to update profile.', 500, ['error' => $e->getMessage()]);
        }
    }
}
