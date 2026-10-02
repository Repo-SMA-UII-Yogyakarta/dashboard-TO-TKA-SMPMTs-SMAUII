# 📕 Buku Panduan Administrator (Manual Book Admin)
## Sistem Informasi Manajemen & Dashboard TO TKA SMP/MTs - SMA UII Yogyakarta
**(Versi 4.0 — Rilis Oktober 2026)**

Buku panduan ini diperuntukkan bagi Administrator dan Panitia Try Out Tes Kemampuan Akademik (TKA) SMA UII Yogyakarta untuk mengelola seluruh aspek operasional sistem: Master Jadwal, Akun Peserta, Pengecekan Nilai, Distribusi Pembahasan, dan Pengaturan Sistem Global (2FA).

---

## 🔐 1. Akses Panel Administrator & Keamanan

- **URL Akses Panel Admin:** `http://localhost:8000/admin/login` (atau `/admin/login` pada domain server produksi).
- **Kredensial Bawaan (Default):**
  - **Username:** `admin`
  - **Password:** `admin123`

Sistem menggunakan **Multi-Guard Authentication** yang terisolasi penuh dari sesi peserta. Setelah selesai bertugas, selalu klik tombol **Logout** di pojok kanan atas.

---

## 🗓️ 2. Manajemen Master Jadwal & Batch Ujian (V3)

Menu **Jadwal TO** digunakan untuk membuat dan mengatur periode pelaksanaan ujian. Di V3, setiap Jadwal TO memuat lebih banyak konfigurasi teknis.

### A. Membuat / Mengedit Jadwal TO

1. Buka menu **Jadwal TO** di navigasi utama.
2. Klik tombol **"Tambah Jadwal / Batch"** (atau **Edit** pada jadwal yang ada).
3. Isi parameter wajib:
   - **Tahun Ajaran:** Contoh `2026/2027`.
   - **Batch / Gelombang:** Contoh `Batch 1` atau `Gelombang Susulan`.
   - **Nama Sesi:** Contoh `Try Out Akbar SMP/MTs Se-DIY`.
   - **Sesi Ujian / Waktu:** Contoh `Sesi 1 (07.30 - 09.30 WIB)`.
   - **Tanggal Pelaksanaan:** Tanggal diselenggarakannya try out.
   - **Status Aktif:** Centang kotak agar jadwal muncul dalam opsi filter.
4. Isi parameter CBT:
   - **Link Portal CBT (Asal):** URL portal utama CBT — contoh `https://to-aspdsmp.smauiiyk.sch.id/`. URL ini akan **dicetak** di kartu ujian peserta.
   - **Link CBT Direct (Auto-Login):** URL dasar yang nantinya otomatis ditambahkan parameter `?username=...&password=...` saat peserta klik tombol "Menuju CBT" di dashboard. Biasanya sama dengan link asal, kecuali ada endpoint khusus.
5. Isi kontrol visibilitas (opsional — bisa diatur kapan saja):
   - **Visibilitas Nilai:** Toggle untuk membuka/menutup akses cek nilai. Isi *Jadwal Rilis Nilai* jika ingin jadwal rilis otomatis (nilai baru muncul setelah tanggal/jam tersebut tercapai).
   - **Visibilitas Pembahasan:** Toggle untuk membuka/menutup unduhan PDF pembahasan. Isi *Jadwal Rilis Pembahasan* untuk rilis otomatis terjadwal.
6. Klik **Simpan Jadwal / Simpan Perubahan**.

### B. Tabel Daftar Jadwal — Kolom Baru V3

Tabel Master Jadwal kini menampilkan kolom tambahan:

| Kolom | Keterangan |
|---|---|
| **ID** | Nomor ID unik jadwal — digunakan sebagai referensi di kolom `id_jadwal_to` pada CSV import peserta |
| **Nilai** | Lencana **Rilis** (hijau) jika nilai sudah dibuka untuk batch ini, atau **Tutup** (abu) jika belum |
| **Pembahasan** | Lencana **Rilis** (hijau) jika pembahasan sudah bisa diunduh, atau **Tutup** (abu) jika belum |

> **Catatan Penting:** Kolom ID wajib dicatat oleh panitia untuk dimasukkan ke dalam kolom `id_jadwal_to` pada file CSV Import Peserta.

---

## 👥 3. Manajemen Data Peserta & Import Massal (V3)

### A. Fitur Filter Berjenjang (Cascading Filter)

Filter data peserta kini menggunakan sistem bertingkat:
1. **Tahun Ajaran** → Memfilter daftar Batch yang tersedia.
2. **Batch / Gelombang** → Memfilter daftar Sekolah Asal yang relevan pada batch tersebut (via AJAX dinamis).
3. **Sekolah Asal** → Menampilkan peserta spesifik dari sekolah tersebut.

Setiap perubahan seleksi akan otomatis me-reload dropdown di bawahnya.

### B. Format File CSV Peserta (V3) & Mekanisme Upsert

Sistem menggunakan teknik **Bulk Upsert (`updateOrCreate`)** berbasis kolom `username`:

**Header CSV Wajib:**
```csv
username,password,nama,sekolah_asal,tanggal_lahir,id_jadwal_to
```

**Contoh Isi Baris CSV:**
```csv
username,password,nama,sekolah_asal,tanggal_lahir,id_jadwal_to
2026001,rahasia123,Muhammad Fikri Saputra,SMP Negeri 1 Sleman,2011-04-15,3
2026002,pass456,Aisyah Putri Maharani,MTsN 1 Yogyakarta,2011-08-22,3
```

**Aturan Format CSV Peserta:**

| Kolom | Wajib | Keterangan |
|---|---|---|
| `username` | ✅ | Nomor CBT unik peserta. Digunakan sebagai kunci upsert. |
| `password` | ✅ | Password akun CBT peserta. |
| `nama` | ✅ | Nama lengkap (otomatis dikonversi ke HURUF KAPITAL). |
| `sekolah_asal` | ✅ | Nama sekolah asal (otomatis dikonversi ke HURUF KAPITAL). |
| `tanggal_lahir` | ✅ | Format **YYYY-MM-DD** (contoh: `2011-04-15`). Wajib tepat! |
| `id_jadwal_to` | ✅ | **Angka ID** dari kolom paling kiri tabel Master Jadwal Admin. |

> **Perubahan dari V2:** Kolom `link_soal` telah **dihapus** dari format CSV. Link CBT kini diatur secara terpusat di Master Jadwal TO (kolom `link_cbt_asal` & `link_cbt_direct`).

### C. Hapus Massal (Bulk Delete)
1. Centang baris peserta yang ingin dihapus, atau centang kotak **Select All** di pojok kiri atas tabel.
2. Tombol merah **"Hapus Terpilih (X)"** akan otomatis menyala.
3. Klik tombol dan konfirmasi persetujuan. Seluruh data peserta dan relasi nilainya akan dihapus bersih dari database.

---

## 📈 4. Manajemen Nilai (Format V3)

Menu **Nilai Ujian** berfungsi untuk memuat transkrip perolehan nilai subtes dari sistem CBT ke portal siswa.

### A. Download Template CSV Nilai

1. Klik tombol **"Import Nilai (CSV)"** di halaman Nilai Ujian.
2. Klik link **"Download Template CSV Nilai (Format V3)"**.
3. File CSV yang diunduh sudah otomatis terisi kolom `username` seluruh peserta terdaftar dengan kolom nilai yang siap diisi.

### B. Format CSV Nilai (V3)

**Header CSV:**
```csv
username,subtes_1,subtes_2,subtes_3,subtes_4
```

**Keterangan Kolom:**

| Kolom | Subtes |
|---|---|
| `subtes_1` | Penalaran Umum |
| `subtes_2` | Literasi Bahasa Indonesia |
| `subtes_3` | Literasi Bahasa Inggris |
| `subtes_4` | Numerasi (Matematika) |

**Contoh Isi:**
```csv
username,subtes_1,subtes_2,subtes_3,subtes_4
2026001,90,85,92,87
2026002,,,78,
```

> **Perubahan dari V2:** Kolom `nama`, `skor_total`, dan `status` telah **dihapus** dari format CSV Nilai. Sistem tidak lagi melakukan kalkulasi total/status secara otomatis. Nilai kosong (null) disimpan aman.

### C. Import Nilai

1. Pilih file CSV yang sudah diisi.
2. Klik **"Unggah & Simpan Nilai"**.
3. Sistem akan mencocokkan baris berdasarkan kolom `username` dan melakukan upsert (`updateOrCreate`) secara otomatis.

---

## ⚙️ 5. Kontrol Visibilitas Per-Batch (V3)

Sejak V3, visibilitas nilai dan pembahasan **dikontrol per Batch Jadwal TO**, bukan lewat sakelar global semata.

### Cara Mengaktifkan Nilai untuk Satu Batch:
1. Buka menu **Jadwal TO**.
2. Klik **Edit** pada batch yang nilai-nya ingin dirilis.
3. Aktifkan toggle **"Visibilitas Pengumuman Nilai"**.
4. Opsional: Isi **"Jadwal Rilis Nilai"** (datetime) untuk rilis otomatis terjadwal.
5. Klik **Simpan Perubahan**.

### Logika Prioritas Visibilitas:
- Peserta yang terdaftar di suatu Batch hanya bisa melihat nilai **jika** toggle `is_nilai_active` pada Jadwal-nya aktif **DAN** (jika diisi) tanggal rilis sudah terlewati.
- Peserta diwajibkan memiliki record data nilainya terlebih dahulu untuk dapat mengakses fitur Nilai maupun Unduh Pembahasan. Hal yang sama berlaku untuk rilis Pembahasan.

---

## 📑 6. Distribusi Pembahasan PDF

1. Buka menu **File Pembahasan** di Pengaturan.
2. Unggah file materi solusi dalam format PDF (maksimal 25MB).
3. Setelah status penyimpanan bertanda hijau (*File Terdeteksi*), aktifkan toggle **"Visibilitas Unduh Pembahasan"** pada Jadwal TO terkait agar tombol download di dashboard siswa aktif untuk batch tersebut.

---

## ⚙️ 7. Pengaturan Sistem Global (2FA Tanggal Lahir)

Menu **Pengaturan Global** kini dikhususkan untuk mengelola sistem keamanan login peserta (Autentikasi 2-Faktor / 2FA).

- Jika sakelar **Verifikasi Tanggal Lahir** diaktifkan, peserta wajib mengisi Tanggal Lahir dengan benar setelah memasukkan username pada form login.
- Jika dimatikan, peserta dapat login hanya menggunakan username saja (mode 1-Step). Ini sangat berguna untuk skenario darurat ketika banyak peserta yang lupa tanggal lahir saat hari pelaksanaan ujian.

---

## 🗂️ Lampiran: Ringkasan Perubahan Format CSV V2 → V3

| Aspek | Format V2 | Format V3 |
|---|---|---|
| **CSV Peserta** — Kolom Batch | Dropdown global di UI import | Kolom `id_jadwal_to` langsung di CSV |
| **CSV Peserta** — Link Soal | Kolom `link_soal` di CSV | Dihapus; link diatur di Master Jadwal |
| **CSV Nilai** — Header | `username,nama,subtes_1..4,skor_total,status` | `username,subtes_1,subtes_2,subtes_3,subtes_4` |
| **CSV Nilai** — Template Dinamis | Dropdown Batch di modal import | Link download tunggal (template isi semua peserta) |
| **Visibilitas Nilai** | Sakelar global di Pengaturan | Toggle per-Batch di form Jadwal TO |
| **Visibilitas Pembahasan** | Sakelar global di Pengaturan | Toggle per-Batch di form Jadwal TO |
| **Link CBT** | Satu kolom `link_soal` di data peserta | `link_cbt_asal` (kartu cetak) + `link_cbt_direct` (auto-login) di Jadwal TO |
