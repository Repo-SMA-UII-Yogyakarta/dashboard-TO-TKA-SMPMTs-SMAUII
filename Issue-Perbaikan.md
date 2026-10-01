# 🛠️ Issue Tracker & Perbaikan: Aplikasi Cek Kartu & Nilai TO (SMA UII)

**Role Tujuan:** Junior Programmer / AI Builder
**Context:** Aplikasi web responsive "Cek Kartu & Nilai TO TKA SMP MTs SMA UII" berbasis Laravel 13, MySQL, dan Tailwind CSS.

---

## 📋 1. Urutan Eksekusi Step-by-Step

Disarankan mengeksekusi issue ini dengan urutan berikut untuk meminimalkan *breaking changes*:

1. **Step 1: Dokumentasi & Branding Dasar**
   - Update `README.md` sesuai spesifikasi komprehensif, mencantumkan "Antigravity Vibe Coding".
   - Tambahkan logo SMA UII dalam bentuk file gambar ekstensi .png pada komponen header yang memiliki teks UII.
2. **Step 2: Update Skema Database & Migrasi**
   - Buat file migrasi untuk tabel `jadwal_to`.
   - Buat migrasi untuk refactoring tabel `peserta` (tambah `jadwal_to_id`, hapus `ruangan`, `foto`).
   - Buat migrasi untuk refactoring tabel `nilai` (hapus `peringkat`, `skor_akhir`).
   - Jalankan `php artisan migrate`.
3. **Step 3: Update Model**
   - Buat model `JadwalTo`.
   - Update model `Peserta` dan `Nilai` (sesuaikan fillable, hapus variabel yang dibuang, buat relasi baru `jadwal_to_id`).
4. **Step 4: Refactoring Routing (`routes/web.php`)**
   - Sesuaikan routing agar peserta bisa langsung mengakses root domain `/` tanpa prefix `/peserta`. Route admin tetap dengan prefix `../admin/..`.
5. **Step 5: Pengembangan Backend (Modul Admin)**
   - Buat controller untuk CRUD master `JadwalTo`.
   - Update controller `Peserta` (Filtering dinamis sekolah/jadwal, Import CSV + auto-fill & sanitasi).
   - Update controller `Nilai` (Generator Template CSV dinamis berdasarkan Batch, Import Nilai yang menerima nilai null/kosong).
   - Implementasikan *Toggle Verification* (Tanggal Lahir) & *Toggle Visibilitas Nilai* pada konfigurasi/setting database.
6. **Step 6: Penyesuaian Frontend (Dashboard Peserta & Admin)**
   - Update halaman *Cek Nilai* (hapus peringkat/skor, sesuaikan layout grid 2x2 desktop konfirmasi vs rincian nilai & stacking di mobile).
   - Update halaman *Cetak Kartu* (hapus foto/ruangan, ganti dengan Link CBT yang berisi auto-generate parameter URL).
   - Update list admin peserta (Pagination 10 + tombol Tampilkan Semua, Search bar, Combobox Sekolah dinamis).
7. **Step 7: Perbaikan & Pemisahan Manual Book**
   - Pecah file `Manual_Book.md` yang ada saat ini menjadi 2 file terpisah: `Manual_Book_Peserta.md` dan `Manual_Book_Admin.md`.
   - Update konten dari masing-masing manual book agar relevan dengan spesifikasi aplikasi yang terbaru (contoh: login tanpa prefix untuk peserta, hilangnya ruangan/foto, dan tambahan filter di sisi admin).

---

## 📂 2. Daftar File yang Harus Dibuat / Diubah

Berikut adalah rincian target file yang terkena dampak:

### A. Database & Model
- **File Baru:**
  - `database/migrations/xxxx_xx_xx_create_jadwal_tos_table.php`
  - `database/migrations/xxxx_xx_xx_update_pesertas_table.php` (Menambah FK `jadwal_to_id`, `dropColumn` ruangan & foto)
  - `database/migrations/xxxx_xx_xx_update_nilais_table.php` (`dropColumn` peringkat & skor_akhir)
  - `app/Models/JadwalTo.php`
- **File Diubah:**
  - `app/Models/Peserta.php`
  - `app/Models/Nilai.php`

### B. Routing & Konfigurasi
- **File Diubah:**
  - `routes/web.php` (Hapus group prefix `/peserta`).
  - `README.md` (Update dokumentasi kredit project dan AI).

### C. Controller
- **File Baru:**
  - `app/Http/Controllers/Admin/JadwalToController.php`
- **File Diubah:**
  - `app/Http/Controllers/Peserta/PesertaDashboardController.php` 
  - `app/Http/Controllers/Admin/PesertaController.php`
  - `app/Http/Controllers/Admin/NilaiController.php`

### D. Blade Views (Frontend & UI)
- **Modul Peserta:**
  - `resources/views/peserta/dashboard.blade.php` 
  - `resources/views/peserta/kartu-print.blade.php` 
  - `resources/views/peserta/tabs/_nilai.blade.php` 
  - *File Komponen Header (Logo Branding)*
- **Modul Admin:**
  - `resources/views/admin/jadwal/index.blade.php`, `create.blade.php`, `edit.blade.php` (Buat Baru)
  - `resources/views/admin/peserta/index.blade.php` (Filter UI & Pagination)
  - `resources/views/admin/peserta/import.blade.php` (Penambahan dropdown jadwal)

### E. Manual Book (Dokumentasi Pengguna)
- **File Dihapus / Dipecah:**
  - `Manual_Book.md`
- **File Baru:**
  - `Manual_Book_Peserta.md` (Panduan bagi pengguna akhir/peserta)
  - `Manual_Book_Admin.md` (Panduan manajemen data bagi admin)

---

## 💻 3. Code Snippets & Referensi Teknis

### A. Sanitasi & Auto-Fill Data Saat Import CSV (Controller Peserta)
Gunakan fungsi `strtoupper` dan `trim` khusus untuk field `nama_siswa` dan `nama_sekolah`. Auto-fill `link_soal` jika kosong.

```php
// app/Http/Controllers/Admin/PesertaController.php

public function import(Request $request)
{
    // ... logic parsing CSV ...
    
    foreach ($csvData as $row) {
        // Sanitasi Data
        $namaSiswa = strtoupper(trim($row['nama_siswa'] ?? ''));
        $namaSekolah = strtoupper(trim($row['nama_sekolah'] ?? ''));
        
        // Auto-fill Link Soal & Nomor Peserta (Asumsi ada auto-increment generator)
        $linkSoal = !empty($row['link_soal']) ? trim($row['link_soal']) : "https://to-aspdsmp.smauiiyk.sch.id/";
        
        Peserta::updateOrCreate(
            ['username' => $row['username']], // Unique identifier
            [
                'jadwal_to_id'  => $request->jadwal_to_id,
                'nama'          => $namaSiswa,
                'sekolah'       => $namaSekolah,
                'link_soal'     => $linkSoal,
                // ... assign field utama lainnya
            ]
        );
    }
}
```

### B. Logic Filter Dynamic Combobox Sekolah (AJAX)
Endpoint backend untuk combobox Sekolah, agar hanya menampilkan daftar sekolah yang terdaftar pada Jadwal (Tahun & Batch) yang dipilih.

```php
// app/Http/Controllers/Admin/PesertaController.php
public function getSekolahByJadwal(Request $request)
{
    $jadwalId = $request->get('jadwal_to_id');
    $search = $request->get('q'); 

    $query = Peserta::select('sekolah')
        ->where('jadwal_to_id', $jadwalId)
        ->groupBy('sekolah');

    if ($search) {
        // Case-insensitive search bergantung pada collation MySQL
        $query->where('sekolah', 'LIKE', '%' . $search . '%');
    }

    $sekolah = $query->limit(10)->pluck('sekolah');
    return response()->json($sekolah);
}
```
*(Gunakan vanilla JS / Select2 / Alpine.js pada view `index.blade.php` admin untuk fetch API di atas saat `jadwal_to_id` berubah).*

### C. CSV Template Generator Dinamis (Controller Nilai)
Merender file CSV secara dinamis, auto-filled dengan username peserta di Batch bersangkutan. Mengizinkan nilai kosong (null).

```php
// app/Http/Controllers/Admin/NilaiController.php

public function downloadTemplate(Request $request)
{
    $request->validate([
        'jadwal_to_id' => 'required|exists:jadwal_tos,id'
    ]);

    $jadwalId = $request->jadwal_to_id;
    $peserta = Peserta::where('jadwal_to_id', $jadwalId)->get(['username', 'nama']);

    $fileName = 'template_nilai_batch_' . $jadwalId . '.csv';
    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    // Asumsi sub-tes: Literasi Membaca, Numerasi, Sains, dsb. (Disesuaikan realita sistem)
    $columns = ['username', 'nama', 'subtes_1', 'subtes_2', 'subtes_3', 'subtes_4']; 

    $callback = function() use($peserta, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($peserta as $p) {
            $row = [
                $p->username,
                $p->nama,
                '', '', '', '' // Nilai kosong/null akan dibiarkan empty
            ];
            fputcsv($file, $row);
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
```

### D. Auto-Redirect Parameter Tombol Link CBT
Membangun query string yang langsung redirect ke URL CBT membawa username & password.

```html
<!-- Pada resources/views/peserta/kartu-print.blade.php / dashboard -->
@php
    $cbtUrl = $peserta->link_soal ?? 'https://to-aspdsmp.smauiiyk.sch.id/';
    
    // Auto build URL parameter
    $queryParams = http_build_query([
        'username' => $peserta->username,
        'password' => $peserta->password_cleartext // Pastikan menggunakan atribut password yang plain (jika tersedia/disimpan), atau sesuaikan dengan auth CBT
    ]);
    
    $finalUrl = $cbtUrl . '?' . $queryParams;
@endphp

<a href="{{ $finalUrl }}" target="_blank" class="inline-block bg-[#2E3291] text-white font-semibold py-2 px-6 rounded-md shadow-md hover:bg-opacity-90 transition duration-300">
    Menuju Link CBT
</a>
```

### E. Logic Proteksi Tombol "Cek Nilai" Peserta (Proteksi Ganda)
Tombol hanya aktif jika *Toggle* bernilai On DAN peserta yang login memiliki record nilai.

```html
@php
    // $isNilaiPublished = boolean setting dari database/provider
    // Cek relasi nilai (Asumsi menggunakan one-to-one relasi $peserta->nilai)
    $hasNilai = !is_null($peserta->nilai); 
@endphp

@if($isNilaiPublished && $hasNilai)
    <a href="#rincian-nilai" class="bg-[#FAE62A] text-gray-800 font-bold py-2 px-4 rounded shadow">
        Cek Nilai
    </a>
@else
    <button class="bg-gray-400 text-gray-200 cursor-not-allowed py-2 px-4 rounded font-bold" disabled>
        Cek Nilai (Belum Tersedia)
    </button>
@endif
```
