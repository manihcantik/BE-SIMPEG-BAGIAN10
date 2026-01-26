<?php

namespace App\Http\Controllers\Api\SuperAdmin\StrukturJabatan;

use App\Http\Controllers\Controller;
use App\Models\Golongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GolonganController extends Controller
{
    /**
     * Tampilkan semua data golongan.
     *
     * GET /api/super-admin/golongan
     */
    public function index()
    {
        $golongans = Golongan::orderBy('id', 'asc')
            ->get()
            ->map(function ($g) {
                return [
                    'id'           => $g->id,
                    'nama_golongan' => $g->nama_golongan,
                    'created_at'   => optional($g->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'   => optional($g->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data golongan berhasil ditampilkan.',
            'data'    => $golongans
        ], 200);
    }

    /**
     * Tambah data golongan baru.
     *
     * POST /api/super-admin/golongan
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_golongan' => 'required|string|max:50|unique:golongan,nama_golongan',
        ], [
            'nama_golongan.required' => 'Nama golongan wajib diisi.',
            'nama_golongan.unique'   => 'Nama golongan sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data golongan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $golongan = Golongan::create([
            'nama_golongan' => $request->nama_golongan,
            'created_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data golongan berhasil ditambahkan.',
            'data'    => [
                'id'           => $golongan->id,
                'nama_golongan' => $golongan->nama_golongan,
                'created_at'   => optional($golongan->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Tampilkan detail data golongan berdasarkan ID.
     *
     * GET /api/super-admin/golongan/{id}
     */
    public function show($id)
    {
        $golongan = Golongan::find($id);

        if (!$golongan) {
            return response()->json([
                'success' => false,
                'message' => 'Data golongan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail golongan berhasil ditampilkan.',
            'data'    => [
                'id'           => $golongan->id,
                'nama_golongan' => $golongan->nama_golongan,
                'created_at'   => optional($golongan->created_at)->format('Y-m-d H:i:s'),
                'updated_at'   => optional($golongan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data golongan.
     *
     * PUT /api/super-admin/golongan/{id}
     */
    public function update(Request $request, $id)
    {
        $golongan = Golongan::find($id);

        if (!$golongan) {
            return response()->json([
                'success' => false,
                'message' => 'Data golongan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_golongan' => 'required|string|max:50|unique:golongan,nama_golongan,' . $id,
        ], [
            'nama_golongan.required' => 'Nama golongan wajib diisi.',
            'nama_golongan.unique'   => 'Nama golongan sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data golongan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $golongan->update([
            'nama_golongan' => $request->nama_golongan,
            'updated_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data golongan berhasil diperbarui.',
            'data'    => [
                'id'           => $golongan->id,
                'nama_golongan' => $golongan->nama_golongan,
                'updated_at'   => optional($golongan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus data golongan (soft delete).
     *
     * DELETE /api/super-admin/golongan/{id}
     */
    public function destroy($id)
    {
        $golongan = Golongan::find($id);

        if (!$golongan) {
            return response()->json([
                'success' => false,
                'message' => 'Data golongan tidak ditemukan.'
            ], 404);
        }

        $golongan->update(['deleted_by' => auth()->id()]);
        $golongan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data golongan berhasil dihapus.'
        ], 200);
    }
}