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
        <!-- Panel 1: Sakelar Visibilitas Nilai -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-uii-blue flex items-center justify-center font-bold">
                        1
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Sakelar Pengumuman Nilai</h3>
                </div>

                <p class="text-xs text-gray-600 mb-6 leading-relaxed">
                    Jika sakelar ini diaktifkan (ON), peserta yang sudah memiliki rekap nilai ujian dapat melihat transkrip skor lengkap di tab <em>Cek Nilai</em>. Jika dimatikan (OFF), seluruh peserta akan melihat pesan <em>"Nilai Belum Dibuka"</em>.
                </p>

                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 text-center">
                    <span class="text-xs text-gray-500 font-medium block mb-2">Status Visibilitas:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $nilaiPublished ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $nilaiPublished ? 'DIBUKA (Peserta Bisa Melihat)' : 'DIKUNCI (Sistem Tertutup)' }}
                    </span>

                    <form action="{{ route('admin.settings.toggle-nilai') }}" method="POST" class="mt-5">
                        @csrf
                        <button type="submit" class="{{ $nilaiPublished ? 'btn-danger' : 'btn-success' }} text-xs py-2.5 px-6 font-bold shadow-md">
                            {{ $nilaiPublished ? 'Tutup Pengumuman Nilai (OFF)' : 'Buka Pengumuman Nilai (ON)' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 text-[11px] text-gray-400">
                Fitur ini berguna saat panitia masih dalam tahap mengunggah dan merevisi nilai sebelum tanggal rilis resmi.
            </div>
        </div>

        <!-- Panel 2: Sakelar Verifikasi Tanggal Lahir -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center font-bold">
                        2
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Verifikasi Tanggal Lahir (Step 2)</h3>
                </div>

                <p class="text-xs text-gray-600 mb-6 leading-relaxed">
                    Fitur autentikasi 2 langkah: Jika diaktifkan (ON), setelah menginput username peserta wajib mencocokkan tanggal lahir. Jika dimatikan (OFF), peserta langsung otomatis login hanya dengan username CBT.
                </p>

                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 text-center">
                    <span class="text-xs text-gray-500 font-medium block mb-2">Status Autentikasi:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $birthdateVerification ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $birthdateVerification ? '2-STEP AKTIF (Wajib Tanggal Lahir)' : '1-STEP SAJA (Hanya Username)' }}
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
    </div>
</div>
@endsection
