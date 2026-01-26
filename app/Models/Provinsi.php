<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// 👇 Tambahkan ini
use App\Models\KabupatenKota;

class Provinsi extends Model
{
    use SoftDeletes;

    protected $table = 'provinsi';

    protected $fillable = [
        'nama_provinsi',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function kabupatenKotas()
    {
        return $this->hasMany(KabupatenKota::class, 'provinsi_id');
    }
}