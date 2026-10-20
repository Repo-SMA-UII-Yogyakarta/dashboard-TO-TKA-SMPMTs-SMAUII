@extends('layouts.peserta')

@section('title', 'Login Peserta - TO TKA SMA UII')

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="card-container border-t-4 border-uii-blue">
        <div class="p-6 md:p-8">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-50 text-uii-blue rounded-full mb-3 ring-8 ring-blue-50/50">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Portal Peserta TO TKA</h2>
                <p class="text-xs text-gray-500 mt-1">Masukkan Nomor Pendaftaran atau Username yang telah dibagikan oleh panitia</p>
            </div>

            <form action="{{ route('login.step1') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor Pendaftaran</label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        </div>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus
                            placeholder="Masukkan Nomor Pendaftaran"
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-uii-blue focus:border-uii-blue text-sm transition">
                    </div>
                    @error('username')
                        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full btn-primary py-3 text-base font-bold shadow-md hover:shadow-lg">
                    Lanjutkan Verifikasi
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-100 text-center space-y-2">
                @php
                    $spmbEnabled = \App\Models\Setting::get('brosur_spmb_enabled', '1') === '1';
                    $spmbPath = \App\Models\Setting::get('brosur_spmb_path');
                    $spmbType = \App\Models\Setting::get('brosur_spmb_type', 'image');
                    $hasSpmb = $spmbPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($spmbPath);
                @endphp
            </div>
        </div>
    </div>
</div>

@if($spmbEnabled && $hasSpmb)
<!-- Scoped Strict CSS untuk Modal Brosur SPMB (300x300 Mobile, 400x400 Desktop) -->
<style>
    .spmb-modal-box {
        width: 300px !important;
        height: 300px !important;
        max-width: 300px !important;
        max-height: 300px !important;
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
        background: #ffffff !important;
        border-radius: 16px !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4) !important;
        border: 1px solid #e5e7eb !important;
        position: relative !important;
        box-sizing: border-box !important;
    }

    @media (min-width: 640px) {
        .spmb-modal-box {
            width: 400px !important;
            height: 400px !important;
            max-width: 400px !important;
            max-height: 400px !important;
        }
    }

    .spmb-header {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        padding: 0 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        background: linear-gradient(to right, #002b66, #003e92) !important;
        color: #ffffff !important;
        flex-shrink: 0 !important;
        box-sizing: border-box !important;
    }

    .spmb-body {
        flex: 1 1 auto !important;
        min-height: 0 !important;
        height: calc(100% - 80px) !important;
        max-height: calc(100% - 80px) !important;
        padding: 6px !important;
        overflow: hidden !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: #f8fafc !important;
        box-sizing: border-box !important;
    }

    .spmb-media-container {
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

    .spmb-media-img {
        max-width: 100% !important;
        max-height: 100% !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain !important;
        display: block !important;
        margin: auto !important;
    }

    .spmb-footer {
        height: 42px !important;
        min-height: 42px !important;
        max-height: 42px !important;
        padding: 0 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        background: #f8fafc !important;
        border-top: 1px solid #e5e7eb !important;
        flex-shrink: 0 !important;
        box-sizing: border-box !important;
    }
</style>

<!-- Modal Pop-up Brosur SPMB SMA UII (Ukuran Card: Max 300x300 Mobile, Max 400x400 Desktop) -->
<div id="brosur-modal" class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4 bg-black/70 backdrop-blur-sm transition-opacity duration-300">
    <div class="spmb-modal-box animate-fadeIn">
        
        <!-- Header Modal -->
        <div class="spmb-header">
            <div class="flex items-center gap-1.5 overflow-hidden">
                <span class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse shrink-0"></span>
                <h3 class="font-bold text-[11px] sm:text-xs tracking-wide truncate">Informasi SPMB SMA UII Yogyakarta</h3>
            </div>
            <button type="button" onclick="closeBrosurModal()" class="text-white/80 hover:text-white hover:bg-white/10 rounded-full p-1 transition shrink-0 ml-1" title="Tutup">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Body Modal (Strict Clamped Container) -->
        <div class="spmb-body">
            @if($spmbType === 'image')
                <div class="spmb-media-container">
                    <img src="{{ asset('storage/' . $spmbPath) }}" alt="Brosur SPMB SMA UII" class="spmb-media-img">
                </div>
            @else
                <!-- Multi-page PDF Canvas Viewer -->
                <div id="pdf-viewer-modal-container" class="spmb-media-container flex flex-col justify-between p-1">
                    <div class="flex items-center justify-between bg-gray-100 px-2 py-0.5 rounded text-[10px] sm:text-[11px] font-semibold text-gray-700 shrink-0 mb-1 w-full">
                        <button type="button" id="prev-page-modal" class="px-1.5 py-0.5 bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition text-[10px]">&larr; Prev</button>
                        <span>Hal <span id="page-num-modal">1</span> / <span id="page-count-modal">-</span></span>
                        <button type="button" id="next-page-modal" class="px-1.5 py-0.5 bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition text-[10px]">Next &rarr;</button>
                    </div>
                    <div class="overflow-auto flex-1 flex justify-center items-center min-h-0 w-full">
                        <canvas id="pdf-canvas-modal" class="spmb-media-img shadow-sm"></canvas>
                    </div>
                </div>
            @endif
        </div>

        <!-- Footer Modal -->
        <div class="spmb-footer">
            <button type="button" onclick="closeBrosurModal()" class="px-2.5 py-1 text-[11px] sm:text-xs font-bold text-gray-600 hover:bg-gray-200 rounded-lg transition">
                Tutup
            </button>
            <a href="{{ asset('storage/' . $spmbPath) }}" download class="btn-success text-[11px] sm:text-xs py-1 px-2.5 sm:px-3 shadow font-bold inline-flex items-center gap-1">
                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download Brosur
            </a>
        </div>
    </div>
</div>

@if($spmbType === 'pdf')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    function initPdfModalViewer() {
        const url = '{{ asset("storage/" . $spmbPath) }}';
        const canvas = document.getElementById('pdf-canvas-modal');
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

            document.getElementById('page-num-modal').textContent = num;
            document.getElementById('prev-page-modal').disabled = (num <= 1);
            document.getElementById('next-page-modal').disabled = (num >= pdfDoc.numPages);
        }

        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        document.getElementById('prev-page-modal').addEventListener('click', function() {
            if (pageNum <= 1) return;
            pageNum--;
            queueRenderPage(pageNum);
        });

        document.getElementById('next-page-modal').addEventListener('click', function() {
            if (pageNum >= pdfDoc.numPages) return;
            pageNum++;
            queueRenderPage(pageNum);
        });

        pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
            pdfDoc = pdfDoc_;
            document.getElementById('page-count-modal').textContent = pdfDoc.numPages;
            renderPage(pageNum);
        }).catch(function(err) {
            console.error("Gagal merender PDF via PDF.js:", err);
        });
    }
</script>
@endif

<script>
    function openBrosurModal() {
        const modal = document.getElementById('brosur-modal');
        if (modal) {
            modal.classList.remove('hidden');
            @if($spmbType === 'pdf')
            // Inisialisasi PDF saat modal dibuka
            setTimeout(initPdfModalViewer, 100);
            @endif
        }
    }

    function closeBrosurModal() {
        const modal = document.getElementById('brosur-modal');
        if (modal) modal.classList.add('hidden');
    }

    // Auto-open modal saat halaman dibuka pertama kali jika belum pernah ditutup sesi ini
    document.addEventListener('DOMContentLoaded', () => {
        const hasSeenBrosur = sessionStorage.getItem('seen_spmb_brosur');
        if (!hasSeenBrosur) {
            openBrosurModal();
            sessionStorage.setItem('seen_spmb_brosur', '1');
        }
    });
</script>
@endif
@endsection
