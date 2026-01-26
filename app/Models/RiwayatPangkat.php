<?php
// app/Models/RiwayatPangkat.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatPangkat extends Model
{
    use SoftDeletes;

    protected $table = 'riwayat_pangkat';

    public function pangkat()
    {
        return $this->belongsTo(Pangkat::class, 'pangkat_id');
    }
}