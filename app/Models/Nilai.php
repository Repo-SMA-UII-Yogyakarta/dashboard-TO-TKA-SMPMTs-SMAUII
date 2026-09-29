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
        'skor_total',
        'peringkat',
        'rincian_skor',
        'status',
    ];

    protected $casts = [
        'skor_total'   => 'float',
        'peringkat'    => 'integer',
        'rincian_skor' => 'array',
    ];

    /**
     * Relasi balik ke Peserta
     */
    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }
}
