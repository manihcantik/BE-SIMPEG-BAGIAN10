<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// 👇 Tambahkan ini
use App\Models\Provinsi;
use App\Models\Kecamatan;

class KabupatenKota extends Model
{
    use SoftDeletes;

    protected $table = 'kab_kota'; 

    protected $fillable = [
        'nama_kabupaten_kota',
        'provinsi_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    public function kecamatans()
    {
        // Pastikan nama kolom sesuai dengan database!
        // Jika kolom di tabel `kecamatan` bernama `kab_kota_id`, gunakan itu.
        return $this->hasMany(Kecamatan::class, 'kab_kota_id'); // 👈 SESUAIKAN!
    }
}