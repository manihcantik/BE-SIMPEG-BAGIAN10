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

class UserController extends Controller
{
   
    public function storeAdmin(Request $request)
    {
        // Validasi dasar
        $validator = Validator::make(
            $request->all(),
            [
                'username'  => 'required|string|max:255|unique:users,username',
                'email'     => 'required|email|max:255|unique:users,email',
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
                'message' => 'Gagal menyimpan user admin.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $role = Role::find($request->role_id);

        // Cegah pembuatan SUPER_ADMIN
        if ($role && $role->kode_role === 'SUPER_ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak boleh membuat super admin.'
            ], 403);
        }

        // Daftar role admin yang perlu disimpan di manajemen_admin
        $isAdminRole = $role && in_array($role->kode_role, ['ADMIN_REKTORAT', 'ADMIN_FAKULTAS']);

        // Validasi unit_kerja_id hanya untuk ADMIN_FAKULTAS
        if ($role && $role->kode_role === 'ADMIN_FAKULTAS') {
            $unitValidator = Validator::make($request->all(), [
                'unit_kerja_id' => 'required|exists:unit_kerja,id'
            ], [
                'unit_kerja_id.required' => 'Unit kerja wajib dipilih untuk Admin Fakultas.',
                'unit_kerja_id.exists'   => 'Unit kerja tidak valid.'
            ]);

            if ($unitValidator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan user admin.',
                    'errors'  => $unitValidator->errors()
                ], 422);
            }
        }

        DB::beginTransaction();
        try {
            $user = User::create([
                'username'  => $request->username,
                'email'     => $request->email,
                'password'  => Hash::make('password123'), // default password
                'role_id'   => $request->role_id,
                'is_active' => $request->is_active ?? 1,
            ]);

            // Simpan ke manajemen_admin jika role-nya admin (rektorat atau fakultas)
            if ($isAdminRole) {
                ManajemenAdmin::create([
                    'user_id'       => $user->id,
                    'role_id'       => $user->role_id,
                    'unit_kerja_id' => $request->unit_kerja_id ?? null, // boleh null untuk rektorat
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User admin berhasil ditambahkan.',
                'data'    => [
                    'id'            => $user->id,
                    'username'      => $user->username,
                    'email'         => $user->email,
                    'role_id'       => $user->role_id,
                    'is_active'     => $user->is_active,
                    'unit_kerja_id' => $isAdminRole ? ($request->unit_kerja_id ?? null) : null,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'error'   => env('APP_DEBUG') ? $e->getMessage() : 'Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * ==================================================
     * USER UMUM / PEGAWAI
     * POST /api/super-admin/users
     * ==================================================
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'username' => 'required|string|max:255|unique:users,username',
                'email'    => 'required|email|max:255|unique:users,email',
                'password' => 'required|min:6',
                'role_id'  => 'required|exists:roles,id',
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

        if ($role && $role->kode_role === 'SUPER_ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak boleh membuat super admin.'
            ], 403);
        }

        $user = User::create([
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role_id'   => $request->role_id,
            'is_active' => 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil ditambahkan.',
            'data'    => [
                'id'        => $user->id,
                'username'  => $user->username,
                'email'     => $user->email,
                'role_id'   => $user->role_id,
                'is_active' => $user->is_active,
            ]
        ], 201);
    }

    /**
     * ==================================================
     * TAMPILKAN SEMUA USER
     * GET /api/super-admin/users
     * ==================================================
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
     * ==================================================
     * DETAIL USER BERDASARKAN ID
     * GET /api/super-admin/users/{id}
     * ==================================================
     */
    public function show($id)
    {
        $user = User::with('role')->find($id);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail user berhasil ditampilkan.',
            'data' => [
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
        ], 200);
    }
}