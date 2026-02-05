<?php

namespace App\Http\Controllers\Api\SuperAdmin\ManajemenDataPegawai;

use App\Http\Controllers\Controller;
use App\Models\RiwayatJabatan;
use App\Models\DokumenJabatan;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class RiwayatJabatanPegawaiController extends Controller
{
    /**
     * Middleware untuk authorization
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // =================== HELPER METHODS ===================

    /**
     * Validasi overlap periode jabatan untuk profile yang sama
     * @return \App\Models\RiwayatJabatan|null
     */
    private function checkOverlapPeriod($profileId, $tmtJabatan, $tmtSelesai = null, $excludeId = null)
    {
        $query = RiwayatJabatan::where('profile_id', $profileId)
            ->whereNull('deleted_at');

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        // Cek overlap periode
        $overlap = $query->where(function($q) use ($tmtJabatan, $tmtSelesai) {
            // Kasus 1: TMT baru di antara periode existing (belum ada tmt_selesai atau tmt_selesai >= tmt_jabatan baru)
            $q->where(function($q2) use ($tmtJabatan) {
                $q2->where('tmt_jabatan', '<=', $tmtJabatan)
                   ->where(function($q3) use ($tmtJabatan) {
                       $q3->whereNull('tmt_selesai')
                          ->orWhere('tmt_selesai', '>=', $tmtJabatan);
                   });
            })
            // Kasus 2: TMT selesai baru di antara periode existing
            ->orWhere(function($q2) use ($tmtJabatan, $tmtSelesai) {
                if ($tmtSelesai) {
                    $q2->where('tmt_jabatan', '<=', $tmtSelesai)
                       ->where(function($q3) use ($tmtSelesai) {
                           $q3->whereNull('tmt_selesai')
                              ->orWhere('tmt_selesai', '>=', $tmtSelesai);
                       });
                }
            })
            // Kasus 3: Periode existing berada di dalam periode baru
            ->orWhere(function($q2) use ($tmtJabatan, $tmtSelesai) {
                if ($tmtSelesai) {
                    $q2->where('tmt_jabatan', '>=', $tmtJabatan)
                       ->where('tmt_jabatan', '<=', $tmtSelesai);
                }
            });
        })->first();

        return $overlap;
    }

    // =================== CRUD RIWAYAT JABATAN ===================

    /**
     * GET: List riwayat jabatan (dengan filter profile_id via query parameter)
     */
    public function index(Request $request)
    {
        try {
            // Authorization check
            if (!Gate::allows('manage-riwayat-jabatan')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk melihat data ini.'
                ], 403);
            }

            // Default query: hanya yang belum dihapus
            $query = RiwayatJabatan::with([
                'profile',
                'jabatan',
                'unitKerja',
                'pangkat',
                'dokumenJabatan.tipeDokumen',
                'createdBy',
                'updatedBy'
            ])->whereNull('deleted_at');

            // Opsi: tampilkan yang sudah dihapus
            if ($request->has('include_deleted') && $request->boolean('include_deleted')) {
                $query = RiwayatJabatan::with([
                    'profile',
                    'jabatan',
                    'unitKerja',
                    'pangkat',
                    'dokumenJabatan.tipeDokumen',
                    'createdBy',
                    'updatedBy',
                    'deletedBy'
                ])->withTrashed();
            }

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
                $query->where('is_aktif', $request->boolean('is_aktif'));
            }

            // Search by keterangan_jabatan (optional)
            if ($request->has('search')) {
                $query->where('keterangan_jabatan', 'like', '%' . $request->search . '%');
            }

            // Pagination
            $perPage = $request->input('per_page', 15);
            $page = $request->input('page', 1);

            $riwayatJabatan = $query->orderBy('tmt_jabatan', 'desc')
                ->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'data' => $riwayatJabatan->items(),
                'pagination' => [
                    'total' => $riwayatJabatan->total(),
                    'per_page' => $riwayatJabatan->perPage(),
                    'current_page' => $riwayatJabatan->currentPage(),
                    'last_page' => $riwayatJabatan->lastPage(),
                    'from' => $riwayatJabatan->firstItem(),
                    'to' => $riwayatJabatan->lastItem(),
                ]
            ]);
        } catch (\Throwable $e) {
            \Log::error('Index Riwayat Jabatan Error', [
                'message' => $e->getMessage(),
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * GET: Detail riwayat jabatan by ID
     */
    public function show($id)
    {
        try {
            // Authorization check
            if (!Gate::allows('manage-riwayat-jabatan')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk melihat data ini.'
                ], 403);
            }

            $riwayatJabatan = RiwayatJabatan::with([
                'profile',
                'jabatan',
                'unitKerja',
                'pangkat',
                'dokumenJabatan.tipeDokumen',
                'createdBy',
                'updatedBy',
                'deletedBy'
            ])->withTrashed()->find($id);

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
        } catch (\Exception $e) {
            \Log::error('Show Riwayat Jabatan Error: ' . $e->getMessage(), [
                'id' => $id,
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * POST: Tambah riwayat jabatan baru
     */
    public function store(Request $request)
    {
        // Authorization check
        if (!Gate::allows('manage-riwayat-jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menambah data.'
            ], 403);
        }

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
            'tanggal_sk' => 'required|date|before_or_equal:tmt_jabatan',
            'tmt_jabatan' => 'required|date',
            'tmt_selesai' => 'nullable|date|after_or_equal:tmt_jabatan',
            'is_aktif' => 'nullable|boolean',
        ], [
            'profile_id.required' => 'Profile ID wajib diisi.',
            'jabatan_id.required' => 'Jabatan wajib diisi.',
            'unit_kerja_id.required' => 'Unit kerja wajib diisi.',
            'no_sk.required' => 'Nomor SK wajib diisi.',
            'tanggal_sk.required' => 'Tanggal SK wajib diisi.',
            'tanggal_sk.before_or_equal' => 'Tanggal SK harus sebelum atau sama dengan TMT Jabatan.',
            'tmt_jabatan.required' => 'TMT Jabatan wajib diisi.',
            'tmt_selesai.after_or_equal' => 'TMT Selesai harus setelah atau sama dengan TMT Jabatan.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        // ======== VALIDASI OVERLAP PERIODE ========
        $overlap = $this->checkOverlapPeriod(
            $request->profile_id,
            $request->tmt_jabatan,
            $request->tmt_selesai ?? null
        );

        if ($overlap) {
            return response()->json([
                'success' => false,
                'message' => 'Periode jabatan tumpang tindih dengan data yang sudah ada.',
                'overlap_data' => [
                    'id' => $overlap->id,
                    'jabatan' => $overlap->jabatan->nama_jabatan ?? '-',
                    'unit_kerja' => $overlap->unitKerja->nama_unit ?? '-',
                    'tmt_jabatan' => $overlap->tmt_jabatan,
                    'tmt_selesai' => $overlap->tmt_selesai ?? 'Sekarang',
                ]
            ], 409);
        }
        // ==========================================

        // ======== VALIDASI DUPLIKASI DATA (KOMBINASI UNIK) ========
        $existing = RiwayatJabatan::where('profile_id', $request->profile_id)
            ->where('jabatan_id', $request->jabatan_id)
            ->where('unit_kerja_id', $request->unit_kerja_id)
            ->where('no_sk', $request->no_sk)
            ->where('tanggal_sk', $request->tanggal_sk)
            ->where('tmt_jabatan', $request->tmt_jabatan)
            ->whereNull('deleted_at')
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
            ], 409);
        }
        // ==========================================

        try {
            DB::beginTransaction();

            $riwayatData = $request->only([
                'profile_id', 'jabatan_id', 'unit_kerja_id', 'pangkat_id',
                'bidang_studi', 'keterangan_jabatan', 'is_diperbantukan',
                'keterangan_diperbantukan', 'tunjangan_jabatan', 'no_sk',
                'tanggal_sk', 'tmt_jabatan', 'tmt_selesai', 'is_aktif'
            ]);
            
            $riwayatData['is_diperbantukan'] = $request->boolean('is_diperbantukan', false);
            $riwayatData['is_aktif'] = $request->boolean('is_aktif', true);
            $riwayatData['created_by'] = Auth::id() ?? 1;
            
            $riwayatJabatan = RiwayatJabatan::create($riwayatData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Riwayat jabatan berhasil ditambahkan.',
                'data' => $riwayatJabatan->load([
                    'profile',
                    'jabatan',
                    'unitKerja',
                    'pangkat',
                    'dokumenJabatan.tipeDokumen',
                    'createdBy'
                ])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Store Riwayat Jabatan Error: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'user_id' => Auth::id(),
            ]);
            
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
        // Authorization check
        if (!Gate::allows('manage-riwayat-jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah data.'
            ], 403);
        }

        $riwayatJabatan = RiwayatJabatan::find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'profile_id' => 'nullable|exists:profiles,id',
            'jabatan_id' => 'required|exists:jabatan,id',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'pangkat_id' => 'nullable|exists:pangkat,id',
            'bidang_studi' => 'nullable|string|max:255',
            'keterangan_jabatan' => 'nullable|string|max:500',
            'is_diperbantukan' => 'nullable|boolean',
            'keterangan_diperbantukan' => 'nullable|string|max:500',
            'tunjangan_jabatan' => 'nullable|numeric|min:0',
            'no_sk' => 'required|string|max:100',
            'tanggal_sk' => 'required|date|before_or_equal:tmt_jabatan',
            'tmt_jabatan' => 'required|date',
            'tmt_selesai' => 'nullable|date|after_or_equal:tmt_jabatan',
            'is_aktif' => 'nullable|boolean',
        ], [
            'jabatan_id.required' => 'Jabatan wajib diisi.',
            'unit_kerja_id.required' => 'Unit kerja wajib diisi.',
            'no_sk.required' => 'Nomor SK wajib diisi.',
            'tanggal_sk.required' => 'Tanggal SK wajib diisi.',
            'tanggal_sk.before_or_equal' => 'Tanggal SK harus sebelum atau sama dengan TMT Jabatan.',
            'tmt_jabatan.required' => 'TMT Jabatan wajib diisi.',
            'tmt_selesai.after_or_equal' => 'TMT Selesai harus setelah atau sama dengan TMT Jabatan.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Validasi: profile_id tidak boleh diubah
        if ($request->has('profile_id') && $request->profile_id != $riwayatJabatan->profile_id) {
            return response()->json([
                'success' => false,
                'message' => 'Profile ID tidak dapat diubah setelah data disimpan.'
            ], 422);
        }

        // ======== VALIDASI OVERLAP PERIODE (UPDATE) ========
        $overlap = $this->checkOverlapPeriod(
            $riwayatJabatan->profile_id,
            $request->tmt_jabatan,
            $request->tmt_selesai ?? null,
            $id
        );

        if ($overlap) {
            return response()->json([
                'success' => false,
                'message' => 'Periode jabatan tumpang tindih dengan data yang sudah ada.',
                'overlap_data' => [
                    'id' => $overlap->id,
                    'jabatan' => $overlap->jabatan->nama_jabatan ?? '-',
                    'unit_kerja' => $overlap->unitKerja->nama_unit ?? '-',
                    'tmt_jabatan' => $overlap->tmt_jabatan,
                    'tmt_selesai' => $overlap->tmt_selesai ?? 'Sekarang',
                ]
            ], 409);
        }
        // ==========================================

        // ======== VALIDASI DUPLIKASI DATA (UPDATE) ========
        $existing = RiwayatJabatan::where('profile_id', $riwayatJabatan->profile_id)
            ->where('jabatan_id', $request->jabatan_id)
            ->where('unit_kerja_id', $request->unit_kerja_id)
            ->where('no_sk', $request->no_sk)
            ->where('tanggal_sk', $request->tanggal_sk)
            ->where('tmt_jabatan', $request->tmt_jabatan)
            ->where('id', '!=', $id)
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
            DB::beginTransaction();

            $riwayatData = $request->only([
                'jabatan_id', 'unit_kerja_id', 'pangkat_id',
                'bidang_studi', 'keterangan_jabatan', 'is_diperbantukan',
                'keterangan_diperbantukan', 'tunjangan_jabatan', 'no_sk',
                'tanggal_sk', 'tmt_jabatan', 'tmt_selesai', 'is_aktif'
            ]);
            
            $riwayatData['is_diperbantukan'] = $request->boolean('is_diperbantukan', false);
            $riwayatData['is_aktif'] = $request->boolean('is_aktif', $riwayatJabatan->is_aktif);
            $riwayatData['updated_by'] = Auth::id() ?? 1;
            
            $riwayatJabatan->update($riwayatData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Riwayat jabatan berhasil diperbarui.',
                'data' => $riwayatJabatan->load([
                    'profile',
                    'jabatan',
                    'unitKerja',
                    'pangkat',
                    'dokumenJabatan.tipeDokumen',
                    'updatedBy'
                ])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Update Riwayat Jabatan Error: ' . $e->getMessage(), [
                'id' => $id,
                'request_data' => $request->all(),
                'user_id' => Auth::id(),
            ]);
            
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
        // Authorization check
        if (!Gate::allows('manage-riwayat-jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus data.'
            ], 403);
        }

        $riwayatJabatan = RiwayatJabatan::withTrashed()->find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // ======== HAPUS DOKUMEN SECARA BATCH (EFISIEN) ========
            
            // 1. Ambil semua dokumen yang belum dihapus
            $dokumenList = DokumenJabatan::where('riwayat_jabatan_id', $id)
                ->whereNull('deleted_at')
                ->get();
            
            // 2. Hapus SEMUA file dalam 1 operasi
            $filePaths = $dokumenList->pluck('path_file')->filter()->toArray();
            $deletedFilesCount = 0;
            
            if (!empty($filePaths)) {
                $deletedFiles = Storage::disk('public')->delete($filePaths);
                $deletedFilesCount = is_array($deletedFiles) ? count($deletedFiles) : count($filePaths);
            }
            
            // 3. Soft delete SEMUA dokumen dalam 1 query
            DokumenJabatan::where('riwayat_jabatan_id', $id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_by' => Auth::id() ?? 1,
                    'deleted_at' => now()
                ]);
            
            // ======== HAPUS RIWAYAT JABATAN ========
            $riwayatJabatan->update(['deleted_by' => Auth::id() ?? 1]);
            $riwayatJabatan->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Riwayat jabatan berhasil dihapus.',
                'deleted_documents_count' => count($filePaths),
                'deleted_files_count' => $deletedFilesCount
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Destroy Riwayat Jabatan Error: ' . $e->getMessage(), [
                'riwayat_jabatan_id' => $id,
                'user_id' => Auth::id()
            ]);
            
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
        // Authorization check
        if (!Gate::allows('manage-riwayat-jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk upload dokumen.'
            ], 403);
        }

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
            DB::beginTransaction();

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

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil diupload.',
                'data' => $dokumen->load('tipeDokumen')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Upload Dokumen Jabatan Error: ' . $e->getMessage(), [
                'riwayat_jabatan_id' => $id,
                'user_id' => Auth::id()
            ]);
            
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
        // Authorization check
        if (!Gate::allows('manage-riwayat-jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melihat dokumen.'
            ], 403);
        }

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
                ->whereNull('deleted_at')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $dokumenList
            ]);

        } catch (\Exception $e) {
            \Log::error('List Dokumen Jabatan Error: ' . $e->getMessage(), [
                'riwayat_jabatan_id' => $id,
                'user_id' => Auth::id()
            ]);
            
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
        // Authorization check
        if (!Gate::allows('manage-riwayat-jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus dokumen.'
            ], 403);
        }

        $dokumen = DokumenJabatan::find($dokumenId);
        
        // Validasi dokumen ada
        if (!$dokumen) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan.'
            ], 404);
        }

        // Validasi relasi dengan riwayat jabatan
        if ($dokumen->riwayat_jabatan_id != $id) {
            \Log::warning('Attempt to delete dokumen with mismatched riwayat_jabatan_id', [
                'dokumen_id' => $dokumenId,
                'expected_riwayat_id' => $id,
                'actual_riwayat_id' => $dokumen->riwayat_jabatan_id,
                'user_id' => Auth::id(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Dokumen tidak sesuai dengan riwayat jabatan.'
            ], 403);
        }

        // Cek apakah dokumen sudah dihapus sebelumnya
        if ($dokumen->deleted_at !== null) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen sudah dihapus sebelumnya.'
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Hapus file dari storage
            if ($dokumen->path_file && Storage::disk('public')->exists($dokumen->path_file)) {
                Storage::disk('public')->delete($dokumen->path_file);
            }

            // Soft delete dokumen
            $dokumen->update([
                'deleted_by' => Auth::id() ?? 1,
                'deleted_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Delete Dokumen Jabatan Error: ' . $e->getMessage(), [
                'dokumen_id' => $dokumenId,
                'riwayat_jabatan_id' => $id,
                'user_id' => Auth::id()
            ]);
            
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
        // Authorization check
        if (!Gate::allows('manage-riwayat-jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengaktifkan jabatan.'
            ], 403);
        }

        $riwayatJabatan = RiwayatJabatan::find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        // Validasi: TMT Jabatan harus sudah lewat atau hari ini
        if ($riwayatJabatan->tmt_jabatan > now()) {
            return response()->json([
                'success' => false,
                'message' => 'TMT Jabatan belum tiba. Aktivasi tidak dapat dilakukan.'
            ], 422);
        }

        // Validasi: TMT Selesai tidak boleh sudah lewat
        if ($riwayatJabatan->tmt_selesai && $riwayatJabatan->tmt_selesai < now()) {
            return response()->json([
                'success' => false,
                'message' => 'TMT Selesai sudah lewat. Jabatan tidak dapat diaktifkan.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Nonaktifkan semua jabatan aktif untuk profile yang sama
            RiwayatJabatan::where('profile_id', $riwayatJabatan->profile_id)
                ->where('is_aktif', true)
                ->where('id', '!=', $id)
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

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil diaktifkan.',
                'data' => $riwayatJabatan->fresh()
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Activate Riwayat Jabatan Error: ' . $e->getMessage(), [
                'id' => $id,
                'user_id' => Auth::id()
            ]);
            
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
        // Authorization check
        if (!Gate::allows('manage-riwayat-jabatan')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menonaktifkan jabatan.'
            ], 403);
        }

        $riwayatJabatan = RiwayatJabatan::find($id);
        if (!$riwayatJabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat jabatan tidak ditemukan.'
            ], 404);
        }

        try {
            DB::beginTransaction();

            $riwayatJabatan->update([
                'is_aktif' => false,
                'updated_by' => Auth::id() ?? 1
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil dinonaktifkan.',
                'data' => $riwayatJabatan->fresh()
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Deactivate Riwayat Jabatan Error: ' . $e->getMessage(), [
                'id' => $id,
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menonaktifkan jabatan.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}