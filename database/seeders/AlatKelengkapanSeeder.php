<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlatKelengkapanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_alat_kelengkapan' => 'Badan Musyawarah'],
            ['nama_alat_kelengkapan' => 'Bapemperda'],
            ['nama_alat_kelengkapan' => 'Badan Anggaran'],
            ['nama_alat_kelengkapan' => 'Badan Kehormatan'],
        ];

        foreach ($data as $row) {
            DB::table('alat_kelengkapan')->updateOrInsert(
                ['nama_alat_kelengkapan' => $row['nama_alat_kelengkapan']], // kunci unik
                $row
            );
        }
    }
}
