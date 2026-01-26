<?php

namespace App\Models;

use App\Models\DesaKelurahan;
use App\Models\User;
use App\Models\Pegawai;
use App\Models\Agama;
use App\Models\Pendidikan;
use App\Models\StatusKawin;
use App\Models\Bank;
use App\Models\GolonganDarah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;


class Profile extends Model
{
    use SoftDeletes;

    protected $table = 'profiles';

    protected $fillable = [
        'nip',
        'gelar_depan_1',
        'gelar_depan_2',
        'nama_lengkap',
        'gelar_belakang',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama_id',
        'pendidikan_id',
        'status_kawin_id',
        'alamat_1_id',
        'alamat_2_id',
        'kode_pos',
        'telepon',
        'tmt_cpns',
        'tmt_pns',
        'bank_id',
        'golongan_darah_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tmt_cpns'      => 'date',
        'tmt_pns'       => 'date',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
        'deleted_at'    => 'datetime',
    ];

    /* =====================================================
     | AUTO AUDIT (created_by, updated_by, deleted_by)
     ===================================================== */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::id();
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });

        static::deleting(function ($model) {
            if (Auth::check()) {
                $model->deleted_by = Auth::id();
                $model->save();
            }
        });
    }

    /* =====================================================
     | RELATIONS
     ===================================================== */

    public function user()
    {
        return $this->hasOne(User::class, 'profile_id', 'id');
    }

    public function pegawai()
    {
        return $this->hasOne(Pegawai::class, 'profile_id', 'id');
    }

    public function riwayatJabatan()
    {
        return $this->hasMany(RiwayatJabatan::class, 'profile_id', 'id');
    }

    public function riwayatPangkat()
    {
        return $this->hasMany(RiwayatPangkat::class, 'profile_id', 'id');
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id', 'id');
    }

    public function pendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'pendidikan_id', 'id');
    }

    public function statusKawin()
    {
        return $this->belongsTo(StatusKawin::class, 'status_kawin_id', 'id');
    }

    public function alamat1()
    {
        return $this->belongsTo(DesaKelurahan::class, 'alamat_1_id', 'id');
    }

    public function alamat2()
    {
        return $this->belongsTo(DesaKelurahan::class, 'alamat_2_id', 'id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id', 'id');
    }

    public function golonganDarah()
    {
        return $this->belongsTo(GolonganDarah::class, 'golongan_darah_id', 'id');
    }
}
