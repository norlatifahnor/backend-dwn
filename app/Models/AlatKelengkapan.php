<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatKelengkapan extends Model
{
    use HasFactory;

    
    protected $table = 'alat_kelengkapan';

    
    protected $primaryKey = 'id';

  
    protected $fillable = [
        'nama_alat_kelengkapan',
    ];

   
    public $timestamps = false;

   

    public function arsip()
    {
        return $this->hasMany(Arsip::class, 'alat_kelengkapan_id');
    }

   
    public function keanggotaan()
    {
        return $this->hasMany(KeanggotaanAlatKelengkapan::class, 'alat_kelengkapan_id');
    }
}
