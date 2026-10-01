@extends('layouts.admin')

@section('title', 'Tambah Data Peserta - Admin TO TKA')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-xl font-bold text-gray-900">Tambah Peserta Baru (Manual)</h2>
            <p class="text-xs text-gray-500 mt-1">Masukkan data identitas dan akun CBT peserta satu per satu</p>
        </div>

        <form action="{{ route('admin.peserta.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jadwal / Gelombang (Batch)</label>
                    <select name="jadwal_to_id" class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                        <option value="">-- Pilih Jadwal / Batch --</option>
                        @foreach($jadwalList as $j)
                            <option value="{{ $j->id }}" {{ old('jadwal_to_id') == $j->id ? 'selected' : '' }}>
                                {{ $j->label }}
                            </option>
                        @endforeach
                    </select>
                    @error('jadwal_to_id') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Username CBT <span class="text-red-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username') }}" required placeholder="Contoh: 2026003"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                    @error('username') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Password CBT <span class="text-red-500">*</span></label>
                    <input type="text" name="password" value="{{ old('password', '123456') }}" required
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                    @error('password') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nomor Peserta (Opsional)</label>
                    <input type="text" name="nomor_peserta" value="{{ old('nomor_peserta') }}" placeholder="Auto-generate jika kosong"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap Peserta <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Nama Siswa Sesuai Ijazah (Otomatis Kapital)"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                    @error('nama') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Asal Sekolah</label>
                    <input type="text" name="sekolah_asal" value="{{ old('sekolah_asal') }}" placeholder="SMP / MTs (Otomatis Kapital)"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                    @error('tanggal_lahir') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jadwal Sesi Ujian</label>
                    <input type="text" name="sesi_waktu" value="{{ old('sesi_waktu', 'Sesi 1 (08.00 - 10.00 WIB)') }}"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Link Soal CBT</label>
                    <input type="url" name="link_soal" value="{{ old('link_soal', 'https://to-aspdsmp.smauiiyk.sch.id/') }}"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.peserta.index') }}" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-lg">Batal</a>
                <button type="submit" class="btn-primary text-xs py-2.5 px-5 shadow">Simpan Data Peserta</button>
            </div>
        </form>
    </div>
</div>
@endsection
