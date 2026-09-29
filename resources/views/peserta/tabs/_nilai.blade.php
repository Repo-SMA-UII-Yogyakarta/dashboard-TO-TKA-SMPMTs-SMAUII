<div class="card-container p-6">
    <div class="border-b border-gray-100 pb-4 mb-6">
        <h3 class="text-xl font-bold text-gray-900">Hasil & Skor TO TKA SMP/MTs</h3>
        <p class="text-xs text-gray-500 mt-1">Transkrip perolehan nilai berdasarkan hasil evaluasi sistem CBT SMA UII</p>
    </div>

    @if(!$peserta->nilai)
        <!-- Kondisi Nilai Belum Tersedia (Disabled state) -->
        <div class="text-center py-12 px-4 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 text-gray-400 rounded-full mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h4 class="text-lg font-bold text-gray-700">Nilai Ujian Belum Diumumkan</h4>
            <p class="text-sm text-gray-500 max-w-md mx-auto mt-2">
                Panitia sedang melakukan proses evaluasi dan verifikasi skor. Silakan periksa kembali dashboard ini secara berkala setelah pengumuman resmi dirilis.
            </p>
            <div class="mt-6">
                <button type="button" disabled class="bg-gray-200 text-gray-400 font-semibold px-5 py-2.5 rounded-lg cursor-not-allowed inline-flex items-center gap-2 text-sm shadow-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Data Nilai Terkunci
                </button>
            </div>
        </div>
    @else
        <!-- Kondisi Nilai Sudah Tersedia -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Skor Total -->
            <div class="bg-gradient-to-br from-uii-blue to-uii-blue-800 text-white rounded-2xl p-6 shadow-md">
                <span class="text-xs font-semibold uppercase text-yellow-300 tracking-wider">Skor Akhir (Total)</span>
                <div class="text-4xl font-extrabold mt-2">{{ number_format($peserta->nilai->skor_total, 2) }}</div>
                <div class="text-xs text-blue-200 mt-2">Status: <span class="font-bold text-white">{{ $peserta->nilai->status ?? 'Lulus' }}</span></div>
            </div>

            <!-- Peringkat -->
            <div class="bg-gradient-to-br from-yellow-400 to-yellow-500 text-uii-blue-900 rounded-2xl p-6 shadow-md">
                <span class="text-xs font-bold uppercase tracking-wider text-uii-blue-800">Peringkat / Rank</span>
                <div class="text-4xl font-extrabold mt-2">#{{ $peserta->nilai->peringkat ?? '-' }}</div>
                <div class="text-xs font-medium text-uii-blue-800 mt-2">Dari seluruh peserta terdaftar</div>
            </div>

            <!-- Identitas Siswa -->
            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Konfirmasi Peserta</span>
                <div class="text-lg font-bold text-gray-800 mt-1 truncate">{{ $peserta->nama }}</div>
                <div class="text-xs text-gray-500 mt-0.5 truncate">{{ $peserta->sekolah_asal }}</div>
                <div class="text-xs text-gray-400 font-mono mt-3">No: {{ $peserta->nomor_peserta ?? $peserta->username }}</div>
            </div>
        </div>

        <!-- Rincian Skor per Subtes -->
        @if(!empty($peserta->nilai->rincian_skor))
            <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Rincian Perolehan Subtes</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm hover:shadow transition">
                    <span class="text-xs text-gray-500 block">Penalaran Umum</span>
                    <span class="text-2xl font-bold text-uii-blue mt-1 block">{{ $peserta->nilai->rincian_skor['penalaran'] ?? 0 }}</span>
                </div>
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm hover:shadow transition">
                    <span class="text-xs text-gray-500 block">Literasi B. Indonesia</span>
                    <span class="text-2xl font-bold text-uii-blue mt-1 block">{{ $peserta->nilai->rincian_skor['literasi_indo'] ?? 0 }}</span>
                </div>
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm hover:shadow transition">
                    <span class="text-xs text-gray-500 block">Literasi B. Inggris</span>
                    <span class="text-2xl font-bold text-uii-blue mt-1 block">{{ $peserta->nilai->rincian_skor['literasi_inggris'] ?? 0 }}</span>
                </div>
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm hover:shadow transition">
                    <span class="text-xs text-gray-500 block">Numerasi / Matematika</span>
                    <span class="text-2xl font-bold text-uii-blue mt-1 block">{{ $peserta->nilai->rincian_skor['numerasi'] ?? 0 }}</span>
                </div>
            </div>
        @endif
    @endif
</div>
