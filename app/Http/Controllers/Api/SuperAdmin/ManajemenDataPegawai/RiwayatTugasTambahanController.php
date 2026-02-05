<?php

namespace App\Http\Controllers\Api\SuperAdmin\ManajemenDataPegawai;

use App\Http\Controllers\Controller;
use App\Models\RiwayatTugasTambahan;
use App\Models\RiwayatJabatan;
use App\Models\TugasTambahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RiwayatTugasTambahanController extends Controller
{
    /**
     * Tampilkan semua data riwayat tugas tambahan (dengan relasi).
     */
    public function index()
    {
        $riwayat = RiwayatTugasTambahan::with(['riwayatJabatan.profile', 'tugasTambahan.unitKerja'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'id'                    => $r->id,
                    'riwayat_jabatan_id'    => $r->riwayat_jabatan_id,
                    'pegawai_nama'          => optional($r->riwayatJabatan->profile)->nama_lengkap ?? optional($r->riwayatJabatan->profile)->nama ?? null,
                    'pegawai_nip'           => optional($r->riwayatJabatan->profile)->nip ?? null,
                    'jabatan_nama'          => optional($r->riwayatJabatan->jabatan)->nama_jabatan ?? null,
                    'tugas_tambahan_id'     => $r->tugas_tambahan_id,
                    'nama_tugas'            => optional($r->tugasTambahan)->nama_tugas,
                    'nama_unit'             => optional($r->tugasTambahan->unitKerja)->nama_unit ?? null,
                    'tmt_mulai'             => $r->tmt_mulai ? \Carbon\Carbon::parse($r->tmt_mulai)->format('Y-m-d') : null,
                    'tmt_selesai'           => $r->tmt_selesai ? \Carbon\Carbon::parse($r->tmt_selesai)->format('Y-m-d') : null,
                    'keterangan'            => $r->keterangan,
                    'created_at'            => optional($r->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'            => optional($r->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data riwayat tugas tambahan berhasil ditampilkan.',
            'data'    => $riwayat
        ], 200);
    }

    /**
     * Tambah data riwayat tugas tambahan baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'riwayat_jabatan_id' => 'required|exists:riwayat_jabatan,id',
            'tugas_tambahan_id'  => 'required|exists:tugas_tambahan,id',
            'tmt_mulai'          => 'required|date|before_or_equal:tmt_selesai',
            'tmt_selesai'        => 'nullable|date|after_or_equal:tmt_mulai',
            'keterangan'         => 'nullable|string',
        ], [
            'riwayat_jabatan_id.required' => 'Riwayat jabatan wajib dipilih.',
            'riwayat_jabatan_id.exists'   => 'Riwayat jabatan tidak valid.',
            'tugas_tambahan_id.required'  => 'Tugas tambahan wajib dipilih.',
            'tugas_tambahan_id.exists'    => 'Tugas tambahan tidak valid.',
            'tmt_mulai.required'          => 'TMT mulai wajib diisi.',
            'tmt_mulai.date'              => 'Format TMT mulai tidak valid.',
            'tmt_mulai.before_or_equal'   => 'TMT mulai harus sebelum atau sama dengan TMT selesai.',
            'tmt_selesai.date'            => 'Format TMT selesai tidak valid.',
            'tmt_selesai.after_or_equal'  => 'TMT selesai harus setelah atau sama dengan TMT mulai.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data riwayat tugas tambahan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Cek apakah sudah ada tugas tambahan aktif untuk riwayat_jabatan_id yang sama
        $existing = RiwayatTugasTambahan::where('riwayat_jabatan_id', $request->riwayat_jabatan_id)
            ->whereNull('deleted_at')
            ->where(function ($q) use ($request) {
                $q->whereNull('tmt_selesai')
                  ->orWhere('tmt_selesai', '>=', $request->tmt_mulai);
            })
            ->exists();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai sudah memiliki tugas tambahan yang aktif pada periode ini.',
                'errors'  => ['riwayat_jabatan_id' => ['Tugas tambahan tumpang tindih dengan data yang sudah ada.']]
            ], 422);
        }

        $riwayat = RiwayatTugasTambahan::create([
            'riwayat_jabatan_id' => $request->riwayat_jabatan_id,
            'tugas_tambahan_id'  => $request->tugas_tambahan_id,
            'tmt_mulai'          => $request->tmt_mulai,
            'tmt_selesai'        => $request->tmt_selesai,
            'keterangan'         => $request->keterangan,
            'created_by'         => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data riwayat tugas tambahan berhasil ditambahkan.',
            'data'    => [
                'id'                    => $riwayat->id,
                'riwayat_jabatan_id'    => $riwayat->riwayat_jabatan_id,
                'tugas_tambahan_id'     => $riwayat->tugas_tambahan_id,
                'tmt_mulai'             => $riwayat->tmt_mulai ? \Carbon\Carbon::parse($riwayat->tmt_mulai)->format('Y-m-d') : null,
                'tmt_selesai'           => $riwayat->tmt_selesai ? \Carbon\Carbon::parse($riwayat->tmt_selesai)->format('Y-m-d') : null,
                'keterangan'            => $riwayat->keterangan,
                'created_at'            => optional($riwayat->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Detail riwayat tugas tambahan berdasarkan ID.
     */
    public function show($id)
    {
        $riwayat = RiwayatTugasTambahan::with(['riwayatJabatan.profile', 'tugasTambahan.unitKerja'])->find($id);

        if (!$riwayat) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat tugas tambahan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail riwayat tugas tambahan berhasil ditampilkan.',
            'data'    => [
                'id'                    => $riwayat->id,
                'riwayat_jabatan_id'    => $riwayat->riwayat_jabatan_id,
                'pegawai_nama'          => optional($riwayat->riwayatJabatan->profile)->nama_lengkap ?? optional($riwayat->riwayatJabatan->profile)->nama ?? null,
                'pegawai_nip'           => optional($riwayat->riwayatJabatan->profile)->nip ?? null,
                'jabatan_nama'          => optional($riwayat->riwayatJabatan->jabatan)->nama_jabatan ?? null,
                'tugas_tambahan_id'     => $riwayat->tugas_tambahan_id,
                'nama_tugas'            => optional($riwayat->tugasTambahan)->nama_tugas,
                'nama_unit'             => optional($riwayat->tugasTambahan->unitKerja)->nama_unit ?? null,
                'tmt_mulai'             => $riwayat->tmt_mulai ? \Carbon\Carbon::parse($riwayat->tmt_mulai)->format('Y-m-d') : null,
                'tmt_selesai'           => $riwayat->tmt_selesai ? \Carbon\Carbon::parse($riwayat->tmt_selesai)->format('Y-m-d') : null,
                'keterangan'            => $riwayat->keterangan,
                'created_at'            => optional($riwayat->created_at)->format('Y-m-d H:i:s'),
                'updated_at'            => optional($riwayat->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data riwayat tugas tambahan.
     */
    public function update(Request $request, $id)
    {
        $riwayat = RiwayatTugasTambahan::find($id);

        if (!$riwayat) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat tugas tambahan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'riwayat_jabatan_id' => 'required|exists:riwayat_jabatan,id',
            'tugas_tambahan_id'  => 'required|exists:tugas_tambahan,id',
            'tmt_mulai'          => 'required|date|before_or_equal:tmt_selesai',
            'tmt_selesai'        => 'nullable|date|after_or_equal:tmt_mulai',
            'keterangan'         => 'nullable|string',
        ], [
            'riwayat_jabatan_id.required' => 'Riwayat jabatan wajib dipilih.',
            'riwayat_jabatan_id.exists'   => 'Riwayat jabatan tidak valid.',
            'tugas_tambahan_id.required'  => 'Tugas tambahan wajib dipilih.',
            'tugas_tambahan_id.exists'    => 'Tugas tambahan tidak valid.',
            'tmt_mulai.required'          => 'TMT mulai wajib diisi.',
            'tmt_mulai.date'              => 'Format TMT mulai tidak valid.',
            'tmt_mulai.before_or_equal'   => 'TMT mulai harus sebelum atau sama dengan TMT selesai.',
            'tmt_selesai.date'            => 'Format TMT selesai tidak valid.',
            'tmt_selesai.after_or_equal'  => 'TMT selesai harus setelah atau sama dengan TMT mulai.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data riwayat tugas tambahan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Cek tumpang tindih (kecuali untuk record yang sedang diupdate)
        $existing = RiwayatTugasTambahan::where('riwayat_jabatan_id', $request->riwayat_jabatan_id)
            ->where('id', '!=', $id)
            ->whereNull('deleted_at')
            ->where(function ($q) use ($request) {
                $q->whereNull('tmt_selesai')
                  ->orWhere('tmt_selesai', '>=', $request->tmt_mulai);
            })
            ->exists();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai sudah memiliki tugas tambahan yang aktif pada periode ini.',
                'errors'  => ['riwayat_jabatan_id' => ['Tugas tambahan tumpang tindih dengan data yang sudah ada.']]
            ], 422);
        }

        $riwayat->update([
            'riwayat_jabatan_id' => $request->riwayat_jabatan_id,
            'tugas_tambahan_id'  => $request->tugas_tambahan_id,
            'tmt_mulai'          => $request->tmt_mulai,
            'tmt_selesai'        => $request->tmt_selesai,
            'keterangan'         => $request->keterangan,
            'updated_by'         => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data riwayat tugas tambahan berhasil diperbarui.',
            'data'    => [
                'id'                    => $riwayat->id,
                'riwayat_jabatan_id'    => $riwayat->riwayat_jabatan_id,
                'tugas_tambahan_id'     => $riwayat->tugas_tambahan_id,
                'tmt_mulai'             => $riwayat->tmt_mulai ? \Carbon\Carbon::parse($riwayat->tmt_mulai)->format('Y-m-d') : null,
                'tmt_selesai'           => $riwayat->tmt_selesai ? \Carbon\Carbon::parse($riwayat->tmt_selesai)->format('Y-m-d') : null,
                'keterangan'            => $riwayat->keterangan,
                'updated_at'            => optional($riwayat->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus riwayat tugas tambahan (soft delete) dengan penanganan status yang jelas.
     */
    public function destroy($id)
    {
        $riwayat = RiwayatTugasTambahan::withTrashed()->find($id);

        if (!$riwayat) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat tugas tambahan tidak ditemukan di database.'
            ], 404);
        }

        // Cegah penghapusan ulang jika sudah di-soft delete
        if ($riwayat->trashed()) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat tugas tambahan sudah dalam status terhapus. Tidak dapat dihapus ulang.'
            ], 400);
        }

        try {
            $riwayat->update(['deleted_by' => auth()->id()]);
            $riwayat->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data riwayat tugas tambahan berhasil dihapus.'
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Gagal menghapus riwayat tugas tambahan ID ' . $id . ': ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menghapus data. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Filter riwayat tugas tambahan berdasarkan riwayat_jabatan_id.
     */
    public function byRiwayatJabatan($riwayatJabatanId)
    {
        $riwayat = RiwayatTugasTambahan::with(['tugasTambahan.unitKerja'])
            ->where('riwayat_jabatan_id', $riwayatJabatanId)
            ->whereNull('deleted_at')
            ->orderBy('tmt_mulai', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'id'                    => $r->id,
                    'riwayat_jabatan_id'    => $r->riwayat_jabatan_id,
                    'tugas_tambahan_id'     => $r->tugas_tambahan_id,
                    'nama_tugas'            => optional($r->tugasTambahan)->nama_tugas,
                    'nama_unit'             => optional($r->tugasTambahan->unitKerja)->nama_unit ?? null,
                    'tmt_mulai'             => $r->tmt_mulai ? \Carbon\Carbon::parse($r->tmt_mulai)->format('Y-m-d') : null,
                    'tmt_selesai'           => $r->tmt_selesai ? \Carbon\Carbon::parse($r->tmt_selesai)->format('Y-m-d') : null,
                    'keterangan'            => $r->keterangan,
                    'created_at'            => optional($r->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'            => optional($r->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data riwayat tugas tambahan berhasil ditampilkan.',
            'data'    => $riwayat
        ], 200);
    }

    /**
     * Filter riwayat tugas tambahan berdasarkan tugas_tambahan_id.
     */
    public function byTugasTambahan($tugasTambahanId)
    {
        $riwayat = RiwayatTugasTambahan::with(['riwayatJabatan.profile'])
            ->where('tugas_tambahan_id', $tugasTambahanId)
            ->whereNull('deleted_at')
            ->orderBy('tmt_mulai', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'id'                    => $r->id,
                    'riwayat_jabatan_id'    => $r->riwayat_jabatan_id,
                    'pegawai_nama'          => optional($r->riwayatJabatan->profile)->nama_lengkap ?? optional($r->riwayatJabatan->profile)->nama ?? null,
                    'pegawai_nip'           => optional($r->riwayatJabatan->profile)->nip ?? null,
                    'jabatan_nama'          => optional($r->riwayatJabatan->jabatan)->nama_jabatan ?? null,
                    'tugas_tambahan_id'     => $r->tugas_tambahan_id,
                    'tmt_mulai'             => $r->tmt_mulai ? \Carbon\Carbon::parse($r->tmt_mulai)->format('Y-m-d') : null,
                    'tmt_selesai'           => $r->tmt_selesai ? \Carbon\Carbon::parse($r->tmt_selesai)->format('Y-m-d') : null,
                    'keterangan'            => $r->keterangan,
                    'created_at'            => optional($r->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'            => optional($r->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data riwayat tugas tambahan berhasil ditampilkan.',
            'data'    => $riwayat
        ], 200);
    }
}