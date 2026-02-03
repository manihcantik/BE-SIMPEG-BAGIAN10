<?php

namespace App\Http\Controllers\Api\Admin\ManajemenAkses;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * =====================================
     * TAMBAH USER (ADMIN / PEGAWAI)
     * POST /api/admin/users
     * =====================================
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'username'  => 'required|string|max:255|unique:users,username',
                'email'     => 'required|email|max:255|unique:users,email',
                'password'  => 'required|min:6',
                'role_id'   => 'required|exists:roles,id',
                'is_active' => 'nullable|boolean',
            ],
            [
                'username.unique' => 'Username sudah digunakan.',
                'email.unique'    => 'Email sudah terdaftar.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan user.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $role = Role::find($request->role_id);

        // Batasi role
        if (!in_array($role->kode_role, ['ADMIN', 'PEGAWAI'])) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak diizinkan.'
            ], 403);
        }

        DB::beginTransaction();
        try {
            $user = User::create([
                'username'  => $request->username,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'role_id'   => $role->id,
                'is_active' => $request->is_active ?? 1,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil ditambahkan.',
                'data'    => [
                    'id'        => $user->id,
                    'username'  => $user->username,
                    'email'     => $user->email,
                    'role'      => [
                        'id'   => $role->id,
                        'kode' => $role->kode_role,
                        'nama' => $role->nama_role,
                    ],
                    'is_active' => $user->is_active,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan.',
                'error'   => config('app.debug') ? $e->getMessage() : 'Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * =====================================
     * LIST SEMUA USER
     * GET /api/admin/users
     * =====================================
     */
    public function index()
    {
        $users = User::with('role')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($user) {
                return [
                    'id'         => $user->id,
                    'username'   => $user->username,
                    'email'      => $user->email,
                    'role'       => $user->role ? [
                        'id'   => $user->role->id,
                        'kode' => $user->role->kode_role,
                        'nama' => $user->role->nama_role,
                    ] : null,
                    'is_active'  => $user->is_active,
                    'created_at'=> optional($user->created_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil ditampilkan.',
            'data'    => $users
        ]);
    }

    /**
     * =====================================
     * DETAIL USER
     * GET /api/admin/users/{id}
     * =====================================
     */
    public function show($id)
    {
        $user = User::with('role')->find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail user berhasil ditampilkan.',
            'data'    => [
                'id'        => $user->id,
                'username'  => $user->username,
                'email'     => $user->email,
                'role'      => $user->role ? [
                    'id'   => $user->role->id,
                    'kode' => $user->role->kode_role,
                    'nama' => $user->role->nama_role,
                ] : null,
                'is_active' => $user->is_active,
                'created_at'=> optional($user->created_at)->format('Y-m-d H:i:s'),
            ]
        ]);
    }

    /**
     * =====================================
     * HAPUS USER
     * DELETE /api/admin/users/{id}
     * =====================================
     */
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ], 404);
        }

        DB::beginTransaction();
        try {
            $user->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user.',
                'error'   => config('app.debug') ? $e->getMessage() : 'Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * =====================================
     * RESET PASSWORD USER
     * PUT /api/admin/users/{id}/reset-password
     * =====================================
     */
    public function resetPassword($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ], 404);
        }

        try {
            $user->update([
                'password' => Hash::make('password123')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil direset ke default.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal reset password.',
                'error'   => config('app.debug') ? $e->getMessage() : 'Silakan coba lagi.'
            ], 500);
        }
    }
}
