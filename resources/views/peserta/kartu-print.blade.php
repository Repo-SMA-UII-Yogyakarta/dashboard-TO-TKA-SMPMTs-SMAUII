@php
    $cbtAsal = $peserta->jadwalTo->link_cbt_asal ?? null;
    $cbtDirect = $peserta->jadwalTo->link_cbt_direct ?? $cbtAsal;
    
    if (!empty($cbtDirect) && $cbtDirect !== '#') {
        $queryParams = http_build_query([
            'username' => $peserta->username,
            'password' => $peserta->password,
        ]);
        $finalCbtUrl = $cbtDirect . (str_contains($cbtDirect, '?') ? '&' : '?') . $queryParams;
    } else {
        $finalCbtUrl = '#';
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Peserta TO TKA SMP/MTs - {{ $peserta->nama }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .print-card {
                box-shadow: none !important;
                border: 2px solid #2E3291 !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans p-4 md:p-8 min-h-screen flex flex-col items-center justify-center">

    <!-- Tombol Aksi Layar (Disembunyikan saat print) -->
    <div class="no-print w-full max-w-2xl mb-4 flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-uii-blue hover:underline inline-flex items-center gap-1">
            &larr; Kembali ke Dashboard
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ $finalCbtUrl }}" target="_blank" class="inline-flex items-center bg-[#2E3291] text-white font-semibold py-2 px-4 rounded-lg shadow text-sm hover:bg-opacity-90 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Menuju CBT
            </a>
            <button onclick="window.print()" class="btn-primary text-sm py-2 px-4 shadow">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Kartu
            </button>
        </div>
    </div>

    <!-- Tampilan Kartu Polos Siap Cetak -->
    <div class="print-card w-full max-w-2xl bg-white border-2 border-uii-blue rounded-xl overflow-hidden shadow-lg">
        <!-- Kop Kartu -->
        <div class="bg-uii-blue text-white p-5 border-b-4 border-uii-yellow flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo-sma-uii.png') }}" alt="Logo SMA UII" class="w-12 h-12 object-contain drop-shadow">
                <div>
                    <h1 class="text-xl font-extrabold tracking-wide uppercase">KARTU TANDA PESERTA</h1>
                    <p class="text-xs text-yellow-300 font-semibold tracking-wider">TRY OUT TKA SMP/MTs &bull; SMA UII YOGYAKARTA</p>
                    <p class="text-[10px] text-blue-200 mt-0.5">Tahun Akademik {{ $peserta->jadwalTo ? $peserta->jadwalTo->tahun : '2026/2027' }}</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-[10px] text-blue-200 block uppercase font-mono">No. Peserta</span>
                <span class="font-mono text-base font-extrabold text-yellow-300">{{ $peserta->nomor_peserta ?? 'TKA-' . $peserta->username }}</span>
            </div>
        </div>

        <!-- Badan Kartu -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Data Siswa (Kolom 1) -->
                <div class="space-y-3.5">
                    <div>
                        <span class="text-[11px] text-gray-500 uppercase block font-medium">Nama Lengkap Siswa</span>
                        <span class="text-lg font-bold text-gray-900">{{ $peserta->nama }}</span>
                    </div>

                    <div>
                        <span class="text-[11px] text-gray-500 uppercase block font-medium">Asal Sekolah</span>
                        <span class="text-sm font-semibold text-gray-800">{{ $peserta->sekolah_asal }}</span>
                    </div>
                </div>

                <!-- Informasi Sesi & Gelombang (Kolom 2) -->
                <div class="space-y-3.5">
                    <div>
                        <span class="text-[11px] text-gray-500 uppercase block font-medium">Gelombang / Batch</span>
                        <span class="text-sm font-semibold text-gray-800">{{ $peserta->jadwalTo ? $peserta->jadwalTo->label : 'Try Out Reguler' }}</span>
                    </div>

                    <div>
                        <span class="text-[11px] text-gray-500 uppercase block font-medium">Sesi Ujian / Waktu</span>
                        <span class="text-sm font-semibold text-gray-800">{{ $peserta->jadwalTo->sesi_waktu ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Kotak Kredensial CBT -->
            <div class="mt-6 bg-blue-50/60 border border-blue-200 rounded-lg p-4">
                <div class="text-xs font-bold text-uii-blue uppercase mb-2">Akun Komputer CBT (Harap dirahasiakan):</div>
                <div class="grid grid-cols-2 gap-4 text-sm font-mono">
                    <div class="bg-white p-2.5 rounded border border-blue-100">
                        <span class="text-[10px] text-gray-400 block font-sans">Username CBT</span>
                        <span class="font-bold text-gray-900 text-base">{{ $peserta->username }}</span>
                    </div>
                    <div class="bg-white p-2.5 rounded border border-blue-100">
                        <span class="text-[10px] text-gray-400 block font-sans">Password CBT</span>
                        <span class="font-bold text-gray-900 text-base">{{ $peserta->password }}</span>
                    </div>
                </div>
                <div class="mt-3 pt-2.5 border-t border-blue-100 flex items-center justify-between text-xs font-sans text-gray-500">
                    <span>Link Portal CBT: <strong class="text-uii-blue">{{ $peserta->jadwalTo->link_cbt_asal ?? 'Link belum tersedia' }}</strong></span>
                </div>
            </div>

            <!-- Catatan Pelaksanaan -->
            <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-200 text-[11px] text-gray-600 leading-relaxed">
                <strong>Tata Tertib:</strong> Peserta wajib login menggunakan kredensial di atas 15 menit sebelum waktu pengerjaan dimulai. Jagalah kerahasiaan username dan password kartu ujian Anda.
            </div>
        </div>
    </div>
</body>
</html>
