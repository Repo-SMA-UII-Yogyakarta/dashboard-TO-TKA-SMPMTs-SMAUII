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
        Schema::table('jadwal_tos', function (Blueprint $table) {
            $table->string('link_cbt_asal')->nullable()->after('nama_sesi');
            $table->string('link_cbt_direct')->nullable()->after('link_cbt_asal');
            $table->boolean('is_nilai_active')->default(false);
            $table->dateTime('nilai_released_at')->nullable();
            $table->boolean('is_pembahasan_active')->default(false);
            $table->dateTime('pembahasan_released_at')->nullable();
        });

        $nilaiTable = Schema::hasTable('nilais') ? 'nilais' : 'nilai';
        Schema::table($nilaiTable, function (Blueprint $table) use ($nilaiTable) {
            $columnsToDrop = [];
            if (Schema::hasColumn($nilaiTable, 'skor_total')) {
                $columnsToDrop[] = 'skor_total';
            }
            if (Schema::hasColumn($nilaiTable, 'status')) {
                $columnsToDrop[] = 'status';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_tos', function (Blueprint $table) {
            $table->dropColumn([
                'link_cbt_asal',
                'link_cbt_direct',
                'is_nilai_active',
                'nilai_released_at',
                'is_pembahasan_active',
                'pembahasan_released_at',
            ]);
        });

        $nilaiTable = Schema::hasTable('nilais') ? 'nilais' : 'nilai';
        Schema::table($nilaiTable, function (Blueprint $table) {
            $table->decimal('skor_total', 6, 2)->nullable();
            $table->string('status')->nullable();
        });
    }
};
