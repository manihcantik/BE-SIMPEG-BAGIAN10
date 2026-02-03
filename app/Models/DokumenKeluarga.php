<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DokumenKeluarga extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dokumen_keluarga';

    protected $fillable = [
        'profile_id',
        'keluarga_id',
        'tipe_dokumen_id',
        'nomor_dokumen',
        'nama_file',
        'path_file',
        'created_by',
        'updated_by',
        'deleted_by'
    ];


    public function tipeDokumen()
    {
        return $this->belongsTo(TipeDokumen::class, 'tipe_dokumen_id');
    }

    // Relasi ke keluarga
    public function keluarga()
    {
        return $this->belongsTo(Keluarga::class, 'keluarga_id');
    }
}