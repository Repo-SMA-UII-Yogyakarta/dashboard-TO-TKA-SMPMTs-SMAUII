@extends('layouts.admin')

@section('title', 'Pengaturan Sistem Global - Admin SMA UII')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Pusat Sakelar & Pengaturan Sistem</h2>
            <p class="text-xs text-gray-500 mt-1">Kontrol visibilitas pengumuman nilai dan alur autentikasi peserta secara terpusat</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Panel 1: Sakelar Verifikasi Tanggal Lahir -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center font-bold">
                        1
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Verifikasi Tanggal Lahir (Step 2)</h3>
                </div>

                <p class="text-xs text-gray-600 mb-6 leading-relaxed">
                    Fitur autentikasi 2 langkah: Jika diaktifkan (ON), setelah menginput nomor pendaftaran peserta wajib mencocokkan tanggal lahir. Jika dimatikan (OFF), peserta langsung otomatis login hanya dengan nomor pendaftaran/username CBT.
                </p>

                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 text-center">
                    <span class="text-xs text-gray-500 font-medium block mb-2">Status Autentikasi:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $birthdateVerification ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $birthdateVerification ? '2-STEP AKTIF (Wajib Tanggal Lahir)' : '1-STEP SAJA (Hanya Nomor Pendaftaran)' }}
                    </span>

                    <form action="{{ route('admin.settings.toggle-birthdate') }}" method="POST" class="mt-5">
                        @csrf
                        <button type="submit" class="{{ $birthdateVerification ? 'btn-danger' : 'btn-primary' }} text-xs py-2.5 px-6 font-bold shadow-md">
                            {{ $birthdateVerification ? 'Nonaktifkan Tanggal Lahir (1-Step)' : 'Aktifkan Verifikasi Tanggal Lahir (2-Step)' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 text-[11px] text-gray-400">
                Gunakan mode 1-Step jika ada banyak peserta yang lupa tanggal lahir saat hari pelaksanaan ujian berlangsung.
            </div>
        </div>

        <!-- Panel 2: Sakelar Pembatasan Akses Pembahasan (require_score_for_pembahasan) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-uii-blue flex items-center justify-center font-bold">
                        2
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Syarat Akses Unduh Pembahasan</h3>
                </div>

                <p class="text-xs text-gray-600 mb-6 leading-relaxed">
                    Kontrol akses unduh pembahasan: Jika <strong>ON</strong>, hanya siswa yang sudah memiliki data nilai yang dapat mengunduh file pembahasan. Jika <strong>OFF</strong>, seluruh peserta yang terdaftar di jadwal tersebut dapat mengunduh langsung.
                </p>

                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 text-center">
                    <span class="text-xs text-gray-500 font-medium block mb-2">Status Kebijakan Pembahasan:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $requireScoreForPembahasan ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800' }}">
                        {{ $requireScoreForPembahasan ? 'WAJIB PUNYA NILAI' : 'TERBUKA UNTUK SEMUA PESERTA' }}
                    </span>

                    <form action="{{ route('admin.settings.toggle-pembahasan-score') }}" method="POST" class="mt-5">
                        @csrf
                        <button type="submit" class="{{ $requireScoreForPembahasan ? 'btn-secondary' : 'btn-success' }} text-xs py-2.5 px-6 font-bold shadow-md">
                            {{ $requireScoreForPembahasan ? 'Buka Akses Bebas (Tanpa Syarat Nilai)' : 'Kunci Akses (Wajib Punya Nilai)' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 text-[11px] text-gray-400">
                Sakelar ini berlaku secara global untuk seluruh batch/jadwal TO yang akses pembahasannya telah dibuka.
            </div>
        </div>

        <!-- Panel 3: Manajemen Brosur SPMB SMA UII (Span 2 Kolom) -->
        <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-gray-100 mb-6">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                        3
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Manajemen Brosur SPMB SMA UII</h3>
                        <p class="text-xs text-gray-500">Kelola berkas brosur promosi yang ditampilkan di halaman login dan tab pembahasan siswa</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs font-semibold text-gray-500">Pop-up Login:</span>
                    <form action="{{ route('admin.settings.toggle-brosur') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-full text-xs font-bold transition {{ $brosurSpmbEnabled ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            {{ $brosurSpmbEnabled ? '✓ Modal Pop-up Aktif' : '✗ Modal Pop-up Nonaktif' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                <!-- Form Upload File Brosur -->
                <form action="{{ route('admin.settings.upload-brosur') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Unggah Berkas Brosur SPMB Baru</label>
                        <input type="file" name="brosur_file" accept=".pdf,.jpg,.jpeg,.jpe,.png,.webp" required
                            class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 p-2.5 focus:outline-none focus:ring-2 focus:ring-uii-blue">
                        <span class="text-[10px] text-gray-400 mt-1 block">
                            Format yang didukung: <strong>PDF, JPG, JPEG, JPE, PNG, WEBP</strong>. Maksimal 10MB.
                        </span>
                    </div>

                    <button type="submit" class="btn-primary text-xs py-2.5 px-5 font-bold shadow inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Upload & Publikasikan Brosur
                    </button>
                </form>

                <!-- Status File Brosur Saat Ini -->
                <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500 block mb-2">Berkas Tersimpan:</span>
                    @if($brosurExists)
                        <div class="space-y-3">
                            <div class="flex items-center justify-between bg-white p-3 rounded-lg border border-gray-100">
                                <div class="flex items-center gap-2.5 overflow-hidden">
                                    <div class="w-8 h-8 rounded bg-blue-100 text-uii-blue flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper($brosurSpmbType) }}
                                    </div>
                                    <span class="text-xs font-mono text-gray-700 truncate">{{ basename($brosurSpmbPath) }}</span>
                                </div>
                                <a href="{{ asset('storage/' . $brosurSpmbPath) }}" target="_blank" class="text-xs text-uii-blue font-bold hover:underline shrink-0 ml-2">
                                    Lihat &rarr;
                                </a>
                            </div>
                            <p class="text-[11px] text-gray-500">
                                Tipe konten: <strong class="uppercase text-gray-700">{{ $brosurSpmbType }}</strong>. Siap ditayangkan pada pop-up modal login peserta dan banner tab pembahasan.
                            </p>
                        </div>
                    @else
                        <div class="p-6 text-center text-gray-400">
                            <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-xs">Belum ada file Brosur SPMB yang diunggah.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
