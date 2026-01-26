<?php

namespace App\Http\Controllers\Api\Pegawai\Profile;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PekerjaanController extends Controller
{
    private function authorizePegawaiAccess($profileId): Profile
    {
        $user = Auth::user();

        if (! $user) abort(401, 'Tidak terotentikasi.');
        if ((int) $user->role_id !== 4) abort(403, 'Akses ditolak. Hanya pegawai.');
        if (! $user->profile_id) abort(403, 'Profil pegawai belum tersedia.');

        // Load relasi: profile → pegawai → master data
        $profile = Profile::with([
            'pegawai.jenisPegawai',
            'pegawai.statusKepegawaian',
            'pegawai.jabatan',
            'pegawai.unitKerja'
        ])->find($profileId);

        if (! $profile) abort(404, 'Profil tidak ditemukan.');
        if ((int) $profile->id !== (int) $user->profile_id) abort(403, 'Hanya boleh akses data sendiri.');

        return $profile;
    }

    public function show($id): JsonResponse
    {
        $profile = $this->authorizePegawaiAccess($id);

        // Pastikan data pegawai ada
        if (! $profile->pegawai) {
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'Data kepegawaian belum tersedia.'
            ]);
        }

        $p = $profile->pegawai;

        return response()->json([
            'success' => true,
            'data' => [
                'jenis_pegawai' => $p->jenis_pegawai_id ? [
                    'id'   => $p->jenis_pegawai_id,
                    'nama' => optional($p->jenisPegawai)->nama ?? null,
                ] : null,

                'status_kepegawaian' => $p->status_kepegawaian_id ? [
                    'id'   => $p->status_kepegawaian_id,
                    'nama' => optional($p->statusKepegawaian)->nama_status ?? null,
                ] : null,

                'golongan' => $pegawai->golongan_id ? [
                    'id'   => $pegawai->golongan_id,
                    'nama' => optional($pegawai->golongan)->nama_golongan ?? null,
                ] : null,

                'pangkat' => $pegawai->pangkat_id ? [
                    'id'          => $pegawai->pangkat_id,
                    'kode_pangkat' => optional($pegawai->pangkat)->kode_pangkat ?? null,
                    'nama'        => optional($pegawai->pangkat)->nama_pangkat ?? null,
                ] : null,

                'jabatan' => $p->jabatan_id ? [
                    'id'   => $p->jabatan_id,
                    'nama' => optional($p->jabatan)->nama_jabatan ?? null,
                ] : null,
                

                'unit_kerja' => $p->unit_kerja_id ? [
                    'id'   => $p->unit_kerja_id,
                    'nama' => optional($p->unitKerja)->nama_unit ?? null,
                ] : null,
            ]
        ]);
    }
}