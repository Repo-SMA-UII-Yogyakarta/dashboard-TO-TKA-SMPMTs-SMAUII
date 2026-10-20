<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class JadwalTo extends Model
{
    use HasFactory;

    protected $table = 'jadwal_tos';

    protected $fillable = [
        'tahun',
        'batch',
        'nama_sesi',
        'sesi_waktu',
        'link_cbt_asal',
        'link_cbt_direct',
        'tanggal_pelaksanaan',
        'keterangan',
        'file_pembahasan',
        'link_pembahasan',
        'is_active',
        'is_nilai_active',
        'nilai_released_at',
        'is_pembahasan_active',
        'pembahasan_released_at',
    ];

    protected $casts = [
        'tanggal_pelaksanaan'    => 'date',
        'is_active'              => 'boolean',
        'is_nilai_active'        => 'boolean',
        'nilai_released_at'      => 'datetime',
        'is_pembahasan_active'   => 'boolean',
        'pembahasan_released_at' => 'datetime',
    ];

    public function isNilaiAvailable(): bool
    {
        if (!$this->is_nilai_active) return false;
        if (is_null($this->nilai_released_at)) return true;
        return now()->greaterThanOrEqualTo($this->nilai_released_at);
    }

    public function isPembahasanAvailable(): bool
    {
        if (!$this->is_pembahasan_active) return false;
        if (is_null($this->pembahasan_released_at)) return true;
        return now()->greaterThanOrEqualTo($this->pembahasan_released_at);
    }

    /**
     * Label representasi untuk dropdown (Tahun - Batch)
     */
    public function getLabelAttribute(): string
    {
        return "{$this->tahun} - {$this->batch}" . ($this->nama_sesi ? " ({$this->nama_sesi})" : '');
    }

    /**
     * Relasi Many-to-Many ke Peserta yang terdaftar di jadwal/batch ini
     */
    public function pesertas(): BelongsToMany
    {
        return $this->belongsToMany(Peserta::class, 'peserta_jadwal_to')
                    ->withTimestamps();
    }

    /**
     * Relasi ke Data Nilai dalam Batch Ini
     */
    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class, 'jadwal_to_id');
    }
}
