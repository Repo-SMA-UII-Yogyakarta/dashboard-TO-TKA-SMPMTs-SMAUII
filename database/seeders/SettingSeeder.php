<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['key' => 'pembahasan_enabled'],
            ['value' => '0']
        );

        Setting::updateOrCreate(
            ['key' => 'pembahasan_pdf_path'],
            ['value' => 'pembahasan/soal_pembahasan.pdf']
        );

        Setting::updateOrCreate(
            ['key' => 'nilai_published'],
            ['value' => '1'] // Default ON agar nilai bisa dilihat bila peserta punya nilai
        );

        Setting::updateOrCreate(
            ['key' => 'birthdate_verification_enabled'],
            ['value' => '1'] // Default ON (2-step verification aktif)
        );
    }
}
