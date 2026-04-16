<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NutrisiResep extends Model
{
    use HasFactory;

    protected $fillable = [
        'resep_makanan_id',
        'kalori',
        'protein',
        'lemak',
        'karbohidrat',
        'gula',
        'natrium',
        'serat',
    ];

    /**
     * Get the resep makanan that owns the nutrisi resep.
     */
    public function resepMakanan(): BelongsTo
    {
        return $this->belongsTo(ResepMakanan::class);
    }
}
