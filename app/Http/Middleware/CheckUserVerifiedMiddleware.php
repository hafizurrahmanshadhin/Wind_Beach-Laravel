<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckUserVerifiedMiddleware {
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): JsonResponse | Closure {
        $user = auth()->user();

        if (!$user || $user->status !== 'active' || is_null($user->email_verified_at)) {
            return Helper::jsonResponse(false, 'User is not verified. Please verify your email and ensure your account is active.', 403);
        }

        return $next($request);
    }
}
