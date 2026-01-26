<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pangkat extends Model
{
    use SoftDeletes;

    protected $table = 'pangkat';

    protected $fillable = [
        'kode_pangkat',
        'nama_pangkat',
        'gol_ruang',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];
}