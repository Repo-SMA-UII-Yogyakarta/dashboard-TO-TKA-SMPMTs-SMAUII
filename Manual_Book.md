# PANDUAN PENGGUNAAN & MANUAL BOOK
## SISTEM INFORMASI DASHBOARD TO TKA SMP/MTs SMA UII

Selamat datang di Buku Panduan Resmi Sistem Informasi TO TKA SMP/MTs SMA UII Yogyakarta. Dokumen ini menjelaskan tata cara pengoperasian aplikasi, baik untuk Administrator maupun alur login peserta.

---

## 1. Panduan Login Administrator

Akses panel administrator dilakukan melalui rute khusus yang terpisah dari portal peserta.

- **URL Panel Admin:** `http://localhost:8000/admin/login` (atau `/admin/login` pada domain server)
- **Akun Bawaan (Default Seeder):**
  - **Username:** `admin`
  - **Password:** `admin123`

> [!IMPORTANT]
> Demi keamanan, setelah sistem dideploy ke lingkungan produksi (production), segera perbarui password admin melalui database atau tambahkan fitur pergantian profil.

---

## 2. Format Template & Tata Cara Impor Data Peserta (CSV)

Sistem menggunakan teknik **Bulk Upsert (`updateOrCreate`)**.
- Jika `username` belum ada di basis data: data akan **dibuat baru**.
- Jika `username` sudah ada di basis data: data akan **diperbarui otomatis** tanpa menimbulkan error duplikasi.

### A. Format Header Kolom CSV Peserta
File harus disimpan dengan ekstensi `.csv` (pemisah koma `,`) dengan kolom baris pertama persis seperti berikut:

```csv
username,password,nama,sekolah_asal,tanggal_lahir,sesi_waktu,link_soal,nomor_peserta,ruangan
```

### B. Contoh Data CSV Peserta
```csv
username,password,nama,sekolah_asal,tanggal_lahir,sesi_waktu,link_soal,nomor_peserta,ruangan
2026001,rahasia123,Muhammad Fikri Saputra,SMP Negeri 1 Sleman,2011-04-15,Sesi 1 (08.00 - 10.00 WIB),https://cbt.smauii.sch.id/exam/demo,TKA-2026-001,Lab Komputer 1
2026002,pass456,Aisyah Putri Maharani,MTsN 1 Yogyakarta,2011-08-22,Sesi 2 (10.30 - 12.30 WIB),https://cbt.smauii.sch.id/exam/demo,TKA-2026-002,Lab Komputer 2
2026003,cbt789,Budi Santoso,SMP Negeri 4 Depok,2011-01-10,Sesi 1 (08.00 - 10.00 WIB),https://cbt.smauii.sch.id/exam/demo,TKA-2026-003,Lab Komputer 1
```

> [!WARNING]
> **Format Tanggal Lahir Wajib:** `YYYY-MM-DD` (Tahun-Bulan-Tanggal, contoh: `2011-04-15`). Format ini krusial karena digunakan untuk verifikasi login langkah ke-2 peserta.

---

## 3. Format Template & Tata Cara Impor Nilai Peserta (CSV)

Pengunggahan nilai dilakukan melalui menu **Nilai Ujian -> Import Nilai (CSV)**. Sistem otomatis mencocokkan data nilai dengan tabel peserta berdasarkan kolom `username`.

### A. Format Header Kolom CSV Nilai
```csv
username,skor_total,peringkat,penalaran,literasi_indo,literasi_inggris,numerasi,status
```

### B. Contoh Data CSV Nilai
```csv
username,skor_total,peringkat,penalaran,literasi_indo,literasi_inggris,numerasi,status
2026001,88.50,1,90,85,92,87,Sangat Baik
2026002,76.00,15,75,80,70,79,Baik
2026003,65.25,40,60,68,65,68,Cukup
```

---

## 4. Panduan Bulk Delete (Hapus Massal)

1. Masuk ke menu **Data Peserta**.
2. Gunakan centang (**Checkbox**) di baris kiri data siswa yang ingin dihapus, atau centang kotak **Select All** di bagian header tabel untuk memilih semua peserta pada halaman tersebut.
3. Tombol merah **"Hapus Terpilih (X)"** akan otomatis menyala dan menampilkan jumlah data yang terpilih.
4. Klik tombol tersebut, lalu konfirmasi dialog browser. Data peserta beserta transkrip nilai terkait akan terhapus secara *cascade*.

---

## 5. Panduan Pengelolaan File Pembahasan & Sakelar Tombol Siswa

Aplikasi menerapkan **Aturan Keamanan Ganda (Dual Validation)**:
- Tombol pembahasan di dashboard siswa **hanya akan aktif** jika:
  1. File fisik PDF telah diunggah ke server (`storage/app/public/pembahasan/`), **DAN**
  2. Status sakelar di panel admin bernilai **AKTIF (ON)**.

### Langkah Aktivasi Pembahasan:
1. Buka menu **File Pembahasan** di panel admin.
2. Pada panel 1 (*Upload Berkas PDF*), pilih file PDF pembahasan lalu klik **Unggah / Perbarui PDF**.
3. Pastikan kotak status bertuliskan hijau: *"File PDF Terdeteksi di Storage Server"*.
4. Pada panel 2, klik tombol **"Hidupkan Akses Pembahasan (ON)"**.
5. Jika tombol siswa ingin dinonaktifkan kembali, cukup klik **"Matikan Akses Pembahasan (OFF)"**.

---

## 6. Alur Login Peserta (2-Step Verification)

1. **Langkah 1 (Input Username CBT):**
   - Siswa mengakses portal utama `/peserta/login`.
   - Siswa memasukkan `username` CBT.
   - Jika username salah/tidak ada: Sistem memunculkan alert merah:
     > *"Username Anda tidak ditemukan dalam server, silakan hubungi admin yang bertugas."*
2. **Langkah 2 (Konfirmasi Tanggal Lahir):**
   - Jika username terdaftar, sistem menampilkan nama peserta yang disensor demi privasi.
   - Siswa diminta memasukkan **Tanggal Lahir**.
   - Jika tanggal lahir cocok: Siswa langsung masuk ke Dashboard utama (Tab Kartu Peserta, Cek Nilai, Pembahasan).

---

## 7. Cetak Kartu Peserta
- Pada Dashboard peserta (Tab 1), klik tombol hijau **"Download / Cetak Kartu"**.
- Tab browser baru akan terbuka dengan tampilan kartu polos (bebas dari navbar aplikasi), dilengkapi dengan Kop Resmi SMA UII, kotak pasfoto, detail ruang, dan tata tertib siap cetak (Ctrl + P).

---
*Manual Book ini disusun oleh tim pengembang untuk kelancaran penyelenggaraan Try Out TKA SMP/MTs SMA UII.*
