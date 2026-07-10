<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pasien extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_rm',
        'nama',
        'umur',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_penyakit',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Get the diet pasien for the pasien.
     */
    public function dietPasien(): HasMany
    {
        return $this->hasMany(DietPasien::class);
    }

    /**
     * Get the alergi for the pasien.
     */
    public function alergi(): HasMany
    {
        return $this->hasMany(Alergi::class);
    }

    /**
     * Get the rekomendasi menu for the pasien.
     */
    public function rekomendasiMenu(): HasMany
    {
        return $this->hasMany(RekomendasiMenu::class);
    }

    /**
     * Get the kebutuhan gizi pasien for the pasien.
     */
    public function kebutuhanGizi(): HasOne
    {
        return $this->hasOne(KebutuhanGiziPasien::class);
    }
}
