<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JabatanKomisi extends Model
{
    protected $table = 'jabatan_komisi';

    // Kolom yang bisa diisi lewat mass assignment
    protected $fillable = [
        'anggota_id',
        'komisi_id',
        'jabatan',
        'periode',
    ];

    /**
     * Relasi ke Anggota Dewan
     * Satu jabatan komisi dimiliki oleh satu anggota dewan
     */
    public function anggotaDewan()
    {
        return $this->belongsTo(AnggotaDewan::class, 'anggota_id');
    }

    /**
     * Relasi ke Komisi
     * Satu jabatan komisi ada di satu komisi tertentu
     */
    public function komisi()
    {
        return $this->belongsTo(Komisi::class, 'komisi_id');
    }
}
