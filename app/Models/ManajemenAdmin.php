<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManajemenAdmin extends Model
{
    use SoftDeletes;

    protected $table = 'manajemen_admin';
    protected $fillable = ['user_id', 'role_id', 'unit_kerja_id'];
}