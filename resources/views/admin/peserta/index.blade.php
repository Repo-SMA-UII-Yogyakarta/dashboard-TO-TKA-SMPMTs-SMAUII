@extends('layouts.admin')

@section('title', 'Kelola Data Peserta - Admin TO TKA SMA UII')

@section('content')
<div class="space-y-6">
    <!-- Action Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-900">Manajemen Data Peserta & Akun CBT</h2>
            <p class="text-xs text-gray-500 mt-1">Kelola akun ujian, filter dinamis sekolah/jadwal, serta cetak kartu peserta</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="openImportModal()" class="btn-accent text-xs py-2 px-3.5 shadow-sm inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                Import CSV (Upsert)
            </button>
            <a href="{{ route('admin.peserta.create') }}" class="btn-primary text-xs py-2 px-3.5 shadow-sm inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Peserta
            </a>
        </div>
    </div>

    <!-- Filter & Pencarian Bar Dinamis -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('admin.peserta.index') }}" id="filter-form" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <!-- Search Box -->
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Cari Peserta</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama, username, no peserta..."
                            class="w-full text-xs pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                        <svg class="w-4 h-4 text-gray-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                <!-- Dropdown 1: Tahun Pelaksanaan -->
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Tahun</label>
                    <select name="tahun" id="tahun-filter" class="w-full text-xs px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue">
                        <option value="">-- Semua Tahun --</option>
                        @foreach($tahunList as $thn)
                            <option value="{{ $thn }}" {{ request('tahun') == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown 2: Batch / Jadwal TO (Cascading dari Tahun) -->
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Batch / Jadwal TO</label>
                    <select name="jadwal_to_id" id="jadwal-filter" {{ !request('tahun') ? 'disabled' : '' }} class="w-full text-xs px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed">
                        <option value="">-- Pilih Batch / Jadwal --</option>
                        @foreach($jadwalList as $j)
                            <option value="{{ $j->id }}" {{ request('jadwal_to_id') == $j->id ? 'selected' : '' }}>
                                {{ $j->label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown 3: Sekolah Asal (Searchable Combobox) -->
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase mb-1">Sekolah Asal</label>
                    <div class="relative" id="sekolah-combobox-wrapper">
                        <input type="text" name="sekolah" id="sekolah-input" value="{{ request('sekolah') }}"
                            placeholder="Pilih batch dulu..."
                            autocomplete="off"
                            {{ !request('jadwal_to_id') ? 'disabled' : '' }}
                            class="w-full text-xs px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-uii-blue disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed">
                        <div id="sekolah-dropdown-list" class="absolute z-20 left-0 right-0 mt-1 max-h-48 overflow-y-auto bg-white border border-gray-200 rounded-lg shadow-lg hidden"></div>
                    </div>
                </div>

                <!-- Tombol Aksi Filter -->
                <div class="sm:col-span-1 flex items-end gap-1">
                    <button type="submit" class="btn-primary text-xs py-2 px-3 w-full justify-center">Filter</button>
                    @if(request()->hasAny(['search', 'tahun', 'jadwal_to_id', 'sekolah', 'sesi', 'per_page']))
                        <a href="{{ route('admin.peserta.index') }}" class="bg-gray-100 text-gray-600 text-xs py-2 px-2 rounded-lg hover:bg-gray-200" title="Reset filter">Reset</a>
                    @endif
                </div>
            </div>

            <!-- Row Pengaturan Pagination 10 vs All -->
            <div class="flex items-center justify-between pt-2 border-t border-gray-100 text-xs text-gray-500">
                <div class="flex items-center gap-2">
                    <span>Tampilan data:</span>
                    @if($showAll)
                        <span class="font-bold text-uii-blue bg-blue-50 px-2 py-0.5 rounded">Semua Data</span>
                        <a href="{{ route('admin.peserta.index', array_merge(request()->except('per_page'), ['per_page' => '10'])) }}" class="text-blue-600 hover:underline">
                            Mode Halaman (10 per hal)
                        </a>
                    @else
                        <span class="font-bold text-uii-blue bg-blue-50 px-2 py-0.5 rounded">10 Per Halaman</span>
                        <a href="{{ route('admin.peserta.index', array_merge(request()->except('per_page'), ['per_page' => 'all'])) }}" class="text-blue-600 hover:underline">
                            Tampilkan Semua Data
                        </a>
                    @endif
                </div>
                <div>
                    Menampilkan <strong>{{ $pesertas->count() }}</strong> dari <strong>{{ $pesertas->total() }}</strong> total peserta
                </div>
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
                            <th class="p-3.5">Batch / Jadwal</th>
                            <th class="p-3.5">Tgl Lahir</th>
                            <th class="p-3.5">Sesi Ujian</th>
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
                            <td class="p-3.5 font-bold text-gray-900">{{ $item->nama }}</td>
                            <td class="p-3.5 text-gray-600">{{ $item->sekolah_asal }}</td>
                            <td class="p-3.5">
                                @if($item->jadwalTos && $item->jadwalTos->count() > 0)
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($item->jadwalTos as $jto)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-uii-blue border border-blue-200">
                                                {{ $jto->batch }}
                                            </span>
                                        @endforeach
                                    </div>
                                @elseif($item->jadwalTo)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700">
                                        {{ $item->jadwalTo->batch }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">-</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-gray-500 whitespace-nowrap">{{ $item->tanggal_lahir ? $item->tanggal_lahir->format('d/m/Y') : '-' }}</td>
                            <td class="p-3.5 text-gray-600">
                                <div>{{ $item->jadwalTo->sesi_waktu ?? '-' }}</div>
                            </td>
                            <td class="p-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.peserta.edit', $item->id) }}" class="text-blue-600 hover:text-blue-800 font-medium px-2 py-1 bg-blue-50 rounded">Edit</a>
                                    <button type="button" onclick="singleDelete('{{ $item->id }}', '{{ $item->nama }}')" class="text-red-600 hover:text-red-800 font-medium px-2 py-1 bg-red-50 rounded">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-gray-400">
                                Tidak ada data peserta yang ditemukan sesuai kriteria filter.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(!$showAll)
                <div class="p-4 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        {{ $pesertas->links() }}
                    </div>
                    <a href="{{ route('admin.peserta.index', array_merge(request()->except('per_page'), ['per_page' => 'all'])) }}" class="text-xs text-uii-blue font-semibold hover:underline">
                        Tampilkan Semua &rarr;
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<!-- Modal Import Peserta CSV -->
<div id="import-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4 border-b border-gray-100 pb-3">
            <h3 class="text-lg font-bold text-gray-900">Import Data Peserta (CSV)</h3>
            <button onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>

        <form action="{{ route('admin.peserta.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <p class="text-xs text-gray-600 mb-2">
                    Sistem menggunakan teknik <strong>Bulk Upsert</strong>. Data yang sudah ada dengan username sama akan diperbarui otomatis, dan nama peserta/sekolah otomatis dikapitalisasi.
                </p>
                <div class="mb-3">
                    <a href="{{ route('admin.peserta.template') }}" class="text-xs text-uii-blue font-bold hover:underline inline-flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download Template CSV Peserta
                    </a>
                </div>

                <!-- Format note -->
                <div class="mb-3 p-3 bg-blue-50 border border-blue-100 rounded-lg text-xs text-blue-800">
                    <p class="font-semibold mb-1">Struktur Kolom CSV Baru:</p>
                    <code class="text-[11px] bg-white px-2 py-0.5 rounded border border-blue-200 block text-blue-900 overflow-x-auto">username,password,nama,sekolah_asal,tanggal_lahir,id_jadwal_to</code>
                    <p class="mt-1 text-[11px] text-blue-700">Setiap baris menentukan sendiri jadwal/gelombang ujian melalui kolom <code>id_jadwal_to</code>.</p>
                </div>

                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pilih File CSV:</label>
                <input type="file" name="file_csv" accept=".csv" required
                    class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 p-2">
                <span class="text-[10px] text-gray-400 mt-1 block">Pastikan format kolom sesuai template. Maksimal 10MB.</span>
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

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateBulkButton();
        });
    }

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

    // Cascading Dropdown: Tahun -> Batch -> Sekolah Asal (Searchable Combobox)
    const tahunFilter = document.getElementById('tahun-filter');
    const jadwalFilter = document.getElementById('jadwal-filter');
    const sekolahInput = document.getElementById('sekolah-input');
    const sekolahDropdownList = document.getElementById('sekolah-dropdown-list');

    let availableSchools = [];

    // Helper: fetch schools by batch
    function loadSchools(jadwalId, currentVal = '') {
        if (!jadwalId) {
            sekolahInput.disabled = true;
            sekolahInput.placeholder = 'Pilih batch dulu...';
            sekolahInput.value = '';
            availableSchools = [];
            return;
        }

        sekolahInput.disabled = false;
        sekolahInput.placeholder = 'Ketik/pilih sekolah asal...';

        fetch(`{{ route('admin.peserta.api-sekolah') }}?jadwal_to_id=${jadwalId}`)
            .then(res => res.json())
            .then(data => {
                availableSchools = data;
                renderSchoolDropdown(data);
            })
            .catch(err => console.error('Error fetching sekolah:', err));
    }

    function renderSchoolDropdown(items) {
        if (!sekolahDropdownList) return;
        sekolahDropdownList.innerHTML = '';

        if (!items || items.length === 0) {
            const noItem = document.createElement('div');
            noItem.className = 'px-3 py-2 text-gray-400 text-xs italic';
            noItem.textContent = 'Tidak ada data sekolah pada batch ini';
            sekolahDropdownList.appendChild(noItem);
            return;
        }

        items.forEach(school => {
            const row = document.createElement('div');
            row.className = 'px-3 py-1.5 hover:bg-blue-50 cursor-pointer text-xs text-gray-800 transition';
            row.textContent = school;
            row.addEventListener('click', function() {
                sekolahInput.value = school;
                sekolahDropdownList.classList.add('hidden');
            });
            sekolahDropdownList.appendChild(row);
        });
    }

    // Event Tahun change -> load batches
    if (tahunFilter && jadwalFilter) {
        tahunFilter.addEventListener('change', function() {
            const selectedTahun = this.value;
            jadwalFilter.innerHTML = '<option value="">-- Memuat Batch... --</option>';
            jadwalFilter.disabled = true;

            // Reset sekolah
            if (sekolahInput) {
                sekolahInput.value = '';
                sekolahInput.disabled = true;
                sekolahInput.placeholder = 'Pilih batch dulu...';
            }

            if (!selectedTahun) {
                jadwalFilter.innerHTML = '<option value="">-- Pilih Batch / Jadwal --</option>';
                return;
            }

            fetch(`{{ route('admin.peserta.api-batches') }}?tahun=${encodeURIComponent(selectedTahun)}`)
                .then(res => res.json())
                .then(data => {
                    jadwalFilter.innerHTML = '<option value="">-- Pilih Batch / Jadwal --</option>';
                    data.forEach(batch => {
                        const opt = document.createElement('option');
                        opt.value = batch.id;
                        opt.textContent = batch.label;
                        jadwalFilter.appendChild(opt);
                    });
                    jadwalFilter.disabled = false;
                })
                .catch(err => {
                    console.error('Error loading batches:', err);
                    jadwalFilter.innerHTML = '<option value="">-- Gagal memuat batch --</option>';
                });
        });
    }

    // Event Jadwal change -> load schools
    if (jadwalFilter && sekolahInput) {
        jadwalFilter.addEventListener('change', function() {
            sekolahInput.value = '';
            loadSchools(this.value);
        });
    }

    // Searchable Combobox interaction
    if (sekolahInput && sekolahDropdownList) {
        // Show on focus if batch is selected
        sekolahInput.addEventListener('focus', function() {
            if (jadwalFilter && jadwalFilter.value) {
                renderSchoolDropdown(availableSchools);
                sekolahDropdownList.classList.remove('hidden');
            }
        });

        // Filter list on keyup (case-insensitive)
        sekolahInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const filtered = availableSchools.filter(s => s.toLowerCase().includes(query));
            renderSchoolDropdown(filtered);
            sekolahDropdownList.classList.remove('hidden');
        });

        // Close dropdown when clicked outside
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('sekolah-combobox-wrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                sekolahDropdownList.classList.add('hidden');
            }
        });

        // Initial fetch if batch was already selected on page load
        if (jadwalFilter && jadwalFilter.value) {
            loadSchools(jadwalFilter.value, sekolahInput.value);
        }
    }
</script>
@endsection
