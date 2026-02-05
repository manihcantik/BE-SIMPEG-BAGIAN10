<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Pegawai;

class UnitKerja extends Model
{
    use SoftDeletes;

    protected $table = 'unit_kerja';

    protected $fillable = [
        'nama_unit',
        'jenis_unit',
        'parent_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    // induk
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    // anak
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    // relasi ke pegawai
    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'unit_kerja_id', 'id');
    }

    public function tugasTambahan()
    {
        return $this->hasMany(TugasTambahan::class, 'unit_kerja_id', 'id');
    }
}
