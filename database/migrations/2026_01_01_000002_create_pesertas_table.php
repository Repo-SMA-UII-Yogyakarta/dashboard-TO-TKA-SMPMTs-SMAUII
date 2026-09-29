<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pesertas', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique()->index(); // Akun CBT (Kunci unik Upsert)
            $table->string('password');                   // Password CBT yang dicetak di kartu
            $table->string('nama');
            $table->string('sekolah_asal')->nullable();
            $table->date('tanggal_lahir')->index();        // Autentikasi Step 2
            $table->string('sesi_waktu')->nullable();      // Jadwal Ujian
            $table->string('link_soal')->nullable();       // Link Ujian CBT
            $table->string('nomor_peserta')->nullable()->unique();
            $table->string('ruangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('pesertas');
    }
};
