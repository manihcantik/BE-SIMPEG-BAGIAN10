<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisJabatan extends Model
{
    use SoftDeletes;

    protected $table = 'jenis_jabatan';

    protected $fillable = [
        'nama_jenis',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];
}