<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DietPasien extends Model
{
    use HasFactory;

    protected $fillable = [
        'pasien_id',
        'jenis_diet_id',
    ];

    /**
     * Get the pasien that owns the diet pasien.
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    /**
     * Get the jenis diet that owns the diet pasien.
     */
    public function jenisDiet(): BelongsTo
    {
        return $this->belongsTo(JenisDiet::class);
    }

    /**
     * Get the aturan diet for the diet pasien.
     */
    public function aturanDiet(): HasMany
    {
        return $this->hasMany(AturanDiet::class);
    }
}
