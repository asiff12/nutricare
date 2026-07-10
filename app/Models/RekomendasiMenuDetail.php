<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekomendasiMenuDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'rekomendasi_menu_id',
        'resep_makanan_id',
        'resep_original_id',
        'is_substituted',
        'waktu_makan',
        'kategori_masak',
        'status',
        'catatan',
        'skor',
        'substitusi_data',
    ];

    /**
     * Get the rekomendasi menu that owns the detail.
     */
    public function rekomendasiMenu(): BelongsTo
    {
        return $this->belongsTo(RekomendasiMenu::class);
    }

    /**
     * Get the resep makanan (current/substituted recipe).
     */
    public function resepMakanan(): BelongsTo
    {
        return $this->belongsTo(ResepMakanan::class, 'resep_makanan_id');
    }

    /**
     * Get the original resep makanan (before substitution).
     */
    public function resepOriginal(): BelongsTo
    {
        return $this->belongsTo(ResepMakanan::class, 'resep_original_id');
    }

    /**
     * Get issues related to this menu detail.
     */
    public function issues()
    {
        return $this->hasMany(RekomendasiMenuIssue::class, 'rekomendasi_menu_detail_id');
    }

    /**
     * Check if this menu detail has any pending issues.
     */
    public function hasPendingIssues()
    {
        return $this->issues()->whereIn('status', ['pending', 'perlu_penanganan'])->exists();
    }
}
