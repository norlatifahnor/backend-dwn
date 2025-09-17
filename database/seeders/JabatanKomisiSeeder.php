<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanKomisiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Komisi 1
            ['anggota_id' => 23, 'komisi_id' => 1, 'jabatan' => 'Ketua', 'periode' => '2024-2029'],
            ['anggota_id' => 4,  'komisi_id' => 1, 'jabatan' => 'Wakil Ketua', 'periode' => '2024-2029'],
            ['anggota_id' => 18, 'komisi_id' => 1, 'jabatan' => 'Sekretaris', 'periode' => '2024-2029'],
            ['anggota_id' => 9,  'komisi_id' => 1, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 32, 'komisi_id' => 1, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 3,  'komisi_id' => 1, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 1,  'komisi_id' => 1, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 20, 'komisi_id' => 1, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 10, 'komisi_id' => 1, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],

            // Komisi 2
            ['anggota_id' => 15, 'komisi_id' => 2, 'jabatan' => 'Ketua', 'periode' => '2024-2029'],
            ['anggota_id' => 8,  'komisi_id' => 2, 'jabatan' => 'Wakil Ketua', 'periode' => '2024-2029'],
            ['anggota_id' => 24, 'komisi_id' => 2, 'jabatan' => 'Sekretaris', 'periode' => '2024-2029'],
            ['anggota_id' => 13, 'komisi_id' => 2, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 11, 'komisi_id' => 2, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 2,  'komisi_id' => 2, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 5,  'komisi_id' => 2, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 22, 'komisi_id' => 2, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 29, 'komisi_id' => 2, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],

            // Komisi 3
            ['anggota_id' => 19, 'komisi_id' => 3, 'jabatan' => 'Ketua', 'periode' => '2024-2029'],
            ['anggota_id' => 34, 'komisi_id' => 3, 'jabatan' => 'Wakil Ketua', 'periode' => '2024-2029'],
            ['anggota_id' => 6,  'komisi_id' => 3, 'jabatan' => 'Sekretaris', 'periode' => '2024-2029'],
            ['anggota_id' => 7,  'komisi_id' => 3, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 25, 'komisi_id' => 3, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 14, 'komisi_id' => 3, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 12, 'komisi_id' => 3, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 31, 'komisi_id' => 3, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
            ['anggota_id' => 17, 'komisi_id' => 3, 'jabatan' => 'Anggota', 'periode' => '2024-2029'],
        ];

        foreach ($data as $row) {
            DB::table('jabatan_komisi')->updateOrInsert(
                [
                    'anggota_id' => $row['anggota_id'],
                    'komisi_id'  => $row['komisi_id'],
                    'periode'    => $row['periode'],
                ],
                $row
            );
        }
    }
}
