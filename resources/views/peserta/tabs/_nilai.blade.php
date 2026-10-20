<div class="card-container p-6">
    <div class="border-b border-gray-100 pb-4 mb-6">
        <h3 class="text-xl font-bold text-gray-900">Hasil & Skor TO TKA SMP/MTs</h3>
        <p class="text-xs text-gray-500 mt-1">Transkrip perolehan nilai berdasarkan hasil evaluasi sistem CBT SMA UII</p>
    </div>

    @php
        $isPublished = $isNilaiPublished ?? true;
        $evalNilai = $nilaiAktif ?? $peserta->nilai;
        $hasNilai = !is_null($evalNilai);
        $evalJadwal = $activeJadwal ?? $peserta->jadwalTo;
    @endphp

    @if(!$isPublished || !$hasNilai)
        <!-- Kondisi Nilai Belum Rilis / Belum Diunggah (Disabled state) -->
        <div class="text-center py-12 px-4 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
            <div class="inline-flex items-center justify-center w-16 h-16 {{ !$isPublished ? 'bg-amber-100 text-amber-600' : 'bg-blue-100 text-uii-blue' }} rounded-full mb-4">
                @if(!$isPublished)
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @else
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                @endif
            </div>
            <h4 class="text-lg font-bold text-gray-700">
                @if(!$isPublished)
                    Pengumuman Nilai Belum Rilis
                @else
                    Nilai Belum Diunggah
                @endif
            </h4>
            <p class="text-sm text-gray-500 max-w-md mx-auto mt-2">
                @if(!$isPublished)
                    Akses pengumuman nilai untuk sesi/jadwal Anda belum dibuka atau sedang dijadwalkan oleh panitia.
                @else
                    Panitia sedang melakukan evaluasi dan sinkronisasi data nilai untuk akun Anda. Silakan cek kembali secara berkala.
                @endif
            </p>
            <div class="mt-6">
                <button type="button" disabled class="bg-gray-200 text-gray-500 font-semibold px-5 py-2.5 rounded-lg cursor-not-allowed inline-flex items-center gap-2 text-sm shadow-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    {{ !$isPublished ? 'Belum Rilis' : 'Nilai Belum Diunggah' }}
                </button>
            </div>
        </div>
    @else
        <!-- Kondisi Nilai Sudah Tersedia & Published: Layout Grid 2x2 Desktop & Stacking Mobile -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Box 1: Ringkasan Status Evaluasi -->
            <div class="bg-gradient-to-br from-uii-blue to-uii-blue-800 text-white rounded-2xl p-6 shadow-md flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold uppercase text-yellow-300 tracking-wider">Status Evaluasi</span>
                    <div class="text-3xl md:text-4xl font-black mt-2 tracking-tight">
                        Terverifikasi
                    </div>
                    <p class="text-xs text-blue-100 mt-2">Hasil evaluasi resmi Try Out TKA SMP/MTs SMA UII Yogyakarta.</p>
                </div>
                <div class="mt-6 pt-4 border-t border-blue-800/80 flex items-center justify-between">
                    <span class="text-xs text-blue-200">Hasil Evaluasi:</span>
                    <span class="font-bold text-xs bg-yellow-400 text-uii-blue-900 px-3 py-1 rounded-full shadow-sm">
                        Rincian 4 Subtes CBT
                    </span>
                </div>
            </div>

            <!-- Box 2: Konfirmasi Data Peserta -->
            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Konfirmasi Identitas Peserta</span>
                    <div class="text-xl font-black text-gray-800 mt-2 truncate">{{ $peserta->nama }}</div>
                    <div class="text-xs text-gray-500 mt-1 font-medium truncate">{{ $peserta->sekolah_asal }}</div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-200/80 grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-gray-400 block">No. Peserta:</span>
                        <span class="font-mono font-bold text-gray-700">{{ $peserta->nomor_peserta ?? 'TKA-' . $peserta->username }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Jadwal / Gelombang:</span>
                        <span class="font-semibold text-gray-700">{{ $evalJadwal ? $evalJadwal->batch : ($evalJadwal->sesi_waktu ?? '-') }}</span>
                    </div>
                </div>
            </div>

            <!-- Box 3 & 4: Rincian 4 Subtes Baku V5 (1. Indo, 2. MTK, 3. Eng, 4. IPA) -->
            <div class="md:col-span-2 bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-uii-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Rincian Perolehan Subtes CBT (V5)
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Subtes 1: Bahasa Indonesia -->
                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 shadow-sm hover:shadow transition">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-bold text-gray-400 uppercase">Subtes 1</span>
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        </div>
                        <span class="text-xs text-gray-600 font-semibold block">Bahasa Indonesia</span>
                        <span class="text-2xl font-black text-uii-blue mt-1 block">
                            {{ $evalNilai->rincian_skor['bahasa_indonesia'] ?? ($evalNilai->rincian_skor['literasi_indo'] ?? '-') }}
                        </span>
                    </div>

                    <!-- Subtes 2: Matematika -->
                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 shadow-sm hover:shadow transition">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-bold text-gray-400 uppercase">Subtes 2</span>
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        </div>
                        <span class="text-xs text-gray-600 font-semibold block">Matematika</span>
                        <span class="text-2xl font-black text-uii-blue mt-1 block">
                            {{ $evalNilai->rincian_skor['matematika'] ?? ($evalNilai->rincian_skor['numerasi'] ?? '-') }}
                        </span>
                    </div>

                    <!-- Subtes 3: Bahasa Inggris -->
                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 shadow-sm hover:shadow transition">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-bold text-gray-400 uppercase">Subtes 3</span>
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        </div>
                        <span class="text-xs text-gray-600 font-semibold block">Bahasa Inggris</span>
                        <span class="text-2xl font-black text-uii-blue mt-1 block">
                            {{ $evalNilai->rincian_skor['bahasa_inggris'] ?? ($evalNilai->rincian_skor['literasi_inggris'] ?? '-') }}
                        </span>
                    </div>

                    <!-- Subtes 4: IPA -->
                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 shadow-sm hover:shadow transition">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-bold text-gray-400 uppercase">Subtes 4</span>
                            <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                        </div>
                        <span class="text-xs text-gray-600 font-semibold block">IPA</span>
                        <span class="text-2xl font-black text-uii-blue mt-1 block">
                            {{ $evalNilai->rincian_skor['ipa'] ?? ($evalNilai->rincian_skor['penalaran'] ?? '-') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
