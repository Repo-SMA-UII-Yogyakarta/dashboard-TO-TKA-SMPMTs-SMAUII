<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jadwal_tos', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 20);            // Contoh: '2026/2027' atau '2026'
            $table->string('batch', 50);            // Contoh: 'Batch 1', 'Gelombang 1'
            $table->string('nama_sesi')->nullable(); // Contoh: 'Try Out Akbar SMP/MTs Se-DIY'
            $table->date('tanggal_pelaksanaan')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_tos');
    }
};
