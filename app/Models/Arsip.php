<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'arsip';

    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'judul_arsip',
        'deskripsi',
        'nama_file',
        'kategori_id',
        'komisi_id',
        'alat_kelengkapan_id',
        'user_id',
        'tanggal_upload',
    ];

     public $timestamps = true;

    // Relasi ke Kategori Arsip
    public function kategori()
    {
        return $this->belongsTo(KategoriArsip::class, 'kategori_id');
    }

    // Relasi ke Komisi
    public function komisi()
    {
        return $this->belongsTo(Komisi::class, 'komisi_id');
    }

    // Relasi ke Alat Kelengkapan
    public function alatKelengkapan()
    {
        return $this->belongsTo(AlatKelengkapan::class, 'alat_kelengkapan_id');
    }

    // Relasi ke User (siapa yang upload)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
