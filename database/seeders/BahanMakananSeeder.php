<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanMakananSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan dulu (sesuai permintaan), lalu isi ulang.
        // Foreign key dimatikan supaya TRUNCATE/DELETE tidak gagal.
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('bahan_makanans')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // [nama_bahan, kategori, jenis]
        // jenis: lauk = bahan utama lauk pauk, sayur = sayuran,
        //        bumbu = bahan bumbu/penyedap, karbohidrat = sumber karbo, lainnya = lain-lain
        $bahanData = [
            ['Beras',               'Karbo',           'karbohidrat'],
            ['Telur',               'Protein Hewani',  'lauk'],
            ['Santan',              'Lainnya',         'bumbu'],
            ['Minyak goreng',       'Lainnya',         'bumbu'],
            ['Tempe',               'Protein Nabati',  'lauk'],
            ['Kacang panjang',      'Sayuran',         'sayur'],
            ['Wortel',              'Sayuran',         'sayur'],
            ['Daging sapi',         'Protein Hewani',  'lauk'],
            ['Kelapa parut',        'Lainnya',         'bumbu'],
            ['Tahu',                'Protein Nabati',  'lauk'],
            ['Bayam',               'Sayuran',         'sayur'],
            ['Labu siam',           'Sayuran',         'sayur'],
            ['Jagung',              'Sayuran',         'sayur'],
            ['Ayam',                'Protein Hewani',  'lauk'],
            ['Kemangi',             'Sayuran',         'sayur'],
            ['Pakcoy',              'Sayuran',         'sayur'],
            ['Jamur tiram',         'Sayuran',         'sayur'],
            ['Bakso',               'Protein Hewani',  'lauk'],
            ['Sawi putih',          'Sayuran',         'sayur'],
            ['Buncis',              'Sayuran',         'sayur'],
            ['Kol',                 'Sayuran',         'sayur'],
            ['Air kaldu',           'Lainnya',         'bumbu'],
            ['Kluwek',              'Lainnya',         'bumbu'],
            ['Tauge',               'Sayuran',         'sayur'],
            ['Tauge pendek',        'Sayuran',         'sayur'],
            ['Timun',               'Sayuran',         'sayur'],
            ['Cuka',                'Lainnya',         'bumbu'],
            ['Kerupuk',             'Lainnya',         'lainnya'],
            ['Daun pisang',         'Lainnya',         'lainnya'],
            ['Telur puyuh',         'Protein Hewani',  'lauk'],
            ['Asam jawa',           'Lainnya',         'bumbu'],
            ['Ayam giling',         'Protein Hewani',  'lauk'],
            ['Telur puyuh',         'Protein Hewani',  'lauk'],
            ['Daging sapi giling',  'Protein Hewani',  'lauk'],
            ['Tepung terigu',       'Karbo',           'bumbu'],
            ['Tepung tapioka',      'Karbo',           'bumbu'],
            ['Kacang tanah',        'Protein Nabati',  'bumbu'],
            ['Gula merah',          'Lainnya',         'bumbu'],
            ['Kunyit',              'Lainnya',         'bumbu'],
            ['Kecap manis',         'Lainnya',         'bumbu'],
            ['Paprika/Manisa',      'Sayuran',         'sayur'],
            ['Oyong',               'Sayuran',         'sayur'],
            ['Sayuran campur',      'Sayuran',         'sayur'],
            ['Kangkung',            'Sayuran',         'sayur'],
            ['Krai',                'Sayuran',         'sayur'],
            ['Kubis',               'Sayuran',         'sayur'],
            ['Kembang kol',         'Sayuran',         'sayur'],
            ['Makaroni',            'Karbo',           'karbohidrat'],
            ['Kacang tanah',        'Protein Nabati',  'bumbu'],
            ['Daging sapi giling',  'Protein Hewani',  'lauk'],
            ['Asam Manis',          'Lainnya',         'bumbu'],
            ['Kedelai',             'Protein Nabati',  'bahan_dasar'],
        ];

        $insert = [];
        $now = now();
        foreach ($bahanData as $item) {
            $insert[] = [
                'nama_bahan' => $item[0],
                'kategori'   => $item[1],
                'jenis'      => $item[2],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('bahan_makanans')->insert($insert);

        // Update bahan induk (Tahu dan Tempe berasal dari Kedelai)
        $kedelai = DB::table('bahan_makanans')->where('nama_bahan', 'Kedelai')->first();
        if ($kedelai) {
            DB::table('bahan_makanans')
                ->whereIn('nama_bahan', ['Tahu', 'Tempe'])
                ->update(['bahan_induk_id' => $kedelai->id]);
        }
    }
}

