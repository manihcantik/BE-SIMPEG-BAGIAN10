<?php

namespace App\Http\Controllers\Api\Admin\ManajemenProfilePegawai;

use App\Http\Controllers\Controller;
use App\Models\RiwayatJabatan;
use App\Models\DokumenJabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RiwayatJabatanPegawaiController extends Controller
{
    // =================== CRUD RIWAYAT JABATAN ===================

    /**
     * GET: List riwayat jabatan (dengan filter profile_id via query parameter)
     */
    public function index(Request $request)
    {
        try {
            $query = RiwayatJabatan::with([
                'profile',
                'jabatan',
                'unitKerja',
                'pangkat',
                'dokumenJabatan.tipeDokumen'
            ]);

            // Filter by profile_id (optional query parameter)
            if ($request->has('profile_id')) {
                $query->where('profile_id', $request->profile_id);
            }

            // Filter by jabatan_id (optional)
            if ($request->has('jabatan_id')) {
                $query->where('jabatan_id', $request->jabatan_id);
            }

            // Filter by unit_kerja_id (optional)
            if ($request->has('unit_kerja_id')) {
                $query->where('unit_kerja_id', $request->unit_kerja_id);
            }

            // Filter by is_aktif (optional)
            if ($request->has('is_aktif')) {
                $query->where('is_aktif', $request->is_aktif);
            }

            // Search by keterangan_jabatan (optional)
            if ($request->has('search')) {
                $query->where('keterangan_jabatan', 'like', '%' . $request->search . '%');
            }

            $riwayatJabatan = $query->orderBy('tmt_jabatan', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $riwayatJabatan
            ]);
        } catch (\Throwable $e) {
            \Log::error('Index Riwayat Jabatan Error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * GET: Detail riwayat jabatan by ID
     */
    public function show($id)
    {
        $riwayatJabatan = RiwayatJabatan::with([
            'profile',
            'jabatan',
            'unitKerja',
            'pangkat',
            'dokumenJabatan.tipeDokumen'
        ])->find($id);

        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $riwayatJabatan
        ]);
    }

    /**
     * POST: Tambah riwayat jabatan baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_id' => 'required|exists:profiles,id',
            'jabatan_id' => 'required|exists:jabatan,id',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'pangkat_id' => 'nullable|exists:pangkat,id',
            'bidang_studi' => 'nullable|string|max:255',
            'keterangan_jabatan' => 'nullable|string|max:500',
            'is_diperbantukan' => 'nullable|boolean',
            'keterangan_diperbantukan' => 'nullable|string|max:500',
            'tunjangan_jabatan' => 'nullable|numeric|min:0',
            'no_sk' => 'required|string|max:100',
            'tanggal_sk' => 'required|date',
            'tmt_jabatan' => 'required|date',
            'is_aktif' => 'nullable|boolean',
        ], [
            'profile_id.required' => 'Profile ID wajib diisi.',
            'jabatan_id.required' => 'Jabatan wajib diisi.',
            'unit_kerja_id.required' => 'Unit kerja wajib diisi.',
            'no_sk.required' => 'Nomor SK wajib diisi.',
            'tanggal_sk.required' => 'Tanggal SK wajib diisi.',
            'tmt_jabatan.required' => 'TMT Jabatan wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        // ======== VALIDASI DUPLIKASI DATA ========
        $existing = RiwayatJabatan::where('profile_id', $request->profile_id)
            ->where('jabatan_id', $request->jabatan_id)
            ->where('unit_kerja_id', $request->unit_kerja_id)
            ->where('no_sk', $request->no_sk)
            ->where('tanggal_sk', $request->tanggal_sk)
            ->where('tmt_jabatan', $request->tmt_jabatan)
            ->whereNull('deleted_at') // Abaikan data yang sudah dihapus
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat jabatan dengan kombinasi Jabatan, Unit Kerja, Nomor SK, Tanggal SK, dan TMT Jabatan yang sama sudah pernah disimpan untuk pegawai ini.',
                'duplicate_data' => [
                    'id' => $existing->id,
                    'jabatan' => $existing->jabatan->nama_jabatan ?? '-',
                    'unit_kerja' => $existing->unitKerja->nama_unit ?? '-',
                    'no_sk' => $existing->no_sk,
                    'tanggal_sk' => $existing->tanggal_sk,
                    'tmt_jabatan' => $existing->tmt_jabatan,
                ]
            ], 409); // HTTP 409 Conflict
        }
        // ==========================================

        try {
            $riwayatData = $request->only([
                'profile_id', 'jabatan_id', 'unit_kerja_id', 'pangkat_id',
                'bidang_studi', 'keterangan_jabatan', 'is_diperbantukan',
                'keterangan_diperbantukan', 'tunjangan_jabatan', 'no_sk',
                'tanggal_sk', 'tmt_jabatan', 'is_aktif'
            ]);
            
            $riwayatData['is_diperbantukan'] = $request->boolean('is_diperbantukan', false);
            $riwayatData['is_aktif'] = $request->boolean('is_aktif', true);
            $riwayatData['created_by'] = Auth::id() ?? 1;
            
            $riwayatJabatan = RiwayatJabatan::create($riwayatData);

            return response()->json([
                'success' => true,
                'message' => 'Riwayat jabatan berhasil ditambahkan.',
                'data' => $riwayatJabatan->load([
                    'profile',
                    'jabatan',
                    'unitKerja',
                    'pangkat',
                    'dokumenJabatan.tipeDokumen'
                ])
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Store Riwayat Jabatan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * PUT: Update riwayat jabatan
     */
    public function update(Request $request, $id)
    {
        $riwayatJabatan = RiwayatJabatan::find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'jabatan_id' => 'required|exists:jabatan,id',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'pangkat_id' => 'nullable|exists:pangkat,id',
            'bidang_studi' => 'nullable|string|max:255',
            'keterangan_jabatan' => 'nullable|string|max:500',
            'is_diperbantukan' => 'nullable|boolean',
            'keterangan_diperbantukan' => 'nullable|string|max:500',
            'tunjangan_jabatan' => 'nullable|numeric|min:0',
            'no_sk' => 'required|string|max:100',
            'tanggal_sk' => 'required|date',
            'tmt_jabatan' => 'required|date',
            'is_aktif' => 'nullable|boolean',
        ], [
            'jabatan_id.required' => 'Jabatan wajib diisi.',
            'unit_kerja_id.required' => 'Unit kerja wajib diisi.',
            'no_sk.required' => 'Nomor SK wajib diisi.',
            'tanggal_sk.required' => 'Tanggal SK wajib diisi.',
            'tmt_jabatan.required' => 'TMT Jabatan wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        // ======== VALIDASI DUPLIKASI DATA (UPDATE) ========
        $existing = RiwayatJabatan::where('profile_id', $riwayatJabatan->profile_id)
            ->where('jabatan_id', $request->jabatan_id)
            ->where('unit_kerja_id', $request->unit_kerja_id)
            ->where('no_sk', $request->no_sk)
            ->where('tanggal_sk', $request->tanggal_sk)
            ->where('tmt_jabatan', $request->tmt_jabatan)
            ->where('id', '!=', $id) // Kecualikan data yang sedang diupdate
            ->whereNull('deleted_at')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat jabatan dengan kombinasi yang sama sudah pernah disimpan untuk pegawai ini.',
                'duplicate_data' => [
                    'id' => $existing->id,
                    'jabatan' => $existing->jabatan->nama_jabatan ?? '-',
                    'unit_kerja' => $existing->unitKerja->nama_unit ?? '-',
                    'no_sk' => $existing->no_sk,
                    'tanggal_sk' => $existing->tanggal_sk,
                    'tmt_jabatan' => $existing->tmt_jabatan,
                ]
            ], 409);
        }
        // ==========================================

        try {
            $riwayatData = $request->only([
                'jabatan_id', 'unit_kerja_id', 'pangkat_id',
                'bidang_studi', 'keterangan_jabatan', 'is_diperbantukan',
                'keterangan_diperbantukan', 'tunjangan_jabatan', 'no_sk',
                'tanggal_sk', 'tmt_jabatan', 'is_aktif'
            ]);
            
            $riwayatData['is_diperbantukan'] = $request->boolean('is_diperbantukan', false);
            $riwayatData['is_aktif'] = $request->boolean('is_aktif', $riwayatJabatan->is_aktif);
            $riwayatData['updated_by'] = Auth::id() ?? 1;
            
            $riwayatJabatan->update($riwayatData);

            return response()->json([
                'success' => true,
                'message' => 'Riwayat jabatan berhasil diperbarui.',
                'data' => $riwayatJabatan->load([
                    'profile',
                    'jabatan',
                    'unitKerja',
                    'pangkat',
                    'dokumenJabatan.tipeDokumen'
                ])
            ]);

        } catch (\Exception $e) {
            \Log::error('Update Riwayat Jabatan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * DELETE: Hapus riwayat jabatan (soft delete)
     */
    public function destroy($id)
    {
        $riwayatJabatan = RiwayatJabatan::withTrashed()->find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Hapus dokumen terkait
            $dokumenList = DokumenJabatan::withTrashed()
                ->where('riwayat_jabatan_id', $id)
                ->get();

            foreach ($dokumenList as $dokumen) {
                if (Storage::disk('public')->exists($dokumen->path_file)) {
                    Storage::disk('public')->delete($dokumen->path_file);
                }
                $dokumen->update(['deleted_by' => Auth::id() ?? 1]);
                $dokumen->delete();
            }

            $riwayatJabatan->update(['deleted_by' => Auth::id() ?? 1]);
            $riwayatJabatan->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Riwayat jabatan berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Destroy Riwayat Jabatan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    // =================== DOKUMEN RIWAYAT JABATAN ===================

    /**
     * POST: Upload dokumen 
     */
    public function uploadDokumen(Request $request, $id)
    {
        $riwayatJabatan = RiwayatJabatan::find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'tipe_dokumen_id' => 'required|exists:tipe_dokumen,id',
            'nomor_dokumen' => 'nullable|string|max:100',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'tipe_dokumen_id.required' => 'Tipe dokumen wajib diisi.',
            'file.required' => 'File dokumen wajib diupload.',
            'file.max' => 'Ukuran file maksimal 10MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('dokumen_jabatan/' . $id, $fileName, 'public');

            $dokumen = DokumenJabatan::create([
                'riwayat_jabatan_id' => $id,
                'tipe_dokumen_id' => $request->tipe_dokumen_id,
                'nomor_dokumen' => $request->nomor_dokumen,
                'nama_file' => $fileName,
                'path_file' => $filePath,
                'created_by' => Auth::id() ?? 1,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil diupload.',
                'data' => $dokumen->load('tipeDokumen')
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Upload Dokumen Jabatan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat upload dokumen.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * GET: List semua dokumen untuk riwayat jabatan tertentu
     */
    public function listDokumen($id)
    {
        $riwayatJabatan = RiwayatJabatan::find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        try {
            $dokumenList = DokumenJabatan::with('tipeDokumen')
                ->where('riwayat_jabatan_id', $id)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $dokumenList
            ]);

        } catch (\Exception $e) {
            \Log::error('List Dokumen Jabatan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data dokumen.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * DELETE: Hapus dokumen tertentu
     */
    public function deleteDokumen($id, $dokumenId)
    {
        $dokumen = DokumenJabatan::find($dokumenId);
        
        // Verifikasi dokumen milik riwayat jabatan yang benar
        if (!$dokumen || $dokumen->riwayat_jabatan_id != $id) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan.'
            ], 404);
        }

        try {
            if (Storage::disk('public')->exists($dokumen->path_file)) {
                Storage::disk('public')->delete($dokumen->path_file);
            }

            $dokumen->update(['deleted_by' => Auth::id() ?? 1]);
            $dokumen->delete();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Delete Dokumen Jabatan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus dokumen.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    // =================== AKTIVASI/DEAKTIVASI JABATAN ===================

    /**
     * PUT: Aktifkan riwayat jabatan
     */
    public function activate($id)
    {
        $riwayatJabatan = RiwayatJabatan::find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        try {
            // Nonaktifkan semua jabatan aktif untuk profile yang sama
            RiwayatJabatan::where('profile_id', $riwayatJabatan->profile_id)
                ->where('is_aktif', true)
                ->update([
                    'is_aktif' => false,
                    'updated_by' => Auth::id() ?? 1,
                    'updated_at' => now()
                ]);

            // Aktifkan jabatan yang dipilih
            $riwayatJabatan->update([
                'is_aktif' => true,
                'updated_by' => Auth::id() ?? 1
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil diaktifkan.',
                'data' => $riwayatJabatan->fresh()
            ]);

        } catch (\Exception $e) {
            \Log::error('Activate Riwayat Jabatan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengaktifkan jabatan.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * PUT: Nonaktifkan riwayat jabatan
     */
    public function deactivate($id)
    {
        $riwayatJabatan = RiwayatJabatan::find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        try {
            $riwayatJabatan->update([
                'is_aktif' => false,
                'updated_by' => Auth::id() ?? 1
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil dinonaktifkan.',
                'data' => $riwayatJabatan->fresh()
            ]);

        } catch (\Exception $e) {
            \Log::error('Deactivate Riwayat Jabatan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menonaktifkan jabatan.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}