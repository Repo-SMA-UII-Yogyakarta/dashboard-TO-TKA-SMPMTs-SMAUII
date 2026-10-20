<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat Tabel Pivot peserta_jadwal_to
        if (!Schema::hasTable('peserta_jadwal_to')) {
            Schema::create('peserta_jadwal_to', function (Blueprint $table) {
                $table->id();
                $table->foreignId('peserta_id')->constrained('pesertas')->cascadeOnDelete();
                $table->foreignId('jadwal_to_id')->constrained('jadwal_tos')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['peserta_id', 'jadwal_to_id'], 'peserta_jadwal_unique');
            });
        }

        // Migrasi data existing dari pesertas.jadwal_to_id ke tabel pivot
        $existingPesertas = DB::table('pesertas')->whereNotNull('jadwal_to_id')->get();
        foreach ($existingPesertas as $p) {
            DB::table('peserta_jadwal_to')->insertOrIgnore([
                'peserta_id'   => $p->id,
                'jadwal_to_id' => $p->jadwal_to_id,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        // 2. Modifikasi Tabel nilais: Tambah jadwal_to_id dan composite unique
        if (!Schema::hasColumn('nilais', 'jadwal_to_id')) {
            Schema::table('nilais', function (Blueprint $table) {
                $table->foreignId('jadwal_to_id')->nullable()->after('peserta_id')->constrained('jadwal_tos')->cascadeOnDelete();
            });
        }

        // Isi jadwal_to_id nilai existing berdasarkan pesertas.jadwal_to_id jika ada
        $existingNilais = DB::table('nilais')->whereNull('jadwal_to_id')->get();
        foreach ($existingNilais as $n) {
            $peserta = DB::table('pesertas')->where('id', $n->peserta_id)->first();
            if ($peserta && $peserta->jadwal_to_id) {
                DB::table('nilais')->where('id', $n->id)->update(['jadwal_to_id' => $peserta->jadwal_to_id]);
            }
        }

        // Pasang constraint unique (peserta_id, jadwal_to_id)
        Schema::table('nilais', function (Blueprint $table) {
            $table->unique(['peserta_id', 'jadwal_to_id'], 'nilais_peserta_jadwal_unique');
        });

        // 3. Modifikasi Tabel jadwal_tos: Tambah media pembahasan spesifik batch
        Schema::table('jadwal_tos', function (Blueprint $table) {
            if (!Schema::hasColumn('jadwal_tos', 'file_pembahasan')) {
                $table->string('file_pembahasan')->nullable()->after('keterangan');
            }
            if (!Schema::hasColumn('jadwal_tos', 'link_pembahasan')) {
                $table->string('link_pembahasan')->nullable()->after('file_pembahasan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Drop media pembahasan dari jadwal_tos
        Schema::table('jadwal_tos', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('jadwal_tos', 'link_pembahasan')) {
                $columns[] = 'link_pembahasan';
            }
            if (Schema::hasColumn('jadwal_tos', 'file_pembahasan')) {
                $columns[] = 'file_pembahasan';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });

        // 2. Rollback modifikasi tabel nilais
        if (Schema::hasTable('nilais')) {
            Schema::table('nilais', function (Blueprint $table) {
                // Drop foreign keys to avoid error 1553
                if (Schema::hasColumn('nilais', 'jadwal_to_id')) {
                    $table->dropForeign(['jadwal_to_id']);
                }
                $table->dropForeign(['peserta_id']);
            });

            Schema::table('nilais', function (Blueprint $table) {
                $table->dropUnique('nilais_peserta_jadwal_unique');
                if (Schema::hasColumn('nilais', 'jadwal_to_id')) {
                    $table->dropColumn('jadwal_to_id');
                }
                $table->foreign('peserta_id')->references('id')->on('pesertas')->cascadeOnDelete();
            });
        }

        // 3. Drop tabel pivot peserta_jadwal_to
        Schema::dropIfExists('peserta_jadwal_to');
    }
};
