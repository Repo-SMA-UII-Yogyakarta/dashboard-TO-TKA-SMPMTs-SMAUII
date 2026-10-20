<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    use HasFactory;

    protected $fillable = [
        'peserta_id',
        'jadwal_to_id',
        'rincian_skor',
    ];

    protected $casts = [
        'rincian_skor' => 'array',
    ];

    /**
     * Relasi ke Jadwal TO
     */
    public function jadwalTo(): BelongsTo
    {
        return $this->belongsTo(JadwalTo::class, 'jadwal_to_id');
    }

    /**
     * Relasi balik ke Peserta
     */
    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }
}
