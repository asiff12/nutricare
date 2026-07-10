# 📋 Setup & Installation Guide - Sistem Substitusi Bahan Dasar

## 1. Database Migration

Jalankan migration untuk membuat tabel baru:

```bash
cd c:\laragon\www\rs4
php artisan migrate
```

Migration yang akan berjalan:
- `2026_05_19_create_bahan_substitusi_table` - Membuat tabel bahan_substitusi
- `2026_05_19_add_substitusi_data_to_rekomendasi_menu_details` - Menambah kolom substitusi_data

## 2. Seed Data Substitusi

Populate data substitusi bahan dengan seeder:

```bash
php artisan db:seed --class=BahanSubstituisiSeeder
```

Data yang akan ditambahkan:
- Telur ↔ Ayam, Ikan, Tahu
- Ayam ↔ Telur, Ikan, Tahu
- Ikan ↔ Ayam, Tahu, Telur
- Tahu ↔ Ayam, Ikan, Telur
- Tempe ↔ Tahu

## 3. Routes (Sudah Ditambahkan)

### Web Routes
```
GET    /substitusi                    → SubstitusiController@index
POST   /substitusi                    → SubstitusiController@store
```

### API Routes
```
GET    /api/substitusi/bahan/{id}     → SubstitusiController@getSubstitusi
GET    /api/substitusi/menu-bermasalah/{pasienId} → SubstitusiController@getMenuBermasalah
```

## 4. Files yang Dibuat

### Models
- `app/Models/BahanSubstitusi.php` - Model untuk bahan substitusi

### Controllers
- `app/Http/Controllers/SubstitusiController.php` - Handler untuk substitusi

### Views
- `resources/views/substitusi/index.blade.php` - Form untuk pilih substitusi
- `resources/views/snippets/substitusi_menu_integration.blade.php` - Snippet untuk integrasi

### Database
- `database/migrations/2026_05_19_create_bahan_substitusi_table.php`
- `database/migrations/2026_05_19_add_substitusi_data_to_rekomendasi_menu_details.php`
- `database/seeders/BahanSubstituisiSeeder.php`

### Documentation
- `docs/FITUR_SUBSTITUSI_BAHAN_DASAR.md` - Dokumentasi lengkap

## 5. Update Files (Modified)

### Models
- `app/Models/BahanMakanan.php` - Tambah relations substitusiDari() dan substitusiUntuk()

### Routes
- `routes/web.php` - Tambah SubstitusiController import dan routes
- `routes/api.php` - Tambah API routes untuk substitusi

## 6. Cara Menggunakan

### Sebagai Admin/Developer

1. **Setup Database:**
   ```bash
   php artisan migrate
   php artisan db:seed --class=BahanSubstituisiSeeder
   ```

2. **Verifikasi Tabel:**
   - Buka database client (phpMyAdmin, TablePlus, dll)
   - Periksa tabel `bahan_substitusi`
   - Periksa kolom baru di `rekomendasi_menu_details` (kolom `substitusi_data`)

3. **Test API:**
   ```bash
   # Get substitusi untuk bahan ID 2 (Telur)
   curl -H "Authorization: Bearer TOKEN" \
        "http://localhost:8000/api/substitusi/bahan/2"
   
   # Get menu bermasalah untuk pasien ID 1
   curl -H "Authorization: Bearer TOKEN" \
        "http://localhost:8000/api/substitusi/menu-bermasalah/1"
   ```

### Sebagai Ahli Gizi (User)

1. **Akses Rekomendasi Menu**
   - Go to `/rekomendasi/{pasienId}`

2. **Lihat Menu Bermasalah**
   - Menu dengan alergi akan ditandai dengan "⚠️ Terindikasi Alergi"

3. **Pilih Bahan Pengganti**
   - Klik tombol "🔄 Ganti Bahan"
   - Form akan terbuka menampilkan pilihan bahan dasar
   - Pilih 1 atau lebih bahan pengganti
   - Klik "✅ Simpan Substitusi"

4. **Hasil**
   - Menu akan ditandai "✓ Sudah Disubstitusi"
   - Bahan pilihan akan ditampilkan di menu detail

## 7. Database Schema

### Tabel bahan_substitusi
```
+------------------------+----------+
| Column                 | Type     |
+------------------------+----------+
| id                     | BIGINT   |
| bahan_asal_id          | BIGINT   |FK
| bahan_substitusi_id    | BIGINT   |FK
| kelompok_protein       | VARCHAR  |
| keterangan             | TEXT     |
| created_at             | TIMESTAMP|
| updated_at             | TIMESTAMP|
+------------------------+----------+
Index: UNIQUE (bahan_asal_id, bahan_substitusi_id)
```

### Kolom Baru di rekomendasi_menu_details
```
+--------------------+------+
| Column             | Type |
+--------------------+------+
| substitusi_data    | JSON |
+--------------------+------+
```

## 8. Troubleshooting

### Error: "Table bahan_substitusi doesn't exist"
**Solution:**
```bash
php artisan migrate
```

### Error: "Column substitusi_data doesn't exist"
**Solution:**
```bash
php artisan migrate --refresh  # Jika masih development
# atau
php artisan migrate  # Jika production
```

### Data substitusi kosong
**Solution:**
```bash
php artisan db:seed --class=BahanSubstituisiSeeder
```

### Form substitusi tidak muncul saat akses /substitusi
**Penyebab:** Parameter query tidak lengkap
**Solution:** Pastikan parameter `pasien_id` dan `rekomendasi_detail_id` ada di URL

## 9. Testing Manual

### Test Case 1: Dapatkan Substitusi Bahan
1. Open `/api/substitusi/bahan/2` (Telur)
2. Verifikasi response menampilkan Ayam, Ikan, Tahu

### Test Case 2: Lihat Menu Bermasalah Pasien
1. Open `/api/substitusi/menu-bermasalah/1`
2. Verifikasi menampilkan menu dengan alergi

### Test Case 3: Form Substitusi
1. Open `/substitusi?pasien_id=1&rekomendasi_detail_id=5`
2. Verifikasi form menampilkan pilihan bahan
3. Pilih bahan → Klik Save
4. Verifikasi data tersimpan di database

## 10. Integrasi dengan Rekomendasi Detail (Optional)

Untuk menambahkan tombol "Ganti Bahan" di menu rekomendasi, gunakan snippet di:
`resources/views/snippets/substitusi_menu_integration.blade.php`

Integrasi:
1. Copy snippet ke dalam loop menu di `rekomendasi-detail.blade.php`
2. Tempatkan setelah status menu ditampilkan
3. Adjust styling sesuai theme

## 11. Next Steps

### Recommended Features
1. ✅ Automatic menu replacement setelah substitusi dipilih
2. ✅ Nutrition comparison sebelum substitusi
3. ✅ Allergy validation untuk bahan pengganti
4. ✅ Substitution history tracking
5. ✅ Cost-based substitution recommendation

### Performance Optimization
- Add database indexes untuk bahan_substitusi queries
- Cache substitusi data di Redis/memcached
- Optimize N+1 queries dalam controller

## Support

Untuk issues atau pertanyaan, lihat dokumentasi lengkap di:
`docs/FITUR_SUBSTITUSI_BAHAN_DASAR.md`
