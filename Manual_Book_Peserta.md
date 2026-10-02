# 📘 Buku Panduan Pengguna (Manual Book Peserta)
## Sistem Informasi Cek Kartu & Nilai TO TKA SMP/MTs - SMA UII Yogyakarta
**(Versi 3.0 — Rilis Oktober 2026)**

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

## 🪪 2. Tab 1: Kartu Tanda Peserta & Akses CBT

Pada tab ini, Anda dapat melihat informasi lengkap pendaftaran ujian Anda:

1. **Rincian Akun CBT:** Berisi `Username` dan `Password` akun ujian CBT.
2. **Jadwal & Gelombang (Batch):** Menampilkan Batch Try Out yang Anda ikuti serta jam pelaksanaan sesi ujian.
3. **Link Portal CBT (Asal):** Tercetak di bawah kotak kredensial — merupakan alamat utama portal CBT resmi SMA UII.
4. **Tombol "Menuju Link CBT" (Auto-Redirect):**
   - Klik tombol biru ini untuk membuka tab baru yang langsung membawa kredensial Anda ke portal CBT — **tanpa perlu mengetikkan username dan password ulang**. Sistem otomatis menambahkan parameter login ke URL.
   - Jika tombol berwarna abu-abu atau tidak bisa diklik, berarti panitia belum mengonfigurasi link CBT untuk gelombang Anda.
5. **Tombol "Download / Cetak Kartu":**
   - Membuka halaman kartu peserta format bersih (*print-friendly*), lengkap dengan Kop Resmi berlogo SMA UII dan identitas diri.
   - Pada halaman cetak, tersedia juga tombol **"Menuju CBT"** dengan fungsi auto-redirect yang sama.
   - Gunakan kombinasi tombol keyboard `Ctrl + P` untuk mencetak kartu fisik atau menyimpannya sebagai file PDF.

---

## 📊 3. Tab 2: Pengecekan Skor & Hasil Nilai Ujian

Tab ini menampilkan transkrip perolehan hasil pengerjaan Try Out TKA.

### Status Badge di Tab "Cek Nilai":
- **"Belum Rilis"** (merah): Panitia belum membuka pengumuman nilai untuk gelombang Anda.
- **"Nilai belum diunggah"** (kuning): Nilai sudah boleh dirilis, namun data nilai Anda belum dimasukkan oleh panitia ke sistem.
- **"Tersedia"** (hijau): Nilai sudah bisa dilihat — klik tab untuk membuka rinciannya.

### Rincian Nilai yang Ditampilkan:
Jika nilai sudah tersedia, Anda akan melihat rincian skor per subtes:
1. **Penalaran Umum**
2. **Literasi Bahasa Indonesia**
3. **Literasi Bahasa Inggris**
4. **Numerasi (Matematika)**

Serta tampilan konfirmasi identitas (nama, nomor peserta, asal sekolah).

> **Catatan V3:** Sistem tidak lagi menampilkan "Skor Total" secara otomatis. Nilai yang ditampilkan adalah hasil per subtes apa adanya dari panitia.

---

## 📚 4. Tab 3: Unduh Buku Pembahasan & Kunci Jawaban Soal

Setelah sesi ujian selesai dan panitia mengaktifkan akses materi:

### Status Badge di Tab "Pembahasan":
- **"Belum Rilis"** (merah): Panitia belum membuka akses pembahasan untuk gelombang Anda.
- **"Belum Ada"** (kuning): Akses sudah dibuka, namun file PDF belum diunggah panitia ke sistem.
- **"Tersedia"** (hijau): File pembahasan sudah bisa diunduh — klik tab untuk mengakses tombol download.

### Cara Mengunduh:
1. Klik tab **"Pembahasan"**.
2. Jika tombol berwarna hijau dengan label **"Download Pembahasan PDF"**, klik tombol tersebut untuk mengunduh e-book kupas tuntas soal TO TKA SMA UII.
3. Jika tombol berwarna abu-abu (terkunci), berarti panitia sedang mempersiapkan dokumen atau sesi pembahasan terjadwal belum dimulai — cek kembali di lain waktu.

---

## 📞 5. Layanan Bantuan & Kontak Panitia

Jika mengalami kendala teknis (username hilang, data tanggal lahir salah, atau lupa kredensial), silakan menghubungi panitia Sekretariat Panitia TO TKA SMA UII Yogyakarta melalui kontak WhatsApp panitia yang tertera pada brosur pendaftaran.
