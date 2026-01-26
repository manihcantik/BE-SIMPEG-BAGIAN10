<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Keluarga extends Model
{
    use SoftDeletes;

    protected $table = 'keluarga';

    protected $fillable = [
        'profile_id',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'pekerjaan',
        'hubungan',
        'status_kawin',
        'status_anak',
        'tertanggung',
        'keterangan_anak',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tertanggung' => 'boolean',
    ];

    // Relasi ke Profile
    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}