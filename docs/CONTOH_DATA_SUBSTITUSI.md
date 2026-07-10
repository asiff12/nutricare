# 📊 Contoh Data Substitusi Bahan

## Mapping Bahan Asal & Substitusi

Berdasarkan seeder yang ada, berikut adalah substitusi yang tersedia:

### 1. Telur (ID: 2) - Alergen
| No | Bahan Pengganti | ID | Kelompok | Keterangan |
|----|-----------------|----|----------|-----------|
| 1  | Ayam | 3 | Protein Hewani | Substitusi dari Telur dengan Ayam |
| 2  | Ikan | 11 | Protein Hewani | Substitusi dari Telur dengan Ikan |
| 3  | Tahu | 4 | Protein Nabati | Substitusi dari Telur dengan Tahu |

**Contoh Skenario:**
- **Pasien A** alergi Telur
- **Menu:** Telur Fuyung Hai (mengandung Telur)
- **Status:** ⚠️ Terindikasi Alergi
- **Substitusi:** 
  - Pilih Ayam → Menu menjadi "Ayam Fuyung Hai"
  - Pilih Ikan → Menu menjadi "Ikan Fuyung Hai"
  - Pilih Tahu → Menu menjadi "Tahu Fuyung Hai"

---

### 2. Ayam (ID: 3) - Alergen
| No | Bahan Pengganti | ID | Kelompok | Keterangan |
|----|-----------------|----|----------|-----------|
| 1  | Telur | 2 | Protein Hewani | Substitusi dari Ayam dengan Telur |
| 2  | Ikan | 11 | Protein Hewani | Substitusi dari Ayam dengan Ikan |
| 3  | Tahu | 4 | Protein Nabati | Substitusi dari Ayam dengan Tahu |

**Contoh Skenario:**
- **Pasien B** alergi Ayam
- **Menu:** Ayam Semur (mengandung Ayam)
- **Status:** ⚠️ Terindikasi Alergi
- **Substitusi:**
  - Pilih Telur → Menu menjadi "Telur Semur"
  - Pilih Ikan → Menu menjadi "Ikan Semur"
  - Pilih Tahu → Menu menjadi "Tahu Semur"

---

### 3. Ikan (ID: 11) - Alergen
| No | Bahan Pengganti | ID | Kelompok | Keterangan |
|----|-----------------|----|----------|-----------|
| 1  | Ayam | 3 | Protein Hewani | Substitusi dari Ikan dengan Ayam |
| 2  | Tahu | 4 | Protein Nabati | Substitusi dari Ikan dengan Tahu |
| 3  | Telur | 2 | Protein Hewani | Substitusi dari Ikan dengan Telur |

**Contoh Skenario:**
- **Pasien C** alergi Ikan
- **Menu:** Ikan Masak Sarden (mengandung Ikan)
- **Status:** ⚠️ Terindikasi Alergi
- **Substitusi:**
  - Pilih Ayam → Menu menjadi "Ayam Masak Sarden"
  - Pilih Tahu → Menu menjadi "Tahu Masak Sarden"
  - Pilih Telur → Menu menjadi "Telur Masak Sarden"

---

### 4. Tahu (ID: 4) - Alergen atau Pengganti
| No | Bahan Pengganti | ID | Kelompok | Keterangan |
|----|-----------------|----|----------|-----------|
| 1  | Ayam | 3 | Protein Hewani | Substitusi dari Tahu dengan Ayam |
| 2  | Ikan | 11 | Protein Hewani | Substitusi dari Tahu dengan Ikan |
| 3  | Telur | 2 | Protein Hewani | Substitusi dari Tahu dengan Telur |
| 4  | Tempe | 5 | Protein Nabati | Substitusi dari Tahu dengan Tempe |

**Contoh Skenario:**
- **Pasien D** alergi Tahu
- **Menu:** Tahu Goreng (mengandung Tahu)
- **Status:** ⚠️ Terindikasi Alergi
- **Substitusi:**
  - Pilih Ayam → Menu menjadi "Ayam Goreng"
  - Pilih Ikan → Menu menjadi "Ikan Goreng"
  - Pilih Telur → Menu menjadi "Telur Goreng"
  - Pilih Tempe → Menu menjadi "Tempe Goreng"

---

### 5. Tempe (ID: 5) - Alergen atau Pengganti
| No | Bahan Pengganti | ID | Kelompok | Keterangan |
|----|-----------------|----|----------|-----------|
| 1  | Tahu | 4 | Protein Nabati | Substitusi dari Tempe dengan Tahu |

**Contoh Skenario:**
- **Pasien E** alergi Tempe
- **Menu:** Tempe Goreng (mengandung Tempe)
- **Status:** ⚠️ Terindikasi Alergi
- **Substitusi:**
  - Pilih Tahu → Menu menjadi "Tahu Goreng"

---

## 🔄 Contoh Kasus Lengkap

### Kasus: Pasien A Alergi Telur

**Data Pasien:**
```
Nama: Pasien A
ID: 1
Alergi: Telur (ID: 2)
```

**Menu yang Direkomendasikan (Hari Ini):**
```
Pagi:   Telur Fuyung Hai      ← ⚠️ Mengandung Telur (Alergen)
Siang:  Ayam Semur            ← ✓ OK
Malam:  Tahu Goreng           ← ✓ OK
```

**Deteksi Alergi:**
```
Menu "Telur Fuyung Hai" mengandung bahan:
- Telur           ← ⚠️ ALERGEN (pasien alergi Telur)
- Minyak
- Bawang
- Garam
```

**Proses Substitusi:**

1. **Akses Form:**
   ```
   GET /substitusi?pasien_id=1&rekomendasi_detail_id=5
   ```

2. **Tampilan Form:**
   ```
   Menu Bermasalah: Telur Fuyung Hai
   Waktu Makan: Pagi
   
   ❌ Bahan Bermasalah: Telur
   Kategori: Protein Hewani
   
   ✅ Pilih Bahan Pengganti:
   ☐ Ayam Semur (ID: 3) - Protein Hewani
   ☐ Ikan Masak Sarden (ID: 11) - Protein Hewani
   ☐ Tahu Goreng (ID: 4) - Protein Nabati
   
   [← Kembali] [✅ Simpan Substitusi]
   ```

3. **Ahli Gizi Memilih:**
   - ☑ Ayam Semur
   - ☑ Ikan Masak Sarden

4. **Data yang Disimpan:**
   ```
   rekomendasi_menu_details:
   - id: 5
   - is_substituted: true
   - substitusi_data: [3, 11]  ← JSON array
   - catatan: "Substitusi ke bahan dasar: Ayam, Ikan"
   ```

5. **Hasil di Dashboard:**
   ```
   ✓ Telur Fuyung Hai (Sudah Disubstitusi)
   
   Substitusi Bahan: Ayam Semur, Ikan Masak Sarden
   ```

---

## 📈 Manfaat Substitusi Berbasis Bahan Dasar

### Sebelum (Menu-based)
```
Alergi Telur
    ↓
Menu: Telur Fuyung Hai
    ↓
Ganti Menu: ??? (sulit cari menu tanpa Telur)
```

### Sesudah (Ingredient-based)
```
Alergi Telur
    ↓
Menu: Telur Fuyung Hai
    ↓
Identifikasi Bahan: Telur
    ↓
Tampilkan Pilihan Bahan:
- Ayam (Protein Hewani)
- Ikan (Protein Hewani)
- Tahu (Protein Nabati)
    ↓
Hasil: Ayam Fuyung Hai / Ikan Fuyung Hai / Tahu Fuyung Hai
```

**Keuntungan:**
✅ Lebih flexible - bisa customize nama menu
✅ Lebih cepat - langsung tampilkan pilihan
✅ Lebih smart - berbasis nutrisi (Protein Hewani ↔ Protein Hewani)
✅ Lebih scalable - easy extend dengan bahan baru

---

## 🔧 Untuk Menambah Substitusi Baru

Contoh: Ingin menambah substitusi untuk Daging Sapi (ID: XX)

1. **Insert ke database:**
   ```sql
   INSERT INTO bahan_substitusi (bahan_asal_id, bahan_substitusi_id, kelompok_protein, keterangan)
   VALUES 
   (XX, 3, 'Protein Hewani', 'Substitusi dari Sapi dengan Ayam'),
   (XX, 11, 'Protein Hewani', 'Substitusi dari Sapi dengan Ikan'),
   (XX, 4, 'Protein Nabati', 'Substitusi dari Sapi dengan Tahu');
   ```

2. **Atau update seeder:**
   - Edit `database/seeders/BahanSubstituisiSeeder.php`
   - Tambah entries baru
   - Run: `php artisan db:seed --class=BahanSubstituisiSeeder`

---

## 📋 ID Bahan Makanan (Referensi)

```
ID | Nama Bahan
---|------------------
1  | Beras
2  | Telur
3  | Ayam
4  | Tahu
5  | Tempe
6  | Sawi Putih
7  | Jeruk
8  | Kacang Merah
9  | Kangkung
10 | Lengkeng
11 | Ikan
12 | Jagung
13 | Kacang Panjang
14 | Rambutan
15 | Minyak Goreng
16 | Garam
17 | Daging Sapi
18 | Labu Siam
19 | Wortel
20 | Tomat
... dst
```

---

## ✅ Checklist Implementasi

- ✅ Database migration
- ✅ Model BahanSubstitusi
- ✅ Controller SubstitusiController
- ✅ Routes (web & API)
- ✅ View form substitusi
- ✅ Seeder data
- ⬜ (Optional) Auto-generate menu alternative
- ⬜ (Optional) Nutrition comparison
- ⬜ (Optional) Allergy validation

Ini adalah dokumentasi contoh data yang bisa digunakan untuk testing & reference.
