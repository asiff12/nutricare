<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NutrisiBahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nutrisi_bahans')->truncate();

        $data = [
            ['bahan_makanan_id' => 1, 'nama' => 'Beras', 'kelompok_protein' => 'Karbo', 'kalori' => 130.0, 'protein' => 2.7, 'lemak' => 0.3, 'karbohidrat' => 28.0, 'gula' => 0.0, 'natrium' => 1.0, 'serat' => 0.3],
            ['bahan_makanan_id' => 2, 'nama' => 'Telur', 'kelompok_protein' => 'Protein Hewani', 'kalori' => 155.0, 'protein' => 13.0, 'lemak' => 11.0, 'karbohidrat' => 1.1, 'gula' => 0.0, 'natrium' => 124.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 3, 'nama' => 'Santan', 'kelompok_protein' => 'Lainnya', 'kalori' => 230.0, 'protein' => 2.3, 'lemak' => 23.8, 'karbohidrat' => 3.3, 'gula' => 0.0, 'natrium' => 15.0, 'serat' => 2.2],
            ['bahan_makanan_id' => 4, 'nama' => 'Minyak goreng', 'kelompok_protein' => 'Lainnya', 'kalori' => 884.0, 'protein' => 0.0, 'lemak' => 100.0, 'karbohidrat' => 0.0, 'gula' => 0.0, 'natrium' => 0.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 5, 'nama' => 'Tempe', 'kelompok_protein' => 'Protein Nabati', 'kalori' => 193.0, 'protein' => 19.0, 'lemak' => 11.0, 'karbohidrat' => 9.0, 'gula' => 0.0, 'natrium' => 9.0, 'serat' => 1.4],
            ['bahan_makanan_id' => 6, 'nama' => 'Kacang panjang', 'kelompok_protein' => 'Sayuran', 'kalori' => 47.0, 'protein' => 2.8, 'lemak' => 0.4, 'karbohidrat' => 8.3, 'gula' => 0.0, 'natrium' => 4.0, 'serat' => 1.8],
            ['bahan_makanan_id' => 7, 'nama' => 'Wortel', 'kelompok_protein' => 'Sayuran', 'kalori' => 41.0, 'protein' => 0.9, 'lemak' => 0.2, 'karbohidrat' => 10.0, 'gula' => 4.7, 'natrium' => 69.0, 'serat' => 2.8],
            ['bahan_makanan_id' => 8, 'nama' => 'Daging sapi', 'kelompok_protein' => 'Protein Hewani', 'kalori' => 250.0, 'protein' => 26.0, 'lemak' => 15.0, 'karbohidrat' => 0.0, 'gula' => 0.0, 'natrium' => 72.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 9, 'nama' => 'Kelapa parut', 'kelompok_protein' => 'Lainnya', 'kalori' => 354.0, 'protein' => 3.3, 'lemak' => 33.5, 'karbohidrat' => 15.2, 'gula' => 0.0, 'natrium' => 20.0, 'serat' => 9.0],
            ['bahan_makanan_id' => 10, 'nama' => 'Tahu', 'kelompok_protein' => 'Protein Nabati', 'kalori' => 76.0, 'protein' => 8.0, 'lemak' => 4.8, 'karbohidrat' => 1.9, 'gula' => 0.0, 'natrium' => 7.0, 'serat' => 0.3],
            ['bahan_makanan_id' => 11, 'nama' => 'Bayam', 'kelompok_protein' => 'Sayuran', 'kalori' => 23.0, 'protein' => 2.9, 'lemak' => 0.4, 'karbohidrat' => 3.6, 'gula' => 0.4, 'natrium' => 79.0, 'serat' => 2.2],
            ['bahan_makanan_id' => 12, 'nama' => 'Labu siam', 'kelompok_protein' => 'Sayuran', 'kalori' => 19.0, 'protein' => 0.8, 'lemak' => 0.1, 'karbohidrat' => 4.5, 'gula' => 0.0, 'natrium' => 2.0, 'serat' => 1.7],
            ['bahan_makanan_id' => 13, 'nama' => 'Jagung', 'kelompok_protein' => 'Karbo', 'kalori' => 86.0, 'protein' => 3.2, 'lemak' => 1.2, 'karbohidrat' => 19.0, 'gula' => 6.3, 'natrium' => 15.0, 'serat' => 2.7],
            ['bahan_makanan_id' => 14, 'nama' => 'Ayam', 'kelompok_protein' => 'Protein Hewani', 'kalori' => 239.0, 'protein' => 27.0, 'lemak' => 14.0, 'karbohidrat' => 0.0, 'gula' => 0.0, 'natrium' => 82.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 15, 'nama' => 'Kemangi', 'kelompok_protein' => 'Sayuran', 'kalori' => 22.0, 'protein' => 3.2, 'lemak' => 0.6, 'karbohidrat' => 2.7, 'gula' => 0.3, 'natrium' => 4.0, 'serat' => 1.6],
            ['bahan_makanan_id' => 16, 'nama' => 'Pakcoy', 'kelompok_protein' => 'Sayuran', 'kalori' => 13.0, 'protein' => 1.5, 'lemak' => 0.2, 'karbohidrat' => 2.2, 'gula' => 1.2, 'natrium' => 65.0, 'serat' => 1.0],
            ['bahan_makanan_id' => 17, 'nama' => 'Jamur tiram', 'kelompok_protein' => 'Sayuran', 'kalori' => 33.0, 'protein' => 3.3, 'lemak' => 0.4, 'karbohidrat' => 6.1, 'gula' => 0.0, 'natrium' => 18.0, 'serat' => 2.3],
            ['bahan_makanan_id' => 18, 'nama' => 'Bakso', 'kelompok_protein' => 'Protein Hewani', 'kalori' => 190.0, 'protein' => 11.0, 'lemak' => 10.0, 'karbohidrat' => 15.0, 'gula' => 0.0, 'natrium' => 450.0, 'serat' => 0.5],
            ['bahan_makanan_id' => 19, 'nama' => 'Sawi putih', 'kelompok_protein' => 'Sayuran', 'kalori' => 16.0, 'protein' => 1.2, 'lemak' => 0.2, 'karbohidrat' => 3.2, 'gula' => 1.4, 'natrium' => 9.0, 'serat' => 1.2],
            ['bahan_makanan_id' => 20, 'nama' => 'Buncis', 'kelompok_protein' => 'Sayuran', 'kalori' => 31.0, 'protein' => 1.8, 'lemak' => 0.1, 'karbohidrat' => 7.0, 'gula' => 3.3, 'natrium' => 6.0, 'serat' => 2.7],
            ['bahan_makanan_id' => 21, 'nama' => 'Kol', 'kelompok_protein' => 'Sayuran', 'kalori' => 25.0, 'protein' => 1.3, 'lemak' => 0.1, 'karbohidrat' => 5.8, 'gula' => 3.2, 'natrium' => 18.0, 'serat' => 2.5],
            ['bahan_makanan_id' => 22, 'nama' => 'Air kaldu', 'kelompok_protein' => 'Lainnya', 'kalori' => 7.0, 'protein' => 0.5, 'lemak' => 0.2, 'karbohidrat' => 0.5, 'gula' => 0.0, 'natrium' => 372.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 23, 'nama' => 'Kluwek', 'kelompok_protein' => 'Lainnya', 'kalori' => 170.0, 'protein' => 4.4, 'lemak' => 13.0, 'karbohidrat' => 13.0, 'gula' => 0.0, 'natrium' => 2.0, 'serat' => 3.0],
            ['bahan_makanan_id' => 24, 'nama' => 'Tauge', 'kelompok_protein' => 'Sayuran', 'kalori' => 30.0, 'protein' => 3.0, 'lemak' => 0.2, 'karbohidrat' => 5.9, 'gula' => 0.0, 'natrium' => 6.0, 'serat' => 1.8],
            ['bahan_makanan_id' => 25, 'nama' => 'Tauge pendek', 'kelompok_protein' => 'Sayuran', 'kalori' => 30.0, 'protein' => 3.0, 'lemak' => 0.2, 'karbohidrat' => 5.9, 'gula' => 0.0, 'natrium' => 6.0, 'serat' => 1.8],
            ['bahan_makanan_id' => 26, 'nama' => 'Timun', 'kelompok_protein' => 'Sayuran', 'kalori' => 15.0, 'protein' => 0.7, 'lemak' => 0.1, 'karbohidrat' => 3.6, 'gula' => 1.7, 'natrium' => 2.0, 'serat' => 0.5],
            ['bahan_makanan_id' => 27, 'nama' => 'Cuka', 'kelompok_protein' => 'Lainnya', 'kalori' => 18.0, 'protein' => 0.0, 'lemak' => 0.0, 'karbohidrat' => 0.9, 'gula' => 0.4, 'natrium' => 1.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 28, 'nama' => 'Kerupuk', 'kelompok_protein' => 'Karbo', 'kalori' => 480.0, 'protein' => 4.0, 'lemak' => 26.0, 'karbohidrat' => 60.0, 'gula' => 1.0, 'natrium' => 800.0, 'serat' => 0.5],
            ['bahan_makanan_id' => 29, 'nama' => 'Daun pisang', 'kelompok_protein' => 'Lainnya', 'kalori' => 0.0, 'protein' => 0.0, 'lemak' => 0.0, 'karbohidrat' => 0.0, 'gula' => 0.0, 'natrium' => 0.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 30, 'nama' => 'Telur puyuh', 'kelompok_protein' => 'Protein Hewani', 'kalori' => 158.0, 'protein' => 13.1, 'lemak' => 11.1, 'karbohidrat' => 0.4, 'gula' => 0.0, 'natrium' => 141.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 31, 'nama' => 'Asam jawa', 'kelompok_protein' => 'Lainnya', 'kalori' => 239.0, 'protein' => 2.8, 'lemak' => 0.6, 'karbohidrat' => 62.5, 'gula' => 38.0, 'natrium' => 28.0, 'serat' => 5.1],
            ['bahan_makanan_id' => 32, 'nama' => 'Ayam giling', 'kelompok_protein' => 'Protein Hewani', 'kalori' => 220.0, 'protein' => 25.0, 'lemak' => 13.0, 'karbohidrat' => 0.0, 'gula' => 0.0, 'natrium' => 82.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 33, 'nama' => 'Telur puyuh', 'kelompok_protein' => 'Protein Hewani', 'kalori' => 158.0, 'protein' => 13.1, 'lemak' => 11.1, 'karbohidrat' => 0.4, 'gula' => 0.0, 'natrium' => 141.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 34, 'nama' => 'Daging sapi giling', 'kelompok_protein' => 'Protein Hewani', 'kalori' => 254.0, 'protein' => 26.0, 'lemak' => 15.0, 'karbohidrat' => 0.0, 'gula' => 0.0, 'natrium' => 75.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 35, 'nama' => 'Tepung terigu', 'kelompok_protein' => 'Karbo', 'kalori' => 364.0, 'protein' => 10.3, 'lemak' => 1.0, 'karbohidrat' => 76.3, 'gula' => 0.3, 'natrium' => 5.0, 'serat' => 2.7],
            ['bahan_makanan_id' => 36, 'nama' => 'Tepung tapioka', 'kelompok_protein' => 'Karbo', 'kalori' => 362.0, 'protein' => 0.2, 'lemak' => 0.0, 'karbohidrat' => 88.7, 'gula' => 0.0, 'natrium' => 2.0, 'serat' => 0.9],
            ['bahan_makanan_id' => 37, 'nama' => 'Kacang tanah', 'kelompok_protein' => 'Protein Nabati', 'kalori' => 567.0, 'protein' => 25.8, 'lemak' => 49.2, 'karbohidrat' => 16.1, 'gula' => 4.7, 'natrium' => 18.0, 'serat' => 8.5],
            ['bahan_makanan_id' => 38, 'nama' => 'Gula merah', 'kelompok_protein' => 'Lainnya', 'kalori' => 383.0, 'protein' => 0.0, 'lemak' => 0.0, 'karbohidrat' => 98.1, 'gula' => 95.0, 'natrium' => 30.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 39, 'nama' => 'Kunyit', 'kelompok_protein' => 'Lainnya', 'kalori' => 312.0, 'protein' => 9.7, 'lemak' => 3.3, 'karbohidrat' => 67.8, 'gula' => 3.2, 'natrium' => 27.0, 'serat' => 21.1],
            ['bahan_makanan_id' => 40, 'nama' => 'Kecap manis', 'kelompok_protein' => 'Lainnya', 'kalori' => 261.0, 'protein' => 5.7, 'lemak' => 0.3, 'karbohidrat' => 58.2, 'gula' => 45.0, 'natrium' => 4516.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 41, 'nama' => 'Paprika/Manisa', 'kelompok_protein' => 'Sayuran', 'kalori' => 31.0, 'protein' => 1.0, 'lemak' => 0.3, 'karbohidrat' => 6.0, 'gula' => 4.2, 'natrium' => 2.0, 'serat' => 2.1],
            ['bahan_makanan_id' => 42, 'nama' => 'Oyong', 'kelompok_protein' => 'Sayuran', 'kalori' => 18.0, 'protein' => 1.1, 'lemak' => 0.1, 'karbohidrat' => 4.0, 'gula' => 0.0, 'natrium' => 3.0, 'serat' => 0.5],
            ['bahan_makanan_id' => 43, 'nama' => 'Sayuran campur', 'kelompok_protein' => 'Sayuran', 'kalori' => 35.0, 'protein' => 2.0, 'lemak' => 0.3, 'karbohidrat' => 7.0, 'gula' => 2.0, 'natrium' => 30.0, 'serat' => 2.5],
            ['bahan_makanan_id' => 44, 'nama' => 'Kangkung', 'kelompok_protein' => 'Sayuran', 'kalori' => 19.0, 'protein' => 2.6, 'lemak' => 0.2, 'karbohidrat' => 3.1, 'gula' => 0.0, 'natrium' => 113.0, 'serat' => 2.0],
            ['bahan_makanan_id' => 45, 'nama' => 'Krai', 'kelompok_protein' => 'Sayuran', 'kalori' => 17.0, 'protein' => 0.8, 'lemak' => 0.1, 'karbohidrat' => 3.9, 'gula' => 1.5, 'natrium' => 2.0, 'serat' => 0.9],
            ['bahan_makanan_id' => 46, 'nama' => 'Kubis', 'kelompok_protein' => 'Sayuran', 'kalori' => 25.0, 'protein' => 1.3, 'lemak' => 0.1, 'karbohidrat' => 5.8, 'gula' => 3.2, 'natrium' => 18.0, 'serat' => 2.5],
            ['bahan_makanan_id' => 47, 'nama' => 'Kembang kol', 'kelompok_protein' => 'Sayuran', 'kalori' => 25.0, 'protein' => 1.9, 'lemak' => 0.3, 'karbohidrat' => 5.0, 'gula' => 1.9, 'natrium' => 30.0, 'serat' => 2.0],
            ['bahan_makanan_id' => 48, 'nama' => 'Makaroni', 'kelompok_protein' => 'Karbo', 'kalori' => 371.0, 'protein' => 13.0, 'lemak' => 1.5, 'karbohidrat' => 74.7, 'gula' => 0.6, 'natrium' => 6.0, 'serat' => 3.2],
            ['bahan_makanan_id' => 49, 'nama' => 'Kacang tanah', 'kelompok_protein' => 'Protein Nabati', 'kalori' => 567.0, 'protein' => 25.8, 'lemak' => 49.2, 'karbohidrat' => 16.1, 'gula' => 4.7, 'natrium' => 18.0, 'serat' => 8.5],
            ['bahan_makanan_id' => 50, 'nama' => 'Daging sapi giling', 'kelompok_protein' => 'Protein Hewani', 'kalori' => 254.0, 'protein' => 26.0, 'lemak' => 15.0, 'karbohidrat' => 0.0, 'gula' => 0.0, 'natrium' => 75.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 51, 'nama' => 'Asam Manis', 'kelompok_protein' => 'Lainnya', 'kalori' => 60.0, 'protein' => 0.0, 'lemak' => 0.0, 'karbohidrat' => 15.0, 'gula' => 12.0, 'natrium' => 10.0, 'serat' => 0.0],
            ['bahan_makanan_id' => 52, 'nama' => 'Kedelai', 'kelompok_protein' => 'Protein Nabati', 'kalori' => 100.0, 'protein' => 30.0, 'lemak' => 15.0, 'karbohidrat' => 30.0, 'gula' => 5.0, 'natrium' => 10.0, 'serat' => 10.0]
        ];

        foreach ($data as &$row) {
            $row['created_at'] = now();
            $row['updated_at'] = now();
        }

        DB::table('nutrisi_bahans')->insert($data);
    }
}
