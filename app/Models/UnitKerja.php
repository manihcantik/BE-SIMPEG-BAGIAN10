<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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

    // Relasi: anak → induk
    public function parent()
    {
        return $this->belongsTo(UnitKerja::class, 'parent_id');
    }

    // Relasi: induk → anak
    public function children()
    {
        return $this->hasMany(UnitKerja::class, 'parent_id');
    }
}