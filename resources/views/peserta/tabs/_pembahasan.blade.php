@php
    $evalJadwal = $activeJadwal ?? $peserta->jadwalTo;
    $evalNilai = $nilaiAktif ?? $peserta->nilai;
    $requireScore = $requireScore ?? (\App\Models\Setting::get('require_score_for_pembahasan', '1') === '1');
    $hasScore = !is_null($evalNilai);
    $scorePassed = !$requireScore || $hasScore;

    // Evaluasi file dan ketersediaan
    $batchFile = $evalJadwal ? $evalJadwal->file_pembahasan : null;
    $globalPdfPath = \App\Models\Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
    $pdfPath = ($batchFile && \Illuminate\Support\Facades\Storage::disk('public')->exists($batchFile)) ? $batchFile : $globalPdfPath;
    $exists = \Illuminate\Support\Facades\Storage::disk('public')->exists($pdfPath);
    $isAvailable = $evalJadwal ? $evalJadwal->isPembahasanAvailable() : ($isPembahasanAvailable ?? false);

    $canDownload = $isAvailable && $exists && $scorePassed;

    // SPMB Info
    $spmbPath = $brosurPath ?? \App\Models\Setting::get('brosur_spmb_path');
    $spmbType = $brosurType ?? \App\Models\Setting::get('brosur_spmb_type', 'image');
    $hasSpmb = $spmbPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($spmbPath);
@endphp

<div class="space-y-6">
    <!-- Card Download Pembahasan -->
    <div class="card-container p-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $canDownload ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                        {{ $canDownload ? 'Tersedia' : 'Belum Tersedia' }}
                    </span>
                    <span class="text-xs text-gray-400">&bull; Format Dokumen: PDF</span>
                    @if($evalJadwal)
                        <span class="text-xs text-uii-blue font-semibold">&bull; {{ $evalJadwal->batch }}</span>
                    @endif
                </div>
                <h3 class="text-xl font-bold text-uii-blue">Buku Pembahasan & Kunci Jawaban</h3>
                <p class="text-sm text-gray-500 mt-1 max-w-xl">
                    Dapatkan ulasan lengkap kunci jawaban dan metode pembahasan mendalam untuk seluruh butir soal TO TKA SMP/MTs yang disusun oleh tim pengajar SMA UII.
                </p>

                @if($evalJadwal && $evalJadwal->link_pembahasan)
                    <div class="mt-3">
                        <a href="{{ $evalJadwal->link_pembahasan }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-uii-blue hover:underline bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-100">
                            <svg class="w-4 h-4 text-uii-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Tonton Video / Link Pembahasan Online &rarr;
                        </a>
                    </div>
                @endif
            </div>

            <div class="shrink-0 text-center md:text-right">
                @if($canDownload)
                    <a href="{{ route('pembahasan.download', ['jadwal_id' => $evalJadwal ? $evalJadwal->id : null]) }}" class="btn-success text-base py-3 px-6 shadow-md hover:shadow-lg inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download Pembahasan PDF
                    </a>
                    <p class="text-xs text-gray-400 mt-2">Ukuran file optimal untuk dibaca di ponsel / PC</p>
                @else
                    <button type="button" disabled class="bg-gray-200 text-gray-400 font-semibold px-5 py-3 rounded-lg cursor-not-allowed inline-flex items-center gap-2 text-sm shadow-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Pembahasan Belum Dibuka
                    </button>
                    <p class="text-xs text-red-500 mt-2">
                        @if($requireScore && !$hasScore)
                            (Wajib memiliki nilai pada jadwal ini untuk mengunduh pembahasan)
                        @elseif(!$exists)
                            (Dokumen pembahasan sedang disiapkan panitia)
                        @elseif(!$isAvailable)
                            (Akses pembahasan belum dirilis untuk batch ini)
                        @else
                            (Akses pembahasan belum dibuka)
                        @endif
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Section Banner Brosur SPMB SMA UII -->
    @if($hasSpmb)
    <div class="bg-gradient-to-br from-uii-blue via-blue-900 to-indigo-950 rounded-2xl p-6 md:p-8 text-white shadow-lg overflow-hidden relative">
        <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-yellow-400/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
            <div class="space-y-3 max-w-xl text-center md:text-left">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-yellow-400 text-uii-blue-900 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    Informasi Pendaftaran Siswa Baru
                </span>
                <h3 class="text-2xl font-black text-white tracking-tight">
                    Penerimaan Siswa Baru (SPMB) SMA UII Yogyakarta
                </h3>
                <p class="text-xs md:text-sm text-blue-100 leading-relaxed">
                    Wujudkan prestasi gemilang di tingkat SMA bersama SMA UII Yogyakarta. Dapatkan fasilitas pendidikan modern, program tahfidz & riset unggulan, serta ragam beasiswa prestasi akademik & non-akademik.
                </p>
            </div>

            <div class="shrink-0 flex flex-col sm:flex-row items-center gap-3">
                @if($spmbType === 'image')
                    <a href="{{ asset('storage/' . $spmbPath) }}" target="_blank" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white rounded-lg text-xs font-bold transition border border-white/20 backdrop-blur-sm">
                        Lihat Gambar Brosur
                    </a>
                @endif
                <a href="{{ route('brosur.download') }}" class="btn-warning text-xs md:text-sm py-2.5 px-5 font-bold shadow-lg hover:shadow-xl inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download Brosur SPMB (Resmi)
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
