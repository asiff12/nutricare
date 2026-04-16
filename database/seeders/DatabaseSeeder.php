<?php

namespace Database\Seeders;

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
            PasienSeeder::class,
            JenisDietSeeder::class,
            DietPasienSeeder::class,
            AturanDietSeeder::class,
            BahanMakananSeeder::class,
            ResepMakananSeeder::class,
            AlergiSeeder::class,
            KomposisiResepSeeder::class,
            KebutuhanGiziSeeder::class,
            NutrisiResepSeeder::class,
            MenuHarianSeeder::class,
            MenuHarianDetailSeeder::class,
        ]);
    }
}
