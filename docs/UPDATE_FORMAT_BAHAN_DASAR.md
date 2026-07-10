# 📋 Update Sistem Substitusi - Output Format Bahan Dasar

## Perubahan Utama

### Sebelumnya (Menu-based)
```
Form menampilkan: Ayam Semur, Ikan Masak Sarden, Tahu Opor
Output: Ayam Semur
```

### Sekarang (Ingredient-based) ✨
```
Form menampilkan: Ayam, Ikan, Tahu
Output: Telur Fuyung Hai (bahan substitusi: Ikan)
```

---

## Format Output

### Single Substitution
```
Telur Fuyung Hai (bahan substitusi: Ikan)
```

### Multiple Substitutions
```
Telur Fuyung Hai (bahan substitusi: Ayam, Ikan, Tahu)
```

---

## Alur Sistem (Updated)

### Skenario: Pasien A Alergi Telur

**1. Menu Direkomendasikan**
```
Pagi: Telur Fuyung Hai ⚠️
Siang: Ayam Semur ✓
Malam: Tahu Goreng ✓
```

**2. Deteksi Bahan Alergen**
```
Menu: Telur Fuyung Hai
Bahan yang digunakan: Telur, Minyak, Bawang, Garam
Pasien alergi: Telur ← COCOK! Bahan ini adalah alergen
Status: ⚠️ Terindikasi Alergi
```

**3. Klik "Ganti Bahan"**
```
Form membuka: /substitusi?pasien_id=1&rekomendasi_detail_id=5
```

**4. Form Menampilkan Pilihan Bahan (BUKAN MENU)**
```
Bahan Alergi: Telur

Pilih bahan pengganti:
☐ Ayam          ← BAHAN DASAR (bukan "Ayam Semur")
☐ Ikan          ← BAHAN DASAR (bukan "Ikan Masak Sarden")
☐ Tahu          ← BAHAN DASAR (bukan "Tahu Opor")
```

**5. Ahli Gizi Memilih**
```
☑ Ikan
```

**6. Data Disimpan**
```
is_substituted: true
substitusi_data: [11]  ← ID Ikan
catatan: "Substitusi ke bahan dasar: Ikan"
```

**7. Output di Dashboard**
```
Pagi: Telur Fuyung Hai (bahan substitusi: Ikan) ✓
```

---

## Controller Logic (Updated)

### Index Method
```php
// Ambil substitusi untuk bahan
$substitusiOptions = BahanSubstitusi::where('bahan_asal_id', $bahanId)
    ->with('bahanSubstitusi')
    ->get();

// Extract HANYA BAHAN DASAR (nama_bahan), tanpa menu
$bahanPengganti = $substitusiOptions->map(function ($sub) {
    return [
        'id' => $sub->bahanSubstitusi->id,
        'nama' => $sub->bahanSubstitusi->nama_bahan,  ← BAHAN DASAR
        'kelompok_protein' => $sub->kelompok_protein,
    ];
})->toArray();
```

### Store Method
```php
// Ambil nama bahan dari ID yang dipilih
$bahanNames = BahanMakanan::whereIn('id', $request->bahan_pilih)
    ->pluck('nama_bahan')
    ->toArray();

// Simpan
$rekomendasiDetail->update([
    'is_substituted' => true,
    'substitusi_data' => json_encode($request->bahan_pilih),
    'catatan' => 'Substitusi ke bahan dasar: ' . implode(', ', $bahanNames),
]);
```

---

## View Integration

### Di rekomendasi-detail.blade.php

```blade
@foreach (($data['pagi'] ?? []) as $index => $item)
    @php
        $detail = $detailPagi->get($index);
        $statusDb = $detail ? $detail->status : $item['status'];
        $isSubstituted = $detail ? $detail->is_substituted : false;
    @endphp
    
    <tr>
        <td>
            <div class="flex items-center gap-2">
                @if($isSubstituted)
                    <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">✓</span>
                @endif
                
                @if($isSubstituted && $detail && $detail->substitusi_data)
                    @php
                        $bahanIds = json_decode($detail->substitusi_data, true);
                        $bahanNames = \App\Models\BahanMakanan::whereIn('id', $bahanIds)
                            ->pluck('nama_bahan')
                            ->toArray();
                    @endphp
                    {{ $item['resep'] }} <span class="text-green-600">(bahan substitusi: {{ implode(', ', $bahanNames) }})</span>
                @else
                    {{ $item['resep'] }}
                @endif
            </div>
        </td>
    </tr>
@endforeach
```

---

## Database

### rekomendasi_menu_details.substitusi_data
```json
[11]                    // Single selection
[11, 3]                 // Multiple selection
[11, 3, 4]              // Triple selection
```

### rekomendasi_menu_details.catatan
```
"Substitusi ke bahan dasar: Ikan"
"Substitusi ke bahan dasar: Ikan, Ayam, Tahu"
```

---

## Contoh Skenario Lengkap

### Input
- **Menu**: Telur Fuyung Hai (ID: 100, mengandung Telur ID: 2)
- **Pasien Alergi**: Telur (ID: 2)
- **Pilihan**: Ikan (ID: 11)

### Processing
```php
// Before
"Ayam Semur, Ikan Masak Sarden, Tahu Opor" ← MENU

// After
[11] ← ID BAHAN DASAR
"Ikan" ← NAMA BAHAN DASAR
```

### Output
```
Telur Fuyung Hai (bahan substitusi: Ikan)
```

---

## Multiple Bahan Alergen

Jika menu mengandung 2+ bahan alergen:

### Menu: Ayam Telur Goreng
```
Bahan: Ayam (ID: 3), Telur (ID: 2), Minyak
Pasien Alergi: Ayam, Telur
Bahan Bermasalah: Ayam, Telur
```

### Form
```
❌ Bahan Alergi: Ayam
Pilihan: ☐ Telur ☐ Ikan ☐ Tahu

❌ Bahan Alergi: Telur
Pilihan: ☐ Ayam ☐ Ikan ☐ Tahu
```

### Pilihan
- Ayam → Ikan (ID: 11)
- Telur → Tahu (ID: 4)

### Output
```
Ayam Telur Goreng (bahan substitusi: Ikan, Tahu)
```

---

## Files yang Diupdate

✅ `app/Http/Controllers/SubstitusiController.php`
- index() - Ambil BAHAN DASAR saja
- store() - Simpan dengan nama bahan yang benar

✅ `resources/views/substitusi/index.blade.php`
- Tampilkan BAHAN DASAR (Ayam, Ikan, Tahu)
- Bukan MENU (Ayam Semur, Ikan Masak Sarden)

✅ `resources/views/snippets/substitusi_menu_integration.blade.php`
- Format output: "Menu (bahan substitusi: bahan1, bahan2)"

---

## Testing

### Test Case 1: Single Substitution
```
Menu: Telur Fuyung Hai
Pilih: Ikan
Output: Telur Fuyung Hai (bahan substitusi: Ikan) ✓
```

### Test Case 2: Multiple Substitution
```
Menu: Telur Fuyung Hai
Pilih: Ayam, Ikan, Tahu
Output: Telur Fuyung Hai (bahan substitusi: Ayam, Ikan, Tahu) ✓
```

### Test Case 3: Multiple Allergens
```
Menu: Ayam Telur Goreng
Pilih Ayam: Ikan
Pilih Telur: Tahu
Output: Ayam Telur Goreng (bahan substitusi: Ikan, Tahu) ✓
```

---

## Keuntungan Format Baru

✅ **Lebih jelas**: Menunjukkan bahan apa yang diganti
✅ **Lebih fleksibel**: Bisa multiple selection
✅ **Lebih konsisten**: Menggunakan nama bahan, tidak tergantung nama menu
✅ **Lebih scalable**: Mudah extend ke bahan baru
✅ **Lebih informatif**: User tahu menu apa dengan bahan apa

---

## Next Steps

1. ✅ Form menampilkan bahan dasar
2. ✅ Output format "Menu (bahan substitusi: ...)"
3. ⬜ (Optional) Auto-generate menu berdasarkan bahan substitusi
4. ⬜ (Optional) Nutrition comparison
5. ⬜ (Optional) Cost-based recommendation
