<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ResepMakanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_resep',
        'jenis',
        'kategori_makanan',
        'cara_memasak',
        'status_aktif',
    ];

    /**
     * Get the jadwals for the resep makanan.
     */
    public function resepJadwals(): HasMany
    {
        return $this->hasMany(ResepJadwal::class);
    }

    /**
     * Get the komposisi resep for the resep makanan.
     */
    public function komposisiResep(): HasMany
    {
        return $this->hasMany(KomposisiResep::class);
    }

    /**
     * Get the menu harian detail for the resep makanan.
     */
    public function menuHarianDetail(): HasMany
    {
        return $this->hasMany(MenuHarianDetail::class);
    }

    /**
     * Get the nutrisi resep for the resep makanan.
     */
    public function nutrisiResep(): HasOne
    {
        return $this->hasOne(NutrisiResep::class);
    }

    /**
     * Get the rekomendasi menu details for the resep makanan.
     */
    public function rekomendasiMenuDetails(): HasMany
    {
        return $this->hasMany(RekomendasiMenuDetail::class);
    }

    /**
     * Cari resep alternatif yang tidak memiliki bahan alergi
     * 
     * Kriteria:
     * - Kategori makanan sama
     * - Tidak ada bahan alergi
     * - Status aktif
     * 
     * @param array $alergiBahanIds - IDs bahan alergi pasien
     * @param int $excludeResepId - ID resep yang ingin dihindari (resep alergi)
     * @return ResepMakanan|null
     */
    public function findAlternative(array $alergiBahanIds, int $excludeResepId): ?ResepMakanan
    {
        return ResepMakanan::where('kategori_makanan', $this->kategori_makanan)
            ->where('id', '!=', $excludeResepId)
            ->where('status_aktif', true)
            ->whereDoesntHave('komposisiResep', function ($query) use ($alergiBahanIds) {
                if (!empty($alergiBahanIds)) {
                    $query->whereIn('bahan_makanan_id', $alergiBahanIds);
                }
            })
            ->first();
    }
}
