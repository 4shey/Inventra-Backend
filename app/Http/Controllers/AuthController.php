<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * LOGIN (PUBLIC)
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('Username', $request->username)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Username tidak terdaftar',
            ], 401);
        }

        // if (!Hash::check($request->password, $user->Password)) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Password salah',
        //     ], 401);
        // }

        if ($user->Status !== 'Aktif') {
            return response()->json([
                'success' => false,
                'message' => 'User tidak aktif',
            ], 403);
        }

        // Create Token
        $plainToken = Str::random(60);
        UserToken::create([
            'user_id'    => $user->User_Id,
            'token'      => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(7),
        ]);

        // Log Aktifitas
        \App\Models\LogAktifitas::create([
            'User_Id' => $user->User_Id,
            'Aktifitas' => "Login",
            'Waktu' => now()->timestamp,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'token' => $plainToken,
                'user'  => [
                    'id'   => $user->User_Id,
                    'nama' => $user->Nama,
                    'role' => $user->Role,
                ]
            ]
        ]);
    }
    /**
     * LOGOUT (PROTECTED)
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        
        // Delete current token (Middleware api.token sets current token in $request->currentToken if we update it, 
        // but looking at previous turns, I might need to find it by value)
        $tokenHeader = $request->header('Authorization');
        $plainToken = str_replace('Bearer ', '', $tokenHeader);
        $hashedToken = hash('sha256', $plainToken);

        UserToken::where('token', $hashedToken)->delete();

        // Log Aktifitas
        \App\Models\LogAktifitas::create([
            'User_Id' => $user->User_Id,
            'Aktifitas' => "Logout",
            'Waktu' => now()->timestamp,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
        ]);
    }

    /**
     * GET USER LOGIN (PROTECTED)
     */
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user(),
        ]);
    }
}
