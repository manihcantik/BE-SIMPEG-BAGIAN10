<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alamat1 extends Model
{
    use SoftDeletes;

    protected $table = 'alamat_1';

    protected $fillable = [
        'id_desa_kelurahan',
        'nama_alamat',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function desaKelurahan()
    {
        return $this->belongsTo(DesaKelurahan::class, 'id_desa_kelurahan');
    }
}
