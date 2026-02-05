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
        'tmt_selesai',
        'is_aktif',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_diperbantukan' => 'boolean',
        'is_aktif'         => 'boolean',
        'tanggal_sk'       => 'date',
        'tmt_jabatan'      => 'date',
        'tmt_selesai'      => 'date',
        'tunjangan_jabatan'=> 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class);
    }

    public function pangkat()
    {
        return $this->belongsTo(Pangkat::class);
    }

    public function dokumenJabatan()
    {
        return $this->hasMany(DokumenJabatan::class);
    }

    public function riwayatTugasTambahan()
    {
        return $this->hasMany(RiwayatTugasTambahan::class);
    }

    /*
    |--------------------------------------------------------------------------
    | AUDIT USER
    |--------------------------------------------------------------------------
    */

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
