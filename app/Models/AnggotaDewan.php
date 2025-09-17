<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaDewan extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'anggota_dewan';

    // Primary key
    protected $primaryKey = 'id';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama',
        'username',
        'password',
        'nik',
        'email',
        'no_hp',
        'alamat',
        'kab_kota',
        'kecamatan',
        'kelurahan',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'pendidikan_terakhir',
        'riwayat_pekerjaan',
        'menjabat_sejak',
        'foto',
        'fraksi_id',
        'dapil_id',
    ];

    // Kalau tabel tidak ada created_at dan updated_at
    public $timestamps = true;

    /*
     |----------------------------------------
     | Relasi ke tabel lain
     |----------------------------------------
    */

       public function suaraSah()
    {
        return $this->belongsto(SuaraSah::class, 'id_dewan');
    }

    // Relasi ke Keanggotaan Alat Kelengkapan
    public function keanggotaan()
    {
        return $this->hasMany(KeanggotaanAlatKelengkapan::class, 'anggota_id');
    }

    // Relasi ke Fraksi (satu anggota dewan hanya punya satu fraksi)
    public function fraksi()
    {
        return $this->belongsTo(Fraksi::class, 'fraksi_id');
    }

    // Relasi ke Dapil (satu anggota dewan hanya punya satu dapil)
    public function dapil()
    {
        return $this->belongsTo(Dapil::class, 'dapil_id');
    }
}
