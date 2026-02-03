<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatPendidikan extends Model
{
    use HasFactory, SoftDeletes;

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

    protected $dates = ['deleted_at'];

    // Casts untuk field tertentu
    protected $casts = [
        'tahun_lulus' => 'integer',
    ];

    // Relasi
    public function profile()
    {
        return $this->belongsTo(Profile::class, 'profile_id');
    }

    public function pendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'pendidikan_id');
    }

    public function dokumenPendidikan()
    {
        return $this->hasMany(DokumenPendidikan::class, 'riwayat_pendidikan_id');
    }
}