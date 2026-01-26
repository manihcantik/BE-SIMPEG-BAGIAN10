<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StatusKepegawaian extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'status_kepegawaian';

    protected $fillable = [
        'nama_status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at'];

    // Relasi balik (opsional)
    public function pegawais()
    {
        return $this->hasMany(Pegawai::class, 'status_kepegawaian_id');
    }
}