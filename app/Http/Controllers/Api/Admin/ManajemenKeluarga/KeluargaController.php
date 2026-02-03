<?php

namespace App\Http\Controllers\Api\Admin\ManajemenKeluarga;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Profile;
use App\Models\DokumenKeluarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class KeluargaController extends Controller
{
    /**
     * GET /api/admin/keluarga
     * Menampilkan daftar keluarga (opsional filter profile_id)
     */
    public function index(Request $request)
    {
        $profileId = $request->query('profile_id');

        if ($profileId && !Profile::find($profileId)) {
            return response()->json([
                'success' => false,
                'message' => 'Profile tidak ditemukan.'
            ], 404);
        }

        $query = Keluarga::select(
            'id',
            'profile_id',
            'nama',
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'pekerjaan',
            'hubungan',
            'status_kawin',
            'status_anak',
            'tertanggung',
            'keterangan_anak',
            'keterangan',
            'created_at'
        )->with(['profile:id,nama_lengkap']);

        if ($profileId) {
            $query->where('profile_id', $profileId);
        }

        $perPage = $request->query('per_page', 15);
        $keluarga = $query->orderBy('id', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $keluarga
        ], 200);
    }

    /**
     * GET /api/admin/keluarga/{id}
     */
    public function show($id)
    {
        $keluarga = Keluarga::with(['profile:id,nama_lengkap'])->find($id);

        if (!$keluarga) {
            return response()->json([
                'success' => false,
                'message' => 'Data keluarga tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $keluarga
        ], 200);
    }

    /**
     * POST /api/admin/keluarga
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_id'    => 'required|integer|exists:profiles,id',
            'nama'          => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'pekerjaan'     => 'nullable|string|max:200',
            'hubungan'      => 'required|in:suami,istri,anak',
            'status_kawin'  => 'nullable|in:1,2,3,4',
            'status_anak'   => 'nullable|in:kandung,tiri,angkat',
            'tertanggung'   => 'required|boolean',
            'keterangan_anak' => 'nullable|string|max:500',
            'keterangan'    => 'nullable|string|max:500'
        ], [
            'profile_id.required'    => 'Profile wajib dipilih.',
            'profile_id.exists'      => 'Profile tidak valid.',
            'nama.required'          => 'Nama wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'jenis_kelamin.in'       => 'Jenis kelamin tidak valid.',
            'hubungan.required'      => 'Hubungan wajib diisi.',
            'hubungan.in'            => 'Hubungan tidak valid.',
            'tertanggung.required'   => 'Status tanggungan wajib diisi.',
            'status_kawin.in'        => 'Status kawin tidak valid. Gunakan: 1=Kawin, 2=Belum Kawin, 3=Cerai Hidup, 4=Cerai Mati.',
            'status_anak.in'         => 'Status anak tidak valid. Pilih: kandung, tiri, atau angkat.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors()
            ], 422);
        }

        // ======== VALIDASI DUPLIKASI DATA ========
        $existing = Keluarga::where('profile_id', $request->profile_id)
            ->where('nama', $request->nama)
            ->where('hubungan', $request->hubungan)
            ->whereNull('deleted_at')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Data anggota keluarga dengan nama dan hubungan yang sama sudah pernah disimpan untuk pegawai ini.',
                'duplicate_data' => [
                    'id' => $existing->id,
                    'nama' => $existing->nama,
                    'hubungan' => $existing->hubungan,
                    'jenis_kelamin' => $existing->jenis_kelamin,
                    'tempat_lahir' => $existing->tempat_lahir ?? '-',
                    'tanggal_lahir' => $existing->tanggal_lahir ?? '-',
                    'pekerjaan' => $existing->pekerjaan ?? '-',
                ]
            ], 409); // HTTP 409 Conflict
        }
        // ==========================================

        try {
            $keluarga = Keluarga::create([
                'profile_id'      => $request->profile_id,
                'nama'            => $request->nama,
                'jenis_kelamin'   => $request->jenis_kelamin,
                'tempat_lahir'    => $request->tempat_lahir,
                'tanggal_lahir'   => $request->tanggal_lahir,
                'pekerjaan'       => $request->pekerjaan,
                'hubungan'        => $request->hubungan,
                'status_kawin'    => $request->status_kawin,
                'status_anak'     => $request->status_anak,
                'tertanggung'     => $request->tertanggung,
                'keterangan_anak' => $request->keterangan_anak,
                'keterangan'      => $request->keterangan,
                'created_by'      => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data keluarga berhasil ditambahkan.',
                'data'    => $keluarga
            ], 201);

        } catch (\Exception $e) {
            Log::error('Store Keluarga Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * PUT /api/admin/keluarga/{id}
     */
    public function update(Request $request, $id)
    {
        $keluarga = Keluarga::find($id);
        if (!$keluarga) {
            return response()->json([
                'success' => false,
                'message' => 'Data keluarga tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama'          => 'sometimes|required|string|max:255',
            'jenis_kelamin' => 'sometimes|required|in:L,P',
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'pekerjaan'     => 'nullable|string|max:200',
            'hubungan'      => 'sometimes|required|in:suami,istri,anak',
            'status_kawin'  => 'nullable|in:1,2,3,4',
            'status_anak'   => 'nullable|in:kandung,tiri,angkat',
            'tertanggung'   => 'sometimes|required|boolean',
            'keterangan_anak' => 'nullable|string|max:500',
            'keterangan'    => 'nullable|string|max:500'
        ], [
            'nama.required'          => 'Nama wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'jenis_kelamin.in'       => 'Jenis kelamin tidak valid.',
            'hubungan.required'      => 'Hubungan wajib diisi.',
            'hubungan.in'            => 'Hubungan tidak valid.',
            'tertanggung.required'   => 'Status tanggungan wajib diisi.',
            'status_kawin.in'        => 'Status kawin tidak valid. Gunakan: 1=Kawin, 2=Belum Kawin, 3=Cerai Hidup, 4=Cerai Mati.',
            'status_anak.in'         => 'Status anak tidak valid. Pilih: kandung, tiri, atau angkat.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors()
            ], 422);
        }

        // ======== VALIDASI DUPLIKASI DATA (UPDATE) ========
        $existing = Keluarga::where('profile_id', $keluarga->profile_id)
            ->where('nama', $request->nama ?? $keluarga->nama)
            ->where('hubungan', $request->hubungan ?? $keluarga->hubungan)
            ->where('id', '!=', $id) // Kecualikan data yang sedang diupdate
            ->whereNull('deleted_at')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Data anggota keluarga dengan nama dan hubungan yang sama sudah pernah disimpan untuk pegawai ini.',
                'duplicate_data' => [
                    'id' => $existing->id,
                    'nama' => $existing->nama,
                    'hubungan' => $existing->hubungan,
                    'jenis_kelamin' => $existing->jenis_kelamin,
                    'tempat_lahir' => $existing->tempat_lahir ?? '-',
                    'tanggal_lahir' => $existing->tanggal_lahir ?? '-',
                    'pekerjaan' => $existing->pekerjaan ?? '-',
                ]
            ], 409);
        }
        // ==========================================

        try {
            $keluarga->update([
                'nama'            => $request->nama ?? $keluarga->nama,
                'jenis_kelamin'   => $request->jenis_kelamin ?? $keluarga->jenis_kelamin,
                'tempat_lahir'    => $request->tempat_lahir ?? $keluarga->tempat_lahir,
                'tanggal_lahir'   => $request->tanggal_lahir ?? $keluarga->tanggal_lahir,
                'pekerjaan'       => $request->pekerjaan ?? $keluarga->pekerjaan,
                'hubungan'        => $request->hubungan ?? $keluarga->hubungan,
                'status_kawin'    => $request->status_kawin ?? $keluarga->status_kawin,
                'status_anak'     => $request->status_anak ?? $keluarga->status_anak,
                'tertanggung'     => $request->tertanggung ?? $keluarga->tertanggung,
                'keterangan_anak' => $request->keterangan_anak ?? $keluarga->keterangan_anak,
                'keterangan'      => $request->keterangan ?? $keluarga->keterangan,
                'updated_by'      => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data keluarga berhasil diperbarui.',
                'data'    => $keluarga
            ], 200);

        } catch (\Exception $e) {
            Log::error('Update Keluarga Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * DELETE /api/admin/keluarga/{id}
     */
    public function destroy($id)
    {
        $keluarga = Keluarga::find($id);
        if (!$keluarga) {
            return response()->json([
                'success' => false,
                'message' => 'Data keluarga tidak ditemukan.'
            ], 404);
        }

        try {
            $keluarga->update(['deleted_by' => Auth::id()]);
            $keluarga->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data keluarga berhasil dihapus.'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Destroy Keluarga Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * GET /api/admin/keluarga/profile/{profile_id}
     */
    public function getByProfile($profileId)
    {
        if (!Profile::find($profileId)) {
            return response()->json([
                'success' => false,
                'message' => 'Profile tidak ditemukan.'
            ], 404);
        }

        $keluarga = Keluarga::select(
            'id',
            'profile_id',
            'nama',
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'pekerjaan',
            'hubungan',
            'status_kawin',
            'status_anak',
            'tertanggung',
            'keterangan_anak',
            'keterangan',
            'created_at'
        )
        ->where('profile_id', $profileId)
        ->whereNull('deleted_at')
        ->orderBy('hubungan')
        ->orderBy('tanggal_lahir')
        ->get();

        return response()->json([
            'success' => true,
            'data'    => $keluarga
        ], 200);
    }

    /**
     * GET /api/admin/keluarga/profile/{profile_id}/statistics
     */
    public function getStatistics($profileId)
    {
        if (!Profile::find($profileId)) {
            return response()->json([
                'success' => false,
                'message' => 'Profile tidak ditemukan.'
            ], 404);
        }

        $keluarga = Keluarga::where('profile_id', $profileId)
            ->whereNull('deleted_at')
            ->get();

        $statistics = [
            'total'             => $keluarga->count(),
            'suami'             => $keluarga->where('hubungan', 'suami')->count(),
            'istri'             => $keluarga->where('hubungan', 'istri')->count(),
            'anak'              => $keluarga->where('hubungan', 'anak')->count(),
            'tertanggung'       => $keluarga->where('tertanggung', true)->count(),
            'belum_tertanggung' => $keluarga->where('tertanggung', false)->count(),
            'anak_kandung'      => $keluarga->where('hubungan', 'anak')->where('status_anak', 'kandung')->count(),
            'anak_tiri'         => $keluarga->where('hubungan', 'anak')->where('status_anak', 'tiri')->count(),
            'anak_angkat'       => $keluarga->where('hubungan', 'anak')->where('status_anak', 'angkat')->count()
        ];

        return response()->json([
            'success' => true,
            'data'    => $statistics
        ], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | DOKUMEN KELUARGA
    |--------------------------------------------------------------------------
    */

    /**
     * POST /api/admin/keluarga/{keluargaId}/dokumen
     * Upload dokumen untuk anggota keluarga tertentu
     */
    public function uploadDokumen(Request $request, $keluargaId)
    {
        try {
            $keluarga = Keluarga::find($keluargaId);
            if (!$keluarga) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data keluarga tidak ditemukan.'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'tipe_dokumen_id' => 'required|integer|exists:tipe_dokumen,id',
                'nomor_dokumen'   => 'nullable|string|max:100',
                'file'            => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120'
            ], [
                'tipe_dokumen_id.required' => 'Tipe dokumen wajib dipilih.',
                'tipe_dokumen_id.exists'   => 'Tipe dokumen tidak valid.',
                'file.required'            => 'File dokumen wajib diunggah.',
                'file.mimes'               => 'Format file harus PDF, JPG, JPEG, atau PNG.',
                'file.max'                 => 'Ukuran file maksimal 5 MB.'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $file = $request->file('file');
            $fileName = 'dok_keluarga_' . time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('dokumen/keluarga', $fileName, 'public');

            $dokumen = DokumenKeluarga::create([
                'profile_id'      => $keluarga->profile_id,
                'keluarga_id'     => $keluargaId,
                'tipe_dokumen_id' => $request->tipe_dokumen_id,
                'nomor_dokumen'   => $request->nomor_dokumen,
                'nama_file'       => $file->getClientOriginalName(),
                'path_file'       => $path,
                'created_by'      => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil diunggah.',
                'data'    => $dokumen
            ], 201);

        } catch (\Exception $e) {
            Log::error('Upload Dokumen Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat upload dokumen: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/admin/keluarga/{keluargaId}/dokumen
     * Menampilkan daftar dokumen untuk anggota keluarga tertentu
     */
    public function listDokumen($keluargaId)
    {
        $keluarga = Keluarga::find($keluargaId);
        if (!$keluarga) {
            return response()->json([
                'success' => false,
                'message' => 'Data keluarga tidak ditemukan.'
            ], 404);
        }

        $dokumen = DokumenKeluarga::select(
            'id',
            'profile_id',
            'keluarga_id',
            'tipe_dokumen_id',
            'nomor_dokumen',
            'nama_file',
            'path_file',
            'created_at'
        )
        ->with(['tipeDokumen:id,nama_tipe'])
        ->where('keluarga_id', $keluargaId)
        ->whereNull('deleted_at')
        ->orderBy('created_at', 'desc')
        ->get();

        $dokumen->each(function ($item) {
            $item->url = Storage::url($item->path_file);
        });

        return response()->json([
            'success' => true,
            'data'    => $dokumen
        ], 200);
    }

    /**
     * DELETE /api/admin/keluarga/{keluargaId}/dokumen/{dokumenId}
     * Menghapus dokumen (soft delete)
     */
    public function deleteDokumen($keluargaId, $dokumenId)
    {
        $dokumen = DokumenKeluarga::where('keluarga_id', $keluargaId)
            ->find($dokumenId);

        if (!$dokumen) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan.'
            ], 404);
        }

        try {
            if (Storage::exists($dokumen->path_file)) {
                Storage::delete($dokumen->path_file);
            }

            $dokumen->update(['deleted_by' => Auth::id()]);
            $dokumen->delete();

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil dihapus.'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Delete Dokumen Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus dokumen.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * GET /api/admin/keluarga/dokumen/{dokumenId}/download
     * Mengunduh file dokumen keluarga
     */
    public function downloadDokumen($dokumenId)
    {
        $dokumen = DokumenKeluarga::withTrashed()
            ->where('id', $dokumenId)
            ->first();

        if (!$dokumen || !Storage::disk('public')->exists($dokumen->path_file)) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan.'
            ], 404);
        }

        return redirect()->away(Storage::url($dokumen->path_file));
    }
}