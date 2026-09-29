@extends('layouts.admin')

@section('title', 'Manajemen Pembahasan PDF - Admin TO TKA')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Pengaturan File Pembahasan & Kunci Jawaban</h2>
            <p class="text-xs text-gray-500 mt-1">Unggah berkas PDF dan aktifkan akses tombol download untuk siswa</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Panel 1: Unggah PDF Pembahasan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-uii-blue flex items-center justify-center font-bold">
                        1
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Upload Berkas PDF</h3>
                </div>

                <form action="{{ route('admin.pembahasan.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pilih Dokumen PDF (Maks 25MB):</label>
                        <input type="file" name="file_pdf" accept=".pdf" required
                            class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 p-2.5">
                        @error('file_pdf') <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn-primary text-xs py-2.5 px-4 w-full shadow">
                        Unggah / Perbarui PDF
                    </button>
                </form>
            </div>

            <!-- Status File Terkini -->
            <div class="mt-6 pt-4 border-t border-gray-100">
                <span class="text-xs font-bold text-gray-500 uppercase block mb-2">Status Penyimpanan:</span>
                @if($fileExists)
                    <div class="bg-green-50 text-green-800 p-3 rounded-xl border border-green-200 text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            File PDF Terdeteksi di Storage Server
                        </div>
                        <div class="text-[11px] text-green-700">Ukuran: {{ $fileSize }} &bull; Terakhir Diunggah: {{ $lastModified }}</div>
                        <div class="pt-2">
                            <a href="{{ route('admin.pembahasan.test-download') }}" class="text-uii-blue font-bold hover:underline inline-flex items-center gap-1">
                                &darr; Uji Download Dokumen
                            </a>
                        </div>
                    </div>
                @else
                    <div class="bg-red-50 text-red-700 p-3 rounded-xl border border-red-200 text-xs">
                        <strong>Perhatian:</strong> Belum ada file PDF yang tersimpan. Tombol siswa tidak akan aktif sebelum file PDF diunggah.
                    </div>
                @endif
            </div>
        </div>

        <!-- Panel 2: Sakelar / Toggle Akses Peserta -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center font-bold">
                        2
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Sakelar Tombol Peserta</h3>
                </div>

                <p class="text-xs text-gray-600 mb-6 leading-relaxed">
                    Aturan Keamanan Sistem: Tombol unduh pembahasan di halaman peserta hanya akan menyala hijau dan dapat diklik <strong>JIKA</strong> sakelar di bawah ini diaktifkan (ON) <strong>DAN</strong> file fisik PDF telah berhasil diunggah ke server.
                </p>

                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 text-center">
                    <span class="text-xs text-gray-500 font-medium block mb-2">Status Saat Ini:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $isEnabled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $isEnabled ? 'AKTIF (Siswa Bisa Download)' : 'NONAKTIF (Tombol Siswa Dikunci)' }}
                    </span>

                    <form action="{{ route('admin.pembahasan.toggle') }}" method="POST" class="mt-6">
                        @csrf
                        <button type="submit" class="{{ $isEnabled ? 'btn-danger' : 'btn-success' }} text-xs py-2.5 px-6 font-bold shadow-md">
                            {{ $isEnabled ? 'Matikan Akses Pembahasan (OFF)' : 'Hidupkan Akses Pembahasan (ON)' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 text-[11px] text-gray-400">
                Catatan: Jika sakelar diaktifkan namun file belum diunggah, sistem akan menolak aktivasi demi menjaga keutuhan pengalaman peserta.
            </div>
        </div>
    </div>
</div>
@endsection
