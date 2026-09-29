<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Peserta extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'username',
        'password',
        'nama',
        'sekolah_asal',
        'tanggal_lahir',
        'sesi_waktu',
        'link_soal',
        'nomor_peserta',
        'ruangan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relasi ke data Nilai Ujian
     */
    public function nilai(): HasOne
    {
        return $this->hasOne(Nilai::class, 'peserta_id');
    }
}
