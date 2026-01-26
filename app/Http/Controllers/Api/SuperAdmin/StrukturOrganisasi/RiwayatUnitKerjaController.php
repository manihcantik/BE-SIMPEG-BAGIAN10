<?php

namespace App\Http\Controllers\Api\SuperAdmin\StrukturOrganisasi;

use App\Http\Controllers\Controller;
use App\Models\RiwayatUnitKerja;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RiwayatUnitKerjaController extends Controller
{
    /**
     * Tampilkan semua riwayat unit kerja.
     */
    public function index()
    {
        $riwayats = RiwayatUnitKerja::with(['pegawai:id,name', 'unitKerja:id,nama_unit'])
            ->orderBy('tmt_unit', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'id'           => $r->id,
                    'pegawai_id'   => $r->pegawai_id,
                    'pegawai_nama' => optional($r->pegawai)->name,
                    'unit_kerja_id'=> $r->unit_kerja_id,
                    'unit_nama'    => optional($r->unitKerja)->nama_unit,
                    'no_sk'        => $r->no_sk,
                    'tanggal_sk'   => $r->tanggal_sk,
                    'tmt_unit'     => $r->tmt_unit,
                    'keterangan'   => $r->keterangan,
                    'created_at'   => optional($r->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'   => optional($r->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data riwayat unit kerja berhasil ditampilkan.',
            'data'    => $riwayats
        ], 200);
    }

    /**
     * Tambah riwayat unit kerja baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pegawai_id'    => 'required|exists:users,id',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'no_sk'         => 'required|string|max:100',
            'tanggal_sk'    => 'required|date',
            'tmt_unit'      => 'required|date|after_or_equal:tanggal_sk',
            'keterangan'    => 'nullable|string',
        ], [
            'pegawai_id.exists'     => 'Pegawai tidak valid.',
            'unit_kerja_id.exists'  => 'Unit kerja tidak valid.',
            'tmt_unit.after_or_equal'=> 'TMT tidak boleh sebelum tanggal SK.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan riwayat unit kerja.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $riwayat = RiwayatUnitKerja::create([
            'pegawai_id'    => $request->pegawai_id,
            'unit_kerja_id' => $request->unit_kerja_id,
            'no_sk'         => $request->no_sk,
            'tanggal_sk'    => $request->tanggal_sk,
            'tmt_unit'      => $request->tmt_unit,
            'keterangan'    => $request->keterangan,
            'created_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat unit kerja berhasil ditambahkan.',
            'data'    => [
                'id'           => $riwayat->id,
                'pegawai_id'   => $riwayat->pegawai_id,
                'unit_kerja_id'=> $riwayat->unit_kerja_id,
                'no_sk'        => $riwayat->no_sk,
                'tanggal_sk'   => $riwayat->tanggal_sk,
                'tmt_unit'     => $riwayat->tmt_unit,
                'keterangan'   => $riwayat->keterangan,
                'created_at'   => optional($riwayat->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Detail riwayat berdasarkan ID.
     */
    public function show($id)
    {
        $riwayat = RiwayatUnitKerja::with(['pegawai:id,name', 'unitKerja:id,nama_unit'])->find($id);

        if (!$riwayat) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail riwayat unit kerja berhasil ditampilkan.',
            'data'    => [
                'id'           => $riwayat->id,
                'pegawai_id'   => $riwayat->pegawai_id,
                'pegawai_nama' => optional($riwayat->pegawai)->name,
                'unit_kerja_id'=> $riwayat->unit_kerja_id,
                'unit_nama'    => optional($riwayat->unitKerja)->nama_unit,
                'no_sk'        => $riwayat->no_sk,
                'tanggal_sk'   => $riwayat->tanggal_sk,
                'tmt_unit'     => $riwayat->tmt_unit,
                'keterangan'   => $riwayat->keterangan,
                'created_at'   => optional($riwayat->created_at)->format('Y-m-d H:i:s'),
                'updated_at'   => optional($riwayat->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui riwayat.
     */
    public function update(Request $request, $id)
    {
        $riwayat = RiwayatUnitKerja::find($id);

        if (!$riwayat) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'pegawai_id'    => 'required|exists:users,id',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'no_sk'         => 'required|string|max:100',
            'tanggal_sk'    => 'required|date',
            'tmt_unit'      => 'required|date|after_or_equal:tanggal_sk',
            'keterangan'    => 'nullable|string',
        ], [
            'pegawai_id.exists'     => 'Pegawai tidak valid.',
            'unit_kerja_id.exists'  => 'Unit kerja tidak valid.',
            'tmt_unit.after_or_equal'=> 'TMT tidak boleh sebelum tanggal SK.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui riwayat unit kerja.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $riwayat->update([
            'pegawai_id'    => $request->pegawai_id,
            'unit_kerja_id' => $request->unit_kerja_id,
            'no_sk'         => $request->no_sk,
            'tanggal_sk'    => $request->tanggal_sk,
            'tmt_unit'      => $request->tmt_unit,
            'keterangan'    => $request->keterangan,
            'updated_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat unit kerja berhasil diperbarui.',
            'data'    => [
                'id'           => $riwayat->id,
                'pegawai_id'   => $riwayat->pegawai_id,
                'unit_kerja_id'=> $riwayat->unit_kerja_id,
                'no_sk'        => $riwayat->no_sk,
                'tanggal_sk'   => $riwayat->tanggal_sk,
                'tmt_unit'     => $riwayat->tmt_unit,
                'keterangan'   => $riwayat->keterangan,
                'updated_at'   => optional($riwayat->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus riwayat (soft delete).
     */
    public function destroy($id)
    {
        $riwayat = RiwayatUnitKerja::find($id);

        if (!$riwayat) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat tidak ditemukan.'
            ], 404);
        }

        $riwayat->update(['deleted_by' => auth()->id()]);
        $riwayat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat unit kerja berhasil dihapus.'
        ], 200);
    }
}