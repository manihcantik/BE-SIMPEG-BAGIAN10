<?php

namespace App\Http\Controllers\Api\SuperAdmin\StrukturJabatan;

use App\Http\Controllers\Controller;
use App\Models\Pangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PangkatController extends Controller
{
    /**
     * Tampilkan semua data pangkat.
     *
     * GET /api/super-admin/pangkat
     */
    public function index()
    {
        $pangkats = Pangkat::orderBy('id', 'asc')
            ->get()
            ->map(function ($p) {
                return [
                    'id'           => $p->id,
                    'kode_pangkat' => $p->kode_pangkat,
                    'nama_pangkat' => $p->nama_pangkat,
                    'gol_ruang'    => $p->gol_ruang,
                    'created_at'   => optional($p->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'   => optional($p->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data pangkat berhasil ditampilkan.',
            'data'    => $pangkats
        ], 200);
    }

    /**
     * Tambah data pangkat baru.
     *
     * POST /api/super-admin/pangkat
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_pangkat' => 'required|string|max:20|unique:pangkat,kode_pangkat',
            'nama_pangkat' => 'required|string|max:255',
            'gol_ruang'    => 'required|string|max:10',
        ], [
            'kode_pangkat.required' => 'Kode pangkat wajib diisi.',
            'kode_pangkat.unique'   => 'Kode pangkat sudah ada.',
            'nama_pangkat.required' => 'Nama pangkat wajib diisi.',
            'gol_ruang.required'    => 'Golongan ruang wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data pangkat.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $pangkat = Pangkat::create([
            'kode_pangkat' => $request->kode_pangkat,
            'nama_pangkat' => $request->nama_pangkat,
            'gol_ruang'    => $request->gol_ruang,
            'created_by'   => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data pangkat berhasil ditambahkan.',
            'data'    => [
                'id'           => $pangkat->id,
                'kode_pangkat' => $pangkat->kode_pangkat,
                'nama_pangkat' => $pangkat->nama_pangkat,
                'gol_ruang'    => $pangkat->gol_ruang,
                'created_at'   => optional($pangkat->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Tampilkan detail data pangkat berdasarkan ID.
     *
     * GET /api/super-admin/pangkat/{id}
     */
    public function show($id)
    {
        $pangkat = Pangkat::find($id);

        if (!$pangkat) {
            return response()->json([
                'success' => false,
                'message' => 'Data pangkat tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pangkat berhasil ditampilkan.',
            'data'    => [
                'id'           => $pangkat->id,
                'kode_pangkat' => $pangkat->kode_pangkat,
                'nama_pangkat' => $pangkat->nama_pangkat,
                'gol_ruang'    => $pangkat->gol_ruang,
                'created_at'   => optional($pangkat->created_at)->format('Y-m-d H:i:s'),
                'updated_at'   => optional($pangkat->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data pangkat.
     *
     * PUT /api/super-admin/pangkat/{id}
     */
    public function update(Request $request, $id)
    {
        $pangkat = Pangkat::find($id);

        if (!$pangkat) {
            return response()->json([
                'success' => false,
                'message' => 'Data pangkat tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_pangkat' => 'required|string|max:20|unique:pangkat,kode_pangkat,' . $id,
            'nama_pangkat' => 'required|string|max:255',
            'gol_ruang'    => 'required|string|max:10',
        ], [
            'kode_pangkat.required' => 'Kode pangkat wajib diisi.',
            'kode_pangkat.unique'   => 'Kode pangkat sudah ada.',
            'nama_pangkat.required' => 'Nama pangkat wajib diisi.',
            'gol_ruang.required'    => 'Golongan ruang wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data pangkat.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $pangkat->update([
            'kode_pangkat' => $request->kode_pangkat,
            'nama_pangkat' => $request->nama_pangkat,
            'gol_ruang'    => $request->gol_ruang,
            'updated_by'   => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data pangkat berhasil diperbarui.',
            'data'    => [
                'id'           => $pangkat->id,
                'kode_pangkat' => $pangkat->kode_pangkat,
                'nama_pangkat' => $pangkat->nama_pangkat,
                'gol_ruang'    => $pangkat->gol_ruang,
                'updated_at'   => optional($pangkat->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus data pangkat (soft delete).
     *
     * DELETE /api/super-admin/pangkat/{id}
     */
    public function destroy($id)
    {
        $pangkat = Pangkat::find($id);

        if (!$pangkat) {
            return response()->json([
                'success' => false,
                'message' => 'Data pangkat tidak ditemukan.'
            ], 404);
        }

        $pangkat->update(['deleted_by' => auth()->id()]);
        $pangkat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pangkat berhasil dihapus.'
        ], 200);
    }
}