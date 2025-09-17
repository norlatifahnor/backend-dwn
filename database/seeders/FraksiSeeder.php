<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FraksiSeeder extends Seeder
{
    public function run(): void
    {
        $fraksis = [
            ['nama_fraksi' => 'FRAKSI GOLKAR'],
            ['nama_fraksi' => 'FRAKSI NASDEM'],
            ['nama_fraksi' => 'FRAKSI DEMOKRAT'],
            ['nama_fraksi' => 'FRAKSI PPP'],
            ['nama_fraksi' => 'FRAKSI PDI PERJUANGAN'],
            ['nama_fraksi' => 'FRAKSI GERINDRA'],
            ['nama_fraksi' => 'FRAKSI PKB'],
            ['nama_fraksi' => 'FRAKSI KESAN'],
        ];

        foreach ($fraksis as $fraksi) {
            DB::table('fraksi')->updateOrInsert(
                ['nama_fraksi' => $fraksi['nama_fraksi']], 
            );
        }
    }
}
