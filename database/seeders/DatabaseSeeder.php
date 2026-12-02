<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            JurusanSeeder::class,
            PenggunaDanPembimbingSeeder::class,
            DudiSeeder::class,
            SiswaSeeder::class,
            PenempatanSeeder::class,
            AktivitasPklSeeder::class,
        ]);
    }
}
