<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DesaKelurahan extends Model
{
    use SoftDeletes;

    protected $table = 'desa_kelurahan';

    // 👇 Tambahkan ini: id adalah primary key, tapi TIDAK auto-increment
    public $incrementing = false;      // id tidak auto-increment
    protected $keyType = 'string';     // atau 'int' jika disimpan sebagai BIGINT

    protected $fillable = [
        'id', // 👈 WAJIB: izinkan id diisi
        'nama_desa_kelurahan',
        'jenis',
        'kecamatan_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'id' => 'string', // atau 'integer' jika tipe kolom di DB adalah BIGINT
    ];

    // Relasi ke Kecamatan
    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }
}