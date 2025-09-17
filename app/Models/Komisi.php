<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komisi extends Model
{
    protected $table = 'komisi';

    protected $fillable = [
        'nama_komisi',
    ];

    public $timestamps = false;

    /**
     * Relasi ke jabatan komisi
     * (satu komisi bisa punya banyak anggota dengan jabatan berbeda)
     */
    public function jabatanKomisi()
    {
        return $this->hasMany(JabatanKomisi::class, 'komisi_id');
    }
}
