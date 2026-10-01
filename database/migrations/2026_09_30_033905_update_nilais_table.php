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
        Schema::table('nilais', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('nilais', 'peringkat')) {
                $columnsToDrop[] = 'peringkat';
            }
            if (Schema::hasColumn('nilais', 'skor_akhir')) {
                $columnsToDrop[] = 'skor_akhir';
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
        Schema::table('nilais', function (Blueprint $table) {
            $table->integer('peringkat')->nullable();
        });
    }
};
