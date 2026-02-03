<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipeDokumen extends Model
{
    use SoftDeletes;

    protected $table = 'tipe_dokumen';

    protected $fillable = [
        'kode_tipe',
        'nama_tipe',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    // Jika kolom timestamps Anda non-standard, tambahkan ini:
    // public $timestamps = true;
    // const CREATED_AT = 'created_at';
    // const UPDATED_AT = 'updated_at';
    // const DELETED_AT = 'deleted_at';
}