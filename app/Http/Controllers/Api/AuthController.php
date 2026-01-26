<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Profile;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        /**
         * =========================
         * LOGIN PENGGUNA BARU
         * NIP + TANGGAL LAHIR
         * =========================
         */
        if ($request->filled('nip') && $request->filled('tanggal_lahir')) {

            $profile = Profile::where('nip', $request->nip)
                ->whereDate('tanggal_lahir', $request->tanggal_lahir)
                ->first();

            if (! $profile) {
                return response()->json([
                    'message' => 'NIP atau tanggal lahir salah'
                ], 401);
            }

            // Cari user berdasarkan profile (TANPA RELASI)
            $user = User::where('profile_id', $profile->id)->first();

            // Buat user jika belum ada
            if (! $user) {
                $password = Str::random(8);

                $user = User::create([
                    'username'   => $profile->nip,
                    'email'      => null, 
                    'password'   => Hash::make($password),
                    'role_id'    => 4, 
                    'is_active'  => 1,
                    'profile_id' => $profile->id,
                ]);
            }

            if (! $user->is_active) {
                return response()->json([
                    'message' => 'Akun tidak aktif'
                ], 403);
            }

            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'message' => 'Login berhasil',
                'status'  => 'NEW_USER',
                'token'   => $token,
                'user' => [
                    'id'      => $user->id,
                    'email'   => $user->email, // null
                    'role_id' => $user->role_id,
                ]
            ]);
        }

        /**
         * =========================
         * LOGIN PENGGUNA LAMA
         * EMAIL + PASSWORD
         * =========================
         */
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        // Blokir jika akun belum dilengkapi
        if ($user->email === null) {
            return response()->json([
                'message' => 'Silakan lengkapi data akun terlebih dahulu'
            ], 403);
        }

        if (! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'Akun tidak aktif'
            ], 403);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'status'  => 'OLD_USER',
            'token'   => $token,
            'user' => [
                'id'      => $user->id,
                'email'   => $user->email,
                'role_id' => $user->role_id,
            ]
        ]);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }

    /**
     * Dashboard
     */
    public function dashboard()
    {
        return response()->json([
            'message' => 'Dashboard',
            'user'    => auth()->user()
        ]);
    }
}