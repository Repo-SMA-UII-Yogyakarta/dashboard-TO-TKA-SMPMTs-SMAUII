# 📕 Buku Panduan Administrator (Manual Book Admin)
## Sistem Informasi Manajemen & Dashboard TO TKA SMP/MTs - SMA UII Yogyakarta
**(Versi 5.0 — Rilis Oktober 2026)**

Buku panduan ini diperuntukkan bagi Administrator dan Panitia Try Out Tes Kemampuan Akademik (TKA) SMA UII Yogyakarta untuk mengelola seluruh aspek operasional sistem: Master Jadwal & Media Pembahasan, Akun Peserta Multi-TO, Pengecekan Nilai 4 Subtes Baku, Sakelar Kebijakan Pembahasan, Manajemen Brosur SPMB, dan Pengaturan Sistem Global (2FA).

---

## 🔐 1. Akses Panel Administrator & Keamanan

- **URL Akses Panel Admin:** `http://localhost:8000/admin/login` (atau `/admin/login` pada domain server produksi).
- **Kredensial Bawaan (Default):**
  - **Username:** `admin`
  - **Password:** `admin123`

Sistem menggunakan **Multi-Guard Authentication** yang terisolasi penuh dari sesi peserta. Setelah selesai bertugas, selalu klik tombol **Logout** di pojok kanan atas.

---

## 🗓️ 2. Manajemen Master Jadwal & Batch Ujian (Fitur V5)

Menu **Jadwal TO** digunakan untuk membuat dan mengatur periode pelaksanaan ujian serta mendistribusikan berkas/link pembahasan spesifik batch.

### A. Membuat / Mengedit Jadwal TO

1. Buka menu **Jadwal TO** di navigasi utama.
2. Klik tombol **"Tambah Jadwal / Batch"** (atau **Edit** pada jadwal yang ada).
3. Isi parameter identitas jadwal:
   - **Tahun Ajaran:** Contoh `2026/2027`.
   - **Batch / Gelombang:** Contoh `Batch 1` atau `Gelombang Susulan`.
   - **Nama Sesi:** Contoh `Try Out Akbar SMP/MTs Se-DIY`.
   - **Sesi Ujian / Waktu:** Contoh `Sesi 1 (07.30 - 09.30 WIB)`. Sesi waktu ini otomatis muncul pada Kartu Peserta dan Halaman Cetak Kartu siswa.
   - **Tanggal Pelaksanaan:** Tanggal diselenggarakannya try out.
   - **Status Aktif:** Centang kotak agar jadwal muncul dalam opsi filter.
4. Isi parameter CBT:
   - **Link Portal CBT (Asal):** URL portal utama CBT — contoh `https://to-aspdsmp.smauiiyk.sch.id/`. URL ini akan **dicetak** di kartu ujian peserta.
   - **Link CBT Direct (Auto-Login):** URL dasar yang nantinya otomatis ditambahkan parameter `?username=...&password=...` saat peserta klik tombol "Menuju CBT" di dashboard.
5. **Media Pembahasan Khusus Batch Ini (Baru di V5):**
   - **File Dokumen Pembahasan (PDF):** Unggah PDF pembahasan resmi spesifik untuk soal batch ini (maksimal 20MB). Jika diunggah, berkas ini yang akan diunduh oleh peserta batch tersebut.
   - **Link Video / URL Pembahasan:** Tautan materi pembahasan online (misal YouTube/Google Drive). Akan muncul sebagai tombol pintasan di tab pembahasan peserta.
6. Isi kontrol visibilitas:
   - **Visibilitas Nilai:** Toggle untuk membuka/menutup akses cek nilai. Isi *Jadwal Rilis Nilai* jika ingin jadwal rilis otomatis.
   - **Visibilitas Pembahasan:** Toggle untuk membuka/menutup unduhan pembahasan. Isi *Jadwal Rilis Pembahasan* untuk rilis otomatis terjadwal.
7. Klik **Simpan Jadwal / Simpan Perubahan**.

---

## 👥 3. Manajemen Data Peserta & Multi-TO (Arsitektur V5)

### A. Arsitektur Multi-TO per Akun Siswa (Baru di V5)
Pada V5, satu akun siswa (Nomor Pendaftaran / Username unik) dapat terdaftar di **lebih dari satu gelombang/batch TO** tanpa error duplikasi dan tanpa menimpa (*overwrite*) data keikutsertaan batch sebelumnya.

- Sistem secara otomatis memetakan relasi siswa ke tabel pivot `peserta_jadwal_to`.
- Siswa dapat login ke dashboard dan berpindah antar-batch melalui **Dropdown Switcher Batch** yang otomatis muncul di dashboard siswa jika ia terdaftar di multi-batch.

### B. Format CSV Import Peserta
```csv
username,password,nama,sekolah_asal,tanggal_lahir,id_jadwal_to
```
- **username:** Nomor unik akun CBT peserta (misal: `2026001`).
- **nomor_peserta:** Otomatis digenerate sebagai `TKA-{username}` jika tidak ditentukan.
- **tanggal_lahir:** Mendukung format baku `DD-MM-YYYY` (contoh: `15-05-2011`) maupun `YYYY-MM-DD`.
- **id_jadwal_to:** ID master jadwal TO target.

---

## 📊 4. Manajemen Nilai (Standardisasi 4 Subtes Baku V5)

### A. Format Baru 4 Subtes CBT V5
Format nilai telah diselaraskan dengan urutan baku CBT:
1. **Subtes 1:** Bahasa Indonesia
2. **Subtes 2:** Matematika
3. **Subtes 3:** Bahasa Inggris
4. **Subtes 4:** IPA

### B. Format Header CSV Import Nilai V5
```csv
username,subtes_1,subtes_2,subtes_3,subtes_4,id_jadwal_to
```
- `id_jadwal_to` bersifat opsional di CSV; jika dikosongkan, admin dapat memilih target batch langsung melalui **Dropdown Target Jadwal TO** pada modal pop-up import nilai.
- Nilai disimpan menggunakan composite key `(peserta_id, jadwal_to_id)` sehingga riwayat nilai siswa per gelombang tersimpan terpisah dan aman.

---

## ⚙️ 5. Pengaturan Sistem Global, Sakelar Pembahasan & Brosur SPMB (Fitur V5)

Buka menu **Pengaturan** di panel admin:

### A. Verifikasi Tanggal Lahir (2-Step Authentication)
- **Status ON:** Peserta wajib verifikasi tanggal lahir setelah memasukkan Nomor Pendaftaran.
- **Status OFF:** Mode darurat — peserta langsung masuk ke dashboard hanya dengan Nomor Pendaftaran.

### B. Syarat Akses Unduh Pembahasan (`require_score_for_pembahasan`)
- **Status ON (Wajib Punya Nilai):** Peserta yang belum memiliki nilai pada batch tersebut **diblokir** dari mengunduh pembahasan. Sangat ideal untuk mencegah siswa yang tidak hadir mengunduh pembahasan sebelum diumumkan.
- **Status OFF (Terbuka untuk Semua Peserta):** Seluruh peserta yang terdaftar pada batch terkait dapat langsung mengunduh pembahasan tanpa harus memiliki nilai terlebih dahulu.

### C. Manajemen Brosur SPMB SMA UII
- **Form Upload Berkas Brosur:** Unggah brosur promosi SPMB SMA UII berformat `.jpg`, `.jpeg`, `.png`, atau `.pdf` (maksimal 10MB).
- **Sakelar Modal Pop-Up Login:** Nyalakan/matikan penayangan modal pop-up promosi SPMB yang otomatis muncul saat calon siswa pertama kali membuka halaman login portal.
- Berkas yang diunggah otomatis terintegrasi pada **Section Banner Brosur SPMB** di tab Pembahasan peserta.

---

## 🗂️ Lampiran: Ringkasan Perubahan V4 → V5

| Fitur | Versi 4 (Sebelumnya) | Versi 5 (Sekarang) |
|---|---|---|
| **Pendaftaran Siswa** | 1 Siswa hanya 1 Jadwal (Tertimpa jika diimpor ulang) | **Multi-TO**: 1 Akun bisa ikut banyak batch (Pivot `peserta_jadwal_to`) |
| **Penyimpanan Nilai** | 1 Record nilai global per siswa | **Multi-Nilai**: Composite Key `(peserta_id, jadwal_to_id)` |
| **Urutan Subtes Nilai** | Format lama (Penalaran, Lit. Indo, Lit. Inggris, Numerasi) | **Baku V5 (B. Indonesia, Matematika, B. Inggris, IPA)** |
| **Media Pembahasan** | 1 File global untuk semua batch | **Per-Batch**: File PDF & Link video khusus per Jadwal TO |
| **Akses Pembahasan** | Hardcode wajib punya nilai | **Dinamis berbasis Sakelar** (`require_score_for_pembahasan`) |
| **Promosi SPMB** | Belum ada | **Upload Brosur SPMB, Pop-up Login, & Banner Pembahasan** |
| **Input Login** | Hanya kolom username | **Fleksibel**: Mengenali `username` ATAU `nomor_peserta` |
