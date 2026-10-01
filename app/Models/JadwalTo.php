<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalTo extends Model
{
    use HasFactory;

    protected $table = 'jadwal_tos';

    protected $fillable = [
        'tahun',
        'batch',
        'nama_sesi',
        'tanggal_pelaksanaan',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'tanggal_pelaksanaan' => 'date',
        'is_active'           => 'boolean',
    ];

    /**
     * Label representasi untuk dropdown (Tahun - Batch)
     */
    public function getLabelAttribute(): string
    {
        return "{$this->tahun} - {$this->batch}" . ($this->nama_sesi ? " ({$this->nama_sesi})" : '');
    }

    /**
     * Relasi ke data Peserta yang terdaftar di jadwal/batch ini
     */
    public function pesertas(): HasMany
    {
        return $this->hasMany(Peserta::class, 'jadwal_to_id');
    }
}
