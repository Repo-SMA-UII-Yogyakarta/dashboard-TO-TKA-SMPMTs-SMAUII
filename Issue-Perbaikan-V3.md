# Spesifikasi Perbaikan Sistem - V3

Dokumen ini berisi spesifikasi teknis dan urutan langkah (Action Plan) untuk melakukan refactoring, update fitur, serta pembersihan kode pada sistem. Instruksi disusun dengan spesifik dan presisi agar tidak terjadi kebingungan saat dieksekusi.

**Tugas Utama:**
Silakan jalankan langkah-langkah di bawah ini secara berurutan. Setelah setiap langkah selesai, pastikan untuk melakukan testing ringan atau memastikan tidak ada *error* (terutama terkait missing column/method).

---

## 1. REFACTORING DATABASE & STRUKTUR TABEL

**Langkah 1.1: Buat File Migrasi**
Jalankan perintah untuk membuat migrasi baru:
```bash
php artisan make:migration update_jadwal_tos_and_nilai_tables_v3
```

Di dalam file migrasi tersebut, tambahkan *schema update* berikut:

**Pada `up()`:**
```php
Schema::table('jadwal_tos', function (Blueprint $table) {
    $table->string('link_cbt_asal')->nullable()->after('nama'); 
    $table->string('link_cbt_direct')->nullable()->after('link_cbt_asal');
    $table->boolean('is_nilai_active')->default(false);
    $table->dateTime('nilai_released_at')->nullable();
    $table->boolean('is_pembahasan_active')->default(false);
    $table->dateTime('pembahasan_released_at')->nullable();
});

Schema::table('nilai', function (Blueprint $table) {
    $table->dropColumn(['skor_total', 'status']);
});
```

**Pada `down()`:**
```php
Schema::table('jadwal_tos', function (Blueprint $table) {
    $table->dropColumn([
        'link_cbt_asal', 'link_cbt_direct', 
        'is_nilai_active', 'nilai_released_at', 
        'is_pembahasan_active', 'pembahasan_released_at'
    ]);
});

Schema::table('nilai', function (Blueprint $table) {
    // Sesuaikan tipe data dengan kolom sebelumnya jika rollback dibutuhkan
    $table->integer('skor_total')->nullable(); 
    $table->string('status')->nullable();
});
```
*Note: Jalankan `php artisan migrate` setelah file ini siap.*

**Langkah 1.2: Pembaruan Model & Relasi**
- **Model `JadwalTo.php`:**
  Tambahkan kolom-kolom baru tersebut ke dalam property `$fillable`.
  ```php
  protected $fillable = [
      // ... atribut lama ...
      'link_cbt_asal', 'link_cbt_direct', 
      'is_nilai_active', 'nilai_released_at', 
      'is_pembahasan_active', 'pembahasan_released_at'
  ];
  ```
  Tambahkan *helper method* untuk logika visibilitas:
  ```php
  public function isNilaiAvailable()
  {
      if (!$this->is_nilai_active) return false;
      if (is_null($this->nilai_released_at)) return true;
      return now()->greaterThanOrEqualTo($this->nilai_released_at);
  }

  public function isPembahasanAvailable()
  {
      if (!$this->is_pembahasan_active) return false;
      if (is_null($this->pembahasan_released_at)) return true;
      return now()->greaterThanOrEqualTo($this->pembahasan_released_at);
  }
  ```
  *(Pastikan Carbon/now() disesuaikan dengan zona waktu yang benar `config/app.php`).*

- **Model `Nilai.php`:**
  - Hapus `skor_total` dan `status` dari `$fillable` (jika ada).
  - **PENTING:** Hapus semua *accessor*, *mutator*, fungsi kalkulasi (seperti fungsi perhitungan nilai akhir yang menjumlah subtes), atau validasi kelulusan yang melibatkan kolom `skor_total` dan `status`.

**Langkah 1.3: Pembersihan Kode secara Menyeluruh (Global Search)**
Cari keyword `skor_total` dan `status` di folder `app/` dan `resources/views/`. Hapus semua baris kode pemanggilan variabel/kolom tersebut pada Controllers, API Resources, dan Blade Views.

---

## 2. MODUL PESERTA (FRONTEND & DASHBOARD)

**Langkah 2.1: Manajemen Link CBT (Cetak Kartu)**
Buka file `resources/views/.../kartu-print.blade.php` (atau file view khusus cetak kartu).
Ubah baris/informasi link CBT agar merujuk pada:
```blade
{{ $peserta->jadwalTo->link_cbt_asal ?? 'Link belum tersedia' }}
```

**Langkah 2.2: Manajemen Link CBT (Dashboard Peserta)**
Buka file `resources/views/.../dashboard.blade.php` (dashboard peserta).
Pada action button "Menuju Link CBT" / "Mulai Ujian", perbarui atribut `href`-nya:
```blade
<a href="{{ $peserta->jadwalTo->link_cbt_direct }}?username={{ urlencode($peserta->username) }}&password={{ urlencode($peserta->password) }}" target="_blank" class="btn ...">
    Menuju Link CBT
</a>
```

**Langkah 2.3: Akses Pembahasan Peserta**
Pastikan *query* pemanggilan pembahasan di controller dashboard difilter berdasarkan `jadwal_to_id` yang aktif pada peserta tersebut. Hanya pembahasan dari batch jadwal tersebut yang boleh muncul.
Contoh logika (sesuaikan nama relasi/model yang ada):
```php
$pembahasan = Pembahasan::where('jadwal_to_id', auth()->user()->jadwal_to_id)->get();
```

---

## 3. MODUL ADMIN: FILTER DASHBOARD & CASCADING DROPDOWN

*(Gunakan Livewire, Alpine.js, Vue, atau jQuery AJAX, pilih sesuai tech-stack yang sedang berjalan. Logika di bawah adalah standar spesifikasi data).*

**Langkah 3.1: Logika UI Cascading Dropdown**
- **Dropdown 1: Tahun Pelaksanaan**. (Default Aktif).
- **Dropdown 2: Batch / Jadwal TO**. (Default: *Disabled*). Akan aktif dan terisi data batch hanya *setelah* pengguna memilih Tahun Pelaksanaan.
- **Dropdown 3: Sekolah Asal (Combobox / Select2)**. (Default: *Disabled*). Akan aktif *setelah* Batch dipilih. Data yang di-*load* hanya nama-nama sekolah yang terdapat pada batch yang dipilih. Dropdown ini wajib dapat diketik (*searchable*) secara *case-insensitive*.

**Langkah 3.2: Endpoint/Query Pencarian Sekolah Asal**
Pada controller yang menangani AJAX request untuk Dropdown 3, ambil daftar sekolah unik:
```php
$sekolahAsal = Peserta::where('jadwal_to_id', $request->jadwal_to_id)
    ->when($request->search, function ($query, $search) {
        // Case-insensitive matching (ilike untuk PGSQL, like untuk MySQL)
        return $query->where('sekolah_asal', 'like', '%' . $search . '%');
    })
    ->select('sekolah_asal')
    ->distinct()
    ->get();
```

---

## 4. MODUL ADMIN: INPUT/EDIT PESERTA & BULK IMPORT PESERTA

**Langkah 4.1: Form Input Satuan & Edit Peserta**
Pada `resources/views/admin/peserta/create.blade.php` dan `edit.blade.php`, terapkan Cascading Dropdown (Tahun -> Batch) yang sama persis seperti di Modul Dashboard untuk pengisian `jadwal_to_id`. (Gunakan script AJAX yang *reusable* dari Langkah 3.1).

**Langkah 4.2: Bulk Import Peserta (Penghapusan Dropdown Global)**
Pada file view `resources/views/admin/peserta/import.blade.php`, HAPUS *dropdown* pilihan jadwal/gelombang yang biasa dipilih sebelum upload.

**Langkah 4.3: Penyesuaian Class Import Peserta**
Buka file class *import* peserta (misal: `app/Imports/PesertaImport.php`).
Sesuaikan *mapping* agar memproses struktur *header* CSV baru:
`username`, `password`, `nama`, `sekolah_asal`, `tanggal_lahir`, `id_jadwal_to`
- Parse tanggal lahir agar format DD-MM-YYYY menjadi `Y-m-d`:
  ```php
  $tanggal_lahir = \Carbon\Carbon::createFromFormat('d-m-Y', $row['tanggal_lahir'])->format('Y-m-d');
  ```
- *Mapping* `id_jadwal_to` (dari CSV) menjadi field `jadwal_to_id` (di tabel Database). Hal ini menggantikan pemilihan *batch* secara global di tampilan UI.

---

## 5. MODUL ADMIN: BULK IMPORT NILAI & HAPUS TEMPLATE DINAMIS

**Langkah 5.1: Penghapusan Tombol Template Dinamis**
Buka `resources/views/admin/nilai/index.blade.php` (atau view upload nilai terkait), lalu cari dan **HAPUS** HTML button/link untuk "Dropdown Template Nilai Dinamis" yang sudah tidak digunakan.

**Langkah 5.2: Penyesuaian Class Import Nilai**
Buka file class *import* nilai (misal: `app/Imports/NilaiImport.php`).
Sesuaikan logika pencocokan dari *header* CSV yang baru:
`username`, `subtes_1`, `subtes_2`, `subtes_3`, `subtes_4`
- Gunakan field `username` (milik Peserta) untuk mencari peserta yang relevan dan memperbarui tabel Nilai-nya (untuk ke-4 kolom subtes tersebut). Tidak ada kalkulasi *skor total* atau *status*.

---

## 6. MODUL ADMIN: KONTROL JADWAL TO, VISIBILITAS & SCHEDULER

**Langkah 6.1: Menampilkan ID Jadwal TO**
Pada file `resources/views/admin/jadwal/index.blade.php` (tabel master jadwal), tambahkan header `<th>ID</th>` dan tampilkan `$jadwal->id`. Letakkan di kolom paling kiri agar *Admin* mudah merujuk ID ini untuk mengisi file CSV Import.

**Langkah 6.2: Form Pengaturan Visibilitas per Batch**
Pada view form tambah/edit Jadwal TO (`create.blade.php`, `edit.blade.php`), tambahkan kontrol berikut:
- **Visibilitas Nilai:**
  - Input Toggle Switch / Checkbox (`name="is_nilai_active"`, nilai 1/0)
  - Input Date/Time Picker (`name="nilai_released_at"`, type="datetime-local")
- **Visibilitas Pembahasan:**
  - Input Toggle Switch / Checkbox (`name="is_pembahasan_active"`, nilai 1/0)
  - Input Date/Time Picker (`name="pembahasan_released_at"`, type="datetime-local")

Sesuaikan form request validation pada Controller untuk menerima field ini.

**Langkah 6.3: Integrasi Visibilitas ke Dashboard Siswa**
Buka kembali Controller dan View untuk Dashboard Siswa.
- Cek ketersediaan nilai dengan menggunakan method pembantu di Model:
  ```php
  $isNilaiTersedia = $peserta->jadwalTo->isNilaiAvailable();
  ```
- Pada Blade dashboard, kondisikan tombol Nilai:
  - Jika `$isNilaiTersedia` bernilai `false`, maka tombol *Disabled* (Atau muncul keterangan "Belum Rilis").
  - Jika `$isNilaiTersedia` bernilai `true`, cek ulang ketersediaan record tabel nilai milik siswa tersebut. Jika `!$peserta->nilai` (kosong), tombol tetap *Disabled* dengan keterangan "Nilai belum diunggah".
- Lakukan pendekatan logika yang sama persis untuk modul Pembahasan dengan method `$peserta->jadwalTo->isPembahasanAvailable()`.

---

## 7. URUTAN EKSEKUSI (CHECKLIST) UNTUK JUNIOR AGENT

Silakan centang/tandai saat mengeksekusi instruksi ini:
- [x] 1. Buat file migration baru (`update_jadwal_tos_and_nilai_tables_v3`) untuk penyesuaian tabel `jadwal_tos` dan `nilai` (hapus kolom skor_total & status). Jalankan migrasi.
- [x] 2. Perbarui properti `$fillable`, *method accessor*, dan relasi pada Model `JadwalTo`, `Peserta`, dan `Nilai`. Lakukan pencarian global (Ctrl+Shift+F) untuk membersihkan sisa kode `skor_total` dan `status`.
- [x] 3. Update logika UI dan Controller Admin untuk fitur **Cascading Filter** (Tahun → Batch → Sekolah Asal) berjenis *Searchable Combobox* di Dashboard Admin dan Form Tambah/Edit Peserta.
- [x] 4. Perbarui UI dan Class Import CSV Peserta sesuai struktur kolom baru. Pastikan field `id_jadwal_to` menjadi Foreign Key yang benar, form global dihapus, dan konversi format tanggal diterapkan.
- [x] 5. Perbarui UI dan Class Import CSV Nilai sesuai struktur kolom baru. Pastikan hapus dropdown template dinamis dari views.
- [x] 6. Update Controller Peserta & Tampilan Blade (`@dashboard` dan `@kartu-print`) untuk penanganan tautan CBT yang dibedakan (`link_cbt_asal` vs `link_cbt_direct`). Sertakan *autofill url param* untuk link *direct*.
- [x] 7. Implementasikan fitur Penjadwalan (Scheduler & Toggle Visibilitas) Nilai dan Pembahasan per Batch di tabel/form Jadwal TO Admin. Terapkan limitasi ini ke tampilan Dashboard Peserta dengan mengecek eksistensi datanya.
- [x] 8. Perbarui file `README.md`, `Manual_Book_Admin.md` dan `Manual_Book_Peserta.md` dengan dokumentasi format CSV yang baru dan penjelasan lengkap mengenai mekanisme seluruh teknis penggunaan aplikasi.

*(Bila sudah menyelesaikan seluruh langkah, laporkan secara komprehensif apa saja yang telah dikerjakan dan apa saja yang perlu ditambahkan atau direvisi lagi)*
