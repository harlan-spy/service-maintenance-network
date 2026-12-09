<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teknisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    /**
     * Login teknisi melalui API
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.'
            ], 401);
        }

        $teknisi = Teknisi::where('user_id', $user->id)->first();

        if (!$teknisi) {
            return response()->json([
                'success' => false,
                'message' => 'Akun ini bukan akun teknisi.'
            ], 403);
        }

        $token = $user->createToken('teknisi-android')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'teknisi' => [
                'id' => $teknisi->id,
                'nama' => $teknisi->nama,
                'no_hp' => $teknisi->no_hp,
                'spesialisasi' => $teknisi->spesialisasi,
                'status' => $teknisi->status,
            ],
        ]);
    }

    /**
     * Logout teknisi
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.'
        ]);
    }
}