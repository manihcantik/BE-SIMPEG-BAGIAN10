<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DokumenPendidikan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dokumen_pendidikan';

    protected $fillable = [
        'riwayat_pendidikan_id', 
        'tipe_dokumen_id', 
        'path_file', 
        'nama_file',
        'created_by', 
        'updated_by', 
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    // Relasi
    public function riwayatPendidikan()
    {
        return $this->belongsTo(RiwayatPendidikan::class, 'riwayat_pendidikan_id');
    }

    public function tipeDokumen()
    {
        return $this->belongsTo(TipeDokumen::class, 'tipe_dokumen_id');
    }
}