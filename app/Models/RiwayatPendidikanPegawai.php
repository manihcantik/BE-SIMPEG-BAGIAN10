<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatPendidikanPegawai extends Model
{
    use SoftDeletes;

    protected $table = 'riwayat_pendidikan'; 

    protected $fillable = [
        'profile_id',
        'pendidikan_id',
        'nama_institusi',
        'fakultas',
        'program_studi',
        'nomor_ijazah',
        'tahun_lulus',
        'kota_pendidikan',
        'penandatangan_ijazah',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = [
        'tahun_lulus' => 'integer',
    ];

    // Relasi ke Profile
    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    // Relasi ke Master Pendidikan (jenjang)
    public function jenjangPendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'pendidikan_id');
    }
}