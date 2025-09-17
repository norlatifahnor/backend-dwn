<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuaraSahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id_dewan' => 9,  'id_dapil' => 1, 'jumlah_suara_sah' => 3814],
            ['id_dewan' => 13, 'id_dapil' => 1, 'jumlah_suara_sah' => 1713],
            ['id_dewan' => 10, 'id_dapil' => 1, 'jumlah_suara_sah' => 1975],
            ['id_dewan' => 22, 'id_dapil' => 1, 'jumlah_suara_sah' => 2383],
            ['id_dewan' => 2,  'id_dapil' => 1, 'jumlah_suara_sah' => 1928],
            ['id_dewan' => 23, 'id_dapil' => 1, 'jumlah_suara_sah' => 1647],
            ['id_dewan' => 15, 'id_dapil' => 1, 'jumlah_suara_sah' => 1610],
            ['id_dewan' => 11, 'id_dapil' => 1, 'jumlah_suara_sah' => 1316],
            ['id_dewan' => 8,  'id_dapil' => 1, 'jumlah_suara_sah' => 2493],
            ['id_dewan' => 34, 'id_dapil' => 1, 'jumlah_suara_sah' => 1639],
            ['id_dewan' => 31, 'id_dapil' => 1, 'jumlah_suara_sah' => 1584],
            ['id_dewan' => 20, 'id_dapil' => 1, 'jumlah_suara_sah' => 892],
            ['id_dewan' => 19, 'id_dapil' => 2, 'jumlah_suara_sah' => 5246],
            ['id_dewan' => 14, 'id_dapil' => 2, 'jumlah_suara_sah' => 1661],
            ['id_dewan' => 32, 'id_dapil' => 2, 'jumlah_suara_sah' => 2344],
            ['id_dewan' => 4,  'id_dapil' => 2, 'jumlah_suara_sah' => 1691],
            ['id_dewan' => 7,  'id_dapil' => 3, 'jumlah_suara_sah' => 1990],
            ['id_dewan' => 3,  'id_dapil' => 3, 'jumlah_suara_sah' => 1580],
            ['id_dewan' => 24, 'id_dapil' => 3, 'jumlah_suara_sah' => 1994],
            ['id_dewan' => 17, 'id_dapil' => 3, 'jumlah_suara_sah' => 1091],
            ['id_dewan' => 18, 'id_dapil' => 3, 'jumlah_suara_sah' => 1073],
            ['id_dewan' => 21, 'id_dapil' => 4, 'jumlah_suara_sah' => 1812],
            ['id_dewan' => 33, 'id_dapil' => 4, 'jumlah_suara_sah' => 2354],
            ['id_dewan' => 12, 'id_dapil' => 4, 'jumlah_suara_sah' => 1922],
            ['id_dewan' => 25, 'id_dapil' => 4, 'jumlah_suara_sah' => 2411],
            ['id_dewan' => 1,  'id_dapil' => 4, 'jumlah_suara_sah' => 1347],
            ['id_dewan' => 6,  'id_dapil' => 4, 'jumlah_suara_sah' => 2456],
            ['id_dewan' => 29, 'id_dapil' => 4, 'jumlah_suara_sah' => 1889],
            ['id_dewan' => 28, 'id_dapil' => 4, 'jumlah_suara_sah' => 2470],
            ['id_dewan' => 5,  'id_dapil' => 4, 'jumlah_suara_sah' => 2293],
        ];

        foreach ($data as $item) {
            DB::table('suara_sah')->updateOrInsert(
                ['id_dewan' => $item['id_dewan'], 'id_dapil' => $item['id_dapil']], // unik
                ['jumlah_suara_sah' => $item['jumlah_suara_sah']] // update nilai
            );
        }
    }
}
