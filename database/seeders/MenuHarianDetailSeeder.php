<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * MenuHarianDetailSeeder
 *
 * Mengisi detail menu berdasarkan data jadwal 11 menu.
 * Pola penjadwalan:
 * - Menu 1  → tanggal  1, 11, 21
 * - Menu 2  → tanggal  2, 12, 22
 * - Menu 3  → tanggal  3, 13, 23
 * - Menu 4  → tanggal  4, 14, 24
 * - Menu 5  → tanggal  5, 15, 25
 * - Menu 6  → tanggal  6, 16, 26
 * - Menu 7  → tanggal  7, 17, 27
 * - Menu 8  → tanggal  8, 18, 28
 * - Menu 9  → tanggal  9, 19, 29
 * - Menu 10 → tanggal 10, 20, 30
 * - Menu 11 → tanggal 31
 *
 * ID menu_harian:
 * - nomor_menu=1, pagi  → id=1
 * - nomor_menu=1, siang → id=2
 * - nomor_menu=1, sore  → id=3
 * - nomor_menu=2, pagi  → id=4
 * - nomor_menu=2, siang → id=5
 * - nomor_menu=2, sore  → id=6
 * - dst... (setiap menu 3 baris, pagi=index*3-2, siang=index*3-1, sore=index*3)
 *
 * Referensi ID resep:
 * - Nasi Putih       = 1  (karbo)
 * - Bubur            = 2  (karbo)
 * Lauk Hewani:
 * - Telur Bumbu Kare      = 3
 * - Botok Daging          = 4
 * - Bali Ayam             = 5
 * - Telur Ceplok          = 6
 * - Soto Daging           = 7
 * - Pepes Ayam            = 8
 * - Bali Telur            = 9
 * - Ayam Kentucky         = 10
 * - Rolade Daging         = 11
 * - Omelet Sayur          = 12
 * - Sambal Goreng Daging  = 13
 * - Ayam Kecap            = 14
 * - Telur Bumbu Kemangi   = 15
 * - Perkedel Daging       = 16
 * - Ayam Bakar Bumbu Merah= 17
 * - Telur Ceplok(2)       = 18
 * - Soto Ayam+Telur Puyuh = 19
 * - Nugget Ayam           = 20
 * - Telur Bumbu Semur     = 21
 * - Ayam Goreng           = 22
 * - Bakso Daging          = 23
 * - Dadar Cetak           = 24
 * - Ayam Teriyaki         = 25
 * - Bakso Telur           = 26
 * - Telur Asam Manis      = 27
 * - Asem-asem Daging      = 28
 * - Rolade Ayam           = 29
 * - Telur Ceplok(3)       = 30
 * - Ayam Bumbu Kemangi    = 31
 * - Ayam Bakar Bumbu Sate = 32
 * - Omelet Sayuran        = 33
 * - Rawon Daging          = 34
 * Lauk Nabati:
 * - Tempe Goreng           = 35
 * - Tahu Goreng            = 36
 * - Perkedel Tempe         = 37
 * - Tahu Bumbu Semur       = 38
 * - Kering Tempe           = 39
 * - Tahu Gimbal            = 40
 * - Rolade Tahu            = 41
 * - Tempe Kecap            = 42
 * - Tahu Kuning            = 43
 * - Tempe Bumbu Opor       = 44
 * - Orek Tahu              = 45
 * - Tempe Mendoan          = 46
 * - Bali Tempe             = 47
 * - Tahu Kecap             = 48
 * - Tempe Asam Manis       = 49
 * - Tahu Goreng(2)         = 50
 * - Pepes Tahu             = 51
 * - Perkedel Tempe(2)      = 52
 * - Tempe Bumbu Kuning     = 53
 * - Sambal Goreng Tempe    = 54
 * - Tahu Fantasi           = 55
 * - Tempe Kecap(2)         = 56
 * - Tempe Mendoan(2)       = 57
 * - Perkedel Tahu          = 58
 * - Tahu Asam Manis        = 59
 * - Tempe Goreng(2)        = 60
 * - Semur Tahu             = 61
 * - Bali Tahu              = 62
 * Sayur:
 * - Tumis Kacang Panjang + Wortel               = 63
 * - Sayur Menir Bayam + Labu + Jagung           = 64
 * - Sop Wortel + Buncis + Kol                   = 65
 * - Cah Sawi Putih + Wortel + Bakso             = 66
 * - Toge + Wortel                               = 67
 * - Sayur Asem Jakarta                          = 68
 * - Tumis Toge + Kacang Panjang                 = 69
 * - Sop Oyong + Wortel                          = 70
 * - Kare Sayuran (Wortel + Buncis)              = 71
 * - Tumis Labu Siam + Wortel                    = 72
 * - Sayur Bening Bayam + Labu                   = 73
 * - Asem-asem Buncis + Wortel                   = 74
 * - Sop Wortel + Kembang Kol + Makaroni         = 75
 * - Acar Timun + Wortel                         = 76
 * - Tumis Kacang Panjang + Wortel(2)            = 77
 * - Toge + Wortel(2)                            = 78
 * - Capcay Wortel + Kol + Sawi                  = 79
 * - Sambal Goreng Manisa                        = 80
 * - Sayur Menir Bayam + Labu + Jagung(2)        = 81
 * - Cah Toge + Wortel                           = 82
 * - Sayur Bening Oyong + Bayam + Wortel         = 83
 * - Tumis Jamur Tiram + Pakcoy                  = 84
 * - Tumis Kacang Panjang + Labu                 = 85
 * - Wortel + Buncis                             = 86
 * - Tumis Pelangi                               = 87
 * - Lodeh Labu Siam + Kacang Panjang            = 88
 * - Sayur Asem Kangkung + Krai + Kubis          = 89
 * - Tumis Toge + Wortel                         = 90
 * - Toge Pendek                                 = 91
 * - Capcay Wortel + Kol + Sawi(2)               = 92
 * Snack:
 * - Kerupuk = 93
 */
class MenuHarianDetailSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menu_harian_details')->truncate();

        // Helper: hitung menu_harian_id berdasarkan nomor_menu dan waktu
        // pagi = (nomor_menu - 1) * 3 + 1
        // siang = (nomor_menu - 1) * 3 + 2
        // sore  = (nomor_menu - 1) * 3 + 3
        $mid = fn(int $nomorMenu, string $waktu): int => match ($waktu) {
            'pagi'  => ($nomorMenu - 1) * 3 + 1,
            'siang' => ($nomorMenu - 1) * 3 + 2,
            'sore'  => ($nomorMenu - 1) * 3 + 3,
        };

        $data = [
            // ================================================================
            // MENU 1 (tanggal: 1, 11, 21)
            // ================================================================
            // Pagi: Telur Bumbu Kare | Tempe Goreng | Tumis Kacang Panjang + Wortel
            ['menu_harian_id' => $mid(1, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih (karbo)
            ['menu_harian_id' => $mid(1, 'pagi'),  'resep_makanan_id' => 2],  // Telur Bumbu Kare
            ['menu_harian_id' => $mid(1, 'pagi'),  'resep_makanan_id' => 34], // Tempe Goreng
            ['menu_harian_id' => $mid(1, 'pagi'),  'resep_makanan_id' => 62], // Tumis Kacang Panjang + Wortel
            // Siang: Botok Daging | Tahu Goreng | Sayur Menir Bayam + Labu + Jagung
            ['menu_harian_id' => $mid(1, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih (karbo)
            ['menu_harian_id' => $mid(1, 'siang'), 'resep_makanan_id' => 3],  // Botok Daging
            ['menu_harian_id' => $mid(1, 'siang'), 'resep_makanan_id' => 35], // Tahu Goreng
            ['menu_harian_id' => $mid(1, 'siang'), 'resep_makanan_id' => 63], // Sayur Menir Bayam + Labu + Jagung
            // Sore: Bali Ayam | Perkedel Tempe | Sop Wortel + Buncis + Kol
            ['menu_harian_id' => $mid(1, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih (karbo)
            ['menu_harian_id' => $mid(1, 'sore'),  'resep_makanan_id' => 4],  // Bali Ayam
            ['menu_harian_id' => $mid(1, 'sore'),  'resep_makanan_id' => 36], // Perkedel Tempe
            ['menu_harian_id' => $mid(1, 'sore'),  'resep_makanan_id' => 64], // Sop Wortel + Buncis + Kol

            // ================================================================
            // MENU 2 (tanggal: 2, 12, 22)
            // ================================================================
            // Pagi: Telur Ceplok | Tahu Bumbu Semur | Cah Sawi Putih + Wortel + Bakso
            ['menu_harian_id' => $mid(2, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(2, 'pagi'),  'resep_makanan_id' => 5],  // Telur Ceplok
            ['menu_harian_id' => $mid(2, 'pagi'),  'resep_makanan_id' => 37], // Tahu Bumbu Semur
            ['menu_harian_id' => $mid(2, 'pagi'),  'resep_makanan_id' => 65], // Cah Sawi Putih + Wortel + Bakso
            // Siang: Soto Daging | Kering Tempe | Toge + Wortel
            ['menu_harian_id' => $mid(2, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(2, 'siang'), 'resep_makanan_id' => 6],  // Soto Daging
            ['menu_harian_id' => $mid(2, 'siang'), 'resep_makanan_id' => 38], // Kering Tempe
            ['menu_harian_id' => $mid(2, 'siang'), 'resep_makanan_id' => 66], // Toge + Wortel
            ['menu_harian_id' => $mid(2, 'siang'), 'resep_makanan_id' => 92], // Kerupuk
            // Sore: Pepes Ayam (Bakar) | Tahu Gimbal | Sayur Asem Jakarta
            ['menu_harian_id' => $mid(2, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(2, 'sore'),  'resep_makanan_id' => 7],  // Pepes Ayam
            ['menu_harian_id' => $mid(2, 'sore'),  'resep_makanan_id' => 39], // Tahu Gimbal
            ['menu_harian_id' => $mid(2, 'sore'),  'resep_makanan_id' => 67], // Sayur Asem Jakarta

            // ================================================================
            // MENU 3 (tanggal: 3, 13, 23)
            // ================================================================
            // Pagi: Bali Telur | Rolade Tahu | Tumis Toge + Kacang Panjang
            ['menu_harian_id' => $mid(3, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(3, 'pagi'),  'resep_makanan_id' => 8],  // Bali Telur
            ['menu_harian_id' => $mid(3, 'pagi'),  'resep_makanan_id' => 40], // Rolade Tahu
            ['menu_harian_id' => $mid(3, 'pagi'),  'resep_makanan_id' => 68], // Tumis Toge + Kacang Panjang
            // Siang: Ayam Kentucky | Tempe Kecap | Sop Oyong + Wortel
            ['menu_harian_id' => $mid(3, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(3, 'siang'), 'resep_makanan_id' => 9], // Ayam Kentucky
            ['menu_harian_id' => $mid(3, 'siang'), 'resep_makanan_id' => 41], // Tempe Kecap
            ['menu_harian_id' => $mid(3, 'siang'), 'resep_makanan_id' => 69], // Sop Oyong + Wortel
            // Sore: Rolade Daging | Tahu Kuning | Kare Sayuran (Wortel + Buncis)
            ['menu_harian_id' => $mid(3, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(3, 'sore'),  'resep_makanan_id' => 10], // Rolade Daging
            ['menu_harian_id' => $mid(3, 'sore'),  'resep_makanan_id' => 42], // Tahu Kuning
            ['menu_harian_id' => $mid(3, 'sore'),  'resep_makanan_id' => 70], // Kare Sayuran

            // ================================================================
            // MENU 4 (tanggal: 4, 14, 24)
            // ================================================================
            // Pagi: Omelet Sayur | Tempe Bumbu Opor | Tumis Labu Siam + Wortel
            ['menu_harian_id' => $mid(4, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(4, 'pagi'),  'resep_makanan_id' => 11], // Omelet Sayur
            ['menu_harian_id' => $mid(4, 'pagi'),  'resep_makanan_id' => 43], // Tempe Bumbu Opor
            ['menu_harian_id' => $mid(4, 'pagi'),  'resep_makanan_id' => 71], // Tumis Labu Siam + Wortel
            // Siang: Sambal Goreng Daging | Tahu Gimbal | Sayur Bening Bayam + Labu
            ['menu_harian_id' => $mid(4, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(4, 'siang'), 'resep_makanan_id' => 12], // Sambal Goreng Daging
            ['menu_harian_id' => $mid(4, 'siang'), 'resep_makanan_id' => 39], // Tahu Gimbal
            ['menu_harian_id' => $mid(4, 'siang'), 'resep_makanan_id' => 72], // Sayur Bening Bayam + Labu
            // Sore: Ayam Kecap | Tempe Goreng | Cah Sawi Putih + Wortel + Bakso
            ['menu_harian_id' => $mid(4, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(4, 'sore'),  'resep_makanan_id' => 13], // Ayam Kecap
            ['menu_harian_id' => $mid(4, 'sore'),  'resep_makanan_id' => 34], // Tempe Goreng
            ['menu_harian_id' => $mid(4, 'sore'),  'resep_makanan_id' => 65], // Cah Sawi Putih + Wortel + Bakso

            // ================================================================
            // MENU 5 (tanggal: 5, 15, 25)
            // ================================================================
            // Pagi: Telur Bumbu Kemangi | Tahu Fantasi | Asem-asem Buncis + Wortel
            ['menu_harian_id' => $mid(5, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(5, 'pagi'),  'resep_makanan_id' => 14], // Telur Bumbu Kemangi
            ['menu_harian_id' => $mid(5, 'pagi'),  'resep_makanan_id' => 54], // Tahu Fantasi
            ['menu_harian_id' => $mid(5, 'pagi'),  'resep_makanan_id' => 73], // Asem-asem Buncis + Wortel
            // Siang: Perkedel Daging | Orek Tahu | Sop Wortel + Kembang Kol + Makaroni
            ['menu_harian_id' => $mid(5, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(5, 'siang'), 'resep_makanan_id' => 15], // Perkedel Daging
            ['menu_harian_id' => $mid(5, 'siang'), 'resep_makanan_id' => 44], // Orek Tahu
            ['menu_harian_id' => $mid(5, 'siang'), 'resep_makanan_id' => 74], // Sop Wortel + Kembang Kol + Makaroni
            // Sore: Ayam Bakar Bumbu Merah | Tempe Mendoan | Acar Timun + Wortel
            ['menu_harian_id' => $mid(5, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(5, 'sore'),  'resep_makanan_id' => 16], // Ayam Bakar Bumbu Merah
            ['menu_harian_id' => $mid(5, 'sore'),  'resep_makanan_id' => 45], // Tempe Mendoan
            ['menu_harian_id' => $mid(5, 'sore'),  'resep_makanan_id' => 75], // Acar Timun + Wortel

            // ================================================================
            // MENU 6 (tanggal: 6, 16, 26)
            // ================================================================
            // Pagi: Telur Ceplok | Bali Tempe | Tumis Kacang Panjang + Wortel
            ['menu_harian_id' => $mid(6, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(6, 'pagi'),  'resep_makanan_id' => 17], // Telur Ceplok
            ['menu_harian_id' => $mid(6, 'pagi'),  'resep_makanan_id' => 46], // Bali Tempe
            ['menu_harian_id' => $mid(6, 'pagi'),  'resep_makanan_id' => 76], // Tumis Kacang Panjang + Wortel
            // Siang: Soto Ayam + Telur Puyuh | Tahu Kecap | Toge + Wortel
            ['menu_harian_id' => $mid(6, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(6, 'siang'), 'resep_makanan_id' => 18], // Soto Ayam + Telur Puyuh
            ['menu_harian_id' => $mid(6, 'siang'), 'resep_makanan_id' => 47], // Tahu Kecap
            ['menu_harian_id' => $mid(6, 'siang'), 'resep_makanan_id' => 77], // Toge + Wortel
            // Sore: Nugget Ayam | Tempe Asam Manis | Capcay Wortel + Kol + Sawi
            ['menu_harian_id' => $mid(6, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(6, 'sore'),  'resep_makanan_id' => 19], // Nugget Ayam
            ['menu_harian_id' => $mid(6, 'sore'),  'resep_makanan_id' => 48], // Tempe Asam Manis
            ['menu_harian_id' => $mid(6, 'sore'),  'resep_makanan_id' => 78], // Capcay Wortel + Kol + Sawi

            // ================================================================
            // MENU 7 (tanggal: 7, 17, 27)
            // ================================================================
            // Pagi: Telur Bumbu Semur | Tahu Goreng | Sambal Goreng Manisa
            ['menu_harian_id' => $mid(7, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(7, 'pagi'),  'resep_makanan_id' => 20], // Telur Bumbu Semur
            ['menu_harian_id' => $mid(7, 'pagi'),  'resep_makanan_id' => 49], // Tahu Goreng
            ['menu_harian_id' => $mid(7, 'pagi'),  'resep_makanan_id' => 79], // Sambal Goreng Manisa
            // Siang: Ayam Goreng | Pepes Tahu | Sayur Menir Bayam + Labu + Jagung
            ['menu_harian_id' => $mid(7, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(7, 'siang'), 'resep_makanan_id' => 21], // Ayam Goreng
            ['menu_harian_id' => $mid(7, 'siang'), 'resep_makanan_id' => 50], // Pepes Tahu
            ['menu_harian_id' => $mid(7, 'siang'), 'resep_makanan_id' => 80], // Sayur Menir Bayam + Labu + Jagung
            // Sore: Bakso Daging | Perkedel Tempe | Sop Wortel + Buncis + Kol
            ['menu_harian_id' => $mid(7, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(7, 'sore'),  'resep_makanan_id' => 22], // Bakso Daging
            ['menu_harian_id' => $mid(7, 'sore'),  'resep_makanan_id' => 51], // Perkedel Tempe
            ['menu_harian_id' => $mid(7, 'sore'),  'resep_makanan_id' => 64], // Sop Wortel + Buncis + Kol

            // ================================================================
            // MENU 8 (tanggal: 8, 18, 28)
            // ================================================================
            // Pagi: Dadar Cetak | Tempe Bumbu Kuning | Cah Toge + Wortel
            ['menu_harian_id' => $mid(8, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(8, 'pagi'),  'resep_makanan_id' => 23], // Dadar Cetak
            ['menu_harian_id' => $mid(8, 'pagi'),  'resep_makanan_id' => 52], // Tempe Bumbu Kuning
            ['menu_harian_id' => $mid(8, 'pagi'),  'resep_makanan_id' => 81], // Cah Toge + Wortel
            // Siang: Ayam Teriyaki | Tahu Gimbal | Sayur Bening Oyong + Bayam + Wortel
            ['menu_harian_id' => $mid(8, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(8, 'siang'), 'resep_makanan_id' => 24], // Ayam Teriyaki
            ['menu_harian_id' => $mid(8, 'siang'), 'resep_makanan_id' => 39], // Tahu Gimbal
            ['menu_harian_id' => $mid(8, 'siang'), 'resep_makanan_id' => 82], // Sayur Bening Oyong + Bayam + Wortel
            // Sore: Bakso Telur | Sambal Goreng Tempe | Tumis Jamur Tiram + Pakcoy
            ['menu_harian_id' => $mid(8, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(8, 'sore'),  'resep_makanan_id' => 25], // Bakso Telur
            ['menu_harian_id' => $mid(8, 'sore'),  'resep_makanan_id' => 53], // Sambal Goreng Tempe
            ['menu_harian_id' => $mid(8, 'sore'),  'resep_makanan_id' => 83], // Tumis Jamur Tiram + Pakcoy

            // ================================================================
            // MENU 9 (tanggal: 9, 19, 29)
            // ================================================================
            // Pagi: Telur Asam Manis | Tahu Fantasi | Tumis Kacang Panjang + Labu
            ['menu_harian_id' => $mid(9, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(9, 'pagi'),  'resep_makanan_id' => 26], // Telur Asam Manis
            ['menu_harian_id' => $mid(9, 'pagi'),  'resep_makanan_id' => 54], // Tahu Fantasi
            ['menu_harian_id' => $mid(9, 'pagi'),  'resep_makanan_id' => 84], // Tumis Kacang Panjang + Labu
            // Siang: Asem-asem Daging | Kering Tempe | Wortel + Buncis
            ['menu_harian_id' => $mid(9, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(9, 'siang'), 'resep_makanan_id' => 27], // Asem-asem Daging
            ['menu_harian_id' => $mid(9, 'siang'), 'resep_makanan_id' => 38], // Kering Tempe
            ['menu_harian_id' => $mid(9, 'siang'), 'resep_makanan_id' => 85], // Wortel + Buncis
            ['menu_harian_id' => $mid(9, 'siang'), 'resep_makanan_id' => 92], // Kerupuk
            // Sore: Rolade Ayam | Bali Tahu | Tumis Pelangi
            ['menu_harian_id' => $mid(9, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(9, 'sore'),  'resep_makanan_id' => 28], // Rolade Ayam
            ['menu_harian_id' => $mid(9, 'sore'),  'resep_makanan_id' => 61], // Bali Tahu
            ['menu_harian_id' => $mid(9, 'sore'),  'resep_makanan_id' => 86], // Tumis Pelangi

            // ================================================================
            // MENU 10 (tanggal: 10, 20, 30)
            // ================================================================
            // Pagi: Telur Ceplok | Tempe Kecap | Lodeh Labu Siam + Kacang Panjang
            ['menu_harian_id' => $mid(10, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(10, 'pagi'),  'resep_makanan_id' => 29], // Telur Ceplok
            ['menu_harian_id' => $mid(10, 'pagi'),  'resep_makanan_id' => 41], // Tempe Kecap
            ['menu_harian_id' => $mid(10, 'pagi'),  'resep_makanan_id' => 87], // Lodeh Labu Siam + Kacang Panjang
            // Siang: Ayam Bumbu Kemangi | Tempe Mendoan | Sayur Asem Kangkung + Krai + Kubis
            ['menu_harian_id' => $mid(10, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(10, 'siang'), 'resep_makanan_id' => 30], // Ayam Bumbu Kemangi
            ['menu_harian_id' => $mid(10, 'siang'), 'resep_makanan_id' => 56], // Tempe Mendoan
            ['menu_harian_id' => $mid(10, 'siang'), 'resep_makanan_id' => 88], // Sayur Asem Kangkung + Krai + Kubis
            // Sore: Ayam Bakar Bumbu Sate | Perkedel Tahu | Acar Timun + Wortel
            ['menu_harian_id' => $mid(10, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(10, 'sore'),  'resep_makanan_id' => 31], // Ayam Bakar Bumbu Sate
            ['menu_harian_id' => $mid(10, 'sore'),  'resep_makanan_id' => 57], // Perkedel Tahu
            ['menu_harian_id' => $mid(10, 'sore'),  'resep_makanan_id' => 75], // Acar Timun + Wortel

            // ================================================================
            // MENU 11 (tanggal: 31)
            // ================================================================
            // Pagi: Omelet Sayuran | Tahu Asam Manis | Tumis Toge + Wortel
            ['menu_harian_id' => $mid(11, 'pagi'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(11, 'pagi'),  'resep_makanan_id' => 32], // Omelet Sayuran
            ['menu_harian_id' => $mid(11, 'pagi'),  'resep_makanan_id' => 58], // Tahu Asam Manis
            ['menu_harian_id' => $mid(11, 'pagi'),  'resep_makanan_id' => 89], // Tumis Toge + Wortel
            // Siang: Rawon Daging | Tempe Goreng | Toge Pendek
            ['menu_harian_id' => $mid(11, 'siang'), 'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(11, 'siang'), 'resep_makanan_id' => 33], // Rawon Daging
            ['menu_harian_id' => $mid(11, 'siang'), 'resep_makanan_id' => 59], // Tempe Goreng
            ['menu_harian_id' => $mid(11, 'siang'), 'resep_makanan_id' => 90], // Toge Pendek
            ['menu_harian_id' => $mid(11, 'siang'), 'resep_makanan_id' => 92], // Kerupuk
            // Sore: Ayam Goreng | Semur Tahu | Capcay Wortel + Kol + Sawi
            ['menu_harian_id' => $mid(11, 'sore'),  'resep_makanan_id' => 1],  // Nasi Putih
            ['menu_harian_id' => $mid(11, 'sore'),  'resep_makanan_id' => 21], // Ayam Goreng
            ['menu_harian_id' => $mid(11, 'sore'),  'resep_makanan_id' => 60], // Semur Tahu
            ['menu_harian_id' => $mid(11, 'sore'),  'resep_makanan_id' => 91], // Capcay Wortel + Kol + Sawi
        ];

        DB::table('menu_harian_details')->insert($data);
    }
}