<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanAlatKelengkapanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_jabatan' => 'Ketua'],
            ['nama_jabatan' => 'Wakil Ketua'],
            ['nama_jabatan' => 'Sekretaris'],
            ['nama_jabatan' => 'Anggota'],
            ['nama_jabatan' => 'Sekretaris (Bukan Anggota DPRD)'],
        ];

        foreach ($data as $row) {
            DB::table('jabatan_alat_kelengkapan')->updateOrInsert(
                ['nama_jabatan' => $row['nama_jabatan']], // cek duplikat berdasarkan nama
                $row
            );
        }
    }
}
