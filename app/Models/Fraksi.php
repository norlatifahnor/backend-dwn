<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fraksi extends Model
{
    use HasFactory;

    protected $table = 'fraksi';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_fraksi',
    ];

    public $timestamps = false;

    /*
     |----------------------------------------
     | Relasi ke tabel lain
     |----------------------------------------
    */

    // Relasi ke Anggota Dewan (satu fraksi punya banyak anggota dewan)
    public function anggotaDewan()
    {
        return $this->hasMany(AnggotaDewan::class, 'fraksi_id');
    }
}
