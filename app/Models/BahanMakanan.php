<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanMakanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bahan',
        'kategori',
        'jenis',
        'bahan_induk_id',
    ];

    /**
     * Relasi ke bahan induk (komposisi dasar)
     */
    public function bahanInduk()
    {
        return $this->belongsTo(BahanMakanan::class, 'bahan_induk_id');
    }

    /**
     * Relasi ke bahan turunannya
     */
    public function bahanTurunan()
    {
        return $this->hasMany(BahanMakanan::class, 'bahan_induk_id');
    }

    /**
     * Get the komposisi resep for the bahan makanan.
     */
    public function komposisiResep(): HasMany
    {
        return $this->hasMany(KomposisiResep::class);
    }

    /**
     * Get the alergi for the bahan makanan.
     */
    public function alergi(): HasMany
    {
        return $this->hasMany(Alergi::class);
    }

    /**
     * Dapatkan substitusi untuk bahan ini (bahan asal)
     */
    public function substitusiDari(): HasMany
    {
        return $this->hasMany(BahanSubstitusi::class, 'bahan_asal_id');
    }

    /**
     * Dapatkan bahan yang bisa menggantikan bahan ini (bahan substitusi)
     */
    public function substitusiUntuk(): HasMany
    {
        return $this->hasMany(BahanSubstitusi::class, 'bahan_substitusi_id');
    }

    /**
     * Get the nutrisi bahan for this bahan makanan.
     */
    public function nutrisiBahan()
    {
        return $this->hasOne(NutrisiBahan::class);
    }
}
