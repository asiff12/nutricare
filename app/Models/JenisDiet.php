<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisDiet extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_diet',
    ];

    /**
     * Get the diet pasien for the jenis diet.
     */
    public function dietPasien(): HasMany
    {
        return $this->hasMany(DietPasien::class);
    }

    /**
     * Get the aturan diet for the jenis diet.
     */
    public function aturanDiet(): HasMany
    {
        return $this->hasMany(AturanDiet::class, 'diet_id');
    }
}
