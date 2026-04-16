<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AturanDiet extends Model
{
    use HasFactory;

    protected $fillable = [
        'diet_id',
        'nutrisi',
        'tipe',
        'nilai',
    ];

    /**
     * Get the jenis diet that owns the aturan diet.
     */
    public function diet(): BelongsTo
    {
        return $this->belongsTo(JenisDiet::class, 'diet_id');
    }
}
