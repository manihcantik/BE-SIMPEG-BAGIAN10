<?php

namespace App\Http\Controllers\Api\SuperAdmin\ManajemenAkses;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\ManajemenAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * ==================================================
     * TAMBAH USER ADMIN
     * POST /api/super-admin/users/admin
     * ==================================================
     */
    public function storeAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username'      => 'required|string|max:255|unique:users,username',
            'email'         => 'required|email|max:255|unique:users,email',
            'role_id'       => 'required|exists:roles,id',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'is_active'     => 'nullable|boolean',
        ], [
            'username.required'      => 'Username wajib diisi.',
            'username.unique'        => 'Username sudah digunakan.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Email sudah terdaftar.',
            'role_id.required'       => 'Role wajib dipilih.',
            'role_id.exists'         => 'Role tidak valid.',
            'unit_kerja_id.required' => 'Unit kerja wajib dipilih.',
            'unit_kerja_id.exists'   => 'Unit kerja tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan user admin.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $role = Role::find($request->role_id);

        if (!$role) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak ditemukan.'
            ], 404);
        }

        // Cegah pembuatan SUPER_ADMIN
        if ($role->kode_role === 'SUPER_ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak boleh membuat Super Admin.'
            ], 403);
        }

        // Pastikan hanya role ADMIN yang bisa dibuat
        if ($role->kode_role !== 'ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Role ini bukan role admin.'
            ], 403);
        }

        DB::beginTransaction();

        try {
            // Simpan ke tabel users
            $user = User::create([
                'username'              => $request->username,
                'email'                 => $request->email,
                'password'              => Hash::make('password123'), // default
                'role_id'               => $role->id,
                'is_active'             => $request->is_active ?? true,
                'force_change_password' => true, // Wajib ganti password saat login pertama
                'created_by'            => Auth::id(),
            ]);

            // Simpan ke manajemen_admin (WAJIB untuk semua admin)
            ManajemenAdmin::create([
                'user_id'       => $user->id,
                'role_id'       => $role->id,
                'unit_kerja_id' => $request->unit_kerja_id,
                'created_by'    => Auth::id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User admin berhasil ditambahkan. Password default: password123',
                'data'    => [
                    'id'            => $user->id,
                    'username'      => $user->username,
                    'email'         => $user->email,
                    'role'          => [
                        'id'   => $role->id,
                        'kode' => $role->kode_role,
                        'nama' => $role->nama_role,
                    ],
                    'unit_kerja_id' => $request->unit_kerja_id,
                    'is_active'     => $user->is_active,
                    'created_at'    => $user->created_at->format('Y-m-d H:i:s'),
                ]
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * ==================================================
     * TAMPILKAN SEMUA USER
     * GET /api/super-admin/users
     * ==================================================
     */
    public function index(Request $request)
    {
        $query = User::with('role')->orderBy('id', 'desc');

        // Filter berdasarkan role_id
        if ($request->has('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        // Filter berdasarkan is_active
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Filter berdasarkan keyword (username atau email)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $users = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil ditampilkan.',
            'data'    => $users->map(function ($user) {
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
                    'created_at' => $user->created_at?->format('Y-m-d H:i:s'),
                ];
            }),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
                'per_page'     => $users->perPage(),
                'total'        => $users->total(),
            ]
        ]);
    }

    /**
     * ==================================================
     * DETAIL USER BERDASARKAN ID
     * GET /api/super-admin/users/{id}
     * ==================================================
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
            'data' => [
                'id'         => $user->id,
                'username'   => $user->username,
                'email'      => $user->email,
                'role'       => $user->role ? [
                    'id'   => $user->role->id,
                    'kode' => $user->role->kode_role,
                    'nama' => $user->role->nama_role,
                ] : null,
                'is_active'  => $user->is_active,
                'created_at' => $user->created_at?->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * ==================================================
     * UPDATE USER
     * PUT /api/super-admin/users/{id}
     * ==================================================
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ], 404);
        }

        // Cegah update SUPER_ADMIN
        if ($user->role && $user->role->kode_role === 'SUPER_ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat mengupdate super admin.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'username'  => 'sometimes|string|max:255|unique:users,username,' . $id,
            'email'     => 'sometimes|email|max:255|unique:users,email,' . $id,
            'password'  => 'sometimes|min:6',
            'role_id'   => 'sometimes|exists:roles,id',
            'is_active' => 'sometimes|boolean',
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'email.unique'    => 'Email sudah terdaftar.',
            'password.min'    => 'Password minimal 6 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate user.',
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $updateData = [
                'updated_by' => Auth::id(),
            ];

            if ($request->has('username')) {
                $updateData['username'] = $request->username;
            }

            if ($request->has('email')) {
                $updateData['email'] = $request->email;
            }

            if ($request->has('password')) {
                $updateData['password'] = Hash::make($request->password);
                $updateData['force_change_password'] = false; // Reset flag setelah ganti password
            }

            if ($request->has('role_id')) {
                $role = Role::find($request->role_id);
                
                if (!$role) {
                    throw new \Exception('Role tidak valid.');
                }

                if ($role->kode_role === 'SUPER_ADMIN') {
                    throw new \Exception('Tidak boleh mengubah role menjadi Super Admin.');
                }

                $updateData['role_id'] = $role->id;
            }

            if ($request->has('is_active')) {
                $updateData['is_active'] = $request->is_active;
            }

            $user->update($updateData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diupdate.',
                'data' => [
                    'id'         => $user->id,
                    'username'   => $user->username,
                    'email'      => $user->email,
                    'role'       => $user->role ? [
                        'id'   => $user->role->id,
                        'kode' => $user->role->kode_role,
                        'nama' => $user->role->nama_role,
                    ] : null,
                    'is_active'  => $user->is_active,
                    'updated_at' => $user->updated_at->format('Y-m-d H:i:s'),
                ]
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate data.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * ==================================================
     * HAPUS USER (SOFT DELETE)
     * DELETE /api/super-admin/users/{id}
     * ==================================================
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

        // Cegah penghapusan SUPER_ADMIN
        if ($user->role && $user->role->kode_role === 'SUPER_ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus super admin.'
            ], 403);
        }

        DB::beginTransaction();

        try {
            // Soft delete data terkait di manajemen_admin jika ada
            $manajemenAdmin = ManajemenAdmin::where('user_id', $user->id)->first();
            if ($manajemenAdmin) {
                $manajemenAdmin->update([
                    'deleted_by' => Auth::id(),
                ]);
                $manajemenAdmin->delete(); // Soft delete
            }

            // Soft delete user
            $user->update([
                'deleted_by' => Auth::id(),
            ]);
            $user->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus.'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * ==================================================
     * RESET PASSWORD USER
     * PUT /api/super-admin/users/{id}/reset-password
     * ==================================================
     */
    public function resetPassword(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ], 404);
        }

        // Cegah reset password SUPER_ADMIN
        if ($user->role && $user->role->kode_role === 'SUPER_ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat mereset password super admin.'
            ], 403);
        }

        DB::beginTransaction();

        try {
            $newPassword = $request->new_password ?? 'password123';

            $user->update([
                'password'              => Hash::make($newPassword),
                'force_change_password' => true, // Wajib ganti password saat login
                'updated_by'            => Auth::id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil direset ke: ' . $newPassword
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal reset password.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * ==================================================
     * ACTIVATE / DEACTIVATE USER
     * PATCH /api/super-admin/users/{id}/toggle-active
     * ==================================================
     */
    public function toggleActive($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ], 404);
        }

        // Cegah toggle SUPER_ADMIN
        if ($user->role && $user->role->kode_role === 'SUPER_ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat mengubah status super admin.'
            ], 403);
        }

        try {
            $user->update([
                'is_active'  => !$user->is_active,
                'updated_by' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status user berhasil diubah.',
                'data' => [
                    'id'        => $user->id,
                    'username'  => $user->username,
                    'is_active' => $user->is_active,
                ]
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status user.',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}