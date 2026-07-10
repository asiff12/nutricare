# 🔄 Sistem Substitusi Bahan Dasar Menu

## Deskripsi Fitur

Fitur substitusi memungkinkan ahli gizi untuk **mengganti bahan dasar menu** ketika menu yang direkomendasikan mengandung bahan yang menyebabkan alergi pada pasien.

### Alur Kerja

1. **Identifikasi Menu Bermasalah**
   - Sistem mendeteksi menu yang mengandung bahan alergi pasien
   - Menu ditampilkan dengan status "terindikasi_alergi"

2. **Pilih Bahan Pengganti**
   - Sistem menampilkan **bahan dasar** yang bisa menggantikan bahan alergen
   - Contoh: Jika pasien alergi Telur, sistem menawarkan Ayam, Ikan, atau Tahu sebagai pengganti

3. **Simpan Pilihan**
   - Ahli gizi memilih salah satu atau lebih bahan dasar sebagai pengganti
   - Pilihan disimpan untuk referensi menu pengganti

## Struktur Database

### Tabel `bahan_substitusi`
```sql
CREATE TABLE bahan_substitusi (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    bahan_asal_id BIGINT NOT NULL (FK to bahan_makanans),
    bahan_substitusi_id BIGINT NOT NULL (FK to bahan_makanans),
    kelompok_protein VARCHAR(255),
    keterangan TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    UNIQUE KEY (bahan_asal_id, bahan_substitusi_id)
);
```

### Kolom tambahan di `rekomendasi_menu_details`
- `substitusi_data` (JSON): Menyimpan array ID bahan dasar yang dipilih untuk substitusi

## Contoh Data

### Bahan Asal: Telur Fuyung Hai
- **Bahan Alergen**: Telur (ID: 2)
- **Pilihan Substitusi**:
  - Ayam Semur (ID: 3) - Protein Hewani
  - Ikan Masak Sarden (ID: 11) - Protein Hewani
  - Tahu Goreng (ID: 4) - Protein Nabati

Setelah substitusi, menu akan menggunakan salah satu bahan dasar di atas, bukan menu asli yang mengandung Telur.

## API Endpoints

### 1. Dapatkan Substitusi untuk Bahan Tertentu
```
GET /api/substitusi/bahan/{bahanId}
Authorization: Bearer {sanctum_token}
```

**Response:**
```json
{
  "bahan_asal": {
    "id": 2,
    "nama": "Telur"
  },
  "substitusi": [
    {
      "id": 3,
      "nama": "Ayam",
      "kelompok_protein": "Protein Hewani",
      "keterangan": "Substitusi dari Telur dengan Ayam"
    },
    {
      "id": 11,
      "nama": "Ikan",
      "kelompok_protein": "Protein Hewani",
      "keterangan": "Substitusi dari Telur dengan Ikan"
    }
  ]
}
```

### 2. Dapatkan Menu Bermasalah untuk Pasien
```
GET /api/substitusi/menu-bermasalah/{pasienId}
Authorization: Bearer {sanctum_token}
```

**Response:**
```json
{
  "pasien": {
    "id": 1,
    "nama": "Pasien A"
  },
  "menu_bermasalah": [
    {
      "id": 5,
      "menu": "Telur Fuyung Hai",
      "waktu_makan": "pagi",
      "status": "terindikasi_alergi"
    }
  ]
}
```

## Web Routes

### 1. Tampilkan Form Substitusi
```
GET /substitusi?pasien_id={pasienId}&rekomendasi_detail_id={rekomendasiDetailId}
```

### 2. Simpan Substitusi
```
POST /substitusi
Parameters:
- rekomendasi_detail_id: ID detail rekomendasi
- bahan_pilih[]: Array ID bahan yang dipilih sebagai substitusi
```

## Cara Menggunakan

### Untuk Developer/Admin

1. **Setup Database**
   ```bash
   php artisan migrate
   php artisan db:seed --class=BahanSubstituisiSeeder
   ```

2. **Akses URL Substitusi**
   ```
   http://localhost:8000/substitusi?pasien_id=1&rekomendasi_detail_id=5
   ```

### Untuk Ahli Gizi

1. Buka menu rekomendasi pasien
2. Klik tombol "Ganti Bahan" pada menu yang memiliki alergi
3. Pilih salah satu atau lebih bahan dasar dari pilihan yang tersedia
4. Klik "Simpan Substitusi"

## Model Relations

### BahanMakanan
```php
public function substitusiDari() // Bahan ini bisa menggantikan bahan apa?
public function substitusiUntuk() // Bahan apa yang bisa menggantikan ini?
```

### BahanSubstitusi
```php
public function bahanAsal() // Relasi ke bahan yang bermasalah
public function bahanSubstitusi() // Relasi ke bahan pengganti
```

## Future Enhancement

1. **Smart Substitution**: Sistem otomatis memilih bahan substitusi berdasarkan profil nutrisi pasien
2. **Substitution History**: Track riwayat substitusi per pasien
3. **Nutrition Comparison**: Bandingkan nutrisi bahan asal vs bahan pengganti
4. **Allergy Checking**: Cek apakah bahan pengganti juga menyebabkan alergi
5. **Cost Optimization**: Pertimbangkan harga dalam pemilihan bahan pengganti

## Troubleshooting

### Menu tidak muncul di form substitusi
- Pastikan menu tersebut memiliki status "terindikasi_alergi"
- Pastikan pasien memiliki data alergi yang terdaftar
- Pastikan bahan menu ada di tabel komposisi_reseps

### Pilihan substitusi kosong
- Tambahkan data ke tabel bahan_substitusi untuk bahan yang bermasalah
- Gunakan seeder: `php artisan db:seed --class=BahanSubstituisiSeeder`

### Form tidak bisa disimpan
- Pastikan minimal satu bahan dipilih
- Cek konsole browser untuk error validation
- Pastikan user memiliki role "user"

## Catatan Penting

- ⚠️ Substitusi dilakukan pada level **bahan dasar**, bukan menu
- ✅ Satu menu bisa memiliki banyak bahan alergen
- ✅ Satu bahan alergen bisa memiliki banyak pilihan substitusi
- ⚠️ Harus cek kembali apakah bahan pengganti juga alergen untuk pasien
