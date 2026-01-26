<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alamat extends Model
{
    use SoftDeletes;

    protected $table = 'alamat';

    protected $fillable = [
        'id_desa_kelurahan',
        'nama_alamat',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    // Relasi ke Desa/Kelurahan
    public function desaKelurahan()
    {
        return $this->belongsTo(DesaKelurahan::class, 'id_desa_kelurahan');
    }
}