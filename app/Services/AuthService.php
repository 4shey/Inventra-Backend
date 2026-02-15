<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserToken;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthService
{
    /**
     * Attempt to login a user.
     *
     * @param string $username
     * @param string $password
     * @param string|null $ipAddress
     * @param string|null $userAgent
     * @return array|null Returns token data if successful, null otherwise
     */
    public function login(string $username, string $password, ?string $ipAddress = null, ?string $userAgent = null): ?array
    {
        $user = User::where('Username', $username)->first();

        if (!$user || !Hash::check($password, $user->Password)) {
            return null;
        }

        // Generate Token
        $tokenString = Str::random(60); // Simple random token
        
        // Create UserToken record
        $token = UserToken::create([
            'user_id' => $user->User_Id,
            'token' => $tokenString, // You might want to hash this in a real app, but for simple usage per request: plain
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'expires_at' => now()->addDays(7), // Token valid for 7 days
        ]);

        return [
            'user' => $user,
            'token' => $token->token,
            'expires_at' => $token->expires_at,
        ];
    }
}
