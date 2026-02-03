<?php

namespace App\Http\Controllers\Api\SuperAdmin\ManajemenAdmin;

use App\Http\Controllers\Controller;
use App\Models\ManajemenAdmin;
use App\Models\User;
use App\Models\Role;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ManajemenAdminController extends Controller
{
    /**
     * ==================================================
     * TAMPILKAN SEMUA DATA MANAJEMEN ADMIN
     * GET /api/super-admin/manajemen-admin
     * ==================================================
     */
    public function index(Request $request)
    {
        $query = ManajemenAdmin::with(['user', 'role', 'unitKerja'])
            ->orderBy('id', 'desc');

        // Filter berdasarkan unit_kerja_id
        if ($request->has('unit_kerja_id')) {
            $query->where('unit_kerja_id', $request->unit_kerja_id);
        }

        // Filter berdasarkan role_id
        if ($request->has('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        // Filter berdasarkan user_id
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter hanya yang aktif (belum dihapus)
        if ($request->has('only_active') && $request->only_active) {
            $query->whereNull('deleted_at');
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $manajemenAdmin = $query->paginate($perPage);

        $data = $manajemenAdmin->map(function ($item) {
            return [
                'id' => $item->id,
                'user' => [
                    'id' => $item->user->id ?? null,
                    'username' => $item->user->username ?? null,
                    'email' => $item->user->email ?? null,
                ],
                'role' => [
                    'id' => $item->role->id ?? null,
                    'kode_role' => $item->role->kode_role ?? null,
                    'nama_role' => $item->role->nama_role ?? null,
                ],
                'unit_kerja' => [
                    'id' => $item->unitKerja->id ?? null,
                    'nama_unit' => $item->unitKerja->nama_unit ?? null,
                ],
                'created_by' => $item->created_by,
                'updated_by' => $item->updated_by,
                'deleted_by' => $item->deleted_by,
                'created_at' => $item->created_at?->format('Y-m-d H:i:s'),
                'updated_at' => $item->updated_at?->format('Y-m-d H:i:s'),
                'deleted_at' => $item->deleted_at?->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data manajemen admin berhasil ditampilkan.',
            'data' => $data,
            'pagination' => [
                'current_page' => $manajemenAdmin->currentPage(),
                'last_page' => $manajemenAdmin->lastPage(),
                'per_page' => $manajemenAdmin->perPage(),
                'total' => $manajemenAdmin->total(),
            ]
        ]);
    }

    /**
     * ==================================================
     * DETAIL DATA MANAJEMEN ADMIN BERDASARKAN ID
     * GET /api/super-admin/manajemen-admin/{id}
     * ==================================================
     */
    public function show($id)
    {
        $manajemenAdmin = ManajemenAdmin::with(['user', 'role', 'unitKerja'])
            ->find($id);

        if (!$manajemenAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Data manajemen admin tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data manajemen admin berhasil ditampilkan.',
            'data' => [
                'id' => $manajemenAdmin->id,
                'user' => [
                    'id' => $manajemenAdmin->user->id ?? null,
                    'username' => $manajemenAdmin->user->username ?? null,
                    'email' => $manajemenAdmin->user->email ?? null,
                ],
                'role' => [
                    'id' => $manajemenAdmin->role->id ?? null,
                    'kode_role' => $manajemenAdmin->role->kode_role ?? null,
                    'nama_role' => $manajemenAdmin->role->nama_role ?? null,
                ],
                'unit_kerja' => [
                    'id' => $manajemenAdmin->unitKerja->id ?? null,
                    'nama_unit' => $manajemenAdmin->unitKerja->nama_unit ?? null,
                ],
                'created_by' => $manajemenAdmin->created_by,
                'updated_by' => $manajemenAdmin->updated_by,
                'deleted_by' => $manajemenAdmin->deleted_by,
                'created_at' => $manajemenAdmin->created_at?->format('Y-m-d H:i:s'),
                'updated_at' => $manajemenAdmin->updated_at?->format('Y-m-d H:i:s'),
                'deleted_at' => $manajemenAdmin->deleted_at?->format('Y-m-d H:i:s'),
            ]
        ]);
    }



    /**
     * ==================================================
     * UPDATE DATA MANAJEMEN ADMIN
     * PUT /api/super-admin/manajemen-admin/{id}
     * ==================================================
     */
    public function update(Request $request, $id)
    {
        $manajemenAdmin = ManajemenAdmin::find($id);

        if (!$manajemenAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Data manajemen admin tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'sometimes|exists:users,id',
            'role_id' => 'sometimes|exists:roles,id',
            'unit_kerja_id' => 'sometimes|exists:unit_kerja,id',
        ], [
            'user_id.exists' => 'User tidak valid.',
            'role_id.exists' => 'Role tidak valid.',
            'unit_kerja_id.exists' => 'Unit kerja tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data manajemen admin.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Validasi role jika diubah
        if ($request->has('role_id')) {
            $role = Role::find($request->role_id);
            if ($role && $role->kode_role !== 'ADMIN') {
                return response()->json([
                    'success' => false,
                    'message' => 'Role harus berupa ADMIN.'
                ], 403);
            }
        }

        DB::beginTransaction();

        try {
            $manajemenAdmin->update([
                'user_id' => $request->user_id ?? $manajemenAdmin->user_id,
                'role_id' => $request->role_id ?? $manajemenAdmin->role_id,
                'unit_kerja_id' => $request->unit_kerja_id ?? $manajemenAdmin->unit_kerja_id,
                'updated_by' => Auth::id() ?? $manajemenAdmin->updated_by,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data manajemen admin berhasil diperbarui.',
                'data' => [
                    'id' => $manajemenAdmin->id,
                    'user_id' => $manajemenAdmin->user_id,
                    'role_id' => $manajemenAdmin->role_id,
                    'unit_kerja_id' => $manajemenAdmin->unit_kerja_id,
                    'updated_by' => $manajemenAdmin->updated_by,
                    'updated_at' => $manajemenAdmin->updated_at?->format('Y-m-d H:i:s'),
                ]
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * ==================================================
     * HAPUS DATA MANAJEMEN ADMIN (SOFT DELETE)
     * DELETE /api/super-admin/manajemen-admin/{id}
     * ==================================================
     */
    public function destroy($id)
    {
        $manajemenAdmin = ManajemenAdmin::find($id);

        if (!$manajemenAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Data manajemen admin tidak ditemukan.'
            ], 404);
        }

        DB::beginTransaction();

        try {
            $manajemenAdmin->update([
                'deleted_by' => Auth::id() ?? null,
            ]);

            $manajemenAdmin->delete(); // Soft delete

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data manajemen admin berhasil dihapus.'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * ==================================================
     * RESTORE DATA MANAJEMEN ADMIN (UNDELETE)
     * POST /api/super-admin/manajemen-admin/{id}/restore
     * ==================================================
     */
    public function restore($id)
    {
        $manajemenAdmin = ManajemenAdmin::withTrashed()->find($id);

        if (!$manajemenAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Data manajemen admin tidak ditemukan.'
            ], 404);
        }

        if (!$manajemenAdmin->trashed()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak dalam status terhapus.'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $manajemenAdmin->restore();

            $manajemenAdmin->update([
                'deleted_by' => null,
                'updated_by' => Auth::id() ?? null,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data manajemen admin berhasil dipulihkan.'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memulihkan data.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * ==================================================
     * GET ADMIN BY USER ID
     * GET /api/super-admin/manajemen-admin/user/{user_id}
     * ==================================================
     */
    public function getByUserId($user_id)
    {
        $manajemenAdmin = ManajemenAdmin::with(['role', 'unitKerja'])
            ->where('user_id', $user_id)
            ->whereNull('deleted_at')
            ->first();

        if (!$manajemenAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Data manajemen admin tidak ditemukan untuk user ini.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data manajemen admin berhasil ditampilkan.',
            'data' => [
                'id' => $manajemenAdmin->id,
                'user_id' => $manajemenAdmin->user_id,
                'role' => [
                    'id' => $manajemenAdmin->role->id ?? null,
                    'kode_role' => $manajemenAdmin->role->kode_role ?? null,
                    'nama_role' => $manajemenAdmin->role->nama_role ?? null,
                ],
                'unit_kerja' => [
                    'id' => $manajemenAdmin->unitKerja->id ?? null,
                    'nama_unit' => $manajemenAdmin->unitKerja->nama_unit ?? null,
                ],
            ]
        ]);
    }

    /**
     * ==================================================
     * GET ADMIN BY UNIT KERJA
     * GET /api/super-admin/manajemen-admin/unit/{unit_kerja_id}
     * ==================================================
     */
    public function getByUnitKerja($unit_kerja_id)
    {
        $manajemenAdmin = ManajemenAdmin::with(['user', 'role'])
            ->where('unit_kerja_id', $unit_kerja_id)
            ->whereNull('deleted_at')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'user' => [
                        'id' => $item->user->id ?? null,
                        'username' => $item->user->username ?? null,
                        'email' => $item->user->email ?? null,
                    ],
                    'role' => [
                        'id' => $item->role->id ?? null,
                        'kode_role' => $item->role->kode_role ?? null,
                        'nama_role' => $item->role->nama_role ?? null,
                    ],
                    'unit_kerja_id' => $item->unit_kerja_id,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data admin untuk unit kerja berhasil ditampilkan.',
            'data' => $manajemenAdmin
        ]);
    }
}