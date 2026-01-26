<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SuperAdmin\ManajemenAkses\RoleController;
use App\Http\Controllers\Api\SuperAdmin\ManajemenAkses\UserController;
use App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai\StatusKepegawaianController;
use App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai\AgamaController;
use App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai\PendidikanController;
use App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai\StatusKawinController;
use App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai\GolonganDarahController;
use App\Http\Controllers\Api\SuperAdmin\StrukturJabatan\JenisJabatanController;
use App\Http\Controllers\Api\SuperAdmin\StrukturJabatan\GolonganController;
use App\Http\Controllers\Api\SuperAdmin\StrukturJabatan\PangkatController;
use App\Http\Controllers\Api\SuperAdmin\StrukturJabatan\JabatanController;
use App\Http\Controllers\Api\SuperAdmin\StrukturOrganisasi\UnitKerjaController;
use App\Http\Controllers\Api\SuperAdmin\StrukturOrganisasi\RiwayatUnitKerjaController;
use App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat\ProvinsiController;
use App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat\KabKotaController;
use App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat\KecamatanController;
use App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat\DesaKelurahanController;
use App\Http\Controllers\Api\SuperAdmin\WilayahDanAlamat\AlamatController;
use App\Http\Controllers\Api\SuperAdmin\DataPegawai\PegawaiController;

// pegawai
use App\Http\Controllers\Api\Pegawai\Profile\UmumController;
use App\Http\Controllers\Api\Pegawai\Profile\AlamatController as ProfilAlamatController;
use App\Http\Controllers\Api\Pegawai\Profile\PekerjaanController;
use App\Http\Controllers\Api\Pegawai\Keluarga\KeluargaController;
use App\Http\Controllers\Api\Pegawai\Pendidikan\RiwayatPendidikanController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ===========================
// PUBLIC
// ===========================
Route::post('/login', [AuthController::class, 'login']);

// ===========================
// PROTECTED (AUTH)
// ===========================
Route::middleware('auth:sanctum')->group(function () {

    // =======================
    // AUTH
    // =======================
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [AuthController::class, 'dashboard']);

    // =======================
    // PEGAWAI
    // =======================
    Route::prefix('pegawai')
        ->middleware('role:pegawai') // opsional, jika Anda punya middleware role
        ->group(function () {

            // =======================
            // PROFIL UMUM
            // =======================
            Route::get('/profile/umum/{id}',  [UmumController::class, 'show']);
            Route::put('/profile/umum/{id}',  [UmumController::class, 'update']);

            // =======================
            // ALAMAT PROFIL
            // =======================
            Route::get('/profile/alamat/{id}',  [ProfilAlamatController::class, 'show']);
            Route::put('/profile/alamat/{id}',  [ProfilAlamatController::class, 'update']);

            // =======================
            // DATA PEKERJAAN
            // =======================
            Route::get('/profile/pekerjaan/{id}', [PekerjaanController::class, 'show']);

            // =======================
            // DATA KELUARGA
            // =======================
            Route::get('/profile/keluarga/{id}', [KeluargaController::class, 'index']);
            Route::post('/profile/keluarga/{id}', [KeluargaController::class, 'store']);
            Route::get('/profile/keluarga/{id}/{keluargaId}', [KeluargaController::class, 'show']);
            Route::put('/profile/keluarga/{id}/{keluargaId}', [KeluargaController::class, 'update']);
            Route::delete('/profile/keluarga/{id}/{keluargaId}', [KeluargaController::class, 'destroy']);

            // Dokumen Keluarga
            Route::post('/profile/keluarga/{id}/{keluargaId}/dokumen', [KeluargaController::class, 'uploadDokumen']);
            Route::get('/profile/keluarga/{id}/{keluargaId}/dokumen', [KeluargaController::class, 'listDokumen']);
            Route::delete('/profile/keluarga/{id}/{keluargaId}/dokumen/{dokumenId}', [KeluargaController::class, 'deleteDokumen']);

            // =======================
            // DATA PENDIDIKAN
            // =======================
            Route::get('/profile/pendidikan/{id}', [RiwayatPendidikanController::class, 'index']);
            Route::post('/profile/pendidikan/{id}', [RiwayatPendidikanController::class, 'store']);
            Route::get('/profile/pendidikan/{id}/{pendidikanId}', [RiwayatPendidikanController::class, 'show']);
            Route::put('/profile/pendidikan/{id}/{pendidikanId}', [RiwayatPendidikanController::class, 'update']);
            Route::delete('/profile/pendidikan/{id}/{pendidikanId}', [RiwayatPendidikanController::class, 'destroy']);
        });

    // =======================
    // SUPER ADMIN
    // =======================
    Route::prefix('super-admin')
        ->middleware('role:super_admin')
        ->group(function () {

            // ===================
            // MASTER ROLE
            // ===================
            Route::get('roles',         [RoleController::class, 'index']);
            Route::post('roles',        [RoleController::class, 'store']);
            Route::get('roles/{id}',    [RoleController::class, 'show']);
            Route::put('roles/{id}',    [RoleController::class, 'update']);
            Route::delete('roles/{id}', [RoleController::class, 'destroy']);

            // ===================
            // MANAJEMEN USER
            // ===================
            Route::get('users',                      [UserController::class, 'index']);
            Route::get('users/{id}',                 [UserController::class, 'show']);
            Route::post('users',                     [UserController::class, 'store']);
            Route::post('admin-users',               [UserController::class, 'storeAdmin']);
            Route::put('users/{id}',                 [UserController::class, 'update']);
            Route::delete('users/{id}',              [UserController::class, 'destroy']);
            Route::post('users/{id}/reset-password', [UserController::class, 'resetPassword']);

            // ===================
            // MASTER STATUS KEPEGAWAIAN
            // ===================
            Route::get('status-kepegawaian',          [StatusKepegawaianController::class, 'index']);
            Route::post('status-kepegawaian',         [StatusKepegawaianController::class, 'store']);
            Route::get('status-kepegawaian/{id}',     [StatusKepegawaianController::class, 'show']);
            Route::put('status-kepegawaian/{id}',     [StatusKepegawaianController::class, 'update']);
            Route::delete('status-kepegawaian/{id}',  [StatusKepegawaianController::class, 'destroy']);

            // ===================
            // MASTER AGAMA
            // ===================
            Route::get('agama',                 [AgamaController::class, 'index']);
            Route::post('agama',                [AgamaController::class, 'store']);
            Route::get('agama/{id}',            [AgamaController::class, 'show']);
            Route::put('agama/{id}',            [AgamaController::class, 'update']);
            Route::delete('agama/{id}',         [AgamaController::class, 'destroy']);

            // ===================
            // MASTER PENDIDIKAN
            // ===================
            Route::get('pendidikan',                 [PendidikanController::class, 'index']);
            Route::post('pendidikan',                [PendidikanController::class, 'store']);
            Route::get('pendidikan/{id}',            [PendidikanController::class, 'show']);
            Route::put('pendidikan/{id}',            [PendidikanController::class, 'update']);
            Route::delete('pendidikan/{id}',         [PendidikanController::class, 'destroy']);

            // ===================
            // MASTER STATUS KAWIN
            // ===================
            Route::get('status-kawin',                 [StatusKawinController::class, 'index']);
            Route::post('status-kawin',                [StatusKawinController::class, 'store']);
            Route::get('status-kawin/{id}',            [StatusKawinController::class, 'show']);
            Route::put('status-kawin/{id}',            [StatusKawinController::class, 'update']);
            Route::delete('status-kawin/{id}',         [StatusKawinController::class, 'destroy']);

            // ===================
            // MASTER GOLONGAN DARAH
            // ===================
            Route::get('golongan-darah',                 [GolonganDarahController::class, 'index']);
            Route::post('golongan-darah',                [GolonganDarahController::class, 'store']);
            Route::get('golongan-darah/{id}',            [GolonganDarahController::class, 'show']);
            Route::put('golongan-darah/{id}',            [GolonganDarahController::class, 'update']);
            Route::delete('golongan-darah/{id}',         [GolonganDarahController::class, 'destroy']);

            // ===================
            // MASTER JENIS JABATAN
            // ===================
            Route::get('jenis-jabatan',                 [JenisJabatanController::class, 'index']);
            Route::post('jenis-jabatan',                [JenisJabatanController::class, 'store']);
            Route::get('jenis-jabatan/{id}',            [JenisJabatanController::class, 'show']);
            Route::put('jenis-jabatan/{id}',            [JenisJabatanController::class, 'update']);
            Route::delete('jenis-jabatan/{id}',         [JenisJabatanController::class, 'destroy']);

            // ===================
            // MASTER GOLONGAN
            // ===================
            Route::get('golongan',                 [GolonganController::class, 'index']);
            Route::post('golongan',                [GolonganController::class, 'store']);
            Route::get('golongan/{id}',            [GolonganController::class, 'show']);
            Route::put('golongan/{id}',            [GolonganController::class, 'update']);
            Route::delete('golongan/{id}',         [GolonganController::class, 'destroy']);

            // ===================
            // MASTER PANGKAT
            // ===================
            Route::get('pangkat',                 [PangkatController::class, 'index']);
            Route::post('pangkat',                [PangkatController::class, 'store']);
            Route::get('pangkat/{id}',            [PangkatController::class, 'show']);
            Route::put('pangkat/{id}',            [PangkatController::class, 'update']);
            Route::delete('pangkat/{id}',         [PangkatController::class, 'destroy']);

            // ===================
            // MASTER JABATAN
            // ===================
            Route::get('jabatan',                 [JabatanController::class, 'index']);
            Route::post('jabatan',                [JabatanController::class, 'store']);
            Route::get('jabatan/{id}',            [JabatanController::class, 'show']);
            Route::put('jabatan/{id}',            [JabatanController::class, 'update']);
            Route::delete('jabatan/{id}',         [JabatanController::class, 'destroy']);

            // ===================
            // MASTER UNIT KERJA
            // ===================
            Route::get('unit-kerja',                 [UnitKerjaController::class, 'index']);
            Route::post('unit-kerja',                [UnitKerjaController::class, 'store']);
            Route::get('unit-kerja/{id}',            [UnitKerjaController::class, 'show']);
            Route::put('unit-kerja/{id}',            [UnitKerjaController::class, 'update']);
            Route::delete('unit-kerja/{id}',         [UnitKerjaController::class, 'destroy']);

            // ===================
            // RIWAYAT UNIT KERJA
            // ===================
            Route::get('riwayat-unit-kerja',                 [RiwayatUnitKerjaController::class, 'index']);
            Route::post('riwayat-unit-kerja',                [RiwayatUnitKerjaController::class, 'store']);
            Route::get('riwayat-unit-kerja/{id}',            [RiwayatUnitKerjaController::class, 'show']);
            Route::put('riwayat-unit-kerja/{id}',            [RiwayatUnitKerjaController::class, 'update']);
            Route::delete('riwayat-unit-kerja/{id}',         [RiwayatUnitKerjaController::class, 'destroy']);

            // ===================
            // MASTER PROVINSI
            // ===================
            Route::get('provinsi',                 [ProvinsiController::class, 'index']);
            Route::post('provinsi',                [ProvinsiController::class, 'store']);
            Route::get('provinsi/{id}',            [ProvinsiController::class, 'show']);
            Route::put('provinsi/{id}',            [ProvinsiController::class, 'update']);
            Route::delete('provinsi/{id}',         [ProvinsiController::class, 'destroy']);

            // ===================
            // MASTER KAB/KOTA
            // ===================
            Route::get('kab-kota',                 [KabKotaController::class, 'index']);
            Route::post('kab-kota',                [KabKotaController::class, 'store']);
            Route::get('kab-kota/{id}',            [KabKotaController::class, 'show']);
            Route::put('kab-kota/{id}',            [KabKotaController::class, 'update']);
            Route::delete('kab-kota/{id}',         [KabKotaController::class, 'destroy']);

            // ===================
            // MASTER KECAMATAN
            // ===================
            Route::get('kecamatan',                 [KecamatanController::class, 'index']);
            Route::post('kecamatan',                [KecamatanController::class, 'store']);
            Route::get('kecamatan/{id}',            [KecamatanController::class, 'show']);
            Route::put('kecamatan/{id}',            [KecamatanController::class, 'update']);
            Route::delete('kecamatan/{id}',         [KecamatanController::class, 'destroy']);

            // ===================
            // MASTER DESA/KELURAHAN
            // ===================
            Route::get('desa-kelurahan',                 [DesaKelurahanController::class, 'index']);
            Route::post('desa-kelurahan',                [DesaKelurahanController::class, 'store']);
            Route::get('desa-kelurahan/{id}',            [DesaKelurahanController::class, 'show']);
            Route::put('desa-kelurahan/{id}',            [DesaKelurahanController::class, 'update']);
            Route::delete('desa-kelurahan/{id}',         [DesaKelurahanController::class, 'destroy']);

            // ===================
            // MASTER ALAMAT (jika ada tabel alamat terpisah)
            // ===================
            Route::get('alamat',                 [AlamatController::class, 'index']);
            Route::post('alamat',                [AlamatController::class, 'store']);
            Route::get('alamat/{id}',            [AlamatController::class, 'show']);
            Route::put('alamat/{id}',            [AlamatController::class, 'update']);
            Route::delete('alamat/{id}',         [AlamatController::class, 'destroy']);

            // ===================
            // DATA PEGAWAI
            // ===================
            Route::get('pegawai', [PegawaiController::class, 'index']);
            Route::post('pegawai', [PegawaiController::class, 'store']);
            Route::get('pegawai/{id}', [PegawaiController::class, 'show']);
            Route::put('pegawai/{id}', [PegawaiController::class, 'update']);
            Route::delete('pegawai/{id}',[PegawaiController::class, 'destroy']);
        });
});