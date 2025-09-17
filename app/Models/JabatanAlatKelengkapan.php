<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JabatanAlatKelengkapan extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'jabatan_alat_kelengkapan';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama_jabatan',
    ];

    public $timestamps = false;
    
    // Relasi ke keanggotaan alat kelengkapan (satu jabatan bisa dipakai banyak anggota)
    public function keanggotaan()
    {
        return $this->hasMany(KeanggotaanAlatKelengkapan::class, 'jabatan_id');
    }
}
