<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DapilSeeder extends Seeder
{
    public function run(): void
    {
        $dapils = [
            ['nama_dapil' => 'DAPIL I (BANJARBARU UTARA & BANJARBARU SELATAN)'],
            ['nama_dapil' => 'DAPIL II (CEMPAKA)'],
            ['nama_dapil' => 'DAPIL III (LIANG ANGGANG)'],
            ['nama_dapil' => 'DAPIL IV (LANDASAN ULIN)'],
        ];

        foreach ($dapils as $dapil) {
            DB::table('dapil')->updateOrInsert(
                ['nama_dapil' => $dapil['nama_dapil']], 
                $dapil 
            );
        }
    }
}
