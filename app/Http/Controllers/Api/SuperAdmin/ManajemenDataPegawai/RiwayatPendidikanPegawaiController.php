<?php

namespace App\Http\Controllers\Api\SuperAdmin\ManajemenDataPegawai;

use App\Http\Controllers\Controller;
use App\Models\RiwayatPendidikan;
use App\Models\DokumenPendidikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RiwayatPendidikanPegawaiController extends Controller
{
    // =================== CRUD RIWAYAT PENDIDIKAN ===================

    /**
     * GET: List riwayat pendidikan 
     */
    public function index(Request $request)
    {
        try {
            $query = RiwayatPendidikan::with([
                'profile',
                'pendidikan',
                'dokumenPendidikan.tipeDokumen'
            ]);

            // Filter by profile_id (optional query parameter)
            if ($request->has('profile_id')) {
                $query->where('profile_id', $request->profile_id);
            }

            // Filter by pendidikan_id (optional)
            if ($request->has('pendidikan_id')) {
                $query->where('pendidikan_id', $request->pendidikan_id);
            }

            // Search by nama_institusi (optional)
            if ($request->has('search')) {
                $query->where('nama_institusi', 'like', '%' . $request->search . '%');
            }

            $riwayatPendidikan = $query->orderBy('tahun_lulus', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $riwayatPendidikan
            ]);
        } catch (\Throwable $e) {
            \Log::error('Index Riwayat Pendidikan Error', [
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
     * GET: Detail riwayat pendidikan by ID
     */
    public function show($id)
    {
        $riwayatPendidikan = RiwayatPendidikan::with([
            'profile',
            'pendidikan',
            'dokumenPendidikan.tipeDokumen'
        ])->find($id);

        if (!$riwayatPendidikan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat pendidikan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $riwayatPendidikan
        ]);
    }

    /**
     * POST: Tambah riwayat pendidikan baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_id' => 'required|exists:profiles,id',
            'pendidikan_id' => 'required|exists:pendidikan,id',
            'nama_institusi' => 'required|string|max:255',
            'tahun_lulus' => 'required|integer|digits:4|max:' . date('Y'),
            'fakultas' => 'nullable|string|max:255',
            'program_studi' => 'nullable|string|max:255',
            'nomor_ijazah' => 'nullable|string|max:100',
            'kota_pendidikan' => 'nullable|string|max:100',
            'penandatangan_ijazah' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'profile_id.required' => 'Profile ID wajib diisi.',
            'pendidikan_id.required' => 'Jenjang pendidikan wajib diisi.',
            'nama_institusi.required' => 'Nama institusi wajib diisi.',
            'tahun_lulus.required' => 'Tahun lulus wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        // ======== VALIDASI DUPLIKASI DATA ========
        $existing = RiwayatPendidikan::where('profile_id', $request->profile_id)
            ->where('pendidikan_id', $request->pendidikan_id)
            ->where('nama_institusi', $request->nama_institusi)
            ->where('tahun_lulus', $request->tahun_lulus)
            ->whereNull('deleted_at') // Abaikan data yang sudah dihapus
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat pendidikan dengan kombinasi Jenjang Pendidikan, Nama Institusi, dan Tahun Lulus yang sama sudah pernah disimpan untuk pegawai ini.',
                'duplicate_data' => [
                    'id' => $existing->id,
                    'pendidikan' => $existing->pendidikan->nama_pendidikan ?? '-',
                    'nama_institusi' => $existing->nama_institusi,
                    'tahun_lulus' => $existing->tahun_lulus,
                    'fakultas' => $existing->fakultas ?? '-',
                    'program_studi' => $existing->program_studi ?? '-',
                ]
            ], 409); // HTTP 409 Conflict
        }
        // ==========================================

        try {
            $riwayatData = $request->only([
                'profile_id', 'pendidikan_id', 'nama_institusi', 'fakultas',
                'program_studi', 'nomor_ijazah', 'tahun_lulus', 'kota_pendidikan',
                'penandatangan_ijazah', 'keterangan'
            ]);
            $riwayatData['created_by'] = Auth::id() ?? 1;
            $riwayatPendidikan = RiwayatPendidikan::create($riwayatData);

            return response()->json([
                'success' => true,
                'message' => 'Riwayat pendidikan berhasil ditambahkan.',
                'data' => $riwayatPendidikan->load([
                    'profile',
                    'pendidikan',
                    'dokumenPendidikan.tipeDokumen'
                ])
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Store Riwayat Pendidikan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * PUT: Update riwayat pendidikan
     */
    public function update(Request $request, $id)
    {
        $riwayatPendidikan = RiwayatPendidikan::find($id);
        if (!$riwayatPendidikan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat pendidikan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'pendidikan_id' => 'required|exists:pendidikan,id',
            'nama_institusi' => 'required|string|max:255',
            'tahun_lulus' => 'required|integer|digits:4|max:' . date('Y'),
            'fakultas' => 'nullable|string|max:255',
            'program_studi' => 'nullable|string|max:255',
            'nomor_ijazah' => 'nullable|string|max:100',
            'kota_pendidikan' => 'nullable|string|max:100',
            'penandatangan_ijazah' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'pendidikan_id.required' => 'Jenjang pendidikan wajib diisi.',
            'nama_institusi.required' => 'Nama institusi wajib diisi.',
            'tahun_lulus.required' => 'Tahun lulus wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        // ======== VALIDASI DUPLIKASI DATA (UPDATE) ========
        $existing = RiwayatPendidikan::where('profile_id', $riwayatPendidikan->profile_id)
            ->where('pendidikan_id', $request->pendidikan_id)
            ->where('nama_institusi', $request->nama_institusi)
            ->where('tahun_lulus', $request->tahun_lulus)
            ->where('id', '!=', $id) // Kecualikan data yang sedang diupdate
            ->whereNull('deleted_at')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Data riwayat pendidikan dengan kombinasi yang sama sudah pernah disimpan untuk pegawai ini.',
                'duplicate_data' => [
                    'id' => $existing->id,
                    'pendidikan' => $existing->pendidikan->nama_pendidikan ?? '-',
                    'nama_institusi' => $existing->nama_institusi,
                    'tahun_lulus' => $existing->tahun_lulus,
                    'fakultas' => $existing->fakultas ?? '-',
                    'program_studi' => $existing->program_studi ?? '-',
                ]
            ], 409);
        }
        // ==========================================

        try {
            $riwayatData = $request->only([
                'pendidikan_id', 'nama_institusi', 'fakultas',
                'program_studi', 'nomor_ijazah', 'tahun_lulus', 'kota_pendidikan',
                'penandatangan_ijazah', 'keterangan'
            ]);
            $riwayatData['updated_by'] = Auth::id() ?? 1;
            $riwayatPendidikan->update($riwayatData);

            return response()->json([
                'success' => true,
                'message' => 'Riwayat pendidikan berhasil diperbarui.',
                'data' => $riwayatPendidikan->load([
                    'profile',
                    'pendidikan',
                    'dokumenPendidikan.tipeDokumen'
                ])
            ]);

        } catch (\Exception $e) {
            \Log::error('Update Riwayat Pendidikan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * DELETE: Hapus riwayat pendidikan (soft delete)
     */
    public function destroy($id)
    {
        $riwayatPendidikan = RiwayatPendidikan::withTrashed()->find($id);
        if (!$riwayatPendidikan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat pendidikan tidak ditemukan.'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Hapus dokumen terkait
            $dokumenList = DokumenPendidikan::withTrashed()
                ->where('riwayat_pendidikan_id', $id)
                ->get();

            foreach ($dokumenList as $dokumen) {
                if (Storage::disk('public')->exists($dokumen->path_file)) {
                    Storage::disk('public')->delete($dokumen->path_file);
                }
                $dokumen->update(['deleted_by' => Auth::id() ?? 1]);
                $dokumen->delete();
            }

            $riwayatPendidikan->update(['deleted_by' => Auth::id() ?? 1]);
            $riwayatPendidikan->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Riwayat pendidikan berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Destroy Riwayat Pendidikan Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    // =================== DOKUMEN RIWAYAT PENDIDIKAN ===================

    /**
     * POST: Upload dokumen untuk riwayat pendidikan 
     */
    public function uploadDokumen(Request $request, $id)
    {
        $riwayatPendidikan = RiwayatPendidikan::find($id);
        if (!$riwayatPendidikan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat pendidikan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'tipe_dokumen_id' => 'required|exists:tipe_dokumen,id',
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
            $filePath = $file->storeAs('dokumen_pendidikan/' . $id, $fileName, 'public');

            $dokumen = DokumenPendidikan::create([
                'riwayat_pendidikan_id' => $id,
                'tipe_dokumen_id' => $request->tipe_dokumen_id,
                'path_file' => $filePath,
                'nama_file' => $fileName,
                'created_by' => Auth::id() ?? 1,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil diupload.',
                'data' => $dokumen->load('tipeDokumen')
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Upload Dokumen Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat upload dokumen.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * GET: List semua dokumen untuk riwayat pendidikan 
     */
    public function listDokumen($id)
    {
        $riwayatPendidikan = RiwayatPendidikan::find($id);
        if (!$riwayatPendidikan) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat pendidikan tidak ditemukan.'
            ], 404);
        }

        try {
            $dokumenList = DokumenPendidikan::with('tipeDokumen')
                ->where('riwayat_pendidikan_id', $id)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $dokumenList
            ]);

        } catch (\Exception $e) {
            \Log::error('List Dokumen Error: ' . $e->getMessage());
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
        $dokumen = DokumenPendidikan::find($dokumenId);
        if (!$dokumen || $dokumen->riwayat_pendidikan_id != $id) {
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
            \Log::error('Delete Dokumen Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus dokumen.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}