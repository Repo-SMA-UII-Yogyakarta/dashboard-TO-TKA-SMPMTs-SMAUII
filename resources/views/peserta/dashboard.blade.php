@extends('layouts.peserta')

@section('title', 'Dashboard Peserta - TO TKA SMA UII')

@section('content')
<div class="space-y-6">
    <!-- Header Ringkasan Peserta & Batch Switcher -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-semibold text-uii-blue uppercase tracking-wider">Selamat Datang,</span>
                @if(isset($daftarJadwal) && $daftarJadwal->count() > 1)
                    <span class="bg-blue-100 text-uii-blue text-[10px] font-bold px-2 py-0.5 rounded-full">
                        Multi-Batch ({{ $daftarJadwal->count() }} Terdaftar)
                    </span>
                @endif
            </div>
            <h2 class="text-2xl font-black text-gray-900">{{ $peserta->nama }}</h2>
            <p class="text-sm text-gray-500">{{ $peserta->sekolah_asal }} &bull; No. Peserta: <span class="font-mono font-bold text-gray-700">{{ $peserta->nomor_peserta ?? 'TKA-' . $peserta->username }}</span></p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            @if(isset($daftarJadwal) && $daftarJadwal->count() > 1)
                <!-- Dropdown Switcher Batch TO -->
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <label for="jadwal_id" class="text-xs font-bold text-gray-600 whitespace-nowrap">Pilih Batch:</label>
                    <select name="jadwal_id" id="jadwal_id" onchange="this.form.submit()" class="text-xs font-semibold py-2 px-3 border border-gray-300 rounded-lg bg-gray-50 focus:ring-2 focus:ring-uii-blue focus:outline-none">
                        @foreach($daftarJadwal as $jadwalItem)
                            <option value="{{ $jadwalItem->id }}" {{ ($activeJadwal && $activeJadwal->id == $jadwalItem->id) ? 'selected' : '' }}>
                                {{ $jadwalItem->label }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif

            <a href="{{ route('kartu.print', ['jadwal_id' => $activeJadwal ? $activeJadwal->id : null]) }}" target="_blank" class="btn-success text-xs md:text-sm py-2 px-3.5 shadow-sm inline-flex items-center justify-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Download Kartu
            </a>
        </div>
    </div>

    <!-- Tab Navigasi -->
    <div class="border-b border-gray-200">
        <nav class="flex space-x-2 md:space-x-8" aria-label="Tabs">
            <button onclick="switchTab('kartu')" id="tab-btn-kartu" class="tab-btn active-tab py-3.5 px-3 md:px-1 border-b-2 font-bold text-sm inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                Kartu Peserta
            </button>

            @php
                $currentNilai = $nilaiAktif ?? $peserta->nilai;
                $isNilaiDisabled = (!$isNilaiPublished || !$currentNilai);
                $isScoreGatePassed = !$requireScore || !is_null($currentNilai);
                $isPembahasanDisabled = (!$isPembahasanAvailable || !$isFileExists || !$isScoreGatePassed);
            @endphp

            <button {!! $isNilaiDisabled ? 'disabled' : 'onclick="switchTab(\'nilai\')"' !!} id="tab-btn-nilai" class="tab-btn inactive-tab py-3.5 px-3 md:px-1 border-b-2 font-bold text-sm inline-flex items-center gap-2 {{ $isNilaiDisabled ? 'opacity-50 cursor-not-allowed' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Cek Nilai
                @if(!$isNilaiPublished)
                    <span class="ml-1 text-[10px] bg-red-100 text-red-600 px-1.5 py-0.5 rounded-full font-medium">Belum Rilis</span>
                @elseif(!$currentNilai)
                    <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full font-medium">Nilai belum diunggah</span>
                @else
                    <span class="ml-1 text-[10px] bg-green-100 text-green-700 px-1.5 py-0.5 rounded-full font-medium">Tersedia</span>
                @endif
            </button>

            <button {!! $isPembahasanDisabled ? 'disabled' : 'onclick="switchTab(\'pembahasan\')"' !!} id="tab-btn-pembahasan" class="tab-btn inactive-tab py-3.5 px-3 md:px-1 border-b-2 font-bold text-sm inline-flex items-center gap-2 {{ $isPembahasanDisabled ? 'opacity-50 cursor-not-allowed' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Pembahasan
                @if(!$isPembahasanAvailable)
                    <span class="ml-1 text-[10px] bg-red-100 text-red-600 px-1.5 py-0.5 rounded-full font-medium">Belum Rilis</span>
                @elseif(!$isFileExists)
                    <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full font-medium">Belum Ada</span>
                @elseif($requireScore && !$currentNilai)
                    <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full font-medium">Perlu Nilai</span>
                @else
                    <span class="ml-1 text-[10px] bg-green-100 text-green-700 px-1.5 py-0.5 rounded-full font-medium">Tersedia</span>
                @endif
            </button>
        </nav>
    </div>

    <!-- Isi Masing-Masing Tab -->
    <div id="content-kartu" class="tab-content block">
        @include('peserta.tabs._kartu')
    </div>

    <div id="content-nilai" class="tab-content hidden">
        @include('peserta.tabs._nilai')
    </div>

    <div id="content-pembahasan" class="tab-content hidden">
        @include('peserta.tabs._pembahasan')
    </div>
</div>

<script>
    function switchTab(tabName) {
        // Sembunyikan semua tab
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('block'));

        // Reset styling tombol tab
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('border-uii-blue', 'text-uii-blue');
            btn.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
        });

        // Tampilkan tab yang dipilih
        const activeContent = document.getElementById('content-' + tabName);
        if (activeContent) {
            activeContent.classList.remove('hidden');
            activeContent.classList.add('block');
        }

        const activeBtn = document.getElementById('tab-btn-' + tabName);
        if (activeBtn) {
            activeBtn.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
            activeBtn.classList.add('border-uii-blue', 'text-uii-blue');
        }
    }

    // Set initial active state styling
    document.addEventListener('DOMContentLoaded', () => {
        const firstBtn = document.getElementById('tab-btn-kartu');
        if (firstBtn) {
            firstBtn.classList.add('border-uii-blue', 'text-uii-blue');
            firstBtn.classList.remove('border-transparent', 'text-gray-500');
        }
    });

    function copyToClipboard(text, label) {
        navigator.clipboard.writeText(text).then(() => {
            alert(label + ' berhasil disalin ke clipboard: ' + text);
        }).catch(err => {
            alert('Gagal menyalin text: ' + err);
        });
    }
</script>
@endsection
