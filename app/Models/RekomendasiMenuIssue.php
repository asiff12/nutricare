<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RekomendasiMenuIssue extends Model
{
    use HasFactory;

    protected $table = 'rekomendasi_menu_issues';

    protected $fillable = [
        'rekomendasi_menu_detail_id',
        'pasien_id',
        'jenis_masalah',
        'deskripsi',
        'aksi',
        'status',
        'catatan_ahli_gizi',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke RekomendasiMenuDetail
     */
    public function rekomendasiMenuDetail()
    {
        return $this->belongsTo(RekomendasiMenuDetail::class);
    }

    /**
     * Relasi ke Pasien
     */
    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }
}
