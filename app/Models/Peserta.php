<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Peserta extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'jadwal_to_id',
        'username',
        'password',
        'nama',
        'sekolah_asal',
        'tanggal_lahir',
        'link_soal',
        'nomor_peserta',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relasi Many-to-Many ke Jadwal TO
     */
    public function jadwalTos(): BelongsToMany
    {
        return $this->belongsToMany(JadwalTo::class, 'peserta_jadwal_to')
                    ->withTimestamps();
    }

    /**
     * Relasi Fallback Single Jadwal TO (Kompatibilitas existing)
     */
    public function jadwalTo(): BelongsTo
    {
        return $this->belongsTo(JadwalTo::class, 'jadwal_to_id');
    }

    /**
     * Relasi Banyak Nilai
     */
    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class, 'peserta_id');
    }

    /**
     * Helper Nilai per Jadwal Spesifik (STRICT BATCH ISOLATION)
     * Mengambil nilai khusus untuk batch yang dipilih.
     * JANGAN PERNAH fallback ke jadwal lain jika nilai batch ini belum ada!
     */
    public function nilaiPerJadwal(?int $jadwalToId = null)
    {
        if (!$jadwalToId) {
            $jadwalToId = $this->jadwal_to_id;
        }

        if (!$jadwalToId) {
            return null;
        }

        return $this->nilais()->where('jadwal_to_id', $jadwalToId)->first();
    }

    /**
     * Relasi ke data Nilai Ujian (Single / fallback)
     */
    public function nilai(): HasOne
    {
        return $this->hasOne(Nilai::class, 'peserta_id');
    }
}
