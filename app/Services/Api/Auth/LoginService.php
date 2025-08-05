<?php

namespace App\Services\Api\Auth;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class LoginService {
    /**
     * Handle the login process.
     *
     * @param array $data
     * @return array
     * @throws Exception
     */
    public function login(array $data): array {
        $user = User::where('email', $data['email'])->first();

        // Check if the user exists and password is correct
        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw new Exception('Unauthorized');
        }

        // Check if the user's account is active
        if ($user->status !== 'active') {
            throw new Exception('Account is inactive. Please verify your email.');
        }

        // Check if the user's email is verified
        if (is_null($user->email_verified_at)) {
            throw new Exception('Email is not verified. Please verify your email.');
        }

        // Attempt to create a JWT token
        $token = JWTAuth::attempt(['email' => $data['email'], 'password' => $data['password']]);
        if (!$token) {
            throw new Exception('Unauthorized');
        }

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }
}
