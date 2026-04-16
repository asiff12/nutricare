<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KebutuhanGiziPasien extends Model
{
    use HasFactory;

    protected $fillable = [
        'pasien_id',
        'kalori',
        'protein',
        'lemak',
        'karbohidrat',
        'gula',
        'natrium',
        'serat',
    ];

    /**
     * Get the pasien that owns the kebutuhan gizi pasien.
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }
}
