<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatUnitKerja extends Model
{
    use SoftDeletes;

    protected $table = 'riwayat_unit_kerja';

    protected $fillable = [
        'pegawai_id',
        'unit_kerja_id',
        'no_sk',
        'tanggal_sk',
        'tmt_unit',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'tanggal_sk' => 'date:Y-m-d',
        'tmt_unit'   => 'date:Y-m-d',
    ];

    // Relasi
    public function pegawai()
    {
        return $this->belongsTo(\App\Models\User::class, 'pegawai_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }
}