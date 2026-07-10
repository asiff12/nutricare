<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanSubstitusiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bahanMap = DB::table('bahan_makanans')->pluck('id', 'nama_bahan');

        $rules = [
            // Telur
            ['asal' => 'Telur', 'substitusi' => 'Daging sapi', 'keterangan' => 'Substitusi Telur dengan Daging Sapi'],
            ['asal' => 'Telur', 'substitusi' => 'Ayam', 'keterangan' => 'Substitusi Telur dengan Ayam'],
            ['asal' => 'Telur', 'substitusi' => 'Tahu', 'keterangan' => 'Substitusi Telur dengan Tahu'],
            ['asal' => 'Telur', 'substitusi' => 'Tempe', 'keterangan' => 'Substitusi Telur dengan Tempe'],
            
            // Ayam
            ['asal' => 'Ayam', 'substitusi' => 'Telur', 'keterangan' => 'Substitusi Ayam dengan Telur'],
            ['asal' => 'Ayam', 'substitusi' => 'Daging sapi', 'keterangan' => 'Substitusi Ayam dengan Daging Sapi'],
            
            // Tahu
            ['asal' => 'Tahu', 'substitusi' => 'Tempe', 'keterangan' => 'Substitusi Tahu dengan Tempe'],
            
            // Tempe
            ['asal' => 'Tempe', 'substitusi' => 'Tahu', 'keterangan' => 'Substitusi Tempe dengan Tahu'],
            
            // Daging sapi
            ['asal' => 'Daging sapi', 'substitusi' => 'Ayam', 'keterangan' => 'Substitusi Daging Sapi dengan Ayam'],
            ['asal' => 'Daging sapi', 'substitusi' => 'Telur', 'keterangan' => 'Substitusi Daging Sapi dengan Telur'],
            
            // Kangkung
            ['asal' => 'Kangkung', 'substitusi' => 'Bayam', 'keterangan' => 'Substitusi Kangkung dengan Bayam'],
            ['asal' => 'Kangkung', 'substitusi' => 'Sawi putih', 'keterangan' => 'Substitusi Kangkung dengan Sawi putih'],
            
            // Wortel
            ['asal' => 'Wortel', 'substitusi' => 'Labu siam', 'keterangan' => 'Substitusi Wortel dengan Labu siam'],
            ['asal' => 'Wortel', 'substitusi' => 'Buncis', 'keterangan' => 'Substitusi Wortel dengan Buncis'],
            
            // Paprika/Manisa
            ['asal' => 'Paprika/Manisa', 'substitusi' => 'Wortel', 'keterangan' => 'Substitusi Paprika/Manisa dengan Wortel'],
            ['asal' => 'Paprika/Manisa', 'substitusi' => 'Labu siam', 'keterangan' => 'Substitusi Paprika/Manisa dengan Labu siam'],
            ['asal' => 'Paprika/Manisa', 'substitusi' => 'Buncis', 'keterangan' => 'Substitusi Paprika/Manisa dengan Buncis'],
            
            // Tomat
            ['asal' => 'Tomat', 'substitusi' => 'Wortel', 'keterangan' => 'Substitusi Tomat dengan Wortel'],
            
            // Pisang
            ['asal' => 'Pisang', 'substitusi' => 'Pepaya', 'keterangan' => 'Substitusi Pisang dengan Pepaya'],
            ['asal' => 'Pisang', 'substitusi' => 'Semangka', 'keterangan' => 'Substitusi Pisang dengan Semangka'],
        ];

        DB::table('bahan_substitusi')->truncate();

        foreach ($rules as $rule) {
            $asalId = $bahanMap[$rule['asal']] ?? null;
            $subId = $bahanMap[$rule['substitusi']] ?? null;

            if ($asalId && $subId) {
                DB::table('bahan_substitusi')->insert([
                    'bahan_asal_id' => $asalId,
                    'bahan_substitusi_id' => $subId,
                    'kelompok_protein' => '', // Will be fixed by BahanSubstitusiNormalizeSeeder
                    'keterangan' => $rule['keterangan'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
