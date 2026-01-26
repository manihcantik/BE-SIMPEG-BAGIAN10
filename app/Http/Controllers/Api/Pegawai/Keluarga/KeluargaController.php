<?php

namespace App\Http\Controllers\Api\Pegawai\Keluarga;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Profile;
use App\Models\DokumenKeluarga;
use App\Models\TipeDokumen;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class KeluargaController extends Controller
{
    private function authorizePegawaiAccess($profileId): Profile
    {
        $user = Auth::user();

        if (! $user) abort(401, 'Tidak terotentikasi.');
        if ((int) $user->role_id !== 4) abort(403, 'Akses ditolak. Hanya pegawai.');
        if (! $user->profile_id) abort(403, 'Profil pegawai belum tersedia.');

        $profile = Profile::with('user')->find($profileId);

        if (! $profile) abort(404, 'Profil tidak ditemukan.');
        if ((int) $profile->id !== (int) $user->profile_id) abort(403, 'Hanya boleh akses data sendiri.');

        return $profile;
    }

    // --- Metode CRUD Keluarga Asli (tidak diubah) ---
    public function index(Request $request, $profileId): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($profileId);

        $keluargaList = Keluarga::where('profile_id', $profile->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $keluargaList
        ]);
    }

    public function store(Request $request, $profileId): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($profileId);

        $validator = Validator::make($request->all(), [
            'nama'              => 'required|string|max:255',
            'jenis_kelamin'     => 'nullable|in:L,P',
            'tempat_lahir'      => 'nullable|string|max:255',
            'tanggal_lahir'     => 'nullable|date',
            'pekerjaan'         => 'nullable|string|max:255',
            'hubungan'          => 'required|in:suami,istri,anak,ayah,ibu,ayah_mertua,ibu_mertua',
            'status_kawin'      => 'nullable|in:0,1',
            'status_anak'       => 'nullable|in:kandung,angkat,tiri',
            'tertanggung'       => 'required|boolean',
            'keterangan_anak'   => 'nullable|string|max:255',
            'keterangan'        => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $keluarga = Keluarga::create([
            'profile_id'        => $profile->id,
            'nama'              => $request->nama,
            'jenis_kelamin'     => $request->jenis_kelamin,
            'tempat_lahir'      => $request->tempat_lahir,
            'tanggal_lahir'     => $request->tanggal_lahir,
            'pekerjaan'         => $request->pekerjaan,
            'hubungan'          => $request->hubungan,
            'status_kawin'      => $request->status_kawin,
            'status_anak'       => $request->status_anak,
            'tertanggung'       => $request->tertanggung,
            'keterangan_anak'   => $request->keterangan_anak,
            'keterangan'        => $request->keterangan,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data keluarga berhasil ditambahkan.',
            'data' => $keluarga
        ], 201);
    }

    public function show($profileId, $id): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($profileId);

        $keluarga = Keluarga::where('profile_id', $profile->id)->find($id);

        if (! $keluarga) abort(404, 'Data keluarga tidak ditemukan.');

        return response()->json([
            'success' => true,
            'data' => $keluarga
        ]);
    }

    public function update(Request $request, $profileId, $id): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($profileId);

        $keluarga = Keluarga::where('profile_id', $profile->id)->find($id);

        if (! $keluarga) abort(404, 'Data keluarga tidak ditemukan.');

        $validator = Validator::make($request->all(), [
            'nama'              => 'required|string|max:255',
            'jenis_kelamin'     => 'nullable|in:L,P',
            'tempat_lahir'      => 'nullable|string|max:255',
            'tanggal_lahir'     => 'nullable|date',
            'pekerjaan'         => 'nullable|string|max:255',
            'hubungan'          => 'required|in:suami,istri,anak,ayah,ibu,ayah_mertua,ibu_mertua,saudara,kakek,nenek',
            'status_kawin'      => 'nullable|in:0,1',
            'status_anak'       => 'nullable|in:kandung,angkat,tiri',
            'tertanggung'       => 'required|boolean',
            'keterangan_anak'   => 'nullable|string|max:255',
            'keterangan'        => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $keluarga->update($request->only([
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
            'keterangan'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Data keluarga berhasil diperbarui.',
            'data' => $keluarga
        ]);
    }

    public function destroy($profileId, $id): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($profileId);

        $keluarga = Keluarga::where('profile_id', $profile->id)->find($id);

        if (! $keluarga) abort(404, 'Data keluarga tidak ditemukan.');

        $keluarga->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data keluarga berhasil dihapus.'
        ]);
    }

    // --- ✨ FITUR BARU: UPLOAD DOKUMEN KELUARGA ---
    public function uploadDokumen(Request $request, $profileId, $keluargaId): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($profileId);

        $keluarga = Keluarga::where('profile_id', $profile->id)->find($keluargaId);
        if (! $keluarga) {
            return response()->json(['success' => false, 'message' => 'Data keluarga tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'tipe_dokumen_id' => 'required|exists:tipe_dokumen,id',
            'nomor_dokumen'   => 'nullable|string|max:100',
            'file'            => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'file.required' => 'File dokumen wajib diunggah.',
            'file.mimes'    => 'Format file harus PDF, JPG, JPEG, atau PNG.',
            'file.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        // Simpan file
        $file = $request->file('file');
        $fileName = 'dok_keluarga_' . time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('dokumen_keluarga', $fileName, 'public');

        // Simpan ke database
        $dokumen = DokumenKeluarga::create([
            'profile_id'       => $profile->id,
            'keluarga_id'      => $keluarga->id,
            'tipe_dokumen_id'  => $request->tipe_dokumen_id,
            'nomor_dokumen'    => $request->nomor_dokumen,
            'nama_file'        => $file->getClientOriginalName(),
            'path_file'        => $path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen keluarga berhasil diunggah.',
            'data'    => $dokumen
        ], 201);
    }

    // --- OPSIONAL: LIHAT DOKUMEN PER ANGGOTA KELUARGA ---
    public function listDokumen($profileId, $keluargaId): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($profileId);
        $keluarga = Keluarga::where('profile_id', $profile->id)->find($keluargaId);
        if (! $keluarga) {
            return response()->json(['success' => false, 'message' => 'Data keluarga tidak ditemukan.'], 404);
        }

        $dokumen = DokumenKeluarga::with('tipeDokumen')
            ->where('keluarga_id', $keluarga->id)
            ->get();

        return response()->json(['success' => true, 'data' => $dokumen]);
    }

    // --- OPSIONAL: HAPUS DOKUMEN ---
    public function deleteDokumen($profileId, $keluargaId, $dokumenId): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($profileId);
        $dokumen = DokumenKeluarga::whereHas('keluarga', function ($query) use ($profile) {
            $query->where('profile_id', $profile->id);
        })->find($dokumenId);

        if (! $dokumen) {
            return response()->json(['success' => false, 'message' => 'Dokumen tidak ditemukan.'], 404);
        }

        // Hapus file fisik
        if (Storage::disk('public')->exists($dokumen->path_file)) {
            Storage::disk('public')->delete($dokumen->path_file);
        }

        $dokumen->delete();

        return response()->json(['success' => true, 'message' => 'Dokumen berhasil dihapus.']);
    }
}