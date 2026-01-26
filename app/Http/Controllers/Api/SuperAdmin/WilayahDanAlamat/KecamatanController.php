<?php

namespace App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat;

use App\Http\Controllers\Controller;
use App\Models\Kecamatan;
use App\Models\KabKota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KecamatanController extends Controller
{
    /**
     * Tampilkan semua data kecamatan (dengan nama kab/kota).
     */
    public function index()
    {
        $kecamatans = Kecamatan::with('kabKota:id,nama_kab_kota')
            ->orderBy('nama_kecamatan', 'asc')
            ->get()
            ->map(function ($k) {
                return [
                    'id'               => $k->id,
                    'nama_kecamatan'   => $k->nama_kecamatan,
                    'kab_kota_id'      => $k->kab_kota_id,
                    'kab_kota_nama'    => optional($k->kabKota)->nama_kab_kota,
                    'created_at'       => optional($k->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'       => optional($k->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data kecamatan berhasil ditampilkan.',
            'data'    => $kecamatans
        ], 200);
    }

    /**
     * Tambah data kecamatan baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kecamatan' => 'required|string|max:255',
            'kab_kota_id'    => 'required|exists:kab_kota,id',
        ], [
            'nama_kecamatan.required' => 'Nama kecamatan wajib diisi.',
            'kab_kota_id.exists'      => 'Kabupaten/kota tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data kecamatan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => $request->nama_kecamatan,
            'kab_kota_id'    => $request->kab_kota_id,
            'created_by'     => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data kecamatan berhasil ditambahkan.',
            'data'    => [
                'id'             => $kecamatan->id,
                'nama_kecamatan' => $kecamatan->nama_kecamatan,
                'kab_kota_id'    => $kecamatan->kab_kota_id,
                'created_at'     => optional($kecamatan->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Detail kecamatan berdasarkan ID.
     */
    public function show($id)
    {
        $kecamatan = Kecamatan::with('kabKota:id,nama_kab_kota')->find($id);

        if (!$kecamatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data kecamatan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kecamatan berhasil ditampilkan.',
            'data'    => [
                'id'             => $kecamatan->id,
                'nama_kecamatan' => $kecamatan->nama_kecamatan,
                'kab_kota_id'    => $kecamatan->kab_kota_id,
                'kab_kota_nama'  => optional($kecamatan->kabKota)->nama_kab_kota,
                'created_at'     => optional($kecamatan->created_at)->format('Y-m-d H:i:s'),
                'updated_at'     => optional($kecamatan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data kecamatan.
     */
    public function update(Request $request, $id)
    {
        $kecamatan = Kecamatan::find($id);

        if (!$kecamatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data kecamatan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_kecamatan' => 'required|string|max:255',
            'kab_kota_id'    => 'required|exists:kab_kota,id',
        ], [
            'nama_kecamatan.required' => 'Nama kecamatan wajib diisi.',
            'kab_kota_id.exists'      => 'Kabupaten/kota tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data kecamatan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $kecamatan->update([
            'nama_kecamatan' => $request->nama_kecamatan,
            'kab_kota_id'    => $request->kab_kota_id,
            'updated_by'     => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data kecamatan berhasil diperbarui.',
            'data'    => [
                'id'             => $kecamatan->id,
                'nama_kecamatan' => $kecamatan->nama_kecamatan,
                'kab_kota_id'    => $kecamatan->kab_kota_id,
                'updated_at'     => optional($kecamatan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus kecamatan (soft delete).
     */
    public function destroy($id)
    {
        $kecamatan = Kecamatan::find($id);

        if (!$kecamatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data kecamatan tidak ditemukan.'
            ], 404);
        }

        $kecamatan->update(['deleted_by' => auth()->id()]);
        $kecamatan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data kecamatan berhasil dihapus.'
        ], 200);
    }
}