<?php

namespace App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat;

use App\Http\Controllers\Controller;
use App\Models\KabKota;
use App\Models\Provinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KabKotaController extends Controller
{
    /**
     * Tampilkan semua data kabupaten/kota (dengan nama provinsi).
     */
    public function index()
    {
        $kabKotas = KabKota::with('provinsi:id,nama_provinsi')
            ->orderBy('nama_kab_kota', 'asc')
            ->get()
            ->map(function ($k) {
                return [
                    'id'               => $k->id,
                    'nama_kab_kota'    => $k->nama_kab_kota,
                    'provinsi_id'      => $k->provinsi_id,
                    'provinsi_nama'    => optional($k->provinsi)->nama_provinsi,
                    'created_at'       => optional($k->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'       => optional($k->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data kabupaten/kota berhasil ditampilkan.',
            'data'    => $kabKotas
        ], 200);
    }

    /**
     * Tambah data kabupaten/kota baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kab_kota' => 'required|string|max:255',
            'provinsi_id'   => 'required|exists:provinsi,id',
        ], [
            'nama_kab_kota.required' => 'Nama kabupaten/kota wajib diisi.',
            'provinsi_id.exists'     => 'Provinsi tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data kabupaten/kota.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $kabKota = KabKota::create([
            'nama_kab_kota' => $request->nama_kab_kota,
            'provinsi_id'   => $request->provinsi_id,
            'created_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data kabupaten/kota berhasil ditambahkan.',
            'data'    => [
                'id'            => $kabKota->id,
                'nama_kab_kota' => $kabKota->nama_kab_kota,
                'provinsi_id'   => $kabKota->provinsi_id,
                'created_at'    => optional($kabKota->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Detail kabupaten/kota berdasarkan ID.
     */
    public function show($id)
    {
        $kabKota = KabKota::with('provinsi:id,nama_provinsi')->find($id);

        if (!$kabKota) {
            return response()->json([
                'success' => false,
                'message' => 'Data kabupaten/kota tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kabupaten/kota berhasil ditampilkan.',
            'data'    => [
                'id'            => $kabKota->id,
                'nama_kab_kota' => $kabKota->nama_kab_kota,
                'provinsi_id'   => $kabKota->provinsi_id,
                'provinsi_nama' => optional($kabKota->provinsi)->nama_provinsi,
                'created_at'    => optional($kabKota->created_at)->format('Y-m-d H:i:s'),
                'updated_at'    => optional($kabKota->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data kabupaten/kota.
     */
    public function update(Request $request, $id)
    {
        $kabKota = KabKota::find($id);

        if (!$kabKota) {
            return response()->json([
                'success' => false,
                'message' => 'Data kabupaten/kota tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_kab_kota' => 'required|string|max:255',
            'provinsi_id'   => 'required|exists:provinsi,id',
        ], [
            'nama_kab_kota.required' => 'Nama kabupaten/kota wajib diisi.',
            'provinsi_id.exists'     => 'Provinsi tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data kabupaten/kota.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $kabKota->update([
            'nama_kab_kota' => $request->nama_kab_kota,
            'provinsi_id'   => $request->provinsi_id,
            'updated_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data kabupaten/kota berhasil diperbarui.',
            'data'    => [
                'id'            => $kabKota->id,
                'nama_kab_kota' => $kabKota->nama_kab_kota,
                'provinsi_id'   => $kabKota->provinsi_id,
                'updated_at'    => optional($kabKota->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus kabupaten/kota (soft delete).
     */
    public function destroy($id)
    {
        $kabKota = KabKota::find($id);

        if (!$kabKota) {
            return response()->json([
                'success' => false,
                'message' => 'Data kabupaten/kota tidak ditemukan.'
            ], 404);
        }

        $kabKota->update(['deleted_by' => auth()->id()]);
        $kabKota->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data kabupaten/kota berhasil dihapus.'
        ], 200);
    }
}