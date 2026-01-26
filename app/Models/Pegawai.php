<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $fillable = [
        'user_id',
        'profile_id',
        'jenis_pegawai_id',
        'status_kepegawaian_id',
        'golongan_id',
        'pangkat_id',
        'jabatan_id',
        'unit_kerja_id',
        'created_by'
    ];

    // Jika pakai timestamps
    public $timestamps = true;
}