<?php

namespace App\Http\Controllers\Api\SuperAdmin\Reference;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Agama;
use App\Models\Pendidikan;
use App\Models\StatusKawin;
use App\Models\GolonganDarah;
use App\Models\JenisJabatan;
use App\Models\Golongan;
use App\Models\Pangkat;
use App\Models\JenisCuti;
use App\Models\TipeDokumen;
use App\Models\JenisPegawai;
use App\Models\StatusKepegawaian;
use App\Models\Provinsi;
use App\Models\KabupatenKota;
use App\Models\Kecamatan;
use App\Models\DesaKelurahan;
use Illuminate\Http\JsonResponse;

class ReferenceController extends Controller
{
    /**
     * Response helper
     */
    private function responseSuccess($data, $message): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data
        ], 200);
    }

    public function roles(): JsonResponse
    {
        $data = Role::where('is_active', true)
            ->get(['id', 'kode_role', 'nama_role']);

        return $this->responseSuccess($data, 'Data role berhasil diambil.');
    }

    public function agama(): JsonResponse
    {
        $data = Agama::all(['id', 'nama_agama']);
        return $this->responseSuccess($data, 'Data agama berhasil diambil.');
    }

    public function pendidikan(): JsonResponse
    {
        $data = Pendidikan::all(['id', 'nama_jenjang']);
        return $this->responseSuccess($data, 'Data pendidikan berhasil diambil.');
    }

    public function statusKawin(): JsonResponse
    {
        $data = StatusKawin::all(['id', 'status']);
        return $this->responseSuccess($data, 'Data status kawin berhasil diambil.');
    }

    public function golonganDarah(): JsonResponse
    {
        $data = GolonganDarah::all(['id', 'kode', 'keterangan']);
        return $this->responseSuccess($data, 'Data golongan darah berhasil diambil.');
    }

    public function jenisJabatan(): JsonResponse
    {
        $data = JenisJabatan::all(['id', 'nama_jenis']);
        return $this->responseSuccess($data, 'Data jenis jabatan berhasil diambil.');
    }

    public function golongan(): JsonResponse
    {
        $data = Golongan::all(['id', 'nama_golongan']);
        return $this->responseSuccess($data, 'Data golongan berhasil diambil.');
    }

    public function pangkat(): JsonResponse
    {
        $data = Pangkat::with('golongan')
            ->get(['id', 'kode_pangkat', 'nama_pangkat', 'golongan_id']);

        return $this->responseSuccess($data, 'Data pangkat berhasil diambil.');
    }

    public function jenisCuti(): JsonResponse
    {
        $data = JenisCuti::query()->get([
            'id',
            'kode',
            'nama_cuti',
            'maks_hari_per_tahun',
            'keterangan'
        ]);

    return $this->responseSuccess($data, 'Data jenis cuti berhasil diambil.');
}


    public function tipeDokumen(): JsonResponse
    {
        $data = TipeDokumen::all(['id', 'kode_tipe', 'nama_tipe', 'keterangan']);
        return $this->responseSuccess($data, 'Data tipe dokumen berhasil diambil.');
    }

    public function jenisPegawai(): JsonResponse
    {
        $data = JenisPegawai::all(['id', 'nama']);
        return $this->responseSuccess($data, 'Data jenis pegawai berhasil diambil.');
    }

    public function statusKepegawaian(): JsonResponse
    {
        $data = StatusKepegawaian::all(['id', 'nama_status']);
        return $this->responseSuccess($data, 'Data status kepegawaian berhasil diambil.');
    }
}
