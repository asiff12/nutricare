<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BahanSubstitusi extends Model
{
    use HasFactory;

    protected $table = 'bahan_substitusi';

    protected $fillable = [
        'bahan_asal_id',
        'bahan_substitusi_id',
        'kelompok_protein',
        'keterangan',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke bahan asal
     */
    public function bahanAsal()
    {
        return $this->belongsTo(BahanMakanan::class, 'bahan_asal_id');
    }

    /**
     * Relasi ke bahan substitusi
     */
    public function bahanSubstitusi()
    {
        return $this->belongsTo(BahanMakanan::class, 'bahan_substitusi_id');
    }
}
