<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('pesertas')->cascadeOnDelete();
            $table->decimal('skor_total', 6, 2)->default(0.00);
            $table->integer('peringkat')->nullable();
            $table->json('rincian_skor')->nullable(); // {'penalaran': 80, 'literasi_indo': 85, 'literasi_inggris': 90, 'numerasi': 75}
            $table->string('status')->nullable();     // Sangat Baik, Baik, dsb.
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('nilais');
    }
};
