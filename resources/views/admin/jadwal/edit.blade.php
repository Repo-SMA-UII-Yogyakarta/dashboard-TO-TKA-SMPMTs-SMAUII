@extends('layouts.admin')

@section('title', 'Edit Jadwal TO - Admin SMA UII')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-gray-900">Edit Master Jadwal / Gelombang</h2>
            <p class="text-xs text-gray-500 mt-1">Perbarui data tahun ajaran atau informasi pelaksanaan ujian</p>
        </div>
        <a href="{{ route('admin.jadwal.index') }}" class="text-xs font-semibold text-gray-500 hover:text-uii-blue">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tahun Ajaran <span class="text-red-500">*</span></label>
                    <input type="text" name="tahun" value="{{ old('tahun', $jadwal->tahun) }}" required
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                    @error('tahun') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Batch / Gelombang <span class="text-red-500">*</span></label>
                    <input type="text" name="batch" value="{{ old('batch', $jadwal->batch) }}" required
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                    @error('batch') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Sesi / Judul Kegiatan</label>
                <input type="text" name="nama_sesi" value="{{ old('nama_sesi', $jadwal->nama_sesi) }}"
                    class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                @error('nama_sesi') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Sesi Ujian / Waktu</label>
                <input type="text" name="sesi_waktu" value="{{ old('sesi_waktu', $jadwal->sesi_waktu) }}" placeholder="Contoh: Sesi 1 (07.30 - 09.30 WIB)"
                    class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                @error('sesi_waktu') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan', $jadwal->tanggal_pelaksanaan ? $jadwal->tanggal_pelaksanaan->format('Y-m-d') : '') }}"
                    class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                @error('tanggal_pelaksanaan') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Link Portal CBT (Asal)</label>
                    <input type="url" name="link_cbt_asal" value="{{ old('link_cbt_asal', $jadwal->link_cbt_asal) }}" placeholder="https://..."
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                    <p class="text-[10px] text-gray-400 mt-1">Dicetak pada kartu ujian peserta</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Link CBT Direct (Auto-Login)</label>
                    <input type="url" name="link_cbt_direct" value="{{ old('link_cbt_direct', $jadwal->link_cbt_direct) }}" placeholder="https://..."
                        class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                    <p class="text-[10px] text-gray-400 mt-1">Akan ditambah parameter ?username=...&password=...</p>
                </div>
            </div>

            <!-- Media Pembahasan Spesifik Batch V5 -->
            <div class="p-4 bg-blue-50/50 rounded-xl border border-blue-200 space-y-3">
                <span class="text-xs font-bold text-uii-blue uppercase block">Media Pembahasan Khusus Batch Ini (V5)</span>
                
                @if($jadwal->file_pembahasan)
                    <div class="p-2.5 bg-white rounded-lg border border-blue-200 flex items-center justify-between text-xs">
                        <span class="font-mono text-gray-700">Berkas saat ini: <strong>{{ basename($jadwal->file_pembahasan) }}</strong></span>
                        <a href="{{ asset('storage/' . $jadwal->file_pembahasan) }}" target="_blank" class="text-uii-blue font-bold hover:underline">
                            Lihat PDF &rarr;
                        </a>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Ganti Berkas Pembahasan (PDF)</label>
                        <input type="file" name="file_pembahasan" accept=".pdf"
                            class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg bg-white p-2 focus:ring-2 focus:ring-uii-blue">
                        <span class="text-[10px] text-gray-400 mt-0.5 block">Format PDF, maksimal 20MB. Kosongkan jika tidak ingin mengubah berkas.</span>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Link Video / URL Pembahasan (Opsional)</label>
                        <input type="url" name="link_pembahasan" value="{{ old('link_pembahasan', $jadwal->link_pembahasan) }}" placeholder="https://youtube.com/... atau Drive"
                            class="w-full text-xs px-3 py-2 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-uii-blue">
                        <span class="text-[10px] text-gray-400 mt-0.5 block">Link eksternal untuk dipelajari siswa.</span>
                    </div>
                </div>
            </div>

            <!-- Kontrol Visibilitas Nilai -->
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-gray-800 uppercase block">Visibilitas Pengumuman Nilai</span>
                        <span class="text-[11px] text-gray-500">Buka akses cek nilai di dashboard siswa</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_nilai_active" value="1" {{ old('is_nilai_active', $jadwal->is_nilai_active) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-uii-blue"></div>
                    </label>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Jadwal Rilis Nilai (Opsional / Terjadwal):</label>
                    <input type="datetime-local" name="nilai_released_at" value="{{ old('nilai_released_at', $jadwal->nilai_released_at ? $jadwal->nilai_released_at->format('Y-m-d\TH:i') : '') }}"
                        class="w-full text-xs px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue bg-white">
                    <span class="text-[10px] text-gray-400 mt-1 block">Jika diisi, nilai baru akan muncul setelah waktu ini terlewati. Kosongkan jika ingin langsung rilis saat sakelar aktif.</span>
                </div>
            </div>

            <!-- Kontrol Visibilitas Pembahasan -->
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-gray-800 uppercase block">Visibilitas Unduh Pembahasan</span>
                        <span class="text-[11px] text-gray-500">Buka akses download pembahasan PDF di dashboard siswa</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_pembahasan_active" value="1" {{ old('is_pembahasan_active', $jadwal->is_pembahasan_active) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                    </label>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Jadwal Rilis Pembahasan (Opsional / Terjadwal):</label>
                    <input type="datetime-local" name="pembahasan_released_at" value="{{ old('pembahasan_released_at', $jadwal->pembahasan_released_at ? $jadwal->pembahasan_released_at->format('Y-m-d\TH:i') : '') }}"
                        class="w-full text-xs px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue bg-white">
                    <span class="text-[10px] text-gray-400 mt-1 block">Jika diisi, file pembahasan baru dapat diunduh setelah waktu ini tercapai.</span>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $jadwal->is_active) ? 'checked' : '' }}
                    class="rounded text-uii-blue focus:ring-uii-blue">
                <label for="is_active" class="text-xs font-semibold text-gray-700">Aktifkan jadwal ini untuk pilihan pendaftaran & filter</label>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.jadwal.index') }}" class="btn-secondary text-xs py-2 px-4">Batal</a>
                <button type="submit" class="btn-primary text-xs py-2 px-5">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
