<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';
    protected $primaryKey = 'id';

    /**
     * 🔹 Kolom yang bisa diisi massal
     */
    protected $fillable = [
        'profile_id',   // Relasi ke profile
        'username',
        'email',
        'password',
        'role_id',
        'is_active',
    ];

    /**
     * 🔹 Kolom yang tersembunyi saat serialisasi
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * 🔹 Casting kolom ke tipe data tertentu
     */
    protected $casts = [
        'is_active'  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    

    /**
     * 🔗 Relasi ke tabel roles
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    /**
     * 🔗 Relasi ke profile
     * users.profile_id -> profiles.id
     */
    public function profile()
    {
        return $this->belongsTo(Profile::class, 'profile_id');
    }

    /**
     * 🔗 Relasi ke pegawai LEWAT profile
     * users -> profile -> pegawai
     */
    public function pegawai()
    {
        return $this->hasOneThrough(
            Pegawai::class,   // Tabel tujuan
            Profile::class,   // Tabel perantara
            'id',             // PK di profiles
            'profile_id',     // FK di pegawai
            'profile_id',     // FK di users ke profile
            'id'              // PK di profile
        );
    }

    /**
     * ✅ Helper cek role user
     */
    public function hasRole(string $roleKode): bool
    {
        return strtolower(optional($this->role)->kode_role ?? '') === strtolower($roleKode);
    }
}
