<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResepJadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'resep_makanan_id',
        'nomor_menu',
        'waktu_makan',
    ];

    public function resepMakanan()
    {
        return $this->belongsTo(ResepMakanan::class);
    }
}
