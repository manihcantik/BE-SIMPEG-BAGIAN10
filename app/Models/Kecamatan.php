<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\KabupatenKota; 
use App\Models\DesaKelurahan; 

class Kecamatan extends Model
{
    use SoftDeletes;

    protected $table = 'kecamatan';

    protected $fillable = [
        'nama_kecamatan',
        'kab_kota_id', 
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function kabupatenKota()
    {
        return $this->belongsTo(KabupatenKota::class, 'kab_kota_id'); 
    }

    public function desaKelurahans()
    {
        return $this->hasMany(DesaKelurahan::class, 'kecamatan_id');
    }
}