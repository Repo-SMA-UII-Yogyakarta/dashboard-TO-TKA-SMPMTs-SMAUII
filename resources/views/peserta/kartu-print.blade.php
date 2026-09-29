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
        <a href="{{ route('peserta.dashboard') }}" class="text-sm font-semibold text-uii-blue hover:underline inline-flex items-center gap-1">
            &larr; Kembali ke Dashboard
        </a>
        <button onclick="window.print()" class="btn-primary text-sm py-2 px-4 shadow">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak Kartu Sekarang
        </button>
    </div>

    <!-- Tampilan Kartu Polos Siap Cetak -->
    <div class="print-card w-full max-w-2xl bg-white border-2 border-uii-blue rounded-xl overflow-hidden shadow-lg">
        <!-- Kop Kartu -->
        <div class="bg-uii-blue text-white p-5 border-b-4 border-uii-yellow flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center font-black text-uii-blue text-2xl border-2 border-yellow-300">
                    UII
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-wide uppercase">KARTU TANDA PESERTA</h1>
                    <p class="text-xs text-yellow-300 font-semibold tracking-wider">TRY OUT TKA SMP/MTs &bull; SMA UII YOGYAKARTA</p>
                    <p class="text-[10px] text-blue-200 mt-0.5">Tahun Akademik 2026/2027</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-[10px] text-blue-200 block uppercase font-mono">No. Peserta</span>
                <span class="font-mono text-base font-extrabold text-yellow-300">{{ $peserta->nomor_peserta ?? 'TKA-' . $peserta->username }}</span>
            </div>
        </div>

        <!-- Badan Kartu -->
        <div class="p-6">
            <div class="grid grid-cols-3 gap-6">
                <!-- Data Siswa (2 Kolom) -->
                <div class="col-span-2 space-y-3">
                    <div>
                        <span class="text-[11px] text-gray-500 uppercase block font-medium">Nama Lengkap</span>
                        <span class="text-base font-bold text-gray-900">{{ $peserta->nama }}</span>
                    </div>

                    <div>
                        <span class="text-[11px] text-gray-500 uppercase block font-medium">Asal Sekolah</span>
                        <span class="text-sm font-semibold text-gray-800">{{ $peserta->sekolah_asal }}</span>
                    </div>

                    <div>
                        <span class="text-[11px] text-gray-500 uppercase block font-medium">Jadwal Sesi Ujian</span>
                        <span class="text-sm font-semibold text-gray-800">{{ $peserta->sesi_waktu ?? '-' }}</span>
                    </div>

                    <div>
                        <span class="text-[11px] text-gray-500 uppercase block font-medium">Lokasi / Ruang</span>
                        <span class="text-sm font-semibold text-gray-800">{{ $peserta->ruangan ?? 'Laboratorium Komputer SMA UII' }}</span>
                    </div>
                </div>

                <!-- Foto 3x4 & QR Placeholder (1 Kolom) -->
                <div class="col-span-1 flex flex-col items-center justify-center">
                    <div class="w-24 h-32 border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center text-center p-2 bg-gray-50">
                        <svg class="w-8 h-8 text-gray-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="text-[10px] text-gray-400 font-semibold uppercase">Pasfoto 3x4</span>
                    </div>
                </div>
            </div>

            <!-- Kotak Kredensial CBT -->
            <div class="mt-6 bg-blue-50/60 border border-blue-200 rounded-lg p-3.5">
                <div class="text-xs font-bold text-uii-blue uppercase mb-2">Akun Komputer CBT (Harap dirahasiakan):</div>
                <div class="grid grid-cols-2 gap-4 text-sm font-mono">
                    <div class="bg-white p-2 rounded border border-blue-100">
                        <span class="text-[10px] text-gray-400 block font-sans">Username CBT</span>
                        <span class="font-bold text-gray-900">{{ $peserta->username }}</span>
                    </div>
                    <div class="bg-white p-2 rounded border border-blue-100">
                        <span class="text-[10px] text-gray-400 block font-sans">Password CBT</span>
                        <span class="font-bold text-gray-900">{{ $peserta->password }}</span>
                    </div>
                </div>
            </div>

            <!-- Petunjuk Singkat & Tanda Tangan -->
            <div class="mt-6 pt-4 border-t border-gray-200 grid grid-cols-2 gap-4 text-xs">
                <div>
                    <h5 class="font-bold text-gray-700 mb-1">Tata Tertib Peserta:</h5>
                    <ol class="list-decimal list-inside text-[11px] text-gray-600 space-y-0.5">
                        <li>Wajib membawa kartu ini saat pelaksanaan TO.</li>
                        <li>Hadir 15 menit sebelum sesi ujian dimulai.</li>
                        <li>Dilarang membuka tab lain selama ujian CBT.</li>
                    </ol>
                </div>
                <div class="text-center flex flex-col justify-end">
                    <p class="text-[11px] text-gray-600">Yogyakarta, {{ date('d F Y') }}</p>
                    <p class="text-[11px] font-bold text-gray-800 mt-0.5">Ketua Panitia TO TKA</p>
                    <div class="h-10"></div>
                    <p class="text-[11px] font-bold text-uii-blue underline">SMA UII YOGYAKARTA</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Script auto print -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Uncomment baris berikut jika ingin dialog print otomatis terbuka:
            // window.print();
        });
    </script>
</body>
</html>
