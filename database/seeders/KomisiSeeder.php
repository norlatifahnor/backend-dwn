<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KomisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $komisi = [
            ['nama_komisi' => 'Komisi 1'],
            ['nama_komisi' => 'Komisi 2'],
            ['nama_komisi' => 'Komisi 3'],
        ];

        foreach ($komisi as $item) {
            DB::table('komisi')->updateOrInsert(
                ['nama_komisi' => $item['nama_komisi']], // kunci unik (where)
                $item // data yang diinsert atau update
            );
        }
    }
}
