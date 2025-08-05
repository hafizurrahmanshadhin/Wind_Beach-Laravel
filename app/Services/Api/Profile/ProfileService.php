<?php

namespace App\Services\Api\Profile;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;

class ProfileService {
    /**
     * Update user profile.
     *
     * @param User  $user  The authenticated user.
     * @param array $data  The validated data for updating the profile.
     * @return User
     * @throws Exception
     */
    public function updateProfile(User $user, array $data): User {
        try {
            $user->update($data);
            return $user;
        } catch (Exception $e) {
            Log::error('Profile update failed: ' . $e->getMessage());
            throw new Exception('Failed to update profile.');
        }
    }
}
