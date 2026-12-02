<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login Admin dan membuat token API.
     */
    public function login(Request $request): JsonResponse
    {
        // Memvalidasi email dan password.
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Mengambil akun berdasarkan email.
        $user = User::where('email', $validated['email'])->first();

        // Memastikan akun merupakan Admin yang dikonfigurasi.
        $adminEmail = (string) config('admin.email');

        if (
            !$user ||
            strcasecmp($user->email, $adminEmail) !== 0 ||
            !Hash::check($validated['password'], $user->password)
        ) {
            return response()->json([
                'message' => 'Email atau password Admin tidak sesuai.',
            ], 401);
        }

        // Membuat token autentikasi Sanctum.
        $token = $user->createToken('zurabooks-api')->plainTextToken;

        // Mengirim token kepada Admin.
        return response()->json([
            'message' => 'Login API berhasil.',
            'token_type' => 'Bearer',
            'access_token' => $token,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Logout dan mencabut token API yang sedang digunakan.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout API berhasil.',
        ]);
    }
}