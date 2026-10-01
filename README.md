# 🎓 Sistem Informasi Cek Kartu & Nilai TO TKA SMP/MTs - SMA UII Yogyakarta

Sistem portal responsive berbasis web untuk manajemen dan pengecekan Kartu Ujian Computer-Based Test (CBT), transkrip nilai Try Out (TO) Tes Kemampuan Akademik (TKA) jenjang SMP/MTs, serta distribusi dokumen pembahasan soal di lingkungan **SMA UII Yogyakarta**.

Dikembangkan dengan filosofi **Antigravity Vibe Coding** — mengedepankan performa tinggi, desain antarmuka modern bernuansa almamater (Navy Blue & Yellow Gold), arsitektur modular terisolasi, serta pengalaman pengguna yang mulus dan intuitif bagi ribuan peserta dan administrator.

---

## 🌟 Fitur Utama

### 1. Modul Peserta Ujian (Portal Siswa)
- **Akses Langsung Tanpa Prefix:** Siswa mengakses portal langsung dari root domain (`/`).
- **Two-Step Verification:** Akses cepat menggunakan Username Akun CBT dilanjutkan verifikasi Tanggal Lahir (dengan fitur proteksi privasi sensor nama).
- **Kartu Peserta Siap Cetak (Print-Friendly):** Rincian nomor peserta, sesi, password, dan tombol langsung terintegrasi ke CBT dengan auto-generate parameter query string.
- **Transkrip Nilai Berkondisi (Dual-Lock Protection):** Tampilan nilai individual per subtes (Penalaran Umum, Literasi B. Indonesia, Literasi B. Inggris, dan Numerasi) yang hanya terbuka jika telah dirilis admin dan peserta memiliki data nilai.
- **Download Pembahasan PDF Aman:** Unduhan PDF terkunci secara dinamis via sakelar kontrol admin dan verifikasi ketersediaan fisik file.

### 2. Modul Administrator (Panel Manajemen)
- **Multi-Guard Authentication:** Sesi otentikasi admin terisolasi penuh dari peserta di URL `/admin/login`.
- **Master Jadwal & Batch TO:** Pengelolaan multi-jadwal Try Out (Tahun, Batch/Gelombang, dan Keterangan).
- **Manajemen Peserta & Bulk Upsert:** 
  - Filter data peserta per jadwal dan combobox dinamis sekolah asal.
  - Pagination 10 data per halaman dengan opsi *Tampilkan Semua*.
  - Import CSV dengan mekanisme Upsert (`updateOrCreate`), sanitasi otomatis huruf kapital (`strtoupper` & `trim`), serta auto-fill URL CBT.
  - Multi-select checkbox untuk Bulk Delete.
- **Manajemen & Generator Template Nilai Dinamis:**
  - Download template CSV nilai dinamis yang otomatis terisi daftar peserta per Batch.
  - Import nilai massal yang toleran terhadap nilai kosong/null.
- **Pusat Pengaturan Global:** Sakelar visibilitas nilai, sakelar verifikasi tanggal lahir, dan sakelar file pembahasan.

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

- **[Manual Book Peserta](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/Manual_Book_Peserta.md):** Petunjuk langkah demi langkah bagi peserta untuk verifikasi login, cek jadwal, cetak kartu, dan melihat nilai.
- **[Manual Book Admin](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/Manual_Book_Admin.md):** Panduan operasional bagi panitia/admin untuk mengelola master jadwal, peserta, import CSV, dan pengumuman nilai.
- **[Issue & Perbaikan Terencana](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/Issue-Perbaikan.md):** Roadmap dan checklist perbaikan teknis sistem.

---

## 📄 Lisensi & Kredit

Dikembangkan untuk **SMA UII Yogyakarta** menggunakan metodologi modern **Antigravity Vibe Coding**. Hak Cipta &copy; 2026.
