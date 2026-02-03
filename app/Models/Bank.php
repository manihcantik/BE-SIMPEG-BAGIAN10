<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bank extends Model
{
    use SoftDeletes;

    protected $table = 'bank'; // sesuaikan nama tabel

    protected $fillable = [
        'nama_bank',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
