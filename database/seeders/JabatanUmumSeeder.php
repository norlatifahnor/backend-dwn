<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanUmumSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['anggota_id' => 28, 'jabatan' => 'Ketua DPRD', 'periode' => '2024-2029'],
            ['anggota_id' => 21, 'jabatan' => 'Wakil Ketua I', 'periode' => '2024-2029'],
            ['anggota_id' => 33, 'jabatan' => 'Wakil Ketua II', 'periode' => '2024-2029'],
        ];

        foreach ($data as $row) {
            DB::table('jabatan_umum')->updateOrInsert(
                [
                    'anggota_id' => $row['anggota_id'],
                    'jabatan'    => $row['jabatan'],
                    'periode'    => $row['periode'],
                ],
                $row
            );
        }
    }
}
