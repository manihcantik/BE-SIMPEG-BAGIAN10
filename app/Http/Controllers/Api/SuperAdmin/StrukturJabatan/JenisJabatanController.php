<?php

namespace App\Http\Controllers\Api\SuperAdmin\StrukturJabatan;

use App\Http\Controllers\Controller;
use App\Models\JenisJabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JenisJabatanController extends Controller
{
    /**
     * Tampilkan semua data jenis jabatan.
     *
     * GET /api/super-admin/jenis-jabatan
     */
    public function index()
    {
        $jenisJabatans = JenisJabatan::orderBy('id', 'asc')
            ->get()
            ->map(function ($j) {
                return [
                    'id'         => $j->id,
                    'nama_jenis' => $j->nama_jenis,
                    'created_at' => optional($j->created_at)->format('Y-m-d H:i:s'),
                    'updated_at' => optional($j->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data jenis jabatan berhasil ditampilkan.',
            'data'    => $jenisJabatans
        ], 200);
    }

    /**
     * Tambah data jenis jabatan baru.
     *
     * POST /api/super-admin/jenis-jabatan
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_jenis' => 'required|string|max:255|unique:jenis_jabatan,nama_jenis',
        ], [
            'nama_jenis.required' => 'Nama jenis jabatan wajib diisi.',
            'nama_jenis.unique'   => 'Nama jenis jabatan sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data jenis jabatan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $jenis = JenisJabatan::create([
            'nama_jenis' => $request->nama_jenis,
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data jenis jabatan berhasil ditambahkan.',
            'data'    => [
                'id'         => $jenis->id,
                'nama_jenis' => $jenis->nama_jenis,
                'created_at' => optional($jenis->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Tampilkan detail data jenis jabatan berdasarkan ID.
     *
     * GET /api/super-admin/jenis-jabatan/{id}
     */
    public function show($id)
    {
        $jenis = JenisJabatan::find($id);

        if (!$jenis) {
            return response()->json([
                'success' => false,
                'message' => 'Data jenis jabatan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail jenis jabatan berhasil ditampilkan.',
            'data'    => [
                'id'         => $jenis->id,
                'nama_jenis' => $jenis->nama_jenis,
                'created_at' => optional($jenis->created_at)->format('Y-m-d H:i:s'),
                'updated_at' => optional($jenis->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data jenis jabatan.
     *
     * PUT /api/super-admin/jenis-jabatan/{id}
     */
    public function update(Request $request, $id)
    {
        $jenis = JenisJabatan::find($id);

        if (!$jenis) {
            return response()->json([
                'success' => false,
                'message' => 'Data jenis jabatan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_jenis' => 'required|string|max:255|unique:jenis_jabatan,nama_jenis,' . $id,
        ], [
            'nama_jenis.required' => 'Nama jenis jabatan wajib diisi.',
            'nama_jenis.unique'   => 'Nama jenis jabatan sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data jenis jabatan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $jenis->update([
            'nama_jenis' => $request->nama_jenis,
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data jenis jabatan berhasil diperbarui.',
            'data'    => [
                'id'         => $jenis->id,
                'nama_jenis' => $jenis->nama_jenis,
                'updated_at' => optional($jenis->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus data jenis jabatan (soft delete).
     *
     * DELETE /api/super-admin/jenis-jabatan/{id}
     */
    public function destroy($id)
    {
        $jenis = JenisJabatan::find($id);

        if (!$jenis) {
            return response()->json([
                'success' => false,
                'message' => 'Data jenis jabatan tidak ditemukan.'
            ], 404);
        }

        $jenis->update(['deleted_by' => auth()->id()]);
        $jenis->delete(); // Soft delete karena model menggunakan SoftDeletes

        return response()->json([
            'success' => true,
            'message' => 'Data jenis jabatan berhasil dihapus.'
        ], 200);
    }
}