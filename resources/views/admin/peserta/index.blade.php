@extends('layouts.admin')

@section('title', 'Kelola Data Peserta - Admin TO TKA SMA UII')

@section('content')
<div class="space-y-6">
    <!-- Action Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Manajemen Data Peserta & Akun CBT</h2>
            <p class="text-xs text-gray-500 mt-1">Kelola akun ujian, jadwal, serta cetak kartu peserta TO TKA SMP/MTs</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="openImportModal()" class="btn-accent text-xs py-2 px-3.5 shadow-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                Import CSV (Upsert)
            </button>
            <a href="{{ route('admin.peserta.create') }}" class="btn-primary text-xs py-2 px-3.5 shadow-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Peserta
            </a>
        </div>
    </div>

    <!-- Filter & Pencarian Bar -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
        <form method="GET" action="{{ route('admin.peserta.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan nama, username, sekolah, atau no peserta..."
                    class="w-full text-xs px-3.5 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
            </div>
            <div class="flex gap-2">
                <select name="sesi" class="w-full text-xs px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                    <option value="">-- Semua Sesi --</option>
                    @foreach($sesiList as $s)
                        <option value="{{ $s }}" {{ request('sesi') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary text-xs py-2 px-4">Filter</button>
                @if(request('search') || request('sesi'))
                    <a href="{{ route('admin.peserta.index') }}" class="bg-gray-200 text-gray-700 text-xs py-2 px-3 rounded-lg hover:bg-gray-300 flex items-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data & Bulk Delete Form -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <form id="bulk-delete-form" action="{{ route('admin.peserta.bulk-delete') }}" method="POST">
            @csrf
            @method('DELETE')

            <!-- Bulk Toolbar -->
            <div class="p-4 bg-gray-50/70 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="button" id="btn-bulk-delete" disabled onclick="confirmBulkDelete()"
                        class="btn-danger text-xs py-2 px-3.5 opacity-50 cursor-not-allowed transition">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus Terpilih (<span id="selected-count">0</span>)
                    </button>
                    <span class="text-xs text-gray-500">Centang baris yang ingin dihapus massal</span>
                </div>
                <div class="text-xs text-gray-500 font-medium">
                    Total: {{ $pesertas->total() }} peserta
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-100/70 text-gray-700 font-bold border-b border-gray-200">
                            <th class="p-3.5 w-10 text-center">
                                <input type="checkbox" id="select-all" class="rounded text-uii-blue focus:ring-uii-blue">
                            </th>
                            <th class="p-3.5">Username CBT</th>
                            <th class="p-3.5">Password</th>
                            <th class="p-3.5">Nama Peserta</th>
                            <th class="p-3.5">Sekolah Asal</th>
                            <th class="p-3.5">Tgl Lahir</th>
                            <th class="p-3.5">Sesi & Ruang</th>
                            <th class="p-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($pesertas as $item)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="p-3.5 text-center">
                                <input type="checkbox" name="ids[]" value="{{ $item->id }}" class="row-checkbox rounded text-uii-blue focus:ring-uii-blue">
                            </td>
                            <td class="p-3.5 font-mono font-bold text-uii-blue">{{ $item->username }}</td>
                            <td class="p-3.5 font-mono text-gray-600 bg-gray-50 rounded">{{ $item->password }}</td>
                            <td class="p-3.5 font-medium text-gray-900">{{ $item->nama }}</td>
                            <td class="p-3.5 text-gray-600">{{ $item->sekolah_asal }}</td>
                            <td class="p-3.5 text-gray-500 whitespace-nowrap">{{ $item->tanggal_lahir ? $item->tanggal_lahir->format('d/m/Y') : '-' }}</td>
                            <td class="p-3.5 text-gray-600">
                                <div>{{ $item->sesi_waktu ?? '-' }}</div>
                                <span class="text-[10px] text-gray-400">{{ $item->ruangan ?? '-' }}</span>
                            </td>
                            <td class="p-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.peserta.edit', $item->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                        Edit
                                    </a>
                                    <span class="text-gray-300">|</span>
                                    <button type="button" onclick="singleDelete({{ $item->id }}, '{{ $item->nama }}')" class="text-red-600 hover:text-red-800 font-semibold">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-gray-400">
                                Tidak ada data peserta yang ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>

        <!-- Pagination -->
        <div class="p-4 border-t border-gray-100">
            {{ $pesertas->links() }}
        </div>
    </div>
</div>

<!-- Modal Form Import CSV / Upsert -->
<div id="import-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4 border-b border-gray-100 pb-3">
            <h3 class="text-lg font-bold text-gray-900">Import Data Peserta (Bulk Upsert)</h3>
            <button onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>

        <form action="{{ route('admin.peserta.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <p class="text-xs text-gray-600 mb-2">
                    Fitur <strong>Upsert</strong> otomatis: Jika <code>username</code> sudah ada, sistem akan <em>memperbarui data lama</em> tanpa menimbulkan error duplikasi.
                </p>
                <div class="mb-3">
                    <a href="{{ route('admin.peserta.template') }}" class="text-xs text-uii-blue font-semibold hover:underline inline-flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download Template CSV Peserta
                    </a>
                </div>

                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pilih File CSV:</label>
                <input type="file" name="file_csv" accept=".csv" required
                    class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 p-2">
                <span class="text-[10px] text-gray-400 mt-1 block">Pastikan format kolom sesuai dengan template. Maksimal 10MB.</span>
            </div>

            <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeImportModal()" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                <button type="submit" class="btn-primary text-xs py-2 px-4 shadow">Unggah & Proses Impor</button>
            </div>
        </form>
    </div>
</div>

<!-- Form tersembunyi untuk single delete -->
<form id="single-delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
    // Checkbox multi-select logic
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    const bulkBtn = document.getElementById('btn-bulk-delete');
    const countDisplay = document.getElementById('selected-count');

    function updateBulkButton() {
        const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
        countDisplay.textContent = checkedCount;
        if (checkedCount > 0) {
            bulkBtn.disabled = false;
            bulkBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            bulkBtn.disabled = true;
            bulkBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }

    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        updateBulkButton();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkButton);
    });

    function confirmBulkDelete() {
        const count = document.querySelectorAll('.row-checkbox:checked').length;
        if (confirm(`Apakah Anda yakin ingin menghapus ${count} data peserta terpilih? Tindakan ini akan menghapus nilai yang terhubung dan tidak dapat dibatalkan.`)) {
            document.getElementById('bulk-delete-form').submit();
        }
    }

    function singleDelete(id, nama) {
        if (confirm(`Hapus data peserta "${nama}"?`)) {
            const form = document.getElementById('single-delete-form');
            form.action = `/admin/peserta/${id}`;
            form.submit();
        }
    }

    function openImportModal() {
        document.getElementById('import-modal').classList.remove('hidden');
    }

    function closeImportModal() {
        document.getElementById('import-modal').classList.add('hidden');
    }
</script>
@endsection
