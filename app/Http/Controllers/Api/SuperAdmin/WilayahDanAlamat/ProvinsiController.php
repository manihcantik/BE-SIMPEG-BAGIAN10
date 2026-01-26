<?php

namespace App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat;

use App\Http\Controllers\Controller;
use App\Models\Provinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProvinsiController extends Controller
{
    /**
     * Tampilkan semua data provinsi.
     */
    public function index()
    {
        $provinsis = Provinsi::orderBy('nama_provinsi', 'asc')
            ->get()
            ->map(function ($p) {
                return [
                    'id'             => $p->id,
                    'nama_provinsi'  => $p->nama_provinsi,
                    'created_at'     => optional($p->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'     => optional($p->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data provinsi berhasil ditampilkan.',
            'data'    => $provinsis
        ], 200);
    }

    /**
     * Tambah data provinsi baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_provinsi' => 'required|string|max:255|unique:provinsi,nama_provinsi',
        ], [
            'nama_provinsi.required' => 'Nama provinsi wajib diisi.',
            'nama_provinsi.unique'   => 'Nama provinsi sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data provinsi.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $provinsi = Provinsi::create([
            'nama_provinsi' => $request->nama_provinsi,
            'created_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data provinsi berhasil ditambahkan.',
            'data'    => [
                'id'            => $provinsi->id,
                'nama_provinsi' => $provinsi->nama_provinsi,
                'created_at'    => optional($provinsi->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Detail provinsi berdasarkan ID.
     */
    public function show($id)
    {
        $provinsi = Provinsi::find($id);

        if (!$provinsi) {
            return response()->json([
                'success' => false,
                'message' => 'Data provinsi tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail provinsi berhasil ditampilkan.',
            'data'    => [
                'id'            => $provinsi->id,
                'nama_provinsi' => $provinsi->nama_provinsi,
                'created_at'    => optional($provinsi->created_at)->format('Y-m-d H:i:s'),
                'updated_at'    => optional($provinsi->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data provinsi.
     */
    public function update(Request $request, $id)
    {
        $provinsi = Provinsi::find($id);

        if (!$provinsi) {
            return response()->json([
                'success' => false,
                'message' => 'Data provinsi tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_provinsi' => 'required|string|max:255|unique:provinsi,nama_provinsi,' . $id,
        ], [
            'nama_provinsi.required' => 'Nama provinsi wajib diisi.',
            'nama_provinsi.unique'   => 'Nama provinsi sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data provinsi.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $provinsi->update([
            'nama_provinsi' => $request->nama_provinsi,
            'updated_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data provinsi berhasil diperbarui.',
            'data'    => [
                'id'            => $provinsi->id,
                'nama_provinsi' => $provinsi->nama_provinsi,
                'updated_at'    => optional($provinsi->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus provinsi (soft delete).
     */
    public function destroy($id)
    {
        $provinsi = Provinsi::find($id);

        if (!$provinsi) {
            return response()->json([
                'success' => false,
                'message' => 'Data provinsi tidak ditemukan.'
            ], 404);
        }

        $provinsi->update(['deleted_by' => auth()->id()]);
        $provinsi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data provinsi berhasil dihapus.'
        ], 200);
    }
}