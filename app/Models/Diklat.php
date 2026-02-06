<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Diklat extends Model
{
    use SoftDeletes;

    protected $table = 'diklat';

    protected $fillable = [
        'profile_id',
        'nama_diklat',
        'penyelenggara',
        'lokasi_diklat',
        'tanggal_mulai',
        'tanggal_selesai',
        'jumlah_jam',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = [
        'tanggal_mulai',
        'tanggal_selesai',
        'deleted_at',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class, 'profile_id');
    }
}