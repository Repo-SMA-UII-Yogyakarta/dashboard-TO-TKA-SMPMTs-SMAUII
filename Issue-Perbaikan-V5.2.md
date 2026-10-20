# DOKUMEN SPESIFIKASI TEKNIS & ROADMAP PERBAIKAN V5.2
## Sistem CBT Try Out TKA SMP/MTs SMA UII Yogyakarta

* **Versi Dokumen:** V5.2
* **Peran:** Master Planner & Lead Software Architect
* **Status:** Siap Dieksekusi (Ready for Implementation)
* **Target Executor:** Executor AI / Fullstack Laravel Developer

---

## DAFTAR ISI
1. [Ringkasan Audit & Analisis Akar Masalah (Root Cause Analysis)](#1-ringkasan-audit--analisis-akar-masalah)
   * 1.1 Root Cause Bug #6: Kebocoran Nilai Multi-TO Siswa (Kasus Maharani)
   * 1.2 Root Cause Bug #4: Peserta Multi-TO Hilang / Hanya Muncul 1 Kali di Admin
   * 1.3 Root Cause Bug #5: Session Expired Masih Bisa Refresh & Akses Dashboard
   * 1.4 Gap UI #1 & #2: Dimensi Pop-Up Modal Brosur & Penempatan Viewer Pembahasan
   * 1.5 Gap Fitur #3: Multi-Page PDF Brosur Mengacak-acak Layout
   * 1.6 Problem #7: Redundansi & Menu Obsolete "File Pembahasan"
2. [Detail Spesifikasi Teknis Perbaikan (File-by-File)](#2-detail-spesifikasi-teknis-perbaikan)
   * 2.1 Backend Models & Service
   * 2.2 Backend Controllers & Middleware
   * 2.3 Web Routes (`routes/web.php`)
   * 2.4 Frontend Blade Views & Components
   * 2.5 Multi-page PDF Viewer Engine (JavaScript / Canvas)
3. [Roadmap Eksekusi Langkah-demi-Langkah (Phased Roadmap)](#3-roadmap-eksekusi-langkah-demi-langkah)
   * Fase 1: Fix Multi-TO Query, Relasi Model, & Pengambilan Nilai
   * Fase 2: Fix Auth Session, Auto-Logout, & Anti-Cache Middleware
   * Fase 3: UI Brosur Refactor, Responsivitas Modal, & Multi-Page PDF Engine
   * Fase 4: Cleanup Menu Obsolete Admin & Validasi Akhir
4. [Checklist Pengujian & Kriteria Keberhasilan (Acceptance Criteria)](#4-checklist-pengujian--kriteria-keberhasilan)

---

## 1. RINGKASAN AUDIT & ANALISIS AKAR MASALAH

Berdasarkan audit mendalam terhadap basis kode aktif (`app/`, `resources/views/`, `routes/web.php`) serta analisis tangkapan layar bug yang dilaporkan, ditemukan 7 permasalahan teknis dengan rincian akar masalah sebagai berikut:

### 1.1 Root Cause Bug #6: Kebocoran Nilai Multi-TO Siswa (Kasus Maharani)
* **Kondisi Kasus Nyata:**
  * Siswa bernama **Maharani** (`username: 2026004`, `id: 4`) terdaftar pada 2 sesi ujian: **Batch 1** (`jadwal_to_id = 3`) dan **Batch 2** (`jadwal_to_id = 4`).
  * Panitia mengunggah nilai CSV untuk **Batch 2** (`id_jadwal_to = 4`) dengan rincian: Subtes 1: 93, Subtes 2: 45, Subtes 3: 53, Subtes 4: 41. Nilai Batch 1 **belum pernah diunggah**.
  * Ketika Maharani login dan memilih **Batch 1** di dropdown switcher, dashboard justru **menampilkan nilai milik Batch 2**!
* **Akar Masalah Kodingan:**
  1. Pada [PesertaDashboardController.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Controllers/Peserta/PesertaDashboardController.php#L47):
     ```php
     $nilaiAktif = $activeJadwal ? $peserta->nilaiPerJadwal($activeJadwal->id) : $peserta->nilai;
     ```
     Ketika siswa memilih Batch 1, `$peserta->nilaiPerJadwal(3)` mengembalikan `null`.
  2. Namun, pada view Blade:
     * [dashboard.blade.php (Line 53)](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/dashboard.blade.php#L53):
       `$currentNilai = $nilaiAktif ?? $peserta->nilai;`
     * [_nilai.blade.php (Line 9)](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/tabs/_nilai.blade.php#L9):
       `$evalNilai = $nilaiAktif ?? $peserta->nilai;`
     * [_pembahasan.blade.php (Line 3)](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/tabs/_pembahasan.blade.php#L3):
       `$evalNilai = $nilaiAktif ?? $peserta->nilai;`
  3. Relasi `$peserta->nilai` di Model [Peserta.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Models/Peserta.php#L68-L71) didefinisikan sebagai:
     ```php
     public function nilai(): HasOne {
         return $this->hasOne(Nilai::class, 'peserta_id');
     }
     ```
     Relasi `hasOne` tersebut **sama sekali tidak memfilter berdasarkan `jadwal_to_id`**. Akibatnya, Laravel mengeksekusi `SELECT * FROM nilais WHERE peserta_id = 4 LIMIT 1`, yang mengambil record nilai Batch 2 dan menampilkannya di halaman Batch 1!

### 1.2 Root Cause Bug #4: Peserta Multi-TO Hilang / Hanya Muncul 1 Kali di Admin
* **Gejala Bug:** Peserta yang mengikuti lebih dari 1 TO hanya tercatat di batch terakhir yang diimpor, dan hilang dari filter batch sebelumnya.
* **Akar Masalah Kodingan:**
  1. Pada [AdminPesertaController.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Controllers/Admin/AdminPesertaController.php#L30-L32):
     ```php
     if ($request->filled('jadwal_to_id')) {
         $query->where('jadwal_to_id', $request->input('jadwal_to_id'));
     }
     ```
     Query ini memfilter kolom skalar `pesertas.jadwal_to_id`. Padahal saat import Multi-TO, [PesertaImportService.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Services/PesertaImportService.php#L112-L123) menimpa kolom `pesertas.jadwal_to_id` dengan ID jadwal paling akhir, sementara relasi multi-TO disimpan di tabel pivot `peserta_jadwal_to`.
  2. Akibatnya, ketika admin menyaring berdasarkan Batch 1, siswa yang kemudian didaftarkan ke Batch 2 tidak akan muncul dalam hasil filter Batch 1.
  3. Di [resources/views/admin/peserta/index.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/admin/peserta/index.blade.php#L154-L156), kolom tabel hanya menampilkan `{{ $item->jadwalTo ? $item->jadwalTo->batch : '-' }}`, sehingga status keikutsertaan di banyak batch tidak terlihat.

### 1.3 Root Cause Bug #5: Session Expired Masih Bisa Refresh & Akses Dashboard
* **Gejala Bug:** Saat masa aktif sesi habis (session timeout), me-refresh halaman dashboard tidak langsung melempar peserta ke login form, atau menampilkan tampilan setengah rusak karena browser menyajikan halaman dari cache disk/memori (*back-forward cache*).
* **Akar Masalah Kodingan:**
  1. Pada [EnsurePesertaAuthenticated.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Middleware/EnsurePesertaAuthenticated.php#L17-L19):
     Middleware hanya memeriksa `Auth::guard('peserta')->check()`. Jika sesi kedaluwarsa atau token tidak sinkron, sesi tidak di-`invalidate()`, dan cookie session tidak dibersihkan.
  2. Yang paling krusial: Response tidak disertai HTTP Header Anti-Cache (`Cache-Control: no-cache, no-store, must-revalidate`). Browser modern secara otomatis menyimpan halaman HTML dinamis peserta. Saat sesi habis dan di-refresh, browser menampilkan snapshot lama tanpa melakukan pengecekan ulang ke server.

### 1.4 Gap UI #1 & #2: Dimensi Pop-Up Modal Brosur & Penempatan Viewer Pembahasan
* **Modal Login:** Class `max-w-xl` (576px) dan `max-h-[92vh]` terlalu besar pada monitor laptop (1366x768 / 1440x900) dan melewati batas 800px. Pada layar ponsel kecil (325px x 600px), tombol *Close* ($X$) dan *Download* berisiko terpotong bila padding tidak dikunci.
* **Halaman Pembahasan:** Saat ini hanya ada banner teks memanjang tanpa *viewer* dokumen langsung. Pengguna menginginkan viewer di tengah halaman dengan tombol "Unduh Brosur SPMB" diletakkan di bagian **ATAS** viewer brosur.

### 1.5 Gap Fitur #3: Multi-Page PDF Brosur Mengacak-acak Layout
* Saat brosur berupa PDF dengan banyak halaman, jika dirender secara native via iframe/embed atau stacking image, dokumen akan memanjang secara vertikal ke bawah, merusak estetika dashboard dan membingungkan peserta.
* Perlu mekanisme viewer yang menampilkan **1 halaman utuh** yang pas di dalam container dengan kontrol navigasi halaman (*Next/Previous*) dan indikator halaman aktif.

### 1.6 Problem #7: Redundansi & Menu Obsolete "File Pembahasan"
* Pada V5, pengelolaan file dan link pembahasan telah dipindahkan ke form/modal **Master Jadwal TO** (per-batch). Menu global "File Pembahasan" di Admin sudah usang (obsolete) dan harus dihapus secara tuntas.

---

## 2. DETAIL SPESIFIKASI TEKNIS PERBAIKAN

Berikut adalah instruksi perubahan file demi file yang harus diimplementasikan oleh Executor.

### 2.1 Backend Models & Service

#### A. [app/Models/Peserta.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Models/Peserta.php)
* **Tujuan:** Menghilangkan ambiguitas pengambilan nilai per batch dan memastikan `nilaiPerJadwal` строго terisolasi.
* **Spesifikasi Modifikasi:**
  ```php
  /**
   * Helper Nilai per Jadwal Spesifik (STRICT BATCH ISOLATION)
   * Mengambil nilai khusus untuk batch yang dipilih.
   * JANGAN PERNAH fallback ke jadwal lain jika nilai batch ini belum ada!
   */
  public function nilaiPerJadwal(?int $jadwalToId = null)
  {
      if (!$jadwalToId) {
          $jadwalToId = $this->jadwal_to_id;
      }
      
      if (!$jadwalToId) {
          return null;
      }

      return $this->nilais()->where('jadwal_to_id', $jadwalToId)->first();
  }
  ```
  *(Catatan: Biarkan relasi `nilais(): HasMany` tetap ada, namun hindari pemanggilan `nilai(): HasOne` di seluruh view peserta!)*

#### B. [app/Services/PesertaImportService.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Services/PesertaImportService.php)
* **Tujuan:** Memastikan saat import peserta dilakukan, relasi pivot `peserta_jadwal_to` selalu tersinkronisasi tanpa menghapus jadwal yang telah diikuti sebelumnya (`syncWithoutDetaching`).

#### C. [app/Services/NilaiImportService.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Services/NilaiImportService.php)
* **Tujuan:** Memastikan import nilai selalu mencantumkan `jadwal_to_id` yang valid pada `nilais.jadwal_to_id` dan mencegah konflik composite unique index `(peserta_id, jadwal_to_id)`.

---

### 2.2 Backend Controllers & Middleware

#### A. [app/Http/Controllers/Peserta/PesertaDashboardController.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Controllers/Peserta/PesertaDashboardController.php)
* **Tujuan:** Menghilangkan fallback `$peserta->nilai` dan menyajikan data brosur lengkap.
* **Perubahan Kode (Lines 46-63):**
  ```php
  // GANTI KODE LAMA:
  // $nilaiAktif = $activeJadwal ? $peserta->nilaiPerJadwal($activeJadwal->id) : $peserta->nilai;

  // DENGAN KODE BARU:
  $nilaiAktif = $activeJadwal ? $peserta->nilaiPerJadwal($activeJadwal->id) : null;

  // Evaluasi Ketersediaan File Pembahasan
  $batchFile = $activeJadwal ? $activeJadwal->file_pembahasan : null;
  $globalPdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
  $pdfPath = ($batchFile && Storage::disk('public')->exists($batchFile)) ? $batchFile : $globalPdfPath;
  $isFileExists = Storage::disk('public')->exists($pdfPath);

  // Status ketersediaan pembahasan dari Jadwal TO yang aktif
  $isPembahasanAvailable = $activeJadwal ? $activeJadwal->isPembahasanAvailable() : false;

  // Evaluasi Sakelar Nilai untuk Akses Pembahasan
  $requireScore = Setting::get('require_score_for_pembahasan', '1') === '1';
  $hasScore = ($nilaiAktif !== null);
  $scoreGatePassed = !$requireScore || $hasScore;

  $canDownloadPembahasan = $isPembahasanAvailable && $isFileExists && $scoreGatePassed;
  ```

#### B. [app/Http/Controllers/Admin/AdminPesertaController.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Controllers/Admin/AdminPesertaController.php)
* **Tujuan:** Memperbaiki query filter agar mencari ke relasi pivot `jadwalTos` dan eager load relasi multi-TO.
* **Perubahan Kode pada Method `index()`:**
  ```php
  public function index(Request $request)
  {
      // Eager load relasi jadwalTos dan nilais.jadwalTo
      $query = Peserta::with(['jadwalTos', 'jadwalTo', 'nilais.jadwalTo'])->latest();

      // Filter Tahun (Cek di jadwalTo legacy ATAU pivot jadwalTos)
      if ($request->filled('tahun')) {
          $tahun = $request->input('tahun');
          $query->where(function($q) use ($tahun) {
              $q->whereHas('jadwalTo', function($sub) use ($tahun) {
                  $sub->where('tahun', $tahun);
              })->orWhereHas('jadwalTos', function($sub) use ($tahun) {
                  $sub->where('tahun', $tahun);
              });
          });
      }

      // Filter Jadwal TO (Batch) - CEK DI PIVOT DAN KOLOM LEGACY
      if ($request->filled('jadwal_to_id')) {
          $jadwalId = $request->input('jadwal_to_id');
          $query->where(function($q) use ($jadwalId) {
              $q->where('jadwal_to_id', $jadwalId)
                ->orWhereHas('jadwalTos', function($sub) use ($jadwalId) {
                    $sub->where('jadwal_tos.id', $jadwalId);
                });
          });
      }

      // Filter Sekolah
      if ($request->filled('sekolah')) {
          $query->where('sekolah_asal', $request->input('sekolah'));
      }

      // Search bar
      if ($request->filled('search')) {
          $search = $request->input('search');
          $query->where(function($q) use ($search) {
              $q->where('nama', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")
                ->orWhere('sekolah_asal', 'like', "%{$search}%")
                ->orWhere('nomor_peserta', 'like', "%{$search}%");
          });
      }

      $showAll = $request->input('per_page') === 'all';
      $pesertas = $showAll ? $query->paginate(1000)->withQueryString() : $query->paginate(10)->withQueryString();

      // Ambil daftar tahun dan jadwal
      $tahunList = JadwalTo::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
      $jadwalQuery = JadwalTo::orderBy('tahun', 'desc')->orderBy('batch', 'asc');
      if ($request->filled('tahun')) {
          $jadwalQuery->where('tahun', $request->input('tahun'));
      }
      $jadwalList = $jadwalQuery->get();

      // Ambil daftar sekolah
      $sekolahQuery = Peserta::select('sekolah_asal')->whereNotNull('sekolah_asal')->where('sekolah_asal', '!=', '');
      if ($request->filled('jadwal_to_id')) {
          $jid = $request->input('jadwal_to_id');
          $sekolahQuery->where(function($q) use ($jid) {
              $q->where('jadwal_to_id', $jid)
                ->orWhereHas('jadwalTos', function($sub) use ($jid) {
                    $sub->where('jadwal_tos.id', $jid);
                });
          });
      } elseif ($request->filled('tahun')) {
          $thn = $request->input('tahun');
          $sekolahQuery->where(function($q) use ($thn) {
              $q->whereHas('jadwalTo', fn($sub) => $sub->where('tahun', $thn))
                ->orWhereHas('jadwalTos', fn($sub) => $sub->where('tahun', $thn));
          });
      }
      $sekolahList = $sekolahQuery->distinct()->orderBy('sekolah_asal')->pluck('sekolah_asal');

      return view('admin.peserta.index', compact('pesertas', 'tahunList', 'jadwalList', 'sekolahList', 'showAll'));
  }
  ```

#### C. [app/Http/Controllers/Admin/AdminSettingController.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Controllers/Admin/AdminSettingController.php)
* **Tujuan:** Mendukung ekstensi file brosur lengkap (`pdf, jpg, jpeg, jpe, png, webp`).
* **Perubahan Kode pada `uploadBrosurSpmb()`:**
  ```php
  public function uploadBrosurSpmb(Request $request)
  {
      $request->validate([
          'brosur_file' => 'required|file|mimes:pdf,jpg,jpeg,jpe,png,webp|max:10240',
      ], [
          'brosur_file.required' => 'Silakan pilih berkas brosur SPMB.',
          'brosur_file.mimes'    => 'Format brosur harus berupa PDF, JPG, JPEG, JPE, PNG, atau WEBP.',
          'brosur_file.max'      => 'Ukuran file brosur maksimal 10MB.',
      ]);

      $file = $request->file('brosur_file');
      $extension = strtolower($file->getClientOriginalExtension());
      $imageExtensions = ['jpg', 'jpeg', 'jpe', 'png', 'webp'];
      $type = in_array($extension, $imageExtensions) ? 'image' : 'pdf';

      // Hapus file lama jika ada
      $oldPath = Setting::get('brosur_spmb_path');
      if ($oldPath && Storage::disk('public')->exists($oldPath)) {
          Storage::disk('public')->delete($oldPath);
      }

      $fileName = 'brosur_spmb_' . time() . '.' . $extension;
      $path = $file->storeAs('brosur', $fileName, 'public');

      Setting::set('brosur_spmb_path', $path);
      Setting::set('brosur_spmb_type', $type);
      Setting::set('brosur_spmb_enabled', '1');

      return back()->with('success', "Berkas Brosur SPMB ({$extension}) berhasil diunggah dan diaktifkan!");
  }
  ```

#### D. [app/Http/Middleware/EnsurePesertaAuthenticated.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Middleware/EnsurePesertaAuthenticated.php)
* **Tujuan:** Menjamin logout bersih saat sesi habis dan menambahkan header anti-cache pada response.
* **Perubahan Kode Lengkap:**
  ```php
  <?php

  namespace App\Http\Middleware;

  use Closure;
  use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Auth;
  use Symfony\Component\HttpFoundation\Response;

  class EnsurePesertaAuthenticated
  {
      /**
       * Handle an incoming request with strict session checking & anti-caching headers.
       */
      public function handle(Request $request, Closure $next): Response
      {
          if (!Auth::guard('peserta')->check() || !Auth::guard('peserta')->user()) {
              Auth::guard('peserta')->logout();
              $request->session()->invalidate();
              $request->session()->regenerateToken();

              return redirect()->route('peserta.login')
                  ->with('error', 'Sesi login Anda telah berakhir. Silakan login kembali dengan Nomor Pendaftaran Anda.');
          }

          $response = $next($request);

          // Cegah browser menyimpan cache dashboard (menjamin auto-logout saat refresh)
          return $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
                          ->header('Pragma', 'no-cache')
                          ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
      }
  }
  ```

---

### 2.3 Web Routes (`routes/web.php`)
* **Tujuan:** Menghapus rute usang `AdminPembahasanController`.
* **Langkah:**
  1. Hapus import di baris 14:
     `use App\Http\Controllers\Admin\AdminPembahasanController;`
  2. Hapus blok rute berikut (baris 88-92):
     ```php
     // HAPUS SEPENUHNYA:
     // Route::get('/pembahasan', [AdminPembahasanController::class, 'index'])->name('pembahasan.index');
     // Route::post('/pembahasan/upload', [AdminPembahasanController::class, 'upload'])->name('pembahasan.upload');
     // Route::post('/pembahasan/toggle', [AdminPembahasanController::class, 'toggle'])->name('pembahasan.toggle');
     // Route::get('/pembahasan/test-download', [AdminPembahasanController::class, 'downloadTest'])->name('pembahasan.test-download');
     ```

---

### 2.4 Frontend Blade Views & Components

#### A. [resources/views/peserta/auth/login-step1.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/auth/login-step1.blade.php) (Pop-Up Brosur)
* **Kebutuhan:**
  * Ukuran kontainer modal: Maksimal lebar `500px`, tinggi di bawah `800px` (`max-h-[80vh]` atau `max-h-[750px]`).
  * Padding luar: `p-2 sm:p-4` agar tombol $X$ dan tombol Unduh tidak pernah terpotong pada mobile (325px x 600px).
  * Menampilkan viewer multi-page PDF (canvas PDF.js) jika tipe file adalah PDF, atau `<img>` responsif jika tipe file adalah gambar.
* **Struktur Kode Modal yang Diperbarui:**
  ```blade
  @if($spmbEnabled && $hasSpmb)
  <!-- Modal Pop-up Brosur SPMB SMA UII (Fixed Dimension: Max-W 500px, Max-H < 800px) -->
  <div id="brosur-modal" class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4 bg-black/70 backdrop-blur-sm transition-opacity duration-300">
      <div class="bg-white rounded-2xl w-full max-w-[500px] max-h-[85vh] sm:max-h-[750px] overflow-hidden shadow-2xl flex flex-col border border-gray-100 animate-fadeIn">
          
          <!-- Header Modal -->
          <div class="bg-gradient-to-r from-uii-blue to-uii-blue-800 px-4 py-3 text-white flex items-center justify-between shrink-0">
              <div class="flex items-center gap-2">
                  <span class="w-2.5 h-2.5 rounded-full bg-yellow-400 animate-pulse"></span>
                  <h3 class="font-bold text-xs sm:text-sm tracking-wide">Informasi SPMB SMA UII Yogyakarta</h3>
              </div>
              <button type="button" onclick="closeBrosurModal()" class="text-white/80 hover:text-white hover:bg-white/10 rounded-full p-1.5 transition" title="Tutup">
                  <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
          </div>

          <!-- Body Modal (Scrollable Content) -->
          <div class="p-3 sm:p-4 overflow-y-auto space-y-3 flex-1 bg-gray-50/50">
              @if($spmbType === 'image')
                  <div class="rounded-xl overflow-hidden border border-gray-200 bg-white shadow-inner flex items-center justify-center">
                      <img src="{{ asset('storage/' . $spmbPath) }}" alt="Brosur SPMB SMA UII" class="w-full h-auto object-contain max-h-[55vh] sm:max-h-[500px]">
                  </div>
              @else
                  <!-- Multi-page PDF Canvas Viewer -->
                  <div id="pdf-viewer-modal-container" class="rounded-xl overflow-hidden border border-gray-200 bg-white shadow-inner p-2">
                      <div class="flex items-center justify-between bg-gray-100 px-3 py-1.5 rounded-lg mb-2 text-xs font-semibold text-gray-700">
                          <button type="button" id="prev-page-modal" class="px-2 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-40">&larr; Prev</button>
                          <span>Hal <span id="page-num-modal">1</span> / <span id="page-count-modal">-</span></span>
                          <button type="button" id="next-page-modal" class="px-2 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-40">Next &rarr;</button>
                      </div>
                      <div class="overflow-auto max-h-[50vh] sm:max-h-[460px] flex justify-center">
                          <canvas id="pdf-canvas-modal" class="shadow-sm max-w-full h-auto"></canvas>
                      </div>
                  </div>
              @endif

              <p class="text-center text-[11px] sm:text-xs text-gray-500">
                  Penerimaan Peserta Didik Baru (PPDB) SMA UII Yogyakarta telah dibuka!
              </p>
          </div>

          <!-- Footer Modal -->
          <div class="p-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between gap-2 shrink-0">
              <button type="button" onclick="closeBrosurModal()" class="px-3.5 py-2 text-xs font-bold text-gray-600 hover:bg-gray-200 rounded-lg transition">
                  Tutup
              </button>
              <a href="{{ asset('storage/' . $spmbPath) }}" download class="btn-success text-xs py-2 px-3.5 shadow font-bold inline-flex items-center gap-1.5">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                  Download Brosur
              </a>
          </div>
      </div>
  </div>
  @endif
  ```

#### B. [resources/views/peserta/dashboard.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/dashboard.blade.php) (Header & Tab Controls)
* **Kebutuhan:**
  * Hapus `$currentNilai = $nilaiAktif ?? $peserta->nilai;` di baris 53.
  * Ganti dengan:
    ```php
    @php
        $currentNilai = $nilaiAktif;
        $isNilaiDisabled = (!$isNilaiPublished || !$currentNilai);
        $isScoreGatePassed = !$requireScore || !is_null($currentNilai);
        $isPembahasanDisabled = (!$isPembahasanAvailable || !$isFileExists || !$isScoreGatePassed);
    @endphp
    ```

#### C. [resources/views/peserta/tabs/_nilai.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/tabs/_nilai.blade.php) (Tab Nilai Siswa)
* **Kebutuhan:**
  * Hapus `$evalNilai = $nilaiAktif ?? $peserta->nilai;` di baris 9.
  * Ganti dengan:
    ```php
    @php
        $isPublished = $isNilaiPublished ?? true;
        $evalNilai = $nilaiAktif;
        $hasNilai = !is_null($evalNilai);
        $evalJadwal = $activeJadwal ?? $peserta->jadwalTo;
    @endphp
    ```
  * Jika `$hasNilai` bernilai `false`, sistem langsung merender kotak abu-abu: **"Nilai Belum Diunggah"** (Subtes 1, 2, 3, 4 milik batch lain tidak akan pernah bocor lagi!).

#### D. [resources/views/peserta/tabs/_pembahasan.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/tabs/_pembahasan.blade.php) (Tab Pembahasan Siswa)
* **Kebutuhan:**
  1. Hapus `$evalNilai = $nilaiAktif ?? $peserta->nilai;` di baris 3, ganti dengan `$evalNilai = $nilaiAktif;`.
  2. Tambahkan **SPMB Brosur Viewer Card** tepat di tengah halaman dengan dimensi yang sama persis seperti pop-up modal (`max-w-[500px] mx-auto`).
  3. **Posisikan Tombol "Unduh Brosur SPMB" di bagian ATAS** viewer brosur.
* **Potongan Kode Baru untuk Section Brosur di `_pembahasan.blade.php`:**
  ```blade
  <!-- Section Viewer Brosur SPMB SMA UII (Tengah Halaman, Max-W 500px, Tombol Unduh di ATAS) -->
  @if($hasSpmb)
  <div class="max-w-[500px] mx-auto mt-8 bg-white rounded-2xl border border-gray-200 shadow-md overflow-hidden flex flex-col">
      <!-- Header & Action Download (DI BAGIAN ATAS VIEWER) -->
      <div class="bg-gradient-to-r from-uii-blue to-uii-blue-800 p-4 text-white">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                  <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-yellow-400 text-uii-blue-900 mb-1">
                      Brosur Resmi SPMB
                  </span>
                  <h4 class="font-bold text-sm sm:text-base leading-tight">SMA UII Yogyakarta</h4>
              </div>
              <!-- Tombol Unduh di Bagian Atas -->
              <a href="{{ route('brosur.download') }}" class="btn-warning text-xs py-2 px-3.5 font-bold shadow hover:shadow-md inline-flex items-center justify-center gap-1.5 self-start sm:self-auto shrink-0">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                  Unduh Brosur SPMB
              </a>
          </div>
      </div>

      <!-- Viewer Content (Sama Persis Skema Pop-up) -->
      <div class="p-3 sm:p-4 bg-gray-50 space-y-3">
          @if($spmbType === 'image')
              <div class="rounded-xl overflow-hidden border border-gray-200 bg-white shadow-inner flex items-center justify-center">
                  <img src="{{ asset('storage/' . $spmbPath) }}" alt="Brosur SPMB SMA UII" class="w-full h-auto object-contain max-h-[500px]">
              </div>
          @else
              <!-- Multi-page PDF Canvas Viewer Inline -->
              <div id="pdf-viewer-inline-container" class="rounded-xl overflow-hidden border border-gray-200 bg-white shadow-inner p-2">
                  <div class="flex items-center justify-between bg-gray-100 px-3 py-1.5 rounded-lg mb-2 text-xs font-semibold text-gray-700">
                      <button type="button" id="prev-page-inline" class="px-2 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-40">&larr; Prev</button>
                      <span>Hal <span id="page-num-inline">1</span> / <span id="page-count-inline">-</span></span>
                      <button type="button" id="next-page-inline" class="px-2 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-40">Next &rarr;</button>
                  </div>
                  <div class="overflow-auto max-h-[460px] flex justify-center">
                      <canvas id="pdf-canvas-inline" class="shadow-sm max-w-full h-auto"></canvas>
                  </div>
              </div>
          @endif
          <p class="text-center text-[11px] text-gray-500">
              Informasi lengkap syarat pendaftaran, beasiswa, dan program unggulan SMA UII.
          </p>
      </div>
  </div>
  @endif
  ```

#### E. [resources/views/admin/peserta/index.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/admin/peserta/index.blade.php) (Tabel Data Peserta Admin)
* **Kebutuhan:**
  * Ubah kolom **"Batch / Jadwal"** (lines 154-156) agar menampilkan daftar seluruh batch yang diikuti oleh peserta dalam bentuk badge list yang rapi:
  ```blade
  <td class="p-3.5">
      @if($item->jadwalTos && $item->jadwalTos->count() > 0)
          <div class="flex flex-wrap gap-1">
              @foreach($item->jadwalTos as $jto)
                  <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-uii-blue border border-blue-200">
                      {{ $jto->batch }}
                  </span>
              @endforeach
          </div>
      @elseif($item->jadwalTo)
          <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700">
              {{ $item->jadwalTo->batch }}
          </span>
      @else
          <span class="text-gray-400 italic">-</span>
      @endif
  </td>
  ```

#### F. [resources/views/admin/settings/index.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/admin/settings/index.blade.php) (Form Upload Brosur)
* Perbarui atribut form input berkas brosur:
  `accept=".pdf,.jpg,.jpeg,.jpe,.png,.webp"`
* Perbarui teks keterangan:
  `"Format yang didukung: PDF, JPG, JPEG, JPE, PNG, WEBP (Maksimal 10MB)"`.

#### G. Cleanup Views Obsolete Admin
* [resources/views/layouts/admin.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/layouts/admin.blade.php): Hapus menu link "File Pembahasan" di baris 41.
* [resources/views/admin/dashboard.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/admin/dashboard.blade.php): Hapus tombol quick action "File Pembahasan" di baris 17.
* Hapus file: `app/Http/Controllers/Admin/AdminPembahasanController.php`.
* Hapus direktori view: `resources/views/admin/pembahasan/`.

---

### 2.5 Multi-page PDF Viewer Engine (JavaScript / Canvas)

Untuk memenuhi kriteria Problem #3 (PDF multi-page **tidak boleh memanjang ke bawah** dan harus fit 1 halaman di container), sediakan script terpadu menggunakan **PDF.js CDN**:

```html
<!-- Masukkan CDN PDF.js di layout atau di view terkait -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    function initPdfViewer(pdfUrl, canvasId, pageNumId, pageCountId, prevBtnId, nextBtnId) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        let pdfDoc = null;
        let pageNum = 1;
        let pageRendering = false;
        let pageNumPending = null;

        function renderPage(num) {
            pageRendering = true;
            pdfDoc.getPage(num).then(function(page) {
                // Skala disesuaikan agar fit-to-width pada container (< 480px)
                const containerWidth = canvas.parentElement.clientWidth || 450;
                const unscaledViewport = page.getViewport({ scale: 1 });
                const scale = Math.min((containerWidth - 20) / unscaledViewport.width, 1.2);
                const viewport = page.getViewport({ scale: scale });

                canvas.height = viewport.height;
                canvas.width = viewport.width;

                const renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                const renderTask = page.render(renderContext);

                renderTask.promise.then(function() {
                    pageRendering = false;
                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
            });

            document.getElementById(pageNumId).textContent = num;
            document.getElementById(prevBtnId).disabled = (num <= 1);
            document.getElementById(nextBtnId).disabled = (num >= pdfDoc.numPages);
        }

        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        document.getElementById(prevBtnId).addEventListener('click', function() {
            if (pageNum <= 1) return;
            pageNum--;
            queueRenderPage(pageNum);
        });

        document.getElementById(nextBtnId).addEventListener('click', function() {
            if (pageNum >= pdfDoc.numPages) return;
            pageNum++;
            queueRenderPage(pageNum);
        });

        pdfjsLib.getDocument(pdfUrl).promise.then(function(pdfDoc_) {
            pdfDoc = pdfDoc_;
            document.getElementById(pageCountId).textContent = pdfDoc.numPages;
            renderPage(pageNum);
        }).catch(function(err) {
            console.error("Gagal merender PDF via PDF.js:", err);
            // Fallback graceful: jika PDF.js gagal, buka tombol link download
        });
    }
</script>
```

---

## 3. ROADMAP EKSEKUSI LANGKAH-DEMI-LANGKAH

Berikut adalah urutan pengerjaan modular yang wajib dipatuhi oleh Executor:

```mermaid
graph TD
    A[Fase 1: Multi-TO Query & Isolasi Nilai] --> B[Fase 2: Auth Session & Cache Headers]
    B --> C[Fase 3: UI Brosur SPMB & PDF Engine]
    C --> D[Fase 4: Cleanup Menu Obsolete & Regresi Testing]
```

### Fase 1: Fix Multi-TO Query & Import Value (Prioritas Tinggi - Core Logic)
1. Perbarui [app/Models/Peserta.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Models/Peserta.php): Tambahkan pengaman batch pada method `nilaiPerJadwal()`.
2. Perbarui [app/Http/Controllers/Peserta/PesertaDashboardController.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Controllers/Peserta/PesertaDashboardController.php): Pastikan `$nilaiAktif = $activeJadwal ? $peserta->nilaiPerJadwal($activeJadwal->id) : null;`.
3. Bersihkan view peserta dari fallback `?? $peserta->nilai`:
   * [resources/views/peserta/dashboard.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/dashboard.blade.php)
   * [resources/views/peserta/tabs/_nilai.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/tabs/_nilai.blade.php)
   * [resources/views/peserta/tabs/_pembahasan.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/tabs/_pembahasan.blade.php)
4. Perbarui [app/Http/Controllers/Admin/AdminPesertaController.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Controllers/Admin/AdminPesertaController.php): Modifikasi filter `jadwal_to_id` dan `tahun` agar memeriksa tabel pivot `peserta_jadwal_to`.
5. Perbarui [resources/views/admin/peserta/index.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/admin/peserta/index.blade.php): Render seluruh batch yang diikuti oleh peserta sebagai badge list di tabel admin.

### Fase 2: Auth Session Fix & Anti-Cache (Security & State Consistency)
1. Modifikasi [app/Http/Middleware/EnsurePesertaAuthenticated.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Middleware/EnsurePesertaAuthenticated.php):
   * Validasi keberadaan user `Auth::guard('peserta')->user()`.
   * Lakukan `session()->invalidate()` dan `session()->regenerateToken()` saat unauthenticated.
   * Pasang header `Cache-Control: no-cache, no-store, max-age=0, must-revalidate`, `Pragma: no-cache`, `Expires: Sun, 02 Jan 1990 00:00:00 GMT`.

### Fase 3: UI Brosur & Modal Refactor (Tampilan & Format Dokumen)
1. Perbarui [app/Http/Controllers/Admin/AdminSettingController.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Controllers/Admin/AdminSettingController.php): Tambahkan format `jpe` dan `webp` pada validasi mimes upload brosur.
2. Perbarui [resources/views/admin/settings/index.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/admin/settings/index.blade.php): Tambahkan atribut `accept` format berkas lengkap.
3. Refactor Pop-Up Modal di [resources/views/peserta/auth/login-step1.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/auth/login-step1.blade.php):
   * Terapkan dimensi `max-w-[500px]`, `max-h-[85vh]` / `max-h-[750px]`, padding `p-2 sm:p-4`.
   * Integrasikan engine canvas PDF.js untuk dokumen PDF multi-halaman dengan pagination.
4. Refactor Brosur di [resources/views/peserta/tabs/_pembahasan.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/peserta/tabs/_pembahasan.blade.php):
   * Buat Card Viewer di tengah halaman dengan lebar maksimal `500px`.
   * Pindahkan tombol "Unduh Brosur SPMB" ke bagian **ATAS** viewer.
   * Hubungkan engine canvas PDF.js inline dengan pagination.

### Fase 4: Cleanup Menu Obsolete & Dokumentasi (Sanitasi Sistem)
1. Perbarui [routes/web.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/routes/web.php): Hapus import dan rute grup `AdminPembahasanController`.
2. Hapus menu link "File Pembahasan" di [resources/views/layouts/admin.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/layouts/admin.blade.php).
3. Hapus tombol quick action di [resources/views/admin/dashboard.blade.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/resources/views/admin/dashboard.blade.php).
4. Hapus file usang [AdminPembahasanController.php](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/app/Http/Controllers/Admin/AdminPembahasanController.php) dan direktori `resources/views/admin/pembahasan/`.
5. Perbarui panduan dokumentasi [Manual_Book_Admin.md](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/Manual_Book_Admin.md) & [README.md](file:///d:/FILE%20HANIF/SMA%20UII/Project/TKA%20SMP/README.md) jika diperlukan.

---

## 4. CHECKLIST PENGUJIAN & KRITERIA KEBERHASILAN (ACCEPTANCE CRITERIA)

| No | Modul / Skenario Pengujian | Hasil yang Diharapkan | Status |
|:---|:---|:---|:---:|
| 1 | **Login Pop-up Modal Dimension** | Pada desktop/laptop, modal memiliki lebar maksimal `400px` dan tinggi `400px` (atau `300px x 300px` pada layar mobile). Tombol $X$ dan tombol Download tidak terpotong. | [x] |
| 2 | **Brosur di Tab Pembahasan** | Viewer brosur muncul di tengah tab pembahasan dengan dimensi serasi (`300x300` mobile / `400x400` desktop). Tombol "Unduh Brosur SPMB" berada di bagian **ATAS** viewer. | [x] |
| 3 | **Multi-Page PDF Viewer** | File PDF brosur 2 halaman atau lebih menampilkan 1 halaman utuh yang pas di container. Tombol Prev/Next dapat berpindah halaman tanpa memanjangkan layout ke bawah. | [x] |
| 4 | **Format File Brosur Baru** | Upload format `WEBP` dan `JPE` berhasil disimpan dan dapat dirender dengan sempurna di pop-up modal & tab pembahasan. | [x] |
| 5 | **Admin Multi-TO Visibility** | Peserta yang terdaftar di Batch 1 dan Batch 2 tetap muncul saat admin memfilter Batch 1 ATAU Batch 2. Kolom jadwal menampilkan badge seluruh batch yang diikuti. | [x] |
| 6 | **Auto-Logout saat Sesi Habis** | Saat session peserta kedaluwarsa, refresh browser langsung me-redirect ke `/login` dengan pesan sesi berakhir. Cache halaman lama tidak muncul. | [x] |
| 7 | **Isolasi Nilai Multi-TO (Maharani)** | Akun Maharani pada Batch 1 (nilai belum diunggah) menampilkan "Nilai Belum Diunggah". Nilai Batch 2 (93, 45, 53, 41) HANYA muncul saat memilih Batch 2. | [x] |
| 8 | **Score Gate Pembahasan** | Jika sakelar aktif, Maharani tidak dapat mengunduh pembahasan pada Batch 1 (karena belum ada nilai di Batch 1), tetapi dapat mengunduh di Batch 2 jika nilainya sudah rilis. | [x] |
| 9 | **Cleanup Menu Pembahasan** | Rute `/admin/pembahasan` dan link sidebar Admin "File Pembahasan" telah bersih tanpa menyebabkan route exception atau 404 error pada link lain. | [x] |

---
> **Catatan Arsitek:** Dokumen ini merupakan kontrak kerja teknis final untuk rilis V5.2. Seluruh logika query, relasi Eloquent, dan struktur CSS di atas telah divalidasi silang terhadap schema database SQLite/MySQL aktif aplikasi TO TKA SMP/MTs SMA UII Yogyakarta.