# ARCHITECTURAL PLANNING & IMPLEMENTATION ISSUE
## SISTEM INFORMASI DASHBOARD & KARTU PESERTA TO TKA SMP/MTs SMA UII

- **Status:** Ready for Implementation
- **Role:** Senior Software Architect -> Assigned to: Junior Programmer / AI Builder
- **Target Framework:** Laravel 13 (PHP 8.3+)
- **Database Engine:** MySQL 8.0+ / MariaDB 10.11+
- **Frontend Stack:** Blade Templating + Tailwind CSS 3.4+ / Vite
- **Repository:** `Rosyiii/dashboard-TO-TKA-SMPMTs-SMAUII`
- **Revision:** 1.0.0

---

## 1. Executive Summary & Arsitektur Sistem

Dokumen ini merupakan panduan implementasi komprehensif (*blueprint*) untuk membangun sistem Dashboard Kartu Peserta, Pengumuman Nilai, dan Pembahasan Try Out (TO) Tes Kemampuan Akademik (TKA) SMP/MTs di SMA UII.

Sistem dirancang dengan arsitektur **Multi-Guard Authentication** di mana sesi peserta dan sesi administrator terisolasi sepenuhnya. Modul peserta memprioritaskan kemudahan akses (*2-step verification* tanpa mengharuskan peserta mengingat password rumit), kartu peserta ramah cetak (*print-friendly*), pengecekan nilai berkondisi, serta proteksi file pembahasan. Modul admin menyediakan kontrol penuh pengelolaan data massal (*Bulk Upsert* via CSV/Excel, *Bulk Delete*, dan sakelar pembahasan).

### Diagram Alur Sistem (System Flowchart)

```mermaid
flowchart TD
    subgraph Peserta Flow
        P1[Buka Portal Peserta] --> P2[Input Username Akun CBT]
        P2 --> P3{Username Terdaftar?}
        P3 -- Tidak --> P4[Tampilkan Alert Pesan Error]
        P3 -- Ya --> P5[Konfirmasi Tanggal Lahir]
        P5 --> P6{Tanggal Lahir Sesuai?}
        P6 -- Tidak --> P7[Alert: Verifikasi Gagal]
        P6 -- Ya --> P8[Dashboard Peserta]
        P8 --> P9[Tab 1: Kartu Peserta CBT]
        P9 --> P10[Download/Cetak Kartu Polos]
        P8 --> P11[Tab 2: Cek Nilai]
        P11 --> P12{Nilai Sudah Diinput?}
        P12 -- Belum --> P13[Tombol Disabled]
        P12 -- Sudah --> P14[Tampilkan Transkrip Skor]
        P8 --> P15[Tab 3: Pembahasan Soal]
        P15 --> P16{File PDF Ada & Status ON?}
        P16 -- Tidak --> P17[Tombol Disabled / Kunci]
        P16 -- Ya --> P18[Unduh PDF Pembahasan]
    end

    subgraph Admin Flow
        A1[Akses /admin/login] --> A2[Auth Admin Guard]
        A2 --> A3[Dashboard Admin]
        A3 --> A4[Kelola Peserta & CBT]
        A4 --> A5[Manual CRUD]
        A4 --> A6[Bulk Import CSV/Excel Upsert]
        A4 --> A7[Bulk Delete Multi-Select]
        A3 --> A8[Kelola Nilai Ujian]
        A8 --> A9[Bulk Import Nilai]
        A3 --> A10[Kelola Pembahasan PDF]
        A10 --> A11[Upload PDF & Toggle Switch ON/OFF]
    end
```

---

## 2. Struktur Folder & Arsitektur Laravel 13

Berikut struktur direktori yang wajib dipatuhi oleh Junior Programmer / AI Builder agar kode modular, bersih, dan mengikuti prinsip SOLID:

```text
d:\FILE HANIF\SMA UII\Project\TKA SMP\
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── Auth/
│   │   │   │   │   └── AdminAuthController.php
│   │   │   │   ├── AdminDashboardController.php
│   │   │   │   ├── AdminPesertaController.php
│   │   │   │   ├── AdminNilaiController.php
│   │   │   │   └── AdminPembahasanController.php
│   │   │   └── Peserta/
│   │   │       ├── Auth/
│   │   │       │   └── PesertaAuthController.php
│   │   │       └── PesertaDashboardController.php
│   │   ├── Middleware/
│   │   │   ├── EnsureAdminAuthenticated.php
│   │   │   └── EnsurePesertaAuthenticated.php
│   │   └── Requests/
│   │       ├── Admin/
│   │       │   ├── StorePesertaRequest.php
│   │       │   ├── ImportPesertaRequest.php
│   │       │   ├── BulkDeletePesertaRequest.php
│   │       │   └── UploadPembahasanRequest.php
│   │       └── Peserta/
│   │           ├── CheckUsernameRequest.php
│   │           └── VerifyBirthDateRequest.php
│   ├── Models/
│   │   ├── Admin.php
│   │   ├── Peserta.php
│   │   ├── Nilai.php
│   │   └── Setting.php
│   └── Services/
│       ├── PesertaImportService.php
│       ├── NilaiImportService.php
│       └── PembahasanService.php
├── config/
│   ├── auth.php
│   └── tka.php
├── database/
│   ├── migrations/
│   │   ├── 2026_01_01_000001_create_admins_table.php
│   │   ├── 2026_01_01_000002_create_pesertas_table.php
│   │   ├── 2026_01_01_000003_create_nilais_table.php
│   │   └── 2026_01_01_000004_create_settings_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── AdminSeeder.php
│       └── SettingSeeder.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── layouts/
│       │   ├── admin.blade.php
│       │   ├── peserta.blade.php
│       │   └── print.blade.php
│       ├── admin/
│       │   ├── auth/login.blade.php
│       │   ├── dashboard.blade.php
│       │   ├── peserta/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   ├── edit.blade.php
│       │   │   └── import-modal.blade.php
│       │   ├── nilai/
│       │   │   └── index.blade.php
│       │   └── pembahasan/
│       │       └── index.blade.php
│       └── peserta/
│           ├── auth/
│           │   ├── login-step1.blade.php
│           │   └── login-step2.blade.php
│           ├── dashboard.blade.php
│           ├── tabs/
│           │   ├── _kartu.blade.php
│           │   ├── _nilai.blade.php
│           │   └── _pembahasan.blade.php
│           └── kartu-print.blade.php
├── routes/
│   ├── web.php
│   ├── admin.php
│   └── peserta.php
├── storage/
│   └── app/
│       └── public/
│           └── pembahasan/
├── tailwind.config.js
├── vite.config.js
├── Manual_Book.md
└── .gitignore
```

---

## 3. Skema Basis Data (MySQL DDL & Migrations)

### 3.1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    ADMINS ||--o{ SETTINGS : manages
    PESERTAS ||--o| NILAIS : has
    PESERTAS {
        bigint id PK
        string username UK "Username Akun CBT"
        string password "Password CBT (Plain/Decrypted for Card)"
        string nama "Nama Lengkap Siswa"
        string sekolah_asal "Nama SMP / MTs"
        date tanggal_lahir "Digunakan untuk validasi login step 2"
        string sesi_waktu "Contoh: Sesi 1 (08.00 - 10.00 WIB)"
        string link_soal "URL Ujian CBT"
        string nomor_meja "Opsional / Ruang Ujian"
        timestamps created_at_updated_at
    }
    NILAIS {
        bigint id PK
        bigint peserta_id FK
        decimal skor_total "Skor Akhir"
        integer peringkat "Peringkat Nasional / Regional"
        json rincian_skor "Penalaran, Literasi, Numerasi"
        string status_kelulusan "Lolos / Belum Lolos"
        timestamps created_at_updated_at
    }
    SETTINGS {
        bigint id PK
        string key UK "pembahasan_enabled, active_pdf_path"
        text value
        timestamps created_at_updated_at
    }
    ADMINS {
        bigint id PK
        string name
        string username UK
        string email UK
        string password
        rememberToken remember_token
        timestamps created_at_updated_at
    }
```

### 3.2. File Migrasi Database

#### `database/migrations/2026_01_01_000001_create_admins_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique()->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('admins');
    }
};
```

#### `database/migrations/2026_01_01_000002_create_pesertas_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pesertas', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique()->index(); // Akun CBT (Kunci utama Upsert)
            $table->string('password');                   // Password CBT yang akan dicetak di kartu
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
```

#### `database/migrations/2026_01_01_000003_create_nilais_table.php`
```php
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
```

#### `database/migrations/2026_01_01_000004_create_settings_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('settings');
    }
};
```

---

## 4. Design Guidelines & Konfigurasi Tailwind CSS (SMA UII Palette)

Sistem menggunakan identitas visual resmi SMA UII Yogyakarta.

### 4.1. Color Tokens Table

| Token Name | Hex Code | Deskripsi Pemakaian |
| :--- | :--- | :--- |
| `uii-blue` | `#2E3291` | **Primary Color**: Header dashboard, navbar, tombol primer, badge aktif |
| `uii-blue-dark` | `#21256E` | Hover state tombol primer, header background gradasi |
| `uii-yellow` | `#FAE62A` | **Secondary / Accent**: Accent border, badge peringatan, icon highlight |
| `uii-yellow-hover` | `#E5D21F` | Hover state untuk komponen berwarna kuning |
| `uii-gray-bg` | `#F4F6F9` | **Neutral Light Background**: Latar belakang aplikasi & kartu |
| `uii-white` | `#FFFFFF` | Background card, teks di atas warna primer |
| `uii-danger` | `#DC2626` | **State Color**: Tombol delete, notifikasi error username tidak ditemukan |
| `uii-success` | `#16A34A` | **State Color**: Tombol download kartu, badge aktif, notifikasi sukses |

### 4.2. File `tailwind.config.js`
```javascript
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'uii-blue': {
          DEFAULT: '#2E3291',
          50: '#F0F2FA',
          100: '#DCE1F4',
          500: '#2E3291',
          600: '#25297A',
          700: '#21256E',
          800: '#1A1D54',
          900: '#12143A',
        },
        'uii-yellow': {
          DEFAULT: '#FAE62A',
          400: '#FDEE62',
          500: '#FAE62A',
          600: '#E5D21F',
        },
        'uii-bg': '#F4F6F9',
        'uii-danger': '#DC2626',
        'uii-success': '#16A34A',
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      boxShadow: {
        'card-custom': '0 4px 20px -2px rgba(46, 50, 145, 0.08), 0 2px 6px -1px rgba(0, 0, 0, 0.04)',
      }
    },
  },
  plugins: [],
}
```

### 4.3. File `resources/css/app.css`
```css
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer base {
  body {
    background-color: #F4F6F9;
    color: #1F2937;
    font-family: 'Inter', sans-serif;
  }
}

@layer components {
  .btn-primary {
    @apply bg-uii-blue text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm hover:bg-uii-blue-700 transition duration-150 ease-in-out inline-flex items-center justify-center gap-2;
  }
  .btn-accent {
    @apply bg-uii-yellow text-uii-blue-900 font-bold px-4 py-2.5 rounded-lg shadow-sm hover:bg-uii-yellow-600 transition duration-150 ease-in-out inline-flex items-center justify-center gap-2;
  }
  .btn-success {
    @apply bg-uii-success text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm hover:bg-green-700 transition duration-150 ease-in-out inline-flex items-center justify-center gap-2;
  }
  .btn-danger {
    @apply bg-uii-danger text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm hover:bg-red-700 transition duration-150 ease-in-out inline-flex items-center justify-center gap-2;
  }
  .card-container {
    @apply bg-white rounded-2xl shadow-card-custom border border-gray-100 overflow-hidden;
  }
}
```

---

## 5. Alur Otentikasi & Guard (Security Specification)

### 5.1. Konfigurasi `config/auth.php`
Tambahkan guard `admin` dan `peserta`:

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],
    'peserta' => [
        'driver' => 'session',
        'provider' => 'pesertas',
    ],
],

'providers' => [
    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class,
    ],
    'pesertas' => [
        'driver' => 'eloquent',
        'model' => App\Models\Peserta::class,
    ],
],
```

### 5.2. Alur Login Peserta (2-Step Verification)

1. **Step 1 (`GET /login` -> `POST /login/step1`)**:
   - Peserta hanya menginput `username` akun CBT.
   - Controller melakukan query: `Peserta::where('username', $username)->first();`
   - **Jika Tidak Ditemukan:** Return redirect back dengan alert flash error:
     > *"Username Anda tidak ditemukan dalam server, silakan hubungi admin yang bertugas."*
   - **Jika Ditemukan:** Simpan id peserta sementara di session flash: `session(['pre_auth_username' => $peserta->username])`, lalu redirect ke `GET /login/confirm`.

2. **Step 2 (`GET /login/confirm` -> `POST /login/verify`)**:
   - Menampilkan nama peserta yang tersamar (misal: "Halo, Ahmad ****") dan form input Tanggal Lahir (Format: `YYYY-MM-DD` atau date picker).
   - Validasi: Tanggal lahir harus cocok dengan kolom `tanggal_lahir` peserta di database.
   - **Jika Tidak Cocok:** Flash error: *"Tanggal lahir verifikasi salah. Silakan coba kembali."*
   - **Jika Cocok:** Login ke guard peserta: `Auth::guard('peserta')->login($peserta);`, hapus temporary session, dan redirect ke route `peserta.dashboard`.

---

## 6. Logic & Code Snippet: Bulk Upsert, Bulk Delete, dan Pembahasan

### 6.1. Bulk Upsert via CSV / Excel (`updateOrCreate`)
Implementasi pada `app/Services/PesertaImportService.php`. Teknik ini menjamin idempotensi: bila file yang sama diunggah ulang atau terdapat data yang sudah ada, sistem hanya memperbarui kolom terkait tanpa menghasilkan *integrity constraint violation (duplicate key)*.

```php
<?php

namespace App\Services;

use App\Models\Peserta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PesertaImportService
{
    /**
     * Import peserta dari array baris data (CSV/Excel).
     *
     * @param array $rows
     * @return array [success_count, updated_count, error_count]
     */
    public function import(array $rows): array
    {
        $created = 0;
        $updated = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($rows as $index => $row) {
                // Header mapping:
                // username, password, nama, sekolah_asal, tanggal_lahir, sesi_waktu, link_soal, ruangan
                $username = trim($row['username'] ?? '');

                if (empty($username)) {
                    continue; // Skip baris kosong
                }

                // Normalisasi tanggal lahir (support format: YYYY-MM-DD atau DD/MM/YYYY)
                $tanggalLahirRaw = trim($row['tanggal_lahir'] ?? '');
                $tanggalLahir = null;
                try {
                    $tanggalLahir = Carbon::parse($tanggalLahirRaw)->format('Y-m-d');
                } catch (\Exception $e) {
                    $errors[] = "Baris " . ($index + 2) . ": Format tanggal lahir tidak valid ({$tanggalLahirRaw})";
                    continue;
                }

                // Cek apakah data sudah ada untuk counter statistik
                $exists = Peserta::where('username', $username)->exists();

                Peserta::updateOrCreate(
                    ['username' => $username], // Kunci unik pencarian
                    [
                        'password'     => trim($row['password'] ?? '123456'),
                        'nama'         => trim($row['nama'] ?? 'Tanpa Nama'),
                        'sekolah_asal' => trim($row['sekolah_asal'] ?? '-'),
                        'tanggal_lahir'=> $tanggalLahir,
                        'sesi_waktu'   => trim($row['sesi_waktu'] ?? '-'),
                        'link_soal'    => trim($row['link_soal'] ?? '#'),
                        'ruangan'      => trim($row['ruangan'] ?? '-'),
                    ]
                );

                if ($exists) {
                    $updated++;
                } else {
                    $created++;
                }
            }

            DB::commit();
            return [
                'status'  => true,
                'created' => $created,
                'updated' => $updated,
                'errors'  => $errors,
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Import Peserta Failed: ' . $e->getMessage());
            return [
                'status'  => false,
                'message' => 'Terjadi kesalahan sistem saat memproses impor: ' . $e->getMessage(),
                'errors'  => $errors,
            ];
        }
    }
}
```

### 6.2. Bulk Delete dengan Checkbox Multi-Select

Controller: `AdminPesertaController@bulkDestroy`
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPesertaController extends Controller
{
    /**
     * Hapus masal peserta terpilih
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'exists:pesertas,id',
        ]);

        DB::beginTransaction();
        try {
            $count = Peserta::whereIn('id', $validated['ids'])->delete();
            DB::commit();

            return redirect()->route('admin.peserta.index')->with('success', "Berhasil menghapus {$count} data peserta.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->route('admin.peserta.index')->with('error', 'Gagal melakukan bulk delete: ' . $e->getMessage());
        }
    }
}
```

Frontend Script (Vanilla JS di Blade Template `resources/views/admin/peserta/index.blade.php`):
```html
<form id="bulk-delete-form" action="{{ route('admin.peserta.bulk-delete') }}" method="POST">
    @csrf
    @method('DELETE')

    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            <button type="button" id="btn-bulk-delete" class="btn-danger opacity-50 cursor-not-allowed" disabled onclick="confirmBulkDelete()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Hapus Terpilih (<span id="selected-count">0</span>)
            </button>
        </div>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100 text-gray-700 text-sm">
                <th class="p-3 w-10"><input type="checkbox" id="select-all" class="rounded text-uii-blue"></th>
                <th class="p-3">Username</th>
                <th class="p-3">Nama</th>
                <th class="p-3">Sekolah</th>
                <th class="p-3">Sesi</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesertas as $item)
            <tr class="border-b hover:bg-gray-50 text-sm">
                <td class="p-3">
                    <input type="checkbox" name="ids[]" value="{{ $item->id }}" class="row-checkbox rounded text-uii-blue">
                </td>
                <td class="p-3 font-mono font-medium">{{ $item->username }}</td>
                <td class="p-3">{{ $item->nama }}</td>
                <td class="p-3">{{ $item->sekolah_asal }}</td>
                <td class="p-3">{{ $item->sesi_waktu }}</td>
                <td class="p-3 text-center">
                    <a href="{{ route('admin.peserta.edit', $item->id) }}" class="text-blue-600 hover:underline mr-2">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</form>

<script>
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    const bulkBtn = document.getElementById('btn-bulk-delete');
    const countDisplay = document.getElementById('selected-count');

    function updateBulkButton() {
        const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
        countDisplay.textContent = checkedCount;
        if (checkedCount > 0) {
            bulkBtn.disabled = false;
            bulkBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            bulkBtn.disabled = true;
            bulkBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }

    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        updateBulkButton();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkButton);
    });

    function confirmBulkDelete() {
        const count = document.querySelectorAll('.row-checkbox:checked').length;
        if (confirm(`Apakah Anda yakin ingin menghapus ${count} data peserta terpilih? Tindakan ini tidak dapat dibatalkan.`)) {
            document.getElementById('bulk-delete-form').submit();
        }
    }
</script>
```

### 6.3. Logic Tombol Pembahasan (Persyaratan Ganda: File Ada & Status Aktif)

Aturan Bisnis:
1. Tombol pembahasan di dashboard peserta **HANYA BISA DIAKTIFKAN JIKA**:
   - Status toggle admin `pembahasan_enabled` bernilai `'true'` (atau `1`) di tabel `settings` / `config('tka.pembahasan_enabled')`.
   - File fisik PDF benar-benar tersedia pada disk storage (`Storage::disk('public')->exists($filePath)`).
2. Jika salah satu kondisi tidak terpenuhi, tombol wajib tampil dalam status `disabled` dengan visual tooltip indikator yang jelas bagi peserta.

Controller Peserta:
```php
<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PesertaDashboardController extends Controller
{
    public function index()
    {
        $peserta = Auth::guard('peserta')->user()->load('nilai');

        // Pengecekan Setting dan File Pembahasan
        $isConfigEnabled = Setting::where('key', 'pembahasan_enabled')->value('value') === '1'
            || config('tka.pembahasan_enabled', false) === true;

        $pembahasanPath = Setting::where('key', 'pembahasan_pdf_path')->value('value') 
            ?? 'pembahasan/soal_pembahasan.pdf';

        $isFileExists = Storage::disk('public')->exists($pembahasanPath);

        // Status final tombol pembahasan
        $canDownloadPembahasan = $isConfigEnabled && $isFileExists;

        return view('peserta.dashboard', compact('peserta', 'canDownloadPembahasan', 'isFileExists', 'isConfigEnabled'));
    }
}
```

Blade View Snippet (`resources/views/peserta/tabs/_pembahasan.blade.php`):
```html
<div class="card-container p-6">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-uii-blue">Buku Pembahasan & Kunci Jawaban</h3>
            <p class="text-sm text-gray-500 mt-1">Unduh materi pembahasan resmi TO TKA SMP/MTs SMA UII dalam format PDF.</p>
        </div>

        <div>
            @if($canDownloadPembahasan)
                <a href="{{ route('peserta.pembahasan.download') }}" class="btn-success">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download Pembahasan (PDF)
                </a>
            @else
                <button type="button" disabled class="bg-gray-200 text-gray-400 font-semibold px-4 py-2.5 rounded-lg cursor-not-allowed inline-flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Pembahasan Belum Dibuka
                </button>
                <p class="text-xs text-red-500 mt-1 text-center md:text-right">
                    @if(!$isFileExists)
                        (Dokumen pembahasan sedang disiapkan panitia)
                    @else
                        (Akses pembahasan dinonaktifkan oleh administrator)
                    @endif
                </p>
            @endif
        </div>
    </div>
</div>
```

---

## 7. Rincian Modul Peserta (Front-End & Kartu Print)

### 7.1. Header Dashboard Peserta
- Menggunakan latar belakang resmi `#2E3291` (`bg-uii-blue`) dengan aksen list bawah `#FAE62A` (`border-b-4 border-uii-yellow`).
- Logo SMA UII di sisi kiri atas + judul: *"TRY OUT TKA SMP/MTs - SMA UII"*.
- Informasi user aktif (Nama & Asal Sekolah) dan tombol Logout Peserta di sisi kanan.

### 7.2. Tiga Tab Navigasi Utama
1. **Tab 1: Kartu Peserta**
   - Menampilkan kartu identitas peserta berbentuk card modern:
     * Nama Peserta, Nomor Peserta, Asal Sekolah
     * Akun Ujian CBT: **Username** dan **Password** (dengan tombol salin/copy cepat)
     * Sesi Ujian, Waktu Pengerjaan, dan Ruangan
     * Tombol **Mulai Ujian**: Mengarah langsung ke `link_soal`
     * Tombol **Download / Cetak Kartu**: Mengarah ke route khusus `/peserta/kartu/print` (Target `_blank`)
2. **Tab 2: Cek Nilai**
   - Status Kondisional:
     * Jika `$peserta->nilai` bernilai `null`, tab terkunci dengan tombol disabled dan pesan: *"Nilai Anda belum dipublikasikan oleh panitia. Silakan cek berkala."*
     * Jika nilai sudah masuk: Menampilkan ringkasan Skor Total, Nilai Penalaran Umum, Literasi Bahasa Indonesia, Literasi Bahasa Inggris, Numerasi, serta Peringkat.
3. **Tab 3: Pembahasan**
   - Mengikuti aturan bisnis sakelar dan ketersediaan file pada Bagian 6.3.

### 7.3. Halaman Cetak Kartu Polos (`resources/views/peserta/kartu-print.blade.php`)
- Route: `GET /peserta/kartu/print`
- Layout bersih tanpa navbar, sidebar, atau tombol aksi aplikasi.
- Dilengkapi tag CSS `@media print`:
  ```css
  @media print {
    body { background: #fff !important; }
    .no-print { display: none !important; }
  }
  ```
- Menampilkan Kop Surat Resmi SMA UII, foto/kotak foto ukuran 3x4, barcode/QR Code username, dan tanda tangan digital panitia.
- Otomatis memicu dialog cetak browser saat halaman selesai dimuat:
  ```html
  <script>
    window.addEventListener('DOMContentLoaded', () => {
      window.print();
    });
  </script>
  ```

---

## 8. Rincian Modul Admin (Back-End Dashboard)

### 8.1. Otentikasi Admin
- Endpoint khusus terpisah: `GET /admin/login` -> `POST /admin/login`
- Menggunakan username & password admin, dilindungi rate limiting (`throttle:5,1`).
- Menggunakan guard `admin` (`Auth::guard('admin')`).

### 8.2. Fitur Manajemen Data Peserta (Akun CBT)
1. **Single Create & Edit**:
   - Form input: Username CBT, Password CBT, Nama Siswa, Asal Sekolah, Tanggal Lahir (wajib format valid), Sesi Ujian, Link Soal, Ruangan.
2. **Bulk Import (CSV / Excel)**:
   - Tombol "Import Data Peserta". Membuka modal upload file (`.csv`, `.xlsx`, `.xls`).
   - Tersedia tombol "Download Template CSV".
   - Menggunakan mekanisme **Bulk Upsert** pada `PesertaImportService`.
3. **Pencarian & Filter**:
   - Filter berdasarkan asal sekolah dan sesi waktu.
   - Search bar live/instant pencarian nama atau username.
4. **Single & Bulk Delete**:
   - Tombol delete individual dengan modal konfirmasi.
   - Checkbox di setiap baris tabel + tombol "Hapus Terpilih" dengan modal konfirmasi dan penghitungan jumlah data terpilih.

### 8.3. Fitur Manajemen Nilai Ujian
- Tab/Menu khusus "Kelola Nilai".
- Admin dapat mengunggah file CSV/Excel nilai:
  * Kolom: `username`, `skor_total`, `peringkat`, `penalaran`, `literasi_indo`, `literasi_inggris`, `numerasi`, `status`.
  * Sistem otomatis mencocokkan `username` dengan ID peserta dan mengupdate/menambah record di tabel `nilais`.

### 8.4. Fitur Pengelolaan Pembahasan PDF
- Panel khusus "File Pembahasan":
  * Form upload PDF (`file_pembahasan` maksimal 20MB, mime: `pdf`). File tersimpan di `storage/app/public/pembahasan/pembahasan_soal.pdf`.
  * Preview status file (Terunggah / Belum Terunggah, Ukuran File, Terakhir Diperbarui).
  * Toggle Switch: **Aktifkan Pembahasan untuk Peserta (ON/OFF)**.
  * Tombol Uji Unduh untuk Admin memastikan dokumen dapat dibaca.

---

## 9. Task List Step-by-Step untuk AI Builder / Junior Programmer

Ikuti urutan langkah pengerjaan berikut tanpa melompat fase:

### Fase 1: Setup Proyek & Repositori Git
- [ ] Inisialisasi proyek Laravel 13 dan siapkan konfigurasi `.env` (Database: MySQL).
- [ ] Buat file `.gitignore` lengkap (ignore `/vendor`, `/node_modules`, `/storage/*.key`, `.env`, `/public/storage`).
- [ ] Install dan konfigurasikan Tailwind CSS dengan color palette SMA UII (`#2E3291`, `#FAE62A`, `#F4F6F9`).
- [ ] Install package pembantu impor data (misal: `league/csv` atau `maatwebsite/excel`).
- [ ] Jalankan `php artisan storage:link` untuk menghubungkan storage publik.

### Fase 2: Skema Basis Data & Model Eloquent
- [ ] Buat migrasi untuk tabel `admins`, `pesertas`, `nilais`, dan `settings`.
- [ ] Definisikan relasi Eloquent:
  - Model `Peserta` hasOne `Nilai`.
  - Model `Nilai` belongsTo `Peserta`.
- [ ] Buat `AdminSeeder` dengan default akun administrator.
- [ ] Buat `SettingSeeder` dengan default key `pembahasan_enabled = 0`.
- [ ] Jalankan `php artisan migrate:fresh --seed`.

### Fase 3: Sistem Otentikasi Multi-Guard
- [ ] Konfigurasikan guard `admin` dan `peserta` di `config/auth.php`.
- [ ] Buat middleware `EnsureAdminAuthenticated` dan `EnsurePesertaAuthenticated`.
- [ ] Implementasikan alur login 2-step peserta:
  - Step 1: Input username -> Cek ke database -> Jika tidak ada tampilkan pesan error spesifik.
  - Step 2: Konfirmasi tanggal lahir -> Login session peserta -> Redirect ke dashboard.
- [ ] Implementasikan login admin di `/admin/login`.

### Fase 4: Modul Dashboard Peserta & Kartu Print
- [ ] Buat view layout peserta dengan header Biru UII (`#2E3291`) dan aksen Kuning UII (`#FAE62A`).
- [ ] Buat Tab 1 (Kartu Peserta): Detail akun CBT, tombol salin akun, tombol mulai ujian, tombol cetak kartu.
- [ ] Buat view kartu print polos (`/peserta/kartu/print`) dengan styling `@media print`.
- [ ] Buat Tab 2 (Cek Nilai): Logika disable jika nilai belum ada di DB; tampilkan transkrip jika sudah ada.
- [ ] Buat Tab 3 (Pembahasan): Logika enable ganda (file fisik ada di storage + toggle aktif).

### Fase 5: Modul Admin & Fitur Massal
- [ ] Bangun layout dashboard admin dengan sidebar dan navigation bar rapi.
- [ ] Buat CRUD manual data peserta.
- [ ] Buat fitur Bulk Import peserta menggunakan `updateOrCreate` pada kolom `username`.
- [ ] Buat fitur Bulk Delete dengan multi-select checkbox dan modal konfirmasi.
- [ ] Buat fitur Bulk Import nilai ujian peserta.
- [ ] Buat halaman upload PDF pembahasan dan toggle switch status ON/OFF yang tersimpan ke tabel `settings`.

### Fase 6: Validasi, Pengujian & Manual Book
- [ ] Lakukan pengujian end-to-end:
  - Uji username tidak terdaftar (pastikan teks alert sesuai).
  - Uji salah tanggal lahir pada step 2.
  - Uji import file CSV dengan duplikasi username (pastikan data terupdate tanpa error).
  - Uji bulk delete 10+ data sekaligus.
  - Uji tombol pembahasan ketika file PDF belum diunggah vs ketika toggle dimatikan.
  - Uji responsive pada layar smartphone (360px - 414px) dan desktop (1366px - 1920px).
- [ ] Tulis dokumentasi operasional lengkap di `Manual_Book.md`.
- [ ] Buat Git commit yang rapi dan siap dipush ke branch `main`.

---

## 10. Spesifikasi Pembuatan Dokumen `Manual_Book.md`

AI Builder / Junior Programmer diwajibkan membuat file `Manual_Book.md` di root direktori dengan struktur konten berikut:

1. **Panduan Login Administrator**:
   - URL Akses Admin: `/admin/login`
   - Kredensial Default (Username & Password hasil seeder) beserta peringatan keamanan untuk mengganti password.
2. **Panduan Impor Data Peserta (CSV/Excel)**:
   - Penjelasan teknis fitur *Upsert* (Update or Insert otomatis).
   - Format wajib kolom tabel CSV:
     ```csv
     username,password,nama,sekolah_asal,tanggal_lahir,sesi_waktu,link_soal,ruangan
     2026001,pwd123,Muhammad Fikri,SMP Negeri 1 Sleman,2011-04-15,Sesi 1 (08.00-10.00),https://cbt.smauii.sch.id/exam/1,Lab Komputer 1
     2026002,pwd456,Aisyah Putri,MTsN 1 Yogyakarta,2011-08-22,Sesi 2 (10.30-12.30),https://cbt.smauii.sch.id/exam/2,Lab Komputer 2
     ```
   - Catatan format tanggal lahir wajib: `YYYY-MM-DD` (contoh: `2011-04-15`).
3. **Panduan Impor Nilai Peserta**:
   - Format kolom CSV nilai:
     ```csv
     username,skor_total,peringkat,penalaran,literasi_indo,literasi_inggris,numerasi,status
     2026001,88.50,1,90,85,90,89,Sangat Baik
     ```
4. **Panduan Pengelolaan File Pembahasan**:
   - Cara upload PDF (Maksimal 20MB).
   - Penjelasan status tombol pembahasan di dashboard siswa: Tombol hanya menyala hijau jika file fisik ada DAN sakelar ON.
5. **Panduan Bulk Delete**:
   - Cara memilih banyak data dengan checkbox "Pilih Semua" atau centang baris tertentu.
   - Peringatan bahwa data yang terhapus akan otomatis menghapus nilai terkait (*cascade delete*).
6. **FAQ & Troubleshooting**:
   - Peserta mengadu "Username tidak ditemukan".
   - Format tanggal lahir salah saat impor CSV.
   - File PDF pembahasan tidak bisa diunduh oleh peserta.

---

## 11. Git & Version Control Guidelines

### 11.1. File `.gitignore` Standar
```gitignore
/vendor
/node_modules
/public/storage
/public/hot
/public/build
/storage/*.key
.env
.env.backup
.env.production
.phpunit.result.cache
Homestead.json
Homestead.yaml
auth.json
npm-debug.log
yarn-error.log
.fleet
.idea
.vscode
```

### 11.2. Git Commit Convention
Setiap fase pengerjaan wajib di-commit dengan format:
- `feat(auth): implement multi-guard auth for admin and peserta`
- `feat(peserta): 2-step verification and card print preview`
- `feat(admin): bulk upsert import and multi-select delete`
- `feat(pembahasan): upload and dual-condition toggle switch`
- `docs: add comprehensive manual book and planning issue`

---
*Dokumen ini disusun oleh Senior Software Architect untuk memastikan integritas data, keamanan sistem, dan pengalaman pengguna optimal pada penyelenggaraan TO TKA SMP/MTs SMA UII.*
