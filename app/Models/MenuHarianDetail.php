<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuHarianDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_harian_id',
        'resep_makanan_id',
    ];

    /**
     * Get the menu harian that owns the menu harian detail.
     */
    public function menuHarian(): BelongsTo
    {
        return $this->belongsTo(MenuHarian::class);
    }

    /**
     * Get the resep makanan that owns the menu harian detail.
     */
    public function resepMakanan(): BelongsTo
    {
        return $this->belongsTo(ResepMakanan::class);
    }
}
