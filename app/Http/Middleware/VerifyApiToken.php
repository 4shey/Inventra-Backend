<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserToken;

class VerifyApiToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak ditemukan',
            ], 401);
        }

        $userToken = UserToken::where(
            'token',
            hash('sha256', $token)
        )->first();

        if (!$userToken || $userToken->expires_at < now()) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid',
            ], 401);
        }

        $request->setUserResolver(function () use ($userToken) {
            return $userToken->user;
        });

        return $next($request);
    }
}
