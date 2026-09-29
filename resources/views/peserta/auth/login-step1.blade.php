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
                <p class="text-xs text-gray-500 mt-1">Masukkan Username CBT yang telah dibagikan oleh panitia</p>
            </div>

            <form action="{{ route('peserta.login.step1') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-1.5">Username Akun CBT</label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        </div>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus
                            placeholder="Contoh: 2026001"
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

            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-500">
                    Kendala akun atau belum terdaftar? <br>
                    <span class="font-medium text-uii-blue">Hubungi Admin Panitia TO SMA UII</span>
                </p>
                <div class="mt-3">
                    <a href="{{ route('admin.login') }}" class="text-xs text-gray-400 hover:text-uii-blue transition underline">
                        Login Petugas / Administrator
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
