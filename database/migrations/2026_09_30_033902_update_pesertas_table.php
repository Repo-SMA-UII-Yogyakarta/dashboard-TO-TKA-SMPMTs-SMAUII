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
        Schema::table('pesertas', function (Blueprint $table) {
            $table->foreignId('jadwal_to_id')->nullable()->after('id')->constrained('jadwal_tos')->nullOnDelete();
            
            if (Schema::hasColumn('pesertas', 'ruangan')) {
                $table->dropColumn('ruangan');
            }
            if (Schema::hasColumn('pesertas', 'foto')) {
                $table->dropColumn('foto');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            $table->dropForeign(['jadwal_to_id']);
            $table->dropColumn('jadwal_to_id');
            $table->string('ruangan')->nullable();
        });
    }
};
