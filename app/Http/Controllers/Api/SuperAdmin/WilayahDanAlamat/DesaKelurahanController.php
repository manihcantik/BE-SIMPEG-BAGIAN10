<?php

namespace App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat;

use App\Http\Controllers\Controller;
use App\Models\DesaKelurahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DesaKelurahanController extends Controller
{
    /**
     * Tampilkan semua data desa/kelurahan.
     */
    public function index()
    {
        $desas = DesaKelurahan::with('kecamatan:id,nama_kecamatan')
            ->orderBy('nama_desa_kelurahan')
            ->get()
            ->transform(function ($d) {
                return [
                    'id'                  => $d->id,
                    'nama_desa_kelurahan' => $d->nama_desa_kelurahan,
                    'jenis'               => $d->jenis,
                    'kecamatan_id'        => $d->kecamatan_id,
                    'kecamatan_nama'      => $d->kecamatan->nama_kecamatan ?? null,
                    'created_at'          => $d->created_at?->format('Y-m-d H:i:s'),
                    'updated_at'          => $d->updated_at?->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data desa/kelurahan berhasil ditampilkan.',
            'data'    => $desas,
        ]);
    }

    /**
     * Simpan data desa/kelurahan.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_desa_kelurahan' => 'required|string|max:255',
            'jenis'               => 'required|in:Desa,Kelurahan',
            'kecamatan_id'        => 'required|exists:kecamatan,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $desa = DesaKelurahan::create([
            'nama_desa_kelurahan' => $request->nama_desa_kelurahan,
            'jenis'               => $request->jenis,
            'kecamatan_id'        => $request->kecamatan_id,
            'created_by'          => auth()->id() ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data desa/kelurahan berhasil ditambahkan.',
            'data'    => $desa,
        ], 201);
    }

    /**
     * Detail desa/kelurahan.
     */
    public function show($id)
    {
        $desa = DesaKelurahan::with('kecamatan:id,nama_kecamatan')->find($id);

        if (!$desa) {
            return response()->json([
                'success' => false,
                'message' => 'Data desa/kelurahan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail desa/kelurahan berhasil ditampilkan.',
            'data'    => [
                'id'                  => $desa->id,
                'nama_desa_kelurahan' => $desa->nama_desa_kelurahan,
                'jenis'               => $desa->jenis,
                'kecamatan_id'        => $desa->kecamatan_id,
                'kecamatan_nama'      => $desa->kecamatan->nama_kecamatan ?? null,
                'created_at'          => $desa->created_at?->format('Y-m-d H:i:s'),
                'updated_at'          => $desa->updated_at?->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Update data desa/kelurahan.
     */
    public function update(Request $request, $id)
    {
        $desa = DesaKelurahan::find($id);

        if (!$desa) {
            return response()->json([
                'success' => false,
                'message' => 'Data desa/kelurahan tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_desa_kelurahan' => 'required|string|max:255',
            'jenis'               => 'required|in:Desa,Kelurahan',
            'kecamatan_id'        => 'required|exists:kecamatan,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $desa->update([
            'nama_desa_kelurahan' => $request->nama_desa_kelurahan,
            'jenis'               => $request->jenis,
            'kecamatan_id'        => $request->kecamatan_id,
            'updated_by'          => auth()->id() ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data desa/kelurahan berhasil diperbarui.',
            'data'    => $desa,
        ]);
    }

    /**
     * Hapus data desa/kelurahan (soft delete).
     */
    public function destroy($id)
    {
        $desa = DesaKelurahan::find($id);

        if (!$desa) {
            return response()->json([
                'success' => false,
                'message' => 'Data desa/kelurahan tidak ditemukan.',
            ], 404);
        }

        $desa->update([
            'deleted_by' => auth()->id() ?? null,
        ]);

        $desa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data desa/kelurahan berhasil dihapus.',
        ]);
    }
}
