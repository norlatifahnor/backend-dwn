<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JabatanUmum extends Model
{
    // Nama tabel
    protected $table = 'jabatan_umum';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'anggota_id',
        'jabatan',
        'periode',
    ];

    /**
     * Relasi ke AnggotaDewan
     * Setiap jabatan umum dimiliki oleh satu anggota dewan
     */
    public function anggota()
    {
        return $this->belongsTo(AnggotaDewan::class, 'anggota_id');
    }
}
