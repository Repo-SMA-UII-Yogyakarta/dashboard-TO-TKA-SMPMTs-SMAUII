# 📘 Buku Panduan Pengguna (Manual Book Peserta)
## Sistem Informasi Cek Kartu & Nilai TO TKA SMP/MTs - SMA UII Yogyakarta

Selamat datang di Panduan Pengguna Resmi untuk peserta **Try Out Tes Kemampuan Akademik (TKA) SMP/MTs SMA UII Yogyakarta**. Dokumen ini dirancang untuk memudahkan siswa dalam mengakses portal, mengecek jadwal ujian, mencetak kartu tanda peserta, langsung menuju link CBT ujian, serta melihat transkrip perolehan nilai dan pembahasan soal.

---

## 🚪 1. Alur Akses Portal & Login Peserta

Siswa dapat mengakses langsung portal tanpa perlu mengetikkan prefix atau direktori tambahan.

- **Alamat URL Portal:** `http://localhost:8000/` (atau langsung ke domain utama situs panitia).

Sistem menerapkan sistem autentikasi pintar (**Two-Step Verification**):

### Langkah 1: Input Username Akun CBT
1. Masukkan **Username Akun CBT** yang telah dibagikan oleh panitia TO SMA UII (contoh: `2026001`).
2. Klik tombol **"Lanjutkan Verifikasi"**.
3. *Catatan Keamanan:* Jika username belum terdaftar atau salah ketik, sistem akan memunculkan pesan peringatan:
   > *"Username Anda tidak ditemukan dalam server, silakan hubungi admin yang bertugas."*

### Langkah 2: Verifikasi Tanggal Lahir (Privasi & Keamanan)
*(Langkah ini otomatis aktif jika verifikasi tanggal lahir diaktifkan panitia)*
1. Sistem akan menampilkan inisial/nama Anda yang telah disensor demi melindungi data pribadi (contoh: `AHMAD R****`).
2. Masukkan **Tanggal Lahir** Anda dengan format `Tahun-Bulan-Tanggal` (atau pilih melalui widget kalender yang tersedia).
3. Klik tombol **"Masuk ke Dashboard"**.
4. Setelah verifikasi berhasil, Anda akan langsung dialihkan ke halaman **Dashboard Utama Peserta**.

---

## 🪪 2. Tab 1: Kartu Tanda Peserta & Akses CBT Langsung

Pada tab ini, Anda dapat melihat informasi lengkap pendaftaran ujian Anda:
1. **Rincian Akun CBT:** Berisi `Username` dan `Password` akun ujian CBT. Tersedia tombol **Salin** untuk mempermudah copy-paste.
2. **Jadwal & Gelombang (Batch):** Menampilkan Batch Try Out yang Anda ikuti serta jam pelaksanaan sesi ujian.
3. **Tombol "Menuju Link CBT" (Auto-Redirect):**
   - Mengklik tombol biru ini akan membuka tab baru yang langsung membawa kredensial akun Anda (auto parameter) menuju portal Computer-Based Test resmi SMA UII tanpa perlu mengetikkan ulang username dan password.
4. **Tombol "Download / Cetak Kartu":**
   - Membuka halaman kartu peserta format bersih (*print-friendly*), lengkap dengan Kop Resmi berlogo SMA UII dan identitas diri.
   - Gunakan kombinasi tombol keyboard `Ctrl + P` untuk mencetak kartu fisik atau menyimpannya sebagai file PDF.

---

## 📊 3. Tab 2: Pengecekan Skor & Hasil Nilai Ujian

Tab ini menampilkan transkrip perolehan hasil pengerjaan Try Out TKA:

### Status Proteksi Nilai:
- **Jika Pengumuman Masih Ditutup Panitia / Skor Sedang Dievaluasi:**
  - Tab akan menampilkan status terkunci *"Data Nilai Terkunci / Pengumuman Nilai Belum Dibuka"*. Tombol unduh/cek nilai tidak dapat ditekan hingga masa sanggah dan verifikasi selesai.
- **Jika Nilai Sudah Resmi Diumumkan:**
  - Tampilan akan beralih ke layout responsif modern:
    1. **Skor Akhir (Total):** Angka perolehan rata-rata skor akhir beserta status kualifikasi.
    2. **Konfirmasi Identitas:** Rincian nama siswa, nomor peserta, dan asal sekolah.
    3. **Rincian Per Subtes:** Skor pencapaian masing-masing subtes:
       - Penalaran Umum
       - Literasi Bahasa Indonesia
       - Literasi Bahasa Inggris
       - Numerasi (Matematika)

---

## 📚 4. Tab 3: Unduh Buku Pembahasan & Kunci Jawaban Soal

Setelah sesi ujian selesai dan panitia mengaktifkan akses materi:
1. Klik tab **"Pembahasan"**.
2. Jika tombol berwarna hijau dengan label **"Download Pembahasan PDF"**, klik tombol tersebut untuk mengunduh e-book kupas tuntas soal TO TKA SMA UII.
3. Jika tombol berwarna abu-abu (terkunci), berarti panitia sedang mempersiapkan dokumen atau sesi pembahasan terjadwal belum dimulai.

---

## 📞 5. Layanan Bantuan & Kontak Panitia

Jika mengalami kendala teknis (username hilang, data tanggal lahir salah, atau lupa kredensial), silakan menghubungi panitia Sekretariat Panitia TO TKA SMA UII Yogyakarta melalui kontak WhatsApp panitia yang tertera pada brosur pendaftaran.
