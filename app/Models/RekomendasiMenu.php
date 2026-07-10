<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RekomendasiMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'pasien_id',
        'menu_harian_id',
        'skor',
        'status',
        'tanggal_generate',
        'catatan',
    ];

    /**
     * Get the pasien that owns the rekomendasi menu.
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    /**
     * Get the menu harian that owns the rekomendasi menu.
     */
    public function menuHarian(): BelongsTo
    {
        return $this->belongsTo(MenuHarian::class);
    }

    /**
     * Get the rekomendasi menu details for the rekomendasi menu.
     */
    public function rekomendasiMenuDetails(): HasMany
    {
        return $this->hasMany(RekomendasiMenuDetail::class);
    }
}
