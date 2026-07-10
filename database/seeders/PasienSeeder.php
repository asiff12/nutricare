<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pasiens')->insert([
            [
                'no_rm' => 1001,
                'nama' => 'Ahmad Fauzi',
                'umur' => 45,
                'tanggal_lahir' => '1979-05-12',
                'jenis_kelamin' => 'Laki-laki',
                'nama_penyakit' => 'Diabetes Melitus',
            ],
            [
                'no_rm' => 1002,
                'nama' => 'Siti Rahma',
                'umur' => 30,
                'tanggal_lahir' => '1994-08-21',
                'jenis_kelamin' => 'Perempuan',
                'nama_penyakit' => 'Obesitas',
            ],
            [
                'no_rm' => 1003,
                'nama' => 'Budi Santoso',
                'umur' => 60,
                'tanggal_lahir' => '1964-02-10',
                'jenis_kelamin' => 'Laki-laki',
                'nama_penyakit' => 'Hipertensi',
            ],
            [
                'no_rm' => 1004,
                'nama' => 'Dewi Lestari',
                'umur' => 50,
                'tanggal_lahir' => '1974-11-03',
                'jenis_kelamin' => 'Perempuan',
                'nama_penyakit' => 'Gastritis',
            ],
            [
                'no_rm' => 1005,
                'nama' => 'Rizky Pratama',
                'umur' => 25,
                'tanggal_lahir' => '1999-01-15',
                'jenis_kelamin' => 'Laki-laki',
                'nama_penyakit' => 'Diabetes Melitus Tipe 1',
            ],
        ]);
    }
}