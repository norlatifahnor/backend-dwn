<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KeanggotaanAlatKelengkapanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 1, 'anggota_id' => 28, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 1, 'periode' => '2019–2024'],
            ['id' => 2, 'anggota_id' => 21, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 2, 'periode' => '2019–2024'],
            ['id' => 3, 'anggota_id' => 33, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 2, 'periode' => '2019–2024'],
            ['id' => 4, 'anggota_id' => 8, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 5, 'anggota_id' => 6, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 6, 'anggota_id' => 14, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 7, 'anggota_id' => 34, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 8, 'anggota_id' => 24, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 9, 'anggota_id' => 18, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 10, 'anggota_id' => 11, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 11, 'anggota_id' => 31, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 12, 'anggota_id' => 1, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 13, 'anggota_id' => 17, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 14, 'anggota_id' => 20, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 1, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 15, 'anggota_id' => 14, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 2, 'jabatan_id' => 1, 'periode' => '2019–2024'],
            ['id' => 16, 'anggota_id' => 13, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 2, 'jabatan_id' => 2, 'periode' => '2019–2024'],
            ['id' => 17, 'anggota_id' => null, 'nama_non_anggota' => 'Hj.Arnawaty Sufiatin, SP, MM', 'alat_kelengkapan_id' => 2, 'jabatan_id' => 5, 'periode' => '2019–2024'],
            ['id' => 18, 'anggota_id' => 32, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 2, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 19, 'anggota_id' => 8, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 2, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 20, 'anggota_id' => 4, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 2, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 21, 'anggota_id' => 25, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 2, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 22, 'anggota_id' => 2, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 2, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 23, 'anggota_id' => 31, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 2, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 24, 'anggota_id' => 5, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 2, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 25, 'anggota_id' => 28, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 1, 'periode' => '2019–2024'],
            ['id' => 26, 'anggota_id' => 21, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 2, 'periode' => '2019–2024'],
            ['id' => 27, 'anggota_id' => 33, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 2, 'periode' => '2019–2024'],
            ['id' => 28, 'anggota_id' => 32, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 29, 'anggota_id' => 9, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 30, 'anggota_id' => 15, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 31, 'anggota_id' => 13, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 32, 'anggota_id' => 5, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 33, 'anggota_id' => 22, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 34, 'anggota_id' => 23, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 35, 'anggota_id' => 25, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 36, 'anggota_id' => 12, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 37, 'anggota_id' => 4, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 38, 'anggota_id' => 29, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
            ['id' => 39, 'anggota_id' => 10, 'nama_non_anggota' => null, 'alat_kelengkapan_id' => 3, 'jabatan_id' => 4, 'periode' => '2019–2024'],
        ];

        foreach ($data as $item) {
            DB::table('keanggotaan_alat_kelengkapan')->updateOrInsert(
                ['id' => $item['id']], // kondisi unik
                $item                  // data update/insert
            );
        }
    }
}
