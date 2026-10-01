@extends('layouts.admin')

@section('title', 'Edit Data Peserta - Admin TO TKA')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-xl font-bold text-gray-900">Edit Data Peserta: {{ $peserta->nama }}</h2>
            <p class="text-xs text-gray-500 mt-1">Perbarui rincian akun CBT dan identitas peserta</p>
        </div>

        <form action="{{ route('admin.peserta.update', $peserta->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jadwal / Gelombang (Batch)</label>
                    <select name="jadwal_to_id" class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                        <option value="">-- Tanpa Jadwal Spesifik --</option>
                        @foreach($jadwalList as $j)
                            <option value="{{ $j->id }}" {{ old('jadwal_to_id', $peserta->jadwal_to_id) == $j->id ? 'selected' : '' }}>
                                {{ $j->label }}
                            </option>
                        @endforeach
                    </select>
                    @error('jadwal_to_id') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Username CBT <span class="text-red-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $peserta->username) }}" required
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                    @error('username') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Password CBT <span class="text-red-500">*</span></label>
                    <input type="text" name="password" value="{{ old('password', $peserta->password) }}" required
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                    @error('password') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nomor Peserta</label>
                    <input type="text" name="nomor_peserta" value="{{ old('nomor_peserta', $peserta->nomor_peserta) }}"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                    @error('nomor_peserta') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap Peserta <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $peserta->nama) }}" required placeholder="Nama Siswa (Otomatis Kapital)"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                    @error('nama') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Asal Sekolah</label>
                    <input type="text" name="sekolah_asal" value="{{ old('sekolah_asal', $peserta->sekolah_asal) }}" placeholder="SMP / MTs (Otomatis Kapital)"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $peserta->tanggal_lahir ? $peserta->tanggal_lahir->format('Y-m-d') : '') }}" required
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                    @error('tanggal_lahir') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jadwal Sesi Ujian</label>
                    <input type="text" name="sesi_waktu" value="{{ old('sesi_waktu', $peserta->sesi_waktu) }}"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Link Soal CBT</label>
                    <input type="url" name="link_soal" value="{{ old('link_soal', $peserta->link_soal) }}"
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uii-blue focus:outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.peserta.index') }}" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-lg">Batal</a>
                <button type="submit" class="btn-primary text-xs py-2.5 px-5 shadow">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
