@extends('layouts.admin')

@section('title', 'Master Jadwal & Batch TO - Admin SMA UII')

@section('content')
<div class="space-y-6">
    <!-- Action Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Master Jadwal & Batch Ujian TO</h2>
            <p class="text-xs text-gray-500 mt-1">Kelola tahun ajaran, gelombang/batch, dan sesi pelaksanaan Try Out TKA SMP/MTs</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.jadwal.create') }}" class="btn-primary text-xs py-2 px-3.5 shadow-sm inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Jadwal / Batch
            </a>
        </div>
    </div>

    <!-- Tabel Master Jadwal -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-gray-100/70 text-gray-700 font-bold border-b border-gray-200">
                        <th class="p-3.5 w-12 text-center">ID</th>
                        <th class="p-3.5">Tahun Ajaran</th>
                        <th class="p-3.5">Batch / Gelombang</th>
                        <th class="p-3.5">Nama Sesi / Kegiatan</th>
                        <th class="p-3.5">Tanggal Pelaksanaan</th>
                        <th class="p-3.5 text-center">Nilai</th>
                        <th class="p-3.5 text-center">Pembahasan</th>
                        <th class="p-3.5 text-center">Peserta</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($jadwals as $item)
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="p-3.5 text-center font-mono font-bold text-uii-blue bg-blue-50/50 rounded">{{ $item->id }}</td>
                        <td class="p-3.5 font-bold text-gray-900">{{ $item->tahun }}</td>
                        <td class="p-3.5 font-semibold text-uii-blue">{{ $item->batch }}</td>
                        <td class="p-3.5 text-gray-600">{{ $item->nama_sesi ?? '-' }}</td>
                        <td class="p-3.5 text-gray-500 whitespace-nowrap">
                            {{ $item->tanggal_pelaksanaan ? $item->tanggal_pelaksanaan->format('d/m/Y') : '-' }}
                        </td>
                        <td class="p-3.5 text-center whitespace-nowrap">
                            @if($item->isNilaiAvailable())
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-800">Rilis</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500">Tutup</span>
                            @endif
                        </td>
                        <td class="p-3.5 text-center whitespace-nowrap">
                            @if($item->isPembahasanAvailable())
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-800">Rilis</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500">Tutup</span>
                            @endif
                        </td>
                        <td class="p-3.5 text-center font-mono font-bold text-gray-800">
                            {{ $item->pesertas_count }}
                        </td>
                        <td class="p-3.5 text-center">
                            @if($item->is_active)
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="p-3.5 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.jadwal.edit', $item->id) }}" class="text-blue-600 hover:text-blue-800 font-medium bg-blue-50 px-2 py-1 rounded">Edit</a>
                                <form action="{{ route('admin.jadwal.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium bg-red-50 px-2 py-1 rounded">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-400">
                            Belum ada master jadwal TO yang dibuat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $jadwals->links() }}
        </div>
    </div>
</div>
@endsection
