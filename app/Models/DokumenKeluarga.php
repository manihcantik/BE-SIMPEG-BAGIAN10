<?php

// app/Models/DokumenKeluarga.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DokumenKeluarga extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'profile_id',
        'keluarga_id',
        'tipe_dokumen_id',
        'nomor_dokumen',
        'nama_file',
        'path_file',
    ];

    public function keluarga()
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function tipeDokumen()
    {
        return $this->belongsTo(TipeDokumen::class, 'tipe_dokumen_id');
    }
}