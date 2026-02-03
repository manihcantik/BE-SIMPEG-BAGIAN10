<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatJabatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'riwayat_jabatan';

    protected $fillable = [
        'profile_id',
        'jabatan_id',
        'unit_kerja_id',
        'pangkat_id',
        'bidang_studi',
        'keterangan_jabatan',
        'is_diperbantukan',
        'keterangan_diperbantukan',
        'tunjangan_jabatan',
        'no_sk',
        'tanggal_sk',
        'tmt_jabatan',
        'is_aktif',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    // Casts untuk field tertentu
    protected $casts = [
        'is_diperbantukan' => 'boolean',
        'is_aktif' => 'boolean',
        'tanggal_sk' => 'date',
        'tmt_jabatan' => 'date',
    ];

    // Relasi
    public function profile()
    {
        return $this->belongsTo(Profile::class, 'profile_id');
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function pangkat()
    {
        return $this->belongsTo(Pangkat::class, 'pangkat_id');
    }

    public function dokumenJabatan()
    {
        return $this->hasMany(DokumenJabatan::class, 'riwayat_jabatan_id');
    }
}