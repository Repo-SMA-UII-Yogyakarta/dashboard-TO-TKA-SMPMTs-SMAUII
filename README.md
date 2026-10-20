# 🎓 Sistem Informasi Cek Kartu & Nilai TO TKA SMP/MTs - SMA UII Yogyakarta
**(Versi 5.0 — Rilis Oktober 2026)**

Sistem portal responsif berbasis web untuk manajemen dan pengecekan Kartu Ujian Computer-Based Test (CBT), transkrip nilai Try Out (TO) Tes Kemampuan Akademik (TKA) jenjang SMP/MTs, distribusi dokumen pembahasan soal, dan promosi SPMB di lingkungan **SMA UII Yogyakarta**.

Dikembangkan dengan filosofi **Antigravity Vibe Coding** — mengedepankan performa tinggi, desain antarmuka modern bernuansa almamater (Navy Blue & Yellow Gold), arsitektur database multi-event yang fleksibel, serta pengalaman pengguna yang mulus bagi ribuan peserta dan administrator.

---

## 🌟 Fitur Utama (V5)

### 1. Modul Peserta Ujian (Portal Siswa)
- **Akses Langsung Tanpa Prefix:** Siswa mengakses portal langsung dari root domain (`/`).
- **Fleksibilitas Input Login:** Mendukung login menggunakan **Nomor Pendaftaran** (contoh: `TKA-2026001`) maupun **Username Akun CBT** (contoh: `2026001`).
- **Pop-Up Modal Brosur SPMB:** Modal otomatis interaktif penayangan informasi brosur SPMB SMA UII (dukungan preview gambar dan PDF) lengkap dengan tombol download brosur resmi.
- **Arsitektur Multi-TO per Siswa:** Satu akun siswa dapat mengikuti banyak gelombang TO sekaligus dengan **Dropdown Switcher Batch** dinamis di dashboard siswa.
- **Kartu Peserta Siap Cetak (Print-Friendly):** Rincian nomor peserta, sesi waktu, username/password, Link Portal CBT (asal), dan tombol **Menuju CBT** auto-login (`?username=...&password=...`).
- **Standardisasi 4 Subtes Baku CBT:** Rincian nilai disajikan berurutan:
  1. *Bahasa Indonesia*
  2. *Matematika*
  3. *Bahasa Inggris*
  4. *IPA*
- **Download Pembahasan Dinamis:** Akses unduh pembahasan spesifik per-batch dengan kontrol sakelar kepemilikan nilai (`require_score_for_pembahasan`).
- **Banner Brosur Promosi SPMB:** Banner resmi SPMB SMA UII dengan tombol unduh langsung pada tab pembahasan.

### 2. Modul Administrator (Panel Manajemen)
- **Multi-Guard Authentication:** Sesi otentikasi admin terisolasi penuh dari peserta di URL `/admin/login`.
- **Master Jadwal & Media Pembahasan Per-Batch:**
  - Penyimpanan berkas PDF pembahasan khusus per gelombang (`file_pembahasan`).
  - Penyimpanan tautan materi video/pembahasan online (`link_pembahasan`).
  - Kontrol tanggal dan jam rilis nilai serta pembahasan otomatis per batch.
- **Manajemen Peserta & Multi-TO:**
  - Tabel pivot `peserta_jadwal_to` untuk pendaftaran multi-gelombang tanpa menghapus histori sebelumnya.
  - Filter berjenjang: Tahun Ajaran → Batch → Sekolah Asal (Cascading Filter).
  - Bulk Delete & Export Template CSV.
- **Manajemen Nilai V5:**
  - Composite unique key `(peserta_id, jadwal_to_id)` pada tabel `nilais`.
  - Format template CSV V5: `username,subtes_1,subtes_2,subtes_3,subtes_4,id_jadwal_to`.
  - Dropdown target jadwal saat import CSV.
- **Pusat Pengaturan Global (Settings):**
  - Sakelar Verifikasi 2FA Tanggal Lahir (mode 1-step vs 2-step).
  - Sakelar Batasan Unduh Pembahasan (`require_score_for_pembahasan`): Wajib punya nilai vs Terbuka untuk seluruh peserta.
  - Upload Berkas Brosur SPMB SMA UII (format JPG, PNG, PDF hingga 10MB) dan toggle aktif/nonaktif pop-up login.

---

## 🛠️ Tech Stack & Standar Pengembangan

- **Framework:** Laravel 11 / 13 (PHP 8.2+)
- **Database Engine:** MySQL 8.0+ / MariaDB 10.11+
- **Styling UI:** Tailwind CSS 3.4+ dengan palet warna resmi SMA UII:
  - `uii-blue`: `#2E3291`
  - `uii-yellow`: `#FAE62A`
  - `uii-bg`: `#F4F6F9`
- **Branding Assets:** Logo resmi SMA UII (`logo-sma-uii.png`) terintegrasi pada seluruh header dan kartu peserta.
- **Workflow & Mindset:** Antigravity Vibe Coding.

---

## 📐 Struktur Format CSV (V5)

### Format CSV Peserta
```csv
username,password,nama,sekolah_asal,tanggal_lahir,id_jadwal_to
```
> Format `tanggal_lahir` mendukung format `DD-MM-YYYY` (contoh: `15-05-2011`) maupun `YYYY-MM-DD`. Kolom `id_jadwal_to` adalah ID master jadwal target di tabel `jadwal_tos`.

### Format CSV Nilai (V5 Baku)
```csv
username,subtes_1,subtes_2,subtes_3,subtes_4,id_jadwal_to
```
> Urutan subtes: `subtes_1` = Bahasa Indonesia, `subtes_2` = Matematika, `subtes_3` = Bahasa Inggris, `subtes_4` = IPA. Nilai yang dikosongkan akan diisi null secara aman tanpa error.
