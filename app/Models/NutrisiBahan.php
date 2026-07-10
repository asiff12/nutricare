<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NutrisiBahan extends Model
{
    use HasFactory;

    protected $table = 'nutrisi_bahans';

    protected $fillable = [
        'bahan_makanan_id',
        'nama',
        'kelompok_protein',
        'kalori',
        'protein',
        'lemak',
        'karbohidrat',
        'gula',
        'natrium',
        'serat',
    ];

    public function bahanMakanan(): BelongsTo
    {
        return $this->belongsTo(BahanMakanan::class);
    }
}
