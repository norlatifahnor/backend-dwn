<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriArsip extends Model
{
    // Nama tabel
    protected $table = 'kategori_arsip';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    // Jika tidak pakai updated_at, matikan timestamps
    public $timestamps = false;

    /**
     * Relasi ke Arsip
     * Satu kategori bisa punya banyak arsip
     */
    public function arsip()
    {
        return $this->hasMany(Arsip::class, 'kategori_id');
    }
}
