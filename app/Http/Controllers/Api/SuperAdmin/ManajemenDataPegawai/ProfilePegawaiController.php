<?php

namespace App\Http\Controllers\Api\SuperAdmin\ManajemenDataPegawai;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;


class ProfilePegawaiController extends Controller
{
   public function index()
{
    try {
        $profiles = Profile::with([
            'agama', 'pendidikan', 'statusKawin',
            'alamat1', 'alamat2', 'bank', 'golonganDarah',
            'pegawai', // ⬅️ LOAD pegawai dulu
            'pegawai.jenisPegawai',
            'pegawai.statusKepegawaian',
            'pegawai.golongan',
            'pegawai.pangkat',
            'pegawai.jabatan',
            'pegawai.unitKerja'
        ])->orderBy('nama_lengkap')->get();

        return response()->json([
            'success' => true,
            'data' => $profiles
        ]);
    } catch (\Throwable $e) {
        \Log::error('Index Profile Error', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat mengambil data',
            'debug' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // WAJIB (sesuai DB: Null = No)
            'nip' => [
                'required',
                'string',
                'max:255',
                Rule::unique('profiles', 'nip')->whereNull('deleted_at')
            ],


            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',

            // OPSIONAL (sesuai DB: Null = Yes)
            'gelar_depan_1' => 'nullable|string|max:50',
            'gelar_depan_2' => 'nullable|string|max:50',
            'gelar_belakang' => 'nullable|string|max:100',
            'agama_id' => 'nullable|exists:agama,id',
            'pendidikan_id' => 'nullable|exists:pendidikan,id',
            'status_kawin_id' => 'nullable|exists:status_kawin,id',
            'alamat_1_id' => 'nullable|exists:alamat_1,id',
            'alamat_2_id' => 'nullable|exists:alamat_2,id',
            'kode_pos' => 'nullable|string|max:10',
            'telepon' => 'nullable|string|max:20',
            'tmt_cpns' => 'nullable|date',
            'tmt_pns' => 'nullable|date',
            'bank_id' => 'nullable|exists:bank,id',
            'golongan_darah_id' => 'nullable|exists:golongan_darah,id',

            // DATA KEPEGAWAIAN (semua nullable sesuai DB)
            'jenis_pegawai_id' => 'nullable|exists:jenis_pegawai,id',
            'status_kepegawaian_id' => 'nullable|exists:status_kepegawaian,id',
            'golongan_id' => 'nullable|exists:golongan,id',
            'pangkat_id' => 'nullable|exists:pangkat,id',
            'jabatan_id' => 'nullable|exists:jabatan,id',
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Simpan Profil
            $profileData = $request->only([
                'nip', 'gelar_depan_1', 'gelar_depan_2', 'nama_lengkap', 'gelar_belakang',
                'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama_id', 'pendidikan_id',
                'status_kawin_id', 'alamat_1_id', 'alamat_2_id', 'kode_pos', 'telepon',
                'tmt_cpns', 'tmt_pns', 'bank_id', 'golongan_darah_id'
            ]);
            $profileData['created_by'] = Auth::id() ?? 1; // fallback ke ID 1 jika auth gagal
            $profile = Profile::create($profileData);

            // Simpan Pegawai
            // Jika user_id boleh NULL → gunakan null
            // Jika tidak boleh NULL → pastikan ada nilai (di sini kita asumsikan BOLEH NULL sesuai permintaan Anda)
            $pegawaiData = [
                'user_id' => null, // SESUAI PERMINTAAN ANDA: user_id = null
                'profile_id' => $profile->id,
                'jenis_pegawai_id' => $request->jenis_pegawai_id,
                'status_kepegawaian_id' => $request->status_kepegawaian_id,
                'golongan_id' => $request->golongan_id,
                'pangkat_id' => $request->pangkat_id,
                'jabatan_id' => $request->jabatan_id,
                'unit_kerja_id' => $request->unit_kerja_id,
                'created_by' => Auth::id() ?? 1,
            ];

            Pegawai::create($pegawaiData);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profil dan data kepegawaian berhasil ditambahkan.',
                'data' => ['profile_id' => $profile->id]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Store Profile Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data. Pastikan semua ID master valid.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function show($id)
    {
        $profile = Profile::with([
            'agama', 'pendidikan', 'statusKawin',
            'alamat1', 'alamat2', 'bank', 'golonganDarah',
            'pegawai.jenisPegawai', 'pegawai.statusKepegawaian',
            'pegawai.golongan', 'pegawai.pangkat', 'pegawai.jabatan', 'pegawai.unitKerja'
        ])->find($id);

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail profil berhasil diambil.',
            'data' => $profile
        ]);
    }

    public function update(Request $request, $id)
    {
        $profile = Profile::find($id);
        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            // WAJIB
            'nip' => 'required|string|max:255|unique:profiles,nip,' . $id,
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',

            // OPSIONAL
            'gelar_depan_1' => 'nullable|string|max:50',
            'gelar_depan_2' => 'nullable|string|max:50',
            'gelar_belakang' => 'nullable|string|max:100',
            'agama_id' => 'nullable|exists:agama,id',
            'pendidikan_id' => 'nullable|exists:pendidikan,id',
            'status_kawin_id' => 'nullable|exists:status_kawin,id',
            'alamat_1_id' => 'nullable|exists:alamat,id',
            'alamat_2_id' => 'nullable|exists:alamat,id',
            'kode_pos' => 'nullable|string|max:10',
            'telepon' => 'nullable|string|max:20',
            'tmt_cpns' => 'nullable|date',
            'tmt_pns' => 'nullable|date',
            'bank_id' => 'nullable|exists:bank,id',
            'golongan_darah_id' => 'nullable|exists:golongan_darah,id',

            // KEPEGAWAIAN
            'jenis_pegawai_id' => 'nullable|exists:jenis_pegawai,id',
            'status_kepegawaian_id' => 'nullable|exists:status_kepegawaian,id',
            'golongan_id' => 'nullable|exists:golongan,id',
            'pangkat_id' => 'nullable|exists:pangkat,id',
            'jabatan_id' => 'nullable|exists:jabatan,id',
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Update Profil
        $profileData = $request->only([
            'nip', 'gelar_depan_1', 'gelar_depan_2', 'nama_lengkap', 'gelar_belakang',
            'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama_id', 'pendidikan_id',
            'status_kawin_id', 'alamat_1_id', 'alamat_2_id', 'kode_pos', 'telepon',
            'tmt_cpns', 'tmt_pns', 'bank_id', 'golongan_darah_id'
        ]);
        $profileData['updated_by'] = Auth::id() ?? 1;
        $profile->update($profileData);

        // Update Pegawai jika ada data
        $pegawaiUpdateData = $request->only([
            'jenis_pegawai_id', 'status_kepegawaian_id', 'golongan_id',
            'pangkat_id', 'jabatan_id', 'unit_kerja_id'
        ]);

        if (!empty(array_filter($pegawaiUpdateData))) {
            $pegawai = $profile->pegawai;
            if ($pegawai) {
                $pegawaiUpdateData['updated_by'] = Auth::id() ?? 1;
                $pegawai->update($pegawaiUpdateData);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data' => $profile->load('pegawai')
        ]);
    }

    public function destroy($id)
    {
        $profile = Profile::withTrashed()->find($id);
        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil tidak ditemukan.'
            ], 404);
        }

        $pegawai = Pegawai::withTrashed()->where('profile_id', $id)->first();
        if ($pegawai) {
            $pegawai->update(['deleted_by' => Auth::id() ?? 1]);
            $pegawai->delete();
        }

        $profile->update(['deleted_by' => Auth::id() ?? 1]);
        $profile->delete();

        return response()->json([
            'success' => true,
            'message' => 'Profil dan data kepegawaian berhasil dihapus.'
        ]);
    }
}