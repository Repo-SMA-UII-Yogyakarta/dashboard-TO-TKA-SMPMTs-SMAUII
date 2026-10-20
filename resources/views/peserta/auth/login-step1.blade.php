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

                @if($spmbEnabled && $hasSpmb)
                    <div>
                        <button type="button" onclick="openBrosurModal()" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-600 hover:text-amber-700 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-full transition border border-amber-200">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            Lihat Info Brosur SPMB SMA UII
                        </button>
                    </div>
                @endif

                <p class="text-xs text-gray-500">
                    Kendala akun atau belum terdaftar? <br>
                    <span class="font-medium text-uii-blue">Hubungi Admin Panitia TO SMA UII</span>
                </p>
                <div class="mt-2">
                    <a href="{{ route('admin.login') }}" class="text-xs text-gray-400 hover:text-uii-blue transition underline">
                        Login Petugas / Administrator
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@if($spmbEnabled && $hasSpmb)
<!-- Modal Pop-up Brosur SPMB SMA UII -->
<div id="brosur-modal" class="fixed inset-0 z-50 flex items-center justify-center p-3 md:p-6 bg-black/60 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl max-w-xl w-full overflow-hidden shadow-2xl transform transition-all flex flex-col max-h-[92vh] border border-gray-100 animate-fadeIn">
        <!-- Header Modal -->
        <div class="bg-gradient-to-r from-uii-blue to-uii-blue-700 p-4 text-white flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-yellow-400 animate-pulse"></span>
                <h3 class="font-bold text-sm md:text-base">Informasi SPMB SMA UII Yogyakarta</h3>
            </div>
            <button type="button" onclick="closeBrosurModal()" class="text-white/80 hover:text-white hover:bg-white/10 rounded-full p-1 transition" title="Tutup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Body Modal -->
        <div class="p-4 md:p-5 overflow-y-auto space-y-4">
            @if($spmbType === 'image')
                <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50 shadow-inner">
                    <img src="{{ asset('storage/' . $spmbPath) }}" alt="Brosur SPMB SMA UII" class="w-full h-auto object-contain max-h-[60vh] mx-auto">
                </div>
            @else
                <!-- Preview PDF Flyer -->
                <div class="p-6 bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-xl text-center space-y-3">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-uii-blue text-white shadow-md">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-lg">Brosur Resmi SPMB SMA UII</h4>
                        <p class="text-xs text-gray-600 mt-1 max-w-sm mx-auto">
                            Dapatkan informasi lengkap mengenai jalur pendaftaran, beasiswa, dan program unggulan SMA UII Yogyakarta dalam format PDF resmi.
                        </p>
                    </div>
                </div>
            @endif

            <p class="text-center text-xs text-gray-500">
                Penerimaan Peserta Didik Baru (PPDB) SMA UII Yogyakarta telah dibuka!
            </p>
        </div>

        <!-- Footer Modal -->
        <div class="p-3.5 bg-gray-50 border-t border-gray-100 flex items-center justify-between gap-2">
            <button type="button" onclick="closeBrosurModal()" class="px-4 py-2 text-xs font-bold text-gray-600 hover:bg-gray-200 rounded-lg transition">
                Tutup
            </button>
            <a href="{{ asset('storage/' . $spmbPath) }}" download class="btn-success text-xs py-2 px-4 shadow font-bold inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download Brosur SPMB
            </a>
        </div>
    </div>
</div>

<script>
    function openBrosurModal() {
        const modal = document.getElementById('brosur-modal');
        if (modal) modal.classList.remove('hidden');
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
