<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisPegawai extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jenis_pegawai';

    protected $fillable = [
        'nama',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at'];

    // Opsional: relasi balik ke Pegawai (jika diperlukan)
    public function pegawais()
    {
        return $this->hasMany(Pegawai::class, 'jenis_pegawai_id');
    }
}