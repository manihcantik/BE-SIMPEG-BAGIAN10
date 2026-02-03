<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use SoftDeletes;

    protected $table = 'profiles';

    protected $fillable = [
        'nip',
        'gelar_depan_1',
        'gelar_depan_2',
        'nama_lengkap',
        'gelar_belakang',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama_id',
        'pendidikan_id',
        'status_kawin_id',
        'alamat_1_id',
        'alamat_2_id',
        'kode_pos',
        'telepon',
        'tmt_cpns',
        'tmt_pns',
        'bank_id',
        'golongan_darah_id',
        'user_id',          // 🔑 FK ke users.id
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /* ===================== RELASI UTAMA ===================== */

    /**
     * Profile dimiliki oleh satu User
     * profiles.user_id → users.id
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke tabel pegawai
     */
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class, 'profile_id');
    }

    /* ===================== MASTER DATA ===================== */

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }

    public function pendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'pendidikan_id');
    }

    public function statusKawin()
    {
        return $this->belongsTo(StatusKawin::class, 'status_kawin_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function golonganDarah()
    {
        return $this->belongsTo(GolonganDarah::class, 'golongan_darah_id');
    }

    /* ===================== ALAMAT ===================== */

    /**
     * Alamat utama
     */
    public function alamat1()
    {
        return $this->belongsTo(DesaKelurahan::class, 'alamat_1_id');
    }

    /**
     * Alamat domisili
     */
    public function alamat2()
    {
        return $this->belongsTo(DesaKelurahan::class, 'alamat_2_id');
    }
}
