@extends('layouts.admin')

@section('title', 'Dashboard Administrator - TO TKA SMA UII')

@section('content')
<div class="space-y-6">
    <!-- Header Admin -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Dashboard Utama</h2>
            <p class="text-xs text-gray-500 mt-1">Ringkasan operasional sistem Try Out TKA SMP/MTs SMA UII</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.peserta.index') }}" class="btn-primary text-xs py-2 px-3.5 shadow-sm">
                Kelola Peserta & CBT
            </a>
            <a href="{{ route('admin.pembahasan.index') }}" class="btn-accent text-xs py-2 px-3.5 shadow-sm">
                Pengaturan Pembahasan
            </a>
        </div>
    </div>

    <!-- Statistik Widget -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Peserta -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 text-uii-blue rounded-xl flex items-center justify-center font-bold text-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <span class="text-xs text-gray-400 block font-medium">Total Peserta Terdaftar</span>
                <span class="text-2xl font-black text-gray-900">{{ number_format($totalPeserta) }}</span>
            </div>
        </div>

        <!-- Total Nilai -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center font-bold text-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <span class="text-xs text-gray-400 block font-medium">Nilai Terinput</span>
                <span class="text-2xl font-black text-gray-900">{{ number_format($totalNilai) }}</span>
            </div>
        </div>

        <!-- Status File PDF -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 {{ $isPdfUploaded ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }} rounded-xl flex items-center justify-center font-bold text-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <span class="text-xs text-gray-400 block font-medium">File PDF Pembahasan</span>
                <span class="text-sm font-bold {{ $isPdfUploaded ? 'text-green-700' : 'text-red-600' }}">
                    {{ $isPdfUploaded ? 'Sudah Diunggah' : 'Belum Ada' }}
                </span>
            </div>
        </div>

        <!-- Status Sakelar Siswa -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 {{ $isPembahasanActive ? 'bg-yellow-50 text-yellow-600' : 'bg-gray-100 text-gray-500' }} rounded-xl flex items-center justify-center font-bold text-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
            <div>
                <span class="text-xs text-gray-400 block font-medium">Akses Tombol Siswa</span>
                <span class="text-sm font-bold {{ $isPembahasanActive ? 'text-green-600' : 'text-gray-500' }}">
                    {{ $isPembahasanActive ? 'Dibuka (ON)' : 'Dikunci (OFF)' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Data Peserta Terdaftar Terkini -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-gray-900">Peserta Terdaftar Baru</h3>
            <a href="{{ route('admin.peserta.index') }}" class="text-xs font-semibold text-uii-blue hover:underline">Lihat Semua &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 font-bold border-b border-gray-200">
                        <th class="p-3">Username</th>
                        <th class="p-3">Nama Lengkap</th>
                        <th class="p-3">Sekolah Asal</th>
                        <th class="p-3">Sesi Waktu</th>
                        <th class="p-3 text-center">Status Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentPeserta as $p)
                    <tr class="hover:bg-gray-50/80">
                        <td class="p-3 font-mono font-bold text-uii-blue">{{ $p->username }}</td>
                        <td class="p-3 font-medium text-gray-800">{{ $p->nama }}</td>
                        <td class="p-3 text-gray-500">{{ $p->sekolah_asal }}</td>
                        <td class="p-3 text-gray-600">{{ $p->sesi_waktu ?? '-' }}</td>
                        <td class="p-3 text-center">
                            @if($p->nilai)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-800">Skor: {{ $p->nilai->skor_total }}</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-500">Belum Ada</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-400">Belum ada data peserta.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
