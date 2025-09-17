<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dapil extends Model
{
    use HasFactory;

    protected $table = 'dapil';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_dapil',
    ];

    public $timestamps = false;

    /*
     |----------------------------------------
     | Relasi ke tabel lain
     |----------------------------------------
    */

    // Relasi ke Anggota Dewan (satu dapil punya banyak anggota dewan)
    public function anggotaDewan()
    {
        return $this->hasMany(AnggotaDewan::class, 'dapil_id');
    }
}
