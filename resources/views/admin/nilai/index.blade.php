@extends('layouts.admin')

@section('title', 'Kelola Nilai Ujian - Admin TO TKA')

@section('content')
<div class="space-y-6">
    <!-- Header Nilai -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Manajemen Nilai TO TKA</h2>
            <p class="text-xs text-gray-500 mt-1">Impor hasil ujian CBT peserta untuk ditampilkan di dashboard siswa</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" onclick="openImportNilaiModal()" class="btn-accent text-xs py-2 px-3.5 shadow-sm inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                Import Nilai (CSV)
            </button>
        </div>
    </div>

    <!-- Filter Nilai & Batch -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
        <form method="GET" action="{{ route('admin.nilai.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6">
                <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Cari Data Nilai</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa, username, atau asal sekolah..."
                    class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
            </div>
            <div class="sm:col-span-4">
                <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Filter Batch / Jadwal</label>
                <select name="jadwal_to_id" class="w-full text-xs px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                    <option value="">-- Semua Batch / Jadwal --</option>
                    @foreach($jadwalList as $j)
                        <option value="{{ $j->id }}" {{ request('jadwal_to_id') == $j->id ? 'selected' : '' }}>
                            {{ $j->label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex items-end gap-2">
                <button type="submit" class="btn-primary text-xs py-2.5 px-4 w-full justify-center">Filter</button>
                @if(request('search') || request('jadwal_to_id'))
                    <a href="{{ route('admin.nilai.index') }}" class="bg-gray-100 text-gray-600 text-xs py-2.5 px-3 rounded-lg hover:bg-gray-200">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Nilai (Hapus kolom Rank / Skor Akhir duplikat) -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-gray-100/70 text-gray-700 font-bold border-b border-gray-200">
                        <th class="p-3.5">Username</th>
                        <th class="p-3.5">Nama Siswa</th>
                        <th class="p-3.5">Asal Sekolah</th>
                        <th class="p-3.5">Batch / Jadwal</th>
                        <th class="p-3.5 text-center">B. Indonesia</th>
                        <th class="p-3.5 text-center">Matematika</th>
                        <th class="p-3.5 text-center">B. Inggris</th>
                        <th class="p-3.5 text-center">IPA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($nilais as $item)
                    <tr class="hover:bg-gray-50/80 transition">
                        <td class="p-3.5 font-mono font-bold text-uii-blue">{{ $item->peserta ? $item->peserta->username : '-' }}</td>
                        <td class="p-3.5 font-bold text-gray-900">{{ $item->peserta ? $item->peserta->nama : 'User Dihapus' }}</td>
                        <td class="p-3.5 text-gray-500">{{ $item->peserta ? $item->peserta->sekolah_asal : '-' }}</td>
                        <td class="p-3.5 text-uii-blue font-semibold">
                            {{ $item->jadwalTo ? $item->jadwalTo->batch : ($item->peserta && $item->peserta->jadwalTo ? $item->peserta->jadwalTo->batch : '-') }}
                        </td>
                        <td class="p-3.5 text-center font-mono">
                            {{ $item->rincian_skor['bahasa_indonesia'] ?? ($item->rincian_skor['literasi_indo'] ?? '-') }}
                        </td>
                        <td class="p-3.5 text-center font-mono">
                            {{ $item->rincian_skor['matematika'] ?? ($item->rincian_skor['numerasi'] ?? '-') }}
                        </td>
                        <td class="p-3.5 text-center font-mono">
                            {{ $item->rincian_skor['bahasa_inggris'] ?? ($item->rincian_skor['literasi_inggris'] ?? '-') }}
                        </td>
                        <td class="p-3.5 text-center font-mono">
                            {{ $item->rincian_skor['ipa'] ?? ($item->rincian_skor['penalaran'] ?? '-') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-400">
                            Belum ada data nilai ujian yang diimpor.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $nilais->links() }}
        </div>
    </div>
</div>

<!-- Modal Import Nilai CSV & Download Template Dinamis per Batch -->
<div id="import-nilai-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4 border-b border-gray-100 pb-3">
            <h3 class="text-lg font-bold text-gray-900">Import Nilai Ujian (CSV)</h3>
            <button onclick="closeImportNilaiModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>

        <!-- Download Template CSV Standar V5 -->
        <div class="mb-4">
            <a href="{{ route('admin.nilai.template') }}" class="text-xs text-uii-blue font-bold hover:underline inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download Template CSV Nilai (Format V5 Baku)
            </a>
        </div>

        <form action="{{ route('admin.nilai.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <!-- Format note V5 -->
                <div class="mb-3 p-3 bg-blue-50 border border-blue-100 rounded-lg text-xs text-blue-800">
                    <p class="font-semibold mb-1">Struktur Kolom CSV V5:</p>
                    <code class="text-[11px] bg-white px-2 py-0.5 rounded border border-blue-200 block text-blue-900 overflow-x-auto">username,subtes_1,subtes_2,subtes_3,subtes_4,id_jadwal_to</code>
                    <p class="mt-1 text-[11px] text-blue-700 leading-relaxed">
                        Urutan Subtes: <strong>1. B. Indonesia, 2. Matematika, 3. B. Inggris, 4. IPA</strong>.<br>
                        Nilai yang dikosongkan akan diisi null secara aman.
                    </p>
                </div>

                <div class="mb-3">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Target Jadwal / Batch TO (Opsional):</label>
                    <select name="jadwal_to_id" class="w-full text-xs px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue bg-white">
                        <option value="">-- Sesuai Kolom CSV / Jadwal Terdaftar Siswa --</option>
                        @foreach($jadwalList as $j)
                            <option value="{{ $j->id }}">{{ $j->label }}</option>
                        @endforeach
                    </select>
                    <span class="text-[10px] text-gray-400 mt-1 block">Jika dipilih, seluruh nilai yang diimpor akan dipetakan ke jadwal ini (kecuali baris CSV menentukan kolom id_jadwal_to).</span>
                </div>

                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pilih File CSV Nilai:</label>
                <input type="file" name="file_csv" accept=".csv" required
                    class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 p-2">
                <span class="text-[10px] text-gray-400 mt-1 block">Maksimal ukuran file 10MB.</span>
            </div>

            <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeImportNilaiModal()" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                <button type="submit" class="btn-primary text-xs py-2 px-4 shadow font-bold">Unggah & Simpan Nilai</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openImportNilaiModal() {
        document.getElementById('import-nilai-modal').classList.remove('hidden');
    }

    function closeImportNilaiModal() {
        document.getElementById('import-nilai-modal').classList.add('hidden');
    }
</script>
@endsection
