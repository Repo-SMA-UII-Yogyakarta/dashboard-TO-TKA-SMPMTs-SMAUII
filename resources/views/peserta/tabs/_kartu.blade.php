@php
    $cbtUrl = !empty($peserta->link_soal) && $peserta->link_soal !== '#' ? $peserta->link_soal : 'https://to-aspdsmp.smauiiyk.sch.id/';
    
    // Auto build URL parameter
    $queryParams = http_build_query([
        'username' => $peserta->username,
        'password' => $peserta->password,
    ]);
    
    $finalCbtUrl = $cbtUrl . (str_contains($cbtUrl, '?') ? '&' : '?') . $queryParams;
@endphp

<div class="card-container border-t-4 border-uii-blue">
    <!-- Header Kartu -->
    <div class="bg-gradient-to-r from-uii-blue to-uii-blue-700 p-6 text-white rounded-t-xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-400 text-uii-blue-900 mb-2">
                    KARTU TANDA PESERTA CBT
                </span>
                <h2 class="text-2xl font-bold">{{ $peserta->nama }}</h2>
                <p class="text-blue-100 text-sm mt-0.5">{{ $peserta->sekolah_asal }}</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs text-blue-200 block">Nomor Peserta</span>
                <span class="font-mono text-lg font-bold text-yellow-300">{{ $peserta->nomor_peserta ?? 'TKA-' . $peserta->username }}</span>
            </div>
        </div>
    </div>

    <!-- Konten Detail Kredensial CBT -->
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Akun Ujian -->
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Akun Login Ujian CBT</h3>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between bg-white p-2.5 rounded-lg border border-gray-100 shadow-sm">
                        <div>
                            <span class="text-xs text-gray-400 block">Username</span>
                            <span class="font-mono font-bold text-gray-800 text-base" id="cbt-username">{{ $peserta->username }}</span>
                        </div>
                        <button onclick="copyToClipboard('{{ $peserta->username }}', 'Username')" class="text-xs text-uii-blue hover:text-blue-800 font-medium px-2 py-1 bg-blue-50 rounded">
                            Salin
                        </button>
                    </div>

                    <div class="flex items-center justify-between bg-white p-2.5 rounded-lg border border-gray-100 shadow-sm">
                        <div>
                            <span class="text-xs text-gray-400 block">Password</span>
                            <span class="font-mono font-bold text-gray-800 text-base" id="cbt-password">{{ $peserta->password }}</span>
                        </div>
                        <button onclick="copyToClipboard('{{ $peserta->password }}', 'Password')" class="text-xs text-uii-blue hover:text-blue-800 font-medium px-2 py-1 bg-blue-50 rounded">
                            Salin
                        </button>
                    </div>
                </div>
            </div>

            <!-- Jadwal Pelaksanaan -->
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Jadwal & Sesi Pelaksanaan</h3>
                
                <div class="space-y-3">
                    <div>
                        <span class="text-xs text-gray-400 block">Tahun / Gelombang (Batch)</span>
                        <span class="text-sm font-semibold text-gray-800">
                            {{ $peserta->jadwalTo ? $peserta->jadwalTo->label : 'Try Out Reguler' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block">Sesi Ujian / Waktu</span>
                        <span class="text-sm font-semibold text-gray-800">{{ $peserta->sesi_waktu ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-4 border-t border-gray-100">
            <a href="{{ route('kartu.print') }}" target="_blank" class="w-full sm:w-auto btn-success text-sm py-2.5 px-4 shadow">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Download / Cetak Kartu
            </a>

            <!-- Tombol Link CBT Auto-Redirect dengan query params -->
            <a href="{{ $finalCbtUrl }}" target="_blank" class="w-full sm:w-auto inline-flex items-center justify-center bg-[#2E3291] text-white font-semibold py-2.5 px-5 rounded-md shadow-md hover:bg-opacity-90 transition duration-300 text-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Menuju Link CBT
            </a>
        </div>
    </div>
</div>
