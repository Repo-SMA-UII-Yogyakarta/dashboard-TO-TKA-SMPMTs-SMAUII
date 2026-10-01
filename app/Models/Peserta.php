<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'sesi_waktu',
        'link_soal',
        'nomor_peserta',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relasi ke Jadwal TO
     */
    public function jadwalTo(): BelongsTo
    {
        return $this->belongsTo(JadwalTo::class, 'jadwal_to_id');
    }

    /**
     * Relasi ke data Nilai Ujian
     */
    public function nilai(): HasOne
    {
        return $this->hasOne(Nilai::class, 'peserta_id');
    }
}
