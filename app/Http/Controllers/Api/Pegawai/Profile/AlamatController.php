<?php

namespace App\Http\Controllers\Api\Pegawai\Profile;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AlamatController extends Controller
{
    private function authorizePegawaiAccess($profileId): Profile
    {
        $user = Auth::user();

        if (! $user) abort(401, 'Tidak terotentikasi.');
        if ((int) $user->role_id !== 4) abort(403, 'Akses ditolak. Hanya pegawai.');
        if (! $user->profile_id) abort(403, 'Profil pegawai belum tersedia.');

        $profile = Profile::with([
            'user',
            'alamat1.kecamatan.kabupatenKota.provinsi',
            'alamat2.kecamatan.kabupatenKota.provinsi'
        ])->find($profileId);

        if (! $profile) abort(404, 'Profil tidak ditemukan.');
        if ((int) $profile->id !== (int) $user->profile_id) abort(403, 'Hanya boleh akses data sendiri.');
        if (! $profile->user) abort(403, 'Profil tidak memiliki user terkait.');

        return $profile;
    }

    private function formatAlamatLengkap($desa)
    {
        if (! $desa) return null;

        $kec = $desa->kecamatan;
        $kab = $kec?->kabupatenKota;
        $prov = $kab?->provinsi;

        return [
            'desa_kelurahan_id' => $desa->id,
            'desa_kelurahan'    => $desa->nama_desa_kelurahan,

            'kecamatan_id'      => $kec?->id,
            'kecamatan'         => $kec?->nama_kecamatan,

            'kabupaten_kota_id' => $kab?->id,
            'kabupaten_kota'    => $kab?->nama_kabupaten_kota,

            'provinsi_id'       => $prov?->id,
            'provinsi'          => $prov?->nama_provinsi,
        ];
    }

    public function show($id): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($id);

        return response()->json([
            'success' => true,
            'data' => [
                'alamat_utama' => $this->formatAlamatLengkap($profile->alamat1),
                'alamat_domisili' => $this->formatAlamatLengkap($profile->alamat2),
                'kode_pos' => $profile->kode_pos,
                'telepon'  => $profile->telepon,
                'email'    => $profile->user->email,
            ]
        ]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        try {
            \Log::info('AlamatController@update: Memulai update untuk profile ID ' . $id);

            $profile = $this->authorizePegawaiAccess($id);

            \Log::info('AlamatController@update: Profil ditemukan', [
                'profile_id' => $profile->id,
                'user_id' => $profile->user->id ?? null,
                'user_email' => $profile->user->email ?? null,
            ]);

            $validator = Validator::make($request->all(), [
                'alamat_utama.desa_kelurahan_id' => 'required|exists:desa_kelurahan,id',
                'alamat_domisili.desa_kelurahan_id' => 'nullable|exists:desa_kelurahan,id',
                'kode_pos'    => 'required|string|max:10',
                'telepon'     => 'required|string|max:20',
                'email'       => 'required|email|unique:users,email,' . $profile->user->id,
            ], [
                'alamat_utama.desa_kelurahan_id.required' => 'Desa/kelurahan wajib diisi.',
                'alamat_utama.desa_kelurahan_id.exists' => 'Desa/kelurahan tidak valid.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $validator->errors()
                ], 422);
            }

            $profile->update([
                'alamat_1_id' => $request->input('alamat_utama.desa_kelurahan_id'),
                'alamat_2_id' => $request->input('alamat_domisili.desa_kelurahan_id'),
                'kode_pos'    => $request->kode_pos,
                'telepon'     => $request->telepon,
            ]);

            $profile->user->update(['email' => $request->email]);

            $profile->load('alamat1.kecamatan.kabupatenKota.provinsi', 'alamat2.kecamatan.kabupatenKota.provinsi');

            return response()->json([
                'success' => true,
                'message' => 'Data alamat berhasil diperbarui.',
                'data' => [
                    'alamat_utama' => $this->formatAlamatLengkap($profile->alamat1),
                    'alamat_domisili' => $this->formatAlamatLengkap($profile->alamat2),
                    'kode_pos' => $profile->kode_pos,
                    'telepon'  => $profile->telepon,
                    'email'    => $profile->user->email,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('AlamatController@update error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan internal server.',
                'debug' => env('APP_DEBUG') ? $e->getMessage() : null // hanya tampilkan di dev
            ], 500);
        }
    }
}