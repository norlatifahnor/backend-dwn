<?php

namespace Database\Seeders;

use App\Models\KeanggotaanAlatKelengkapan;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
        UserSeeder::class,
        AlatKelengkapanSeeder::class,
        AnggotaDewanSeeder::class,
        DapilSeeder::class,
        FraksiSeeder::class,
        JabatanAlatKelengkapanSeeder::class,
        JabatanKomisiSeeder::class,
        JabatanUmumSeeder::class,
        KategoriArsipSeeder::class,
        KeanggotaanAlatKelengkapanSeeder::class,
        KomisiSeeder::class,
        SuaraSahSeeder::class,
    
        
        // tambahkan seeder lain di sini
    ]);
        // User::factory(10)->create();

     
    }
}
