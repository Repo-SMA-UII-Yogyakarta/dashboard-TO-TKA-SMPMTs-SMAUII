@php
    $evalJadwal = $activeJadwal ?? $peserta->jadwalTo;
    $evalNilai = $nilaiAktif;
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

    <!-- Scoped Strict CSS untuk Reusable Card Brosur SPMB (300x300 Mobile, 400x400 Desktop) -->
    <style>
        .spmb-reusable-box {
            width: 300px !important;
            height: 300px !important;
            max-width: 300px !important;
            max-height: 300px !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            background: #ffffff !important;
            border-radius: 16px !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1) !important;
            border: 1px solid #e5e7eb !important;
            box-sizing: border-box !important;
            margin: 24px auto 0 auto !important;
            position: relative !important;
        }

        @media (min-width: 640px) {
            .spmb-reusable-box {
                width: 400px !important;
                height: 400px !important;
                max-width: 400px !important;
                max-height: 400px !important;
            }
        }

        .spmb-reusable-header {
            height: 40px !important;
            min-height: 40px !important;
            max-height: 40px !important;
            padding: 0 12px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            background: linear-gradient(to right, #002b66, #003e92) !important;
            color: #ffffff !important;
            flex-shrink: 0 !important;
            box-sizing: border-box !important;
        }

        .spmb-reusable-body {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            height: calc(100% - 40px) !important;
            max-height: calc(100% - 40px) !important;
            padding: 6px !important;
            overflow: hidden !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            background-color: #f8fafc !important;
            box-sizing: border-box !important;
        }

        .spmb-reusable-media {
            width: 100% !important;
            height: 100% !important;
            max-width: 100% !important;
            max-height: 100% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            overflow: hidden !important;
            border-radius: 8px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-sizing: border-box !important;
        }

        .spmb-reusable-img {
            max-width: 100% !important;
            max-height: 100% !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
            display: block !important;
            margin: auto !important;
        }
    </style>

    <!-- Section Viewer Brosur SPMB SMA UII (Reusable Card: Max 300x300 Mobile, Max 400x400 Desktop) -->
    @if($hasSpmb)
    <div class="spmb-reusable-box">
        <!-- Header & Action Download (DI BAGIAN ATAS VIEWER) -->
        <div class="spmb-reusable-header">
            <div class="flex items-center gap-1.5 overflow-hidden">
                <span class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse shrink-0"></span>
                <div>
                    <span class="block text-[8px] sm:text-[9px] uppercase font-extrabold text-yellow-300 tracking-wider leading-none">Brosur SPMB</span>
                    <h4 class="font-bold text-[11px] sm:text-xs leading-tight truncate">SMA UII Yogyakarta</h4>
                </div>
            </div>
            <!-- Tombol Unduh di Bagian Atas -->
            <a href="{{ route('brosur.download') }}" class="btn-warning text-[10px] sm:text-[11px] py-1 px-2.5 font-bold shadow hover:shadow-md inline-flex items-center justify-center gap-1 shrink-0">
                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh Brosur
            </a>
        </div>

        <!-- Viewer Content (Strict Clamped Container) -->
        <div class="spmb-reusable-body">
            @if($spmbType === 'image')
                <div class="spmb-reusable-media">
                    <img src="{{ asset('storage/' . $spmbPath) }}" alt="Brosur SPMB SMA UII" class="spmb-reusable-img">
                </div>
            @else
                <!-- Multi-page PDF Canvas Viewer Inline -->
                <div id="pdf-viewer-inline-container" class="spmb-reusable-media flex flex-col justify-between p-1">
                    <div class="flex items-center justify-between bg-gray-100 px-2 py-0.5 rounded text-[10px] sm:text-[11px] font-semibold text-gray-700 shrink-0 mb-1 w-full">
                        <button type="button" id="prev-page-inline" class="px-1.5 py-0.5 bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition text-[10px]">&larr; Prev</button>
                        <span>Hal <span id="page-num-inline">1</span> / <span id="page-count-inline">-</span></span>
                        <button type="button" id="next-page-inline" class="px-1.5 py-0.5 bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition text-[10px]">Next &rarr;</button>
                    </div>
                    <div class="overflow-auto flex-1 flex justify-center items-center min-h-0 w-full">
                        <canvas id="pdf-canvas-inline" class="spmb-reusable-img shadow-sm"></canvas>
                    </div>
                </div>

                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
                <script>
                    if (typeof pdfjsLib !== 'undefined') {
                        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                    }

                    function initPdfInlineViewer() {
                        const url = '{{ asset("storage/" . $spmbPath) }}';
                        const canvas = document.getElementById('pdf-canvas-inline');
                        if (!canvas) return;
                        const ctx = canvas.getContext('2d');

                        let pdfDoc = null;
                        let pageNum = 1;
                        let pageRendering = false;
                        let pageNumPending = null;

                        function renderPage(num) {
                            pageRendering = true;
                            pdfDoc.getPage(num).then(function(page) {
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

                            document.getElementById('page-num-inline').textContent = num;
                            document.getElementById('prev-page-inline').disabled = (num <= 1);
                            document.getElementById('next-page-inline').disabled = (num >= pdfDoc.numPages);
                        }

                        function queueRenderPage(num) {
                            if (pageRendering) {
                                pageNumPending = num;
                            } else {
                                renderPage(num);
                            }
                        }

                        const prevBtn = document.getElementById('prev-page-inline');
                        const nextBtn = document.getElementById('next-page-inline');

                        if (prevBtn) {
                            prevBtn.addEventListener('click', function() {
                                if (pageNum <= 1) return;
                                pageNum--;
                                queueRenderPage(pageNum);
                            });
                        }

                        if (nextBtn) {
                            nextBtn.addEventListener('click', function() {
                                if (pageNum >= pdfDoc.numPages) return;
                                pageNum++;
                                queueRenderPage(pageNum);
                            });
                        }

                        pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
                            pdfDoc = pdfDoc_;
                            document.getElementById('page-count-inline').textContent = pdfDoc.numPages;
                            renderPage(pageNum);
                        }).catch(function(err) {
                            console.error("Gagal merender PDF via PDF.js:", err);
                        });
                    }

                    document.addEventListener('DOMContentLoaded', () => {
                        initPdfInlineViewer();
                    });
                </script>
            @endif
            <p class="text-center text-[11px] text-gray-500">
                Informasi lengkap syarat pendaftaran, beasiswa, dan program unggulan SMA UII.
            </p>
        </div>
    </div>
    @endif
</div>
