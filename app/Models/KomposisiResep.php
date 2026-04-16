<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KomposisiResep extends Model
{
    use HasFactory;

    protected $fillable = [
        'resep_makanan_id',
        'bahan_makanan_id',
        'jumlah',
        'satuan',
    ];

    /**
     * Get the resep makanan that owns the komposisi resep.
     */
    public function resepMakanan(): BelongsTo
    {
        return $this->belongsTo(ResepMakanan::class);
    }

    /**
     * Get the bahan makanan that owns the komposisi resep.
     */
    public function bahanMakanan(): BelongsTo
    {
        return $this->belongsTo(BahanMakanan::class);
    }
}
