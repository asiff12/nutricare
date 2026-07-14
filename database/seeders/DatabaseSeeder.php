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
            UserSeeder::class,
            JenisDietSeeder::class,
            AturanDietSeeder::class,
            BahanMakananSeeder::class,
            NutrisiBahanSeeder::class,
            ResepMakananSeeder::class,
            ResepJadwalSeeder::class,
            KomposisiResepSeeder::class,
            BahanSubstitusiSeeder::class,
            BahanSubstitusiNormalizeSeeder::class,
            NutrisiResepSeeder::class,
            MenuHarianSeeder::class,
            MenuHarianDetailSeeder::class,
        ]);
    }
}
