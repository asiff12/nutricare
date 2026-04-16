<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alergi extends Model
{
    use HasFactory;

    protected $fillable = [
        'pasien_id',
        'bahan_makanan_id',
    ];

    /**
     * Get the pasien that owns the alergi.
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    /**
     * Get the bahan makanan that owns the alergi.
     */
    public function bahanMakanan(): BelongsTo
    {
        return $this->belongsTo(BahanMakanan::class);
    }
}
