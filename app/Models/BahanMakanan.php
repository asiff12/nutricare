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
    ];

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
}
