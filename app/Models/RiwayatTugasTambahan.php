<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatTugasTambahan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'riwayat_tugas_tambahan';

    protected $fillable = [
        'riwayat_jabatan_id',
        'tugas_tambahan_id',
        'tmt_mulai',
        'tmt_selesai',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $dates = ['deleted_at', 'tmt_mulai', 'tmt_selesai'];

    /**
     * Relasi ke Riwayat Jabatan
     */
    public function riwayatJabatan()
    {
        return $this->belongsTo(RiwayatJabatan::class);
    }

    /**
     * Relasi ke Tugas Tambahan
     */
    public function tugasTambahan()
    {
        return $this->belongsTo(TugasTambahan::class);
    }
}