<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuHarian extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'waktu_makan',
        'nomor_menu',
    ];

    /**
     * Get the menu harian detail for the menu harian.
     */
    public function menuHarianDetail(): HasMany
    {
        return $this->hasMany(MenuHarianDetail::class);
    }

    /**
     * Get the rekomendasi menu for the menu harian.
     */
    public function rekomendasiMenu(): HasMany
    {
        return $this->hasMany(RekomendasiMenu::class);
    }
}
