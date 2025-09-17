<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeanggotaanAlatKelengkapan extends Model
{
    protected $table = 'jabatan_alat_kelengkapan';

    protected $fillable = [
        'anggota_id',
        'nama_non_anggota',
        'alat_kelengkapan_id',
        'jabatan_id',
        'periode',
    ];

    public $timestamps = false;

    /**
     * Relasi ke anggota dewan
     */
    public function anggota()
    {
        return $this->belongsTo(AnggotaDewan::class, 'anggota_id');
    }

    /**
     * Relasi ke alat kelengkapan
     */
    public function alatKelengkapan()
    {
        return $this->belongsTo(AlatKelengkapan::class, 'alat_kelengkapan_id');
    }

    /**
     * Relasi ke jabatan alat kelengkapan
     */
    public function jabatan()
    {
        return $this->belongsTo(JabatanAlatKelengkapan::class, 'jabatan_id');
    }
}
