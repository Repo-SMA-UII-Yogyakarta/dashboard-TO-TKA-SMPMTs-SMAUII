<div class="card-container p-6">
    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 mb-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $canDownloadPembahasan ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                    {{ $canDownloadPembahasan ? 'Tersedia' : 'Belum Tersedia' }}
                </span>
                <span class="text-xs text-gray-400">&bull; Format Dokumen: PDF</span>
            </div>
            <h3 class="text-xl font-bold text-uii-blue">Buku Pembahasan & Kunci Jawaban</h3>
            <p class="text-sm text-gray-500 mt-1 max-w-xl">
                Dapatkan ulasan lengkap kunci jawaban dan metode pembahasan mendalam untuk seluruh butir soal TO TKA SMP/MTs yang disusun oleh tim pengajar SMA UII.
            </p>
        </div>

        <div class="shrink-0 text-center md:text-right">
            @if($canDownloadPembahasan)
                <a href="{{ route('peserta.pembahasan.download') }}" class="btn-success text-base py-3 px-6 shadow-md hover:shadow-lg">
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
                    @if(!$isFileExists)
                        (Dokumen pembahasan sedang disiapkan panitia)
                    @else
                        (Akses pembahasan dinonaktifkan oleh administrator)
                    @endif
                </p>
            @endif
        </div>
    </div>
</div>
