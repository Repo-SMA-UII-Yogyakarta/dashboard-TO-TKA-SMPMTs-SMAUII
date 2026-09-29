@extends('layouts.peserta')

@section('title', 'Konfirmasi Tanggal Lahir - TO TKA SMA UII')

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="card-container border-t-4 border-uii-yellow">
        <div class="p-6 md:p-8">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-yellow-50 text-uii-yellow-600 rounded-full mb-3 ring-8 ring-yellow-50/50">
                    <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Verifikasi Identitas</h2>
                <p class="text-xs text-gray-500 mt-1">Username ditemukan! Mohon konfirmasi tanggal lahir Anda untuk keamanan data.</p>
            </div>

            <!-- Kartu Info Username Terdaftar -->
            <div class="bg-blue-50/60 rounded-xl p-3.5 mb-5 border border-blue-100 flex items-center justify-between text-sm">
                <div>
                    <span class="text-xs text-gray-500 block">Akun Terdaftar</span>
                    <span class="font-bold text-uii-blue font-mono">{{ $peserta->username }}</span>
                    <span class="text-xs text-gray-600 ml-1">({{ $maskedNama }})</span>
                </div>
                <a href="{{ route('peserta.login') }}" class="text-xs text-blue-600 hover:underline">Ganti</a>
            </div>

            <form action="{{ route('peserta.login.verify') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="tanggal_lahir" class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Lahir Anda</label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" required autofocus
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-uii-blue focus:border-uii-blue text-sm transition">
                    </div>
                    <p class="mt-1 text-xs text-gray-400">Pilih tanggal, bulan, dan tahun kelahiran Anda.</p>
                    @error('tanggal_lahir')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full btn-primary py-3 text-base font-bold shadow-md hover:shadow-lg">
                    Masuk ke Dashboard
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
