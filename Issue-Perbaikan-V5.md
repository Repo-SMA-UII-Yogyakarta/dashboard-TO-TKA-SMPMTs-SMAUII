# DOKUMEN SPESIFIKASI & ROADMAP PERBAIKAN V5
## SISTEM DASHBOARD TRY OUT TKA SMP/MTs - SMA UII YOGYAKARTA

---

## 1. PENDAHULUAN & RINGKASAN EKSEKUTIF

Dokumen ini disusun oleh **Master Planner & Lead Software Architect** sebagai acuan tunggal dan panduan implementasi komprehensif bagi **AI Developer / Executor** dalam pengerjaan **Versi 5 (V5)** dari aplikasi *Dashboard TO TKA SMP/MTs SMA UII*.

Tujuan utama refactoring V5 meliputi:
1. **Refactoring Arsitektur Data Multi-TO per Peserta**: Mendukung fleksibilitas di mana satu akun siswa (Nomor Pendaftaran / Username unik) dapat terdaftar di lebih dari satu event/gelombang TO, memiliki riwayat nilai per event TO, dan mengakses media pembahasan spesifik batch tersebut.
2. **Penyempurnaan Modul Login Peserta**: Penyesuaian terminologi label dari "Username" menjadi "Nomor Pendaftaran", serta penyediaan Pop-up Modal Brosur SPMB SMA UII yang responsif, interaktif, dan mudah diunduh.
3. **Manajemen Brosur SPMB Terpusat**: Pengelolaan unggahan file brosur (gambar/PDF) oleh Admin dan penayangan banner promosi SPMB di halaman/tab Pembahasan peserta.
4. **Fleksibilitas Akses Pembahasan Berbasis Sakelar**: Opsi admin untuk menentukan apakah pembahasan hanya dapat dibuka oleh siswa yang sudah memiliki nilai (`require_score_for_pembahasan`), atau terbuka untuk seluruh peserta batch tersebut.
5. **Standardisasi Urutan Subtes & Blade Relocation**: Penyesuaian urutan baku subtes CBT (*1. Bahasa Indonesia, 2. Matematika, 3. Bahasa Inggris, 4. IPA*) dan pembersihan konsistensi relasi `sesi_waktu`.

---

## 2. LAPORAN AUDIT KODE (GAP ANALYSIS V5)

Berdasarkan audit mendalam terhadap seluruh file kode repositori saat ini, berikut adalah rekapitulasi status kesesuaian sistem terhadap kebutuhan V5:

| Kebutuhan V5 | Status Saat Ini | Keterangan & Gap Analisis |
|---|---|---|
| **1. Multi-TO per Siswa** | 🔴 **Belum Sesuai** | Skema saat ini masih 1-to-1 (`pesertas.jadwal_to_id`). Jika siswa diimpor ke batch baru, batch lama tertimpa (*overwrite*). Belum ada tabel pivot `peserta_jadwal_to`. |
| **2. Nilai Multi-TO** | 🔴 **Belum Sesuai** | Tabel `nilais` belum memiliki kolom `jadwal_to_id` dan belum ada composite unique key `(peserta_id, jadwal_to_id)`. Siswa hanya bisa memiliki 1 record nilai di seluruh sistem. |
| **3. Media Pembahasan per Batch** | 🔴 **Belum Sesuai** | Kolom media/link pembahasan belum tersedia di tabel `jadwal_tos`. Saat ini file pembahasan masih memakai 1 file global dari tabel `settings` (`pembahasan_pdf_path`). |
| **4. Label Login "Nomor Pendaftaran"** | 🟡 **Sebagian Sesuai** | UI saat ini masih menggunakan istilah "Username Akun CBT" dan placeholder "Contoh: 2026001". Backend hanya mencocokkan kolom `username`. |
| **5. Pop-up Brosur SPMB di Login** | 🔴 **Belum Ada** | Belum terdapat modal pop-up Brosur SPMB pada halaman login peserta (`login-step1.blade.php`). |
| **6. Upload Brosur SPMB (Admin)** | 🔴 **Belum Ada** | Belum ada fitur upload file brosur (jpg, png, pdf) di Admin Settings/Jadwal. |
| **7. Banner Brosur di Tab Pembahasan** | 🔴 **Belum Ada** | Tab `_pembahasan.blade.php` saat ini hanya berisi card download pembahasan PDF, belum memiliki section banner Brosur SPMB. |
| **8. Toggle Sakelar Akses Pembahasan** | 🔴 **Belum Sesuai** | Logika batasan nilai di dashboard peserta saat ini masih **di-hardcode** (`!$peserta->nilai`). Belum ada pengaturan dinamis `require_score_for_pembahasan` di Admin Settings. |
| **9. Urutan Subtes Nilai (Indo, MTK, Eng, IPA)** | 🔴 **Belum Sesuai** | Saat ini urutan subtes masih format lama: *1. Penalaran, 2. Literasi Indo, 3. Literasi Inggris, 4. Numerasi*. Baik di `_nilai.blade.php`, `NilaiImportService`, maupun tabel admin nilai. |
| **10. Relokasi `sesi_waktu` ke `jadwalTo`** | 🟢 **Sudah Sesuai** | Pada `_kartu.blade.php` dan `kartu-print.blade.php` sudah menggunakan relasi `{{ $peserta->jadwalTo->sesi_waktu ?? '-' }}`. Perlu dipastikan tetap kompatibel dengan Multi-TO. |

---

### Detail Gap Analysis per Modul

#### A. Arsitektur Database & Relasi Eloquent
1. **Pivot `peserta_jadwal_to`:**
   - **Kondisi Saat Ini:** Hubungan `pesertas` dan `jadwal_tos` menggunakan relasi One-to-Many (`pesertas.jadwal_to_id`).
   - **Kebutuhan V5:** Diperlukan tabel pivot `peserta_jadwal_to` dengan foreign key `peserta_id` dan `jadwal_to_id` yang memiliki unique constraint `(peserta_id, jadwal_to_id)`. Kolom `jadwal_to_id` pada tabel `pesertas` dapat dipertahankan sebagai default/fallback aktif demi backward-compatibility, namun relasi utama peserta dengan jadwal harus Many-to-Many (`belongsToMany`).
2. **Tabel `nilais`:**
   - **Kondisi Saat Ini:** Struktur tabel `nilais` hanya memiliki `id`, `peserta_id`, `rincian_skor`, dan timestamps.
   - **Kebutuhan V5:** Harus ditambahkan kolom `jadwal_to_id` (`foreignId constrained to jadwal_tos cascadeOnDelete`) serta composite unique key:
     ```sql
     UNIQUE KEY `nilais_peserta_jadwal_unique` (`peserta_id`, `jadwal_to_id`)
     ```
3. **Tabel `jadwal_tos`:**
   - **Kondisi Saat Ini:** Memiliki kolom kontrol rilis (`is_pembahasan_active`, `pembahasan_released_at`), namun tidak ada kolom media/link dokumen pembahasan untuk batch tersebut.
   - **Kebutuhan V5:** Tambahkan kolom `file_pembahasan` (varchar nullable untuk file PDF pembahasan batch terkait) dan/atau `link_pembahasan` (varchar nullable untuk URL video/drive pembahasan).

#### B. Modul Autentikasi Peserta
1. **Tampilan Step 1 (`resources/views/peserta/auth/login-step1.blade.php`):**
   - Label diubah dari `Username Akun CBT` menjadi `Nomor Pendaftaran`.
   - Placeholder diubah dari `Contoh: 2026001` menjadi `Masukkan Nomor Pendaftaran`.
   - Penambahan modal pop-up Brosur SPMB responsif (auto-open saat halaman dibuka, dilengkapi opsi "Download Brosur" dan "Tutup", serta tombol bantuan floating / link untuk membuka kembali pop-up).
2. **Controller `PesertaAuthController`:**
   - Method `checkUsername` harus menerima input nomor pendaftaran dan melakukan pencarian fleksibel: mencari ke kolom `username` ATAU kolom `nomor_peserta`.

#### C. Modul Pengaturan Admin (Settings & Brosur SPMB)
1. **Sakelar Pembatasan Akses Pembahasan:**
   - Tambahkan key setting `require_score_for_pembahasan` (default: `1` / `true`).
   - Sediakan toggle button di `admin/settings/index.blade.php` dengan handler di `AdminSettingController`.
2. **Manajemen File Brosur SPMB:**
   - Form upload file brosur (ekstensi `.jpg`, `.jpeg`, `.png`, `.pdf`, maksimal 10MB).
   - Jalur penyimpanan file disimpan pada key `brosur_spmb_path` di tabel `settings` (dan `brosur_spmb_type` untuk identifikasi gambar vs PDF).
   - Sediakan tombol toggle aktifkan/nonaktifkan pop-up brosur (`brosur_spmb_enabled`).

#### D. Modul Dashboard Peserta & Halaman Pembahasan
1. **Dashboard Switcher / Multi-TO Context:**
   - Pada `PesertaDashboardController`, jika siswa terdaftar di beberapa `jadwal_tos`, controller harus menyediakan konteks `selected_jadwal_id` (default: jadwal aktif terbaru).
   - Di tampilan dashboard peserta, tampilkan info gelombang/batch atau switcher dropdown jika siswa memiliki lebih dari satu jadwal TO terdaftar.
2. **Tab Cek Nilai (`_nilai.blade.php`):**
   - Rombak urutan rincian nilai subtes menjadi:
     - **Subtes 1:** Bahasa Indonesia
     - **Subtes 2:** Matematika
     - **Subtes 3:** Bahasa Inggris
     - **Subtes 4:** IPA
   - Pastikan pengambilan nilai merujuk pada `jadwal_to_id` yang sedang aktif.
3. **Tab Pembahasan (`_pembahasan.blade.php`):**
   - Tambahkan **Section Banner Brosur SPMB**: Jika format gambar, tampilkan preview gambar yang responsif; jika format PDF, tampilkan ilustrasi flyer SPMB yang menarik dengan tombol "Download Brosur SPMB".
   - Integrasikan sakelar `require_score_for_pembahasan`:
     - Jika `require_score_for_pembahasan == true`: Siswa harus memiliki nilai pada jadwal TO terkait untuk mengunduh pembahasan.
     - Jika `require_score_for_pembahasan == false`: Seluruh peserta yang terdaftar pada jadwal TO tersebut dapat langsung mengunduh pembahasan tanpa harus memiliki record nilai.
   - File pembahasan yang diunduh diprioritaskan mengambil `jadwal_tos.file_pembahasan` batch tersebut, dengan fallback ke `settings.pembahasan_pdf_path`.

#### E. Modul Import & Manajemen Nilai Admin
1. **`NilaiImportService` & `AdminNilaiController`:**
   - Form import nilai harus menyediakan pilihan dropdown **Pilih Jadwal TO (Batch)** yang akan diisi nilainya (atau mendeteksi kolom `id_jadwal_to` dari CSV).
   - Format kolom CSV diselaraskan dengan subtes V5:
     ```csv
     username,subtes_1,subtes_2,subtes_3,subtes_4
     ```
     Dengan pemetaan: `subtes_1` = Bahasa Indonesia, `subtes_2` = Matematika, `subtes_3` = Bahasa Inggris, `subtes_4` = IPA (serta tetap toleran terhadap nama kolom deskriptif).
   - Eksekusi penyimpanan nilai menggunakan composite key:
     ```php
     Nilai::updateOrCreate(
         ['peserta_id' => $peserta->id, 'jadwal_to_id' => $targetJadwalId],
         ['rincian_skor' => $rincianSkor]
     );
     ```
2. **Tabel Tampilan Nilai Admin (`admin/nilai/index.blade.php`):**
   - Ubah header kolom tabel dari *Penalaran, Lit. Indo, Lit. Inggris, Numerasi* menjadi:
     *B. Indonesia, Matematika, B. Inggris, IPA*.

---

## 3. DETAIL SPESIFIKASI TEKNIS V5

### 3.1 Spesifikasi Skema Database & Migrasi (DDL)

Dibuat migration baru, misalnya: `2026_10_20_000001_v5_multi_to_and_spmb_enhancements.php`.

```php
// 1. Buat Tabel Pivot peserta_jadwal_to
Schema::create('peserta_jadwal_to', function (Blueprint $table) {
    $table->id();
    $table->foreignId('peserta_id')->constrained('pesertas')->cascadeOnDelete();
    $table->foreignId('jadwal_to_id')->constrained('jadwal_tos')->cascadeOnDelete();
    $table->timestamps();

    $table->unique(['peserta_id', 'jadwal_to_id'], 'peserta_jadwal_unique');
});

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
Schema::table('nilais', function (Blueprint $table) {
    $table->foreignId('jadwal_to_id')->nullable()->after('peserta_id')->constrained('jadwal_tos')->cascadeOnDelete();
});

// Isi jadwal_to_id nilai existing berdasarkan pesertas.jadwal_to_id
$existingNilais = DB::table('nilais')->get();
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
    $table->string('file_pembahasan')->nullable()->after('keterangan');
    $table->string('link_pembahasan')->nullable()->after('file_pembahasan');
});
```

### 3.2 Spesifikasi Model Eloquent

#### Model `App\Models\Peserta`:
```php
// Relasi Many-to-Many ke Jadwal TO
public function jadwalTos(): BelongsToMany
{
    return $this->belongsToMany(JadwalTo::class, 'peserta_jadwal_to')
                ->withTimestamps();
}

// Relasi Fallback Single Jadwal TO (Kompatibilitas existing)
public function jadwalTo(): BelongsTo
{
    return $this->belongsTo(JadwalTo::class, 'jadwal_to_id');
}

// Relasi Banyak Nilai
public function nilais(): HasMany
{
    return $this->hasMany(Nilai::class, 'peserta_id');
}

// Helper Nilai per Jadwal Spesifik
public function nilaiPerJadwal(?int $jadwalToId = null)
{
    $jadwalId = $jadwalToId ?? $this->jadwal_to_id;
    return $this->nilais()->where('jadwal_to_id', $jadwalId)->first();
}
```

#### Model `App\Models\JadwalTo`:
```php
// Relasi Many-to-Many ke Peserta
public function pesertas(): BelongsToMany
{
    return $this->belongsToMany(Peserta::class, 'peserta_jadwal_to')
                ->withTimestamps();
}

// Relasi ke Data Nilai dalam Batch Ini
public function nilais(): HasMany
{
    return $this->hasMany(Nilai::class, 'jadwal_to_id');
}
```

#### Model `App\Models\Nilai`:
```php
protected $fillable = [
    'peserta_id',
    'jadwal_to_id',
    'rincian_skor',
];

public function jadwalTo(): BelongsTo
{
    return $this->belongsTo(JadwalTo::class, 'jadwal_to_id');
}

public function peserta(): BelongsTo
{
    return $this->belongsTo(Peserta::class, 'peserta_id');
}
```

### 3.3 Spesifikasi Pengaturan Sistem (`settings` table)

Data key-value baru pada tabel `settings`:
- `require_score_for_pembahasan`: `'1'` (Active/Wajib punya nilai) atau `'0'` (Inactive/Bebas unduh).
- `brosur_spmb_path`: string path file di disk `public` (misal: `brosur/brosur_spmb_2026.jpg` atau `.pdf`).
- `brosur_spmb_type`: `'image'` atau `'pdf'`.
- `brosur_spmb_enabled`: `'1'` (Tampilkan pop-up login) atau `'0'` (Sembunyikan pop-up).

---

## 4. URUTAN LANGKAH KERJA EKSEKUSI (STEP-BY-STEP ROADMAP)

Untuk menjaga stabilitas aplikasi, AI Executor / Developer di tahap berikutnya **WAJIB** mengikuti urutan kerja berikut:

```
[FASE 1: DATABASE & MIGRATION]
  │
  ├── 1.1 Buat file migration V5 (tabel peserta_jadwal_to, alter nilais, alter jadwal_tos)
  ├── 1.2 Migrasi data lama ke struktur baru (data migration script)
  └── 1.3 Update SettingSeeder dengan key require_score_for_pembahasan & brosur_spmb
  │
[FASE 2: MODEL & SERVICES LAYER]
  │
  ├── 2.1 Update Model Peserta (tambah relasi jadwalTos, nilais, helper nilaiPerJadwal)
  ├── 2.2 Update Model JadwalTo (tambah relasi pesertas, nilais, fillable media pembahasan)
  ├── 2.3 Update Model Nilai (fillable jadwal_to_id, relasi jadwalTo)
  ├── 2.4 Refactor PesertaImportService (sinkronisasi ke pivot peserta_jadwal_to)
  └── 2.5 Refactor NilaiImportService (dukung jadwal_to_id dan format subtes Indo, MTK, Eng, IPA)
  │
[FASE 3: BACKEND CONTROLLERS & ROUTING]
  │
  ├── 3.1 PesertaAuthController (login nomor pendaftaran/username + kirim data brosur)
  ├── 3.2 PesertaDashboardController (konteks multi-TO, gate akses pembahasan dinamis)
  ├── 3.3 AdminSettingController (toggle batasan pembahasan & form upload brosur SPMB)
  ├── 3.4 AdminNilaiController (filter & import nilai per jadwal_to_id, download template V5)
  ├── 3.5 JadwalToController (upload/input file & link pembahasan per batch)
  └── 3.6 Registrasi rute web baru di routes/web.php (upload brosur, download brosur)
  │
[FASE 4: BLADE VIEWS & FRONTEND UI/UX]
  │
  ├── 4.1 resources/views/peserta/auth/login-step1.blade.php
  │     - Ganti label & placeholder menjadi "Nomor Pendaftaran"
  │     - Tambahkan Modal Pop-Up Brosur SPMB (gambar/PDF viewer + tombol Download & Close)
  │
  ├── 4.2 resources/views/peserta/tabs/_nilai.blade.php
  │     - Susun ulang urutan subtes: 1. B. Indonesia, 2. Matematika, 3. B. Inggris, 4. IPA
  │
  ├── 4.3 resources/views/peserta/tabs/_pembahasan.blade.php
  │     - Tambahkan Section Banner Brosur SPMB dengan tombol unduh
  │     - Sesuaikan tombol unduh pembahasan dengan logika require_score_for_pembahasan
  │
  ├── 4.4 resources/views/peserta/dashboard.blade.php
  │     - Tambahkan selektor/indikator Batch TO aktif jika siswa memiliki >1 jadwal
  │     - Update logika disable tab pembahasan mengikuti sakelar admin
  │
  ├── 4.5 resources/views/peserta/tabs/_kartu.blade.php & kartu-print.blade.php
  │     - Pastikan relasi sesi_waktu terhubung ke jadwal aktif yang dipilih
  │
  ├── 4.6 resources/views/admin/settings/index.blade.php
  │     - Tambah panel Sakelar Batasan Pembahasan (require_score_for_pembahasan)
  │     - Tambah panel Manajemen & Upload Brosur SPMB SMA UII
  │
  └── 4.7 resources/views/admin/nilai/index.blade.php
        - Update header kolom subtes tabel nilai dan form modal import
  │
[FASE 5: TESTING & DOKUMENTASI]
  │
  ├── 5.1 Pengujian End-to-End Alur Peserta & Admin
  └── 5.2 Pembaruan Manual_Book_Admin.md & Manual_Book_Peserta.md
```

---

## 5. CHECKLIST PENGUJIAN AKHIR (ACCEPTANCE CRITERIA)

Pengujian harus memastikan kriteria berikut terpenuhi sebelum rilis:
- [ ] Siswa dengan username yang sama dapat didaftarkan pada Batch 1 dan Batch 2 tanpa error duplikasi dan tanpa menghapus riwayat pendaftaran sebelumnya.
- [ ] Siswa dapat memiliki nilai di Batch 1 dan belum memiliki nilai di Batch 2; nilai di Batch 1 tetap tampil saat memilih Batch 1.
- [ ] Halaman login menampilkan teks "Nomor Pendaftaran" dan placeholder "Masukkan Nomor Pendaftaran".
- [ ] Input nomor pendaftaran dapat mengenali baik `username` (misal `2026001`) maupun `nomor_peserta` (misal `TKA-2026001`).
- [ ] Modal Brosur SPMB otomatis muncul di halaman login (jika diaktifkan admin) dan dapat ditutup serta diunduh.
- [ ] Admin dapat mengunggah file Brosur SPMB baru (.jpg / .png / .pdf) dan file langsung terbarui di modal login dan tab pembahasan peserta.
- [ ] Ketika sakelar `require_score_for_pembahasan` bernilai **ON**: Peserta tanpa nilai terblokir dari mengunduh pembahasan.
- [ ] Ketika sakelar `require_score_for_pembahasan` bernilai **OFF**: Seluruh peserta terdaftar pada jadwal terkait dapat langsung mengunduh pembahasan meskipun record nilai kosong.
- [ ] Rincian skor di tab nilai tampil berurutan: **Subtes 1:** Bahasa Indonesia, **Subtes 2:** Matematika, **Subtes 3:** Bahasa Inggris, **Subtes 4:** IPA.
- [ ] Sesi waktu pada kartu ujian dan kartu cetak tetap akurat merujuk ke jadwal TO siswa (`{{ $peserta->jadwalTo->sesi_waktu ?? '-' }}`).
- [ ] Tidak terjadi regresi pada alur login 2FA tanggal lahir yang sudah ada.

---
*Dokumen ini disusun sebagai acuan kerja resmi Arsitektur V5.*
