# 📕 Buku Panduan Administrator (Manual Book Admin)
## Sistem Informasi Manajemen & Dashboard TO TKA SMP/MTs - SMA UII Yogyakarta

Buku panduan ini diperuntukkan bagi Administrator dan Panitia Try Out Tes Kemampuan Akademik (TKA) SMA UII Yogyakarta untuk mengelola seluruh aspek operasional sistem: Master Jadwal, Akun Peserta, Pengecekan Nilai, Distribusi Pembahasan, dan Sakelar Global Aplikasi.

---

## 🔐 1. Akses Panel Administrator & Keamanan

- **URL Akses Panel Admin:** `http://localhost:8000/admin/login` (atau `/admin/login` pada domain server produksi).
- **Kredensial Bawaan (Default):**
  - **Username:** `admin`
  - **Password:** `admin123`

Sistem menggunakan **Multi-Guard Authentication** yang terisolasi penuh dari sesi peserta. Setelah selesai bertugas, selalu klik tombol **Logout** di pojok kanan atas.

---

## 🗓️ 2. Manajemen Master Jadwal & Batch Ujian

Menu **Jadwal TO** digunakan untuk membuat dan mengatur periode pelaksanaan ujian (Tahun Ajaran, Gelombang/Batch, dan Keterangan Pelaksanaan).

1. Buka menu **Jadwal TO** di navigasi utama.
2. Klik tombol **"Tambah Jadwal / Batch"**.
3. Isi parameter:
   - **Tahun Ajaran:** Contoh `2026/2027`.
   - **Batch / Gelombang:** Contoh `Batch 1` atau `Gelombang Susulan`.
   - **Nama Sesi:** Contoh `Try Out Akbar SMP/MTs Se-DIY`.
   - **Tanggal Pelaksanaan:** Tanggal diselenggarakannya try out.
   - **Keterangan:** Informasi teknis tambahan.
   - **Status Aktif:** Centang kotak agar jadwal muncul dalam opsi pendaftaran dan filter.
4. Klik **Simpan Jadwal**.

---

## 👥 3. Manajemen Data Peserta & Import Massal (CSV Upsert)

### A. Fitur Filter Dinamis & Tampilan Data
- **Pencarian Real-time:** Kotak pencarian mendukung nama siswa, username, dan nomor peserta.
- **Filter Berdasarkan Jadwal / Batch:** Memilih batch tertentu akan otomatis menyaring daftar peserta.
- **Combobox Dinamis Sekolah Asal:** Dropdown sekolah terhubung secara AJAX dengan jadwal terpilih, sehingga hanya menampilkan daftar sekolah yang relevan pada batch tersebut.
- **Pagination Fleksibel:** Secara default sistem menampilkan **10 peserta per halaman** dengan opsi link **"Tampilkan Semua"** untuk kemudahan audit data skala besar.

### B. Format File CSV Peserta & Mekanisme Upsert
Sistem menggunakan teknik **Bulk Upsert (`updateOrCreate`)**:
- Kolom unik utama: `username`.
- Nama peserta dan asal sekolah otomatis disanitasi menggunakan huruf kapital (`strtoupper` dan `trim`).
- Link soal CBT otomatis terisi ke default `https://to-aspdsmp.smauiiyk.sch.id/` jika kolom dibiarkan kosong.

**Format Header CSV Peserta (Wajib sama persis):**
```csv
username,password,nama,sekolah_asal,tanggal_lahir,sesi_waktu,link_soal,nomor_peserta
```

**Contoh Isi Baris CSV:**
```csv
username,password,nama,sekolah_asal,tanggal_lahir,sesi_waktu,link_soal,nomor_peserta
2026001,rahasia123,Muhammad Fikri Saputra,SMP Negeri 1 Sleman,2011-04-15,Sesi 1 (08.00-10.00),https://to-aspdsmp.smauiiyk.sch.id/,TKA-2026-001
2026002,pass456,Aisyah Putri Maharani,MTsN 1 Yogyakarta,2011-08-22,Sesi 2 (10.30-12.30),https://to-aspdsmp.smauiiyk.sch.id/,TKA-2026-002
```

> [!WARNING]
> **Format Kolom Tanggal Lahir Wajib:** `YYYY-MM-DD` (contoh: `2011-04-15`).

### C. Hapus Massal (Bulk Delete)
1. Centang baris peserta yang ingin dihapus, atau centang kotak **Select All** di pojok kiri atas tabel.
2. Tombol merah **"Hapus Terpilih (X)"** akan otomatis menyala.
3. Klik tombol dan konfirmasi persetujuan. Seluruh data peserta dan relasi nilainya akan dihapus bersih dari database.

---

## 📈 4. Manajemen Nilai & Generator Template Dinamis

Menu **Nilai Ujian** berfungsi untuk memuat transkrip perolehan nilai subtes dari sistem CBT ke portal siswa.

### A. Download Template CSV Dinamis per Batch
Panitia tidak perlu menyusun file Excel/CSV secara manual:
1. Klik tombol **"Import Nilai (CSV)"**.
2. Pada boks biru di dalam modal, pilih **Batch / Gelombang** yang diinginkan.
3. Klik **"Unduh CSV"**.
4. File CSV yang diunduh sudah otomatis terisi nomor `username` dan `nama` seluruh siswa di batch tersebut, dengan kolom nilai subtes yang siap diisi.

### B. Format Kolom CSV Nilai & Toleransi Nilai Null
Sistem mendukung nilai kosong/null jika ada peserta yang absen atau belum menyelesaikan ujian.

**Format Header Kolom:**
```csv
username,nama,subtes_1,subtes_2,subtes_3,subtes_4,skor_total,status
```
*(Keterangan: `subtes_1` = Penalaran Umum, `subtes_2` = Literasi B. Indonesia, `subtes_3` = Literasi B. Inggris, `subtes_4` = Numerasi).*

**Contoh Baris:**
```csv
username,nama,subtes_1,subtes_2,subtes_3,subtes_4,skor_total,status
2026001,AHMAD RIFAI SAPUTRA,90,85,92,87,88.50,Sangat Baik
2026002,SITI NURHALIZA,,,,,Selesai
```
*(Baris kedua memiliki nilai subtes kosong dan akan tetap tersimpan aman tanpa menghasilkan error).*

---

## ⚙️ 5. Pusat Pengaturan Sistem Global (Settings)

Menu **Pengaturan** menyediakan sakelar instan untuk kendali penuh aplikasi:

### 1. Sakelar Pengumuman Nilai:
- **ON:** Peserta yang login dapat melihat transkrip nilai jika data nilainya telah diimpor.
- **OFF:** Seluruh peserta akan melihat pesan *"Pengumuman Nilai Belum Dibuka"*, berguna selama masa rekap dan audit skor.

### 2. Sakelar Verifikasi Tanggal Lahir (1-Step vs 2-Step):
- **2-Step (ON):** Peserta harus mencocokkan tanggal lahir setelah mengisi username (keamanan maksimal).
- **1-Step (OFF):** Peserta langsung masuk ke dashboard hanya dengan menginput username CBT (sangat berguna jika terjadi antrean panitia atau banyak siswa lupa tanggal lahir saat hari-H).

---

## 📑 6. Distribusi Pembahasan PDF

1. Buka menu **File Pembahasan**.
2. Unggah file materi solusi dalam format PDF (maksimal 25MB).
3. Setelah status penyimpanan bertanda hijau (*File Terdeteksi*), klik sakelar **"Hidupkan Akses Pembahasan (ON)"** agar tombol download di dashboard siswa aktif.
