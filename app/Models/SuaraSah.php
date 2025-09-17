<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuaraSah extends Model
{
    protected $table = 'suara_sah';

    protected $fillable = [
        'id_dewan',
        'id_dapil',
        'jumlah_suara_sah',
    ];

    public $timestamps = false;

    /**
     * Relasi ke Anggota Dewan
     */
    public function dewan()
    {
        return $this->belongsTo(AnggotaDewan::class, 'id_dewan');
    }

    /**
     * Relasi ke Dapil
     */
    public function dapil()
    {
        return $this->belongsTo(Dapil::class, 'id_dapil');
    }
}
