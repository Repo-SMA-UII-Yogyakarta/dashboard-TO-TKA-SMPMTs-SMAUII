# Issue Perbaikan V4

## 1. MIGRATION & REFACTORING DATABASE
**Tabel jadwal_tos:**
- Tambahkan kolom `sesi_waktu` (string, nullable) untuk menampung jam/sesi ujian (contoh: "Sesi 1 (07.30 - 09.30 WIB)").

**Tabel peserta:**
- DROP / Hapus Kolom `sesi_waktu` dari tabel peserta (karena sesi ujian kini bersifat terpusat pada setiap batch di `jadwal_tos`).

*(Catatan: Penambahan link CBT dan pembersihan tabel nilai tidak perlu dimasukkan karena sudah selesai pada pengerjaan sebelumnya).*

## 2. PERBAIKAN CRUD ADMIN: JADWAL TO & PENGATURAN
**Form & Controller JadwalToController:**
- Tambahkan input `sesi_waktu` pada form create/edit Jadwal TO.
- Pastikan `JadwalToController` menyimpan dan memperbarui kolom `sesi_waktu` ke tabel `jadwal_tos`.

**Halaman Pengaturan Admin (Global Settings):**
- Sederhanakan halaman Pengaturan Admin Global agar hanya mengelola Autentikasi 2-Faktor (2FA) berupa toggle On/Off verifikasi Tanggal Lahir.
- Pastikan sakelar pengumuman nilai/pembahasan tidak ada lagi di Pengaturan Admin Global agar tidak tumpang tindih.

## 3. FRONTEND & BLADE VIEW UPDATES (MODUL PESERTA)
**Pembersihan Referensi `sesi_waktu`:**
- Ubah seluruh pemanggilan `$peserta->sesi_waktu` di seluruh file Blade menjadi menginduk ke relasi `jadwalTo`:
  ```php
  {{ $peserta->jadwalTo->sesi_waktu ?? '-' }}
  ```

**Perbaikan Spesifik pada `_kartu.blade.php` & `kartu-print.blade.php`:**
- Cari bagian kode berikut:
  ```blade
  <span class="text-xs text-gray-400 block">Sesi Ujian / Waktu</span>
  <span class="text-sm font-semibold text-gray-800">{{ $peserta->sesi_waktu ?? '-' }}</span>
  ```
- Ubah secara presisi menjadi:
  ```blade
  <span class="text-xs text-gray-400 block">Sesi Ujian / Waktu</span>
  <span class="text-sm font-semibold text-gray-800">{{ $peserta->jadwalTo->sesi_waktu ?? '-' }}</span>
  ```

## 4. BULK IMPORT & FORM DATA PESERTA
**Form Input/Edit Peserta (Satuan):**
- Hapus field input `sesi_waktu` pada form input/edit peserta (karena sesi otomatis mengikuti `jadwal_to_id` yang dipilih).

**Bulk Import Data Peserta (CSV):**
- Hapus kolom `sesi_waktu` dari file reader/process CSV, Migration, Model Peserta, dan PesertaController.
- **Struktur Terbaru Template CSV Import Peserta:**
  `username, password, nama, sekolah_asal, tanggal_lahir, id_jadwal_to`

*(Catatan: Import nilai tidak perlu disesuaikan lagi karena sudah selesai pada pengerjaan sebelumnya).*

## 5. LOGIKA SYARAT AKSES PESERTA (NILAI & PEMBAHASAN)
- **Status Batch Global:** Nilai / Pembahasan terbuka jika `released_at` IS NULL ATAU `now() >= released_at`. 
- **Proteksi Individu Siswa:**
  - **Tombol Nilai:** Disabled untuk siswa yang record nilainya pada `id_jadwal_to` terkait belum diunggah/kosong.
  - **Tombol Pembahasan:** Disabled untuk siswa yang belum memiliki data nilai (`nilai` IS NULL) pada `id_jadwal_to` terkait. (Siswa wajib memiliki nilai dulu untuk bisa membuka pembahasan).

## 6. DOKUMENTASI & MANUAL BOOK
**Perbarui `Manual_Book_Admin.md`:**
- Update panduan pembuatan Jadwal TO baru dengan menyertakan pengisian `sesi_waktu` dan mengisi release at baik di nilai / pembahasan.
- Hapus kolom `sesi_waktu` dari panduan Bulk Import Peserta.
- Sesuaikan penjelasan Pengaturan Admin yang kini khusus mengelola 2FA Tanggal Lahir.

---
## LANGKAH EKSEKUSI UNTUK AI AGENT:
- **Database Migration:** Buat/jalankan migrasi untuk menambahkan `sesi_waktu` di `jadwal_tos` dan menghapus `sesi_waktu` dari `peserta`.
- **Backend Update:** Update Model JadwalTo, Peserta, Nilai (fillable, cast, dan relasi). Update JadwalToController untuk menangani `sesi_waktu`. Hapus penanganan `sesi_waktu` dari PesertaController dan logika Import CSV Peserta. Sederhanakan Controller Pengaturan Admin (hanya simpan config 2FA).
- **Frontend Update:** Ganti seluruh `$peserta->sesi_waktu` menjadi `$peserta->jadwalTo->sesi_waktu ?? '-'` pada Blade views, khususnya di `_kartu.blade.php` dan `kartu-print.blade.php`.
- **Documentation Update:** Perbarui `Manual_Book_Admin.md`.
