<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        // Tidak login
        if (! $user) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        // Pastikan relasi role dimuat
        if (! $user->relationLoaded('role')) {
            $user->load('role');
        }

        // Jika user tidak punya role
        if (! $user->role) {
            return response()->json([
                'message' => 'Akses ditolak'
            ], 403);
        }

        // Ambil kode_role dari user dan ubah ke lowercase
        $userRole = strtolower($user->role->kode_role ?? '');

        // Ubah daftar role yang diizinkan ke lowercase juga
        $allowedRoles = array_map('strtolower', $roles);

        // Cek apakah role user termasuk dalam daftar yang diizinkan
        if (! in_array($userRole, $allowedRoles, true)) {
            return response()->json([
                'message' => 'Akses ditolak'
            ], 403);
        }

        return $next($request);
    }
}