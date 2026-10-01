@extends('layouts.admin')

@section('title', 'Tambah Jadwal TO - Admin SMA UII')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-gray-900">Tambah Master Jadwal / Gelombang Baru</h2>
            <p class="text-xs text-gray-500 mt-1">Daftarkan tahun ajaran dan gelombang pelaksanaan Try Out</p>
        </div>
        <a href="{{ route('admin.jadwal.index') }}" class="text-xs font-semibold text-gray-500 hover:text-uii-blue">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('admin.jadwal.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tahun Ajaran <span class="text-red-500">*</span></label>
                    <input type="text" name="tahun" value="{{ old('tahun', '2026/2027') }}" required placeholder="Contoh: 2026/2027"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                    @error('tahun') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Batch / Gelombang <span class="text-red-500">*</span></label>
                    <input type="text" name="batch" value="{{ old('batch') }}" required placeholder="Contoh: Batch 1 atau Gelombang Akbar"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                    @error('batch') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Sesi / Judul Kegiatan</label>
                <input type="text" name="nama_sesi" value="{{ old('nama_sesi') }}" placeholder="Contoh: Try Out Akbar SMP/MTs Se-DIY"
                    class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                @error('nama_sesi') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan') }}"
                    class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                @error('tanggal_pelaksanaan') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Keterangan / Catatan Tambahan</label>
                <textarea name="keterangan" rows="3" placeholder="Informasi lokasi, mekanisme, atau catatan panitia..."
                    class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">{{ old('keterangan') }}</textarea>
                @error('keterangan') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                    class="rounded text-uii-blue focus:ring-uii-blue">
                <label for="is_active" class="text-xs font-semibold text-gray-700">Aktifkan jadwal ini untuk pilihan pendaftaran & filter</label>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.jadwal.index') }}" class="btn-secondary text-xs py-2 px-4">Batal</a>
                <button type="submit" class="btn-primary text-xs py-2 px-5">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
@endsection
