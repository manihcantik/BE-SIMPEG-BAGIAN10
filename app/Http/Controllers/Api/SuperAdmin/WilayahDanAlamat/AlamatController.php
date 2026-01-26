<?php

namespace App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat;

use App\Http\Controllers\Controller;
use App\Models\Alamat;
use App\Models\DesaKelurahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AlamatController extends Controller
{
    /**
     * Tampilkan semua data alamat (dengan desa/kelurahan).
     */
    public function index()
    {
        $alamats = Alamat::with('desaKelurahan:id,nama_desa_kelurahan,jenis')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($a) {
                return [
                    'id'                 => $a->id,
                    'id_desa_kelurahan'  => $a->id_desa_kelurahan,
                    'desa_kelurahan_nama'=> optional($a->desaKelurahan)->nama_desa_kelurahan,
                    'desa_kelurahan_jenis'=> optional($a->desaKelurahan)->jenis,
                    'nama_alamat'        => $a->nama_alamat,
                    'created_at'         => optional($a->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'         => optional($a->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data alamat berhasil ditampilkan.',
            'data'    => $alamats
        ], 200);
    }

    /**
     * Tambah data alamat baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_desa_kelurahan' => 'required|exists:desa_kelurahan,id',
            'nama_alamat'       => 'required|string',
        ], [
            'id_desa_kelurahan.exists' => 'Desa/kelurahan tidak valid.',
            'nama_alamat.required'     => 'Alamat wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data alamat.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $alamat = Alamat::create([
            'id_desa_kelurahan' => $request->id_desa_kelurahan,
            'nama_alamat'       => $request->nama_alamat,
            'created_by'        => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data alamat berhasil ditambahkan.',
            'data'    => [
                'id'                => $alamat->id,
                'id_desa_kelurahan' => $alamat->id_desa_kelurahan,
                'nama_alamat'       => $alamat->nama_alamat,
                'created_at'        => optional($alamat->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Detail alamat berdasarkan ID.
     */
    public function show($id)
    {
        $alamat = Alamat::with('desaKelurahan:id,nama_desa_kelurahan,jenis')->find($id);

        if (!$alamat) {
            return response()->json([
                'success' => false,
                'message' => 'Data alamat tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail alamat berhasil ditampilkan.',
            'data'    => [
                'id'                 => $alamat->id,
                'id_desa_kelurahan'  => $alamat->id_desa_kelurahan,
                'desa_kelurahan_nama'=> optional($alamat->desaKelurahan)->nama_desa_kelurahan,
                'desa_kelurahan_jenis'=> optional($alamat->desaKelurahan)->jenis,
                'nama_alamat'        => $alamat->nama_alamat,
                'created_at'         => optional($alamat->created_at)->format('Y-m-d H:i:s'),
                'updated_at'         => optional($alamat->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data alamat.
     */
    public function update(Request $request, $id)
    {
        $alamat = Alamat::find($id);

        if (!$alamat) {
            return response()->json([
                'success' => false,
                'message' => 'Data alamat tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'id_desa_kelurahan' => 'required|exists:desa_kelurahan,id',
            'nama_alamat'       => 'required|string',
        ], [
            'id_desa_kelurahan.exists' => 'Desa/kelurahan tidak valid.',
            'nama_alamat.required'     => 'Alamat wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data alamat.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $alamat->update([
            'id_desa_kelurahan' => $request->id_desa_kelurahan,
            'nama_alamat'       => $request->nama_alamat,
            'updated_by'        => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data alamat berhasil diperbarui.',
            'data'    => [
                'id'                => $alamat->id,
                'id_desa_kelurahan' => $alamat->id_desa_kelurahan,
                'nama_alamat'       => $alamat->nama_alamat,
                'updated_at'        => optional($alamat->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus alamat (soft delete).
     */
    public function destroy($id)
    {
        $alamat = Alamat::find($id);

        if (!$alamat) {
            return response()->json([
                'success' => false,
                'message' => 'Data alamat tidak ditemukan.'
            ], 404);
        }

        $alamat->update(['deleted_by' => auth()->id()]);
        $alamat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data alamat berhasil dihapus.'
        ], 200);
    }
}