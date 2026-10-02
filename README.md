# 🎓 Sistem Informasi Cek Kartu & Nilai TO TKA SMP/MTs - SMA UII Yogyakarta
**(Versi 3.0 — Rilis Oktober 2026)**

Sistem portal responsive berbasis web untuk manajemen dan pengecekan Kartu Ujian Computer-Based Test (CBT), transkrip nilai Try Out (TO) Tes Kemampuan Akademik (TKA) jenjang SMP/MTs, serta distribusi dokumen pembahasan soal di lingkungan **SMA UII Yogyakarta**.

Dikembangkan dengan filosofi **Antigravity Vibe Coding** — mengedepankan performa tinggi, desain antarmuka modern bernuansa almamater (Navy Blue & Yellow Gold), arsitektur modular terisolasi, serta pengalaman pengguna yang mulus dan intuitif bagi ribuan peserta dan administrator.

---

## 🌟 Fitur Utama (V3)

### 1. Modul Peserta Ujian (Portal Siswa)
- **Akses Langsung Tanpa Prefix:** Siswa mengakses portal langsung dari root domain (`/`).
- **Two-Step Verification:** Akses cepat menggunakan Username Akun CBT dilanjutkan verifikasi Tanggal Lahir (dengan fitur proteksi privasi sensor nama).
- **Kartu Peserta Siap Cetak (Print-Friendly):** Rincian nomor peserta, sesi, username/password, Link Portal CBT (asal), dan tombol **Menuju CBT** dengan auto-fill parameter `?username=...&password=...`.
- **Dual-Lock Protection pada Nilai & Pembahasan:** Kontrol visibilitas dilakukan **per-Batch**, bukan lagi hanya lewat sakelar global. Nilai dan Pembahasan hanya muncul jika admin telah mengaktifkan sakelar di Jadwal TO terkait **dan** data aktualnya tersedia.
- **Download Pembahasan PDF Aman:** Unduhan PDF terkunci secara dinamis via sakelar kontrol per-batch jadwal dan verifikasi ketersediaan fisik file.

### 2. Modul Administrator (Panel Manajemen)
- **Multi-Guard Authentication:** Sesi otentikasi admin terisolasi penuh dari peserta di URL `/admin/login`.
- **Master Jadwal & Batch TO (Diperluas V3):** Setiap Jadwal TO kini menyimpan:
  - **Link Portal CBT Asal** (`link_cbt_asal`): dicetak pada kartu ujian.
  - **Link CBT Direct** (`link_cbt_direct`): digunakan untuk tombol auto-login peserta (parameter username & password otomatis ditambahkan).
  - **Sakelar Visibilitas Nilai per-Batch** (`is_nilai_active`) + **jadwal rilis otomatis** (`nilai_released_at`).
  - **Sakelar Visibilitas Pembahasan per-Batch** (`is_pembahasan_active`) + **jadwal rilis otomatis** (`pembahasan_released_at`).
- **Tabel Jadwal Diperluas:** Menampilkan kolom **ID Jadwal**, status rilis **Nilai**, dan status rilis **Pembahasan** secara langsung di tabel daftar.
- **Manajemen Peserta & Bulk Upsert:**
  - Filter berjenjang: Tahun Ajaran → Batch → Sekolah Asal (Cascading Filter).
  - Import CSV Peserta dengan mekanisme `updateOrCreate` (upsert) berbasis kolom `username`.
  - Multi-select checkbox untuk Bulk Delete.
- **Manajemen Nilai (Format V3):**
  - Template CSV nilai standar format baru tanpa kolom `skor_total` maupun `status`.
  - Import nilai massal toleran terhadap nilai kosong/null; tidak ada kalkulasi total otomatis.

---

## 🛠️ Tech Stack & Standar Pengembangan

- **Framework:** Laravel 13 (PHP 8.3+)
- **Database Engine:** MySQL 8.0+ / MariaDB 10.11+
- **Styling UI:** Tailwind CSS 3.4+ dengan palet warna resmi SMA UII:
  - `uii-blue`: `#2E3291`
  - `uii-yellow`: `#FAE62A`
  - `uii-bg`: `#F4F6F9`
- **Branding Assets:** Logo resmi SMA UII (`logo-sma-uii.png`) terintegrasi pada seluruh header dan kartu peserta.
- **Workflow & Mindset:** Antigravity Vibe Coding.

---

## 📐 Struktur Format CSV (V3)

### Format CSV Peserta
```
username,password,nama,sekolah_asal,tanggal_lahir,sesi_waktu,nomor_peserta,id_jadwal_to
```
> Format `tanggal_lahir` wajib **YYYY-MM-DD** (contoh: `2011-04-15`). Kolom `id_jadwal_to` adalah Foreign Key ke ID di tabel `jadwal_tos` — gunakan angka ID yang tertera di kolom paling kiri tabel Master Jadwal Admin.

### Format CSV Nilai (V3)
```
username,subtes_1,subtes_2,subtes_3,subtes_4
```
> `subtes_1` = Penalaran Umum, `subtes_2` = Literasi B. Indonesia, `subtes_3` = Literasi B. Inggris, `subtes_4` = Numerasi. Kolom nilai boleh dikosongkan; nilai `null` akan disimpan aman tanpa error dan tanpa kalkulasi total.

---

## 🚀 Panduan Instalasi Lokal

### 1. Kloning Repositori & Persiapan Dependensi
```bash
git clone https://github.com/Rosyiii/dashboard-TO-TKA-SMPMTs-SMAUII.git
cd dashboard-TO-TKA-SMPMTs-SMAUII

# Pasang dependensi PHP & Javascript
composer install
npm install
```

### 2. Konfigurasi Environment & Database
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
php artisan key:generate
```
Sesuaikan konfigurasi koneksi MySQL di file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tka_smp
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Migrasi Database & Seeder
```bash
php artisan migrate --seed
php artisan storage:link
```

### 4. Menjalankan Server Aplikasi
Jalankan dev server Laravel dan compiler Tailwind:
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```
Akses portal melalui browser:
- **Portal Peserta:** `http://localhost:8000`
- **Panel Administrator:** `http://localhost:8000/admin/login`

---

## 🔑 Kredensial Default (Seeder Awal)

| Peran | URL Akses | Username | Password |
|---|---|---|---|
| **Administrator** | `/admin/login` | `admin` | `admin123` |
| **Peserta Demo** | `/` | `2026001` | *Verifikasi Tgl Lahir: `2011-04-15`* |

---

## 📚 Dokumentasi Tambahan

- **[Manual Book Peserta](Manual_Book_Peserta.md):** Petunjuk langkah demi langkah bagi peserta untuk verifikasi login, cek jadwal, cetak kartu, dan melihat nilai.
- **[Manual Book Admin](Manual_Book_Admin.md):** Panduan operasional bagi panitia/admin untuk mengelola master jadwal, peserta, import CSV, dan pengumuman nilai per-batch.
- **[Issue & Perbaikan V3](Issue-Perbaikan-V3.md):** Roadmap dan checklist perbaikan teknis sistem versi 3.

---

## 📄 Lisensi & Kredit

Dikembangkan untuk **SMA UII Yogyakarta** menggunakan metodologi modern **Antigravity Vibe Coding**. Hak Cipta &copy; 2026.
