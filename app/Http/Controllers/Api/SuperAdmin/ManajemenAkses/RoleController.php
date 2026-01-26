<?php

namespace App\Http\Controllers\Api\SuperAdmin\ManajemenAkses;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{

    public function index()
    {
        $roles = Role::select(
            'id',
            'kode_role',
            'nama_role',
            'is_active',
            'created_at'
        )->orderBy('id')->get();

        return response()->json([
            'success' => true,
            'data'    => $roles
        ], 200);
    }

    /**
     * POST /api/super-admin/roles
     * Menambahkan role baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_role' => 'required|string|unique:roles,kode_role',
            'nama_role' => 'required|string',
            'is_active' => 'required|boolean'
        ], [
            'kode_role.required' => 'Kode role wajib diisi.',
            'kode_role.unique'   => 'Kode role sudah digunakan.',
            'nama_role.required' => 'Nama role wajib diisi.',
            'is_active.required' => 'Status aktif wajib diisi.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $role = Role::create([
            'kode_role' => strtolower($request->kode_role),
            'nama_role' => $request->nama_role,
            'is_active' => $request->is_active
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Role berhasil ditambahkan.',
            'data'    => $role
        ], 201);
    }

    /**
     * PUT /api/super-admin/roles/{id}
     * Update role (tidak boleh ubah super_admin)
     */
    public function update(Request $request, $id)
    {
        $role = Role::find($id);
        if (! $role) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak ditemukan.'
            ], 404);
        }

        if ($role->kode_role === 'super_admin') {
            return response()->json([
                'success' => false,
                'message' => 'Role super admin tidak dapat diubah.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'kode_role' => 'required|string|unique:roles,kode_role,' . $id,
            'nama_role' => 'required|string',
            'is_active' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $role->update([
            'kode_role' => strtolower($request->kode_role),
            'nama_role' => $request->nama_role,
            'is_active' => $request->is_active
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Role berhasil diperbarui.',
            'data'    => $role
        ], 200);
    }

    /**
     * DELETE /api/super-admin/roles/{id}
     * Hapus role (kecuali super_admin)
     */
    public function destroy($id)
    {
        $role = Role::find($id);
        if (! $role) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak ditemukan.'
            ], 404);
        }

        if ($role->kode_role === 'super_admin') {
            return response()->json([
                'success' => false,
                'message' => 'Role super admin tidak dapat dihapus.'
            ], 403);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Role berhasil dihapus.'
        ], 200);
    }
}
