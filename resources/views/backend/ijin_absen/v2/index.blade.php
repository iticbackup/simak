@extends('layouts.backend.v2.app')

@section('title', 'Izin Absensi')

@section('content')
    @php
        $totalDataIzin = $totalIzinAbsensi ?? null;
        $formatTanggal = function ($tanggal) {
            return $tanggal ? \Carbon\Carbon::parse($tanggal)->format('d-m-Y H:i') : '-';
        };
    @endphp

    <div class="page-header animate-slideInUp mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="breadcrumb flex items-center gap-2 text-xs font-medium text-slate-500 mb-1">
                <a href="{{ route('v2.dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <span class="sep text-slate-300">/</span>
                <span class="current text-blue-600 font-semibold">Izin Absensi</span>
            </div>

            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-xl shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h1 class="page-title text-2xl font-bold text-slate-800 tracking-tight">Izin Absensi</h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Kelola siklus absensi karyawan dan validasi status absensi karyawan.
                    </p>
                </div>
            </div>
        </div>

        <div class="page-header-actions">
            <a href="{{ route('b_ijin_absen.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-200 transform hover:-translate-y-0.5">
                <i class="fas fa-plus"></i>
                <span>Tambah Baru</span>
            </a>
        </div>
    </div>

    <section class="page-section mb-6" aria-label="Statistik izin absensi">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="stat-card animate-slideInUp stagger-1">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-info"><i class="fa-regular fa-clock"></i></div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin</div>
                    <div class="stat-value">{{ $totalDataIzin->total_keseluruhan ?? 0 }}</div>
                </div>
            </div>

            <div class="stat-card animate-slideInUp stagger-2">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-success"><i class="fa-regular fa-calendar-check"></i></div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Cuti</div>
                    <div class="stat-value text-[var(--primary)]">{{ $totalDataIzin->cuti ?? 0 }}</div>
                </div>
            </div>

            <div class="stat-card animate-slideInUp stagger-3">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-warning"><i class="fa-solid fa-person-walking-arrow-right"></i></div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Pulang Awal</div>
                    <div class="stat-value text-[var(--warning)]">{{ $totalDataIzin->pulang_awal ?? 0 }}</div>
                </div>
            </div>

            <div class="stat-card animate-slideInUp stagger-4">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-danger"><i class="fa-solid fa-notes-medical"></i></div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Sakit</div>
                    <div class="stat-value text-[var(--danger)]">{{ $totalDataIzin->sakit ?? 0 }}</div>
                </div>
            </div>
        </div>
    </section>

    @foreach ([
        ['key' => 'all', 'title' => 'Daftar Izin Absensi', 'items' => $ijinAbsenAlls],
        ['key' => 'regular', 'title' => 'Daftar Izin Absensi Lainnya', 'items' => $ijinAbsens],
    ] as $tableConfig)
        @php
            $tableKey = $tableConfig['key'];
            $tableItems = $tableConfig['items'] ?? collect();
        @endphp

        <section class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden mb-5"
            data-izin-table="{{ $tableKey }}">
            <div class="p-5 border-b border-slate-100">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-800">{{ $tableConfig['title'] }}</h2>
                        <p class="text-xs text-slate-500 mt-1">Total {{ $tableItems->count() }} data</p>
                    </div>

                    <div class="relative w-full lg:w-80">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </span>
                        <input type="search" data-role="global-search" placeholder="Cari seluruh kolom..."
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm text-slate-500">
                    <div class="flex flex-wrap items-center gap-2">
                        <input type="text" data-filter="id" placeholder="No. ID"
                            class="w-full sm:w-28 px-2.5 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <input type="text" data-filter="tanggal" placeholder="Tanggal"
                            class="w-full sm:w-32 px-2.5 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <input type="text" data-filter="nama" placeholder="Nama"
                            class="w-full sm:w-36 px-2.5 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <input type="text" data-filter="jabatan" placeholder="Jabatan"
                            class="w-full sm:w-32 px-2.5 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <input type="text" data-filter="unit" placeholder="Unit kerja"
                            class="w-full sm:w-32 px-2.5 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">

                        <select data-filter="kategori"
                            class="w-full sm:w-36 px-2.5 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="">Semua Kategori</option>
                            <option value="CT">Cuti</option>
                            <option value="IP">Pulang Awal</option>
                            <option value="IS">Sakit</option>
                        </select>

                        <select data-filter="status"
                            class="w-full sm:w-36 px-2.5 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="Waiting">Menunggu</option>
                            <option value="Approved">Disetujui</option>
                            <option value="Rejected">Ditolak</option>
                        </select>

                        <button type="button" data-role="reset"
                            class="px-3 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-xs transition-all">
                            <i class="fa-solid fa-rotate-right mr-1"></i> Reset
                        </button>
                    </div>

                    <label class="flex items-center gap-2 whitespace-nowrap">
                        Tampilkan
                        <select data-role="per-page"
                            class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            <option value="5">5</option>
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        data
                    </label>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[1000px]">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-6">No. ID</th>
                            <th class="py-3.5 px-6">Tanggal Buat</th>
                            <th class="py-3.5 px-6">Nama</th>
                            <th class="py-3.5 px-6">Jabatan</th>
                            <th class="py-3.5 px-6">Unit Kerja</th>
                            <th class="py-3.5 px-6">Kategori Izin</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody data-role="tbody" class="divide-y divide-slate-100 text-sm">
                        @forelse ($tableItems as $ijinAbsen)
                            @php
                                $tanggalBuat = $ijinAbsen->created_at
                                    ? \Carbon\Carbon::parse($ijinAbsen->created_at)
                                    : null;
                                $nomorTampilan = ($ijinAbsen->no ?? '-') . '-' . ($tanggalBuat ? $tanggalBuat->format('Ymd') : '');
                                $kategoriLabel = [
                                    'CT' => 'Cuti',
                                    'IP' => 'Izin Pulang Awal',
                                    'IS' => 'Izin Sakit',
                                ][$ijinAbsen->kategori_izin ?? ''] ?? 'Tidak diketahui';
                                $statusLabel = [
                                    'Waiting' => 'Menunggu Persetujuan',
                                    'Approved' => 'Disetujui',
                                    'Rejected' => 'Ditolak',
                                ][$ijinAbsen->status ?? ''] ?? 'Tidak diketahui';
                            @endphp

                            <tr class="hover:bg-slate-50/80 transition-colors"
                                data-row
                                data-id="{{ $nomorTampilan }}"
                                data-tanggal="{{ $tanggalBuat ? $tanggalBuat->format('Y-m-d') : '' }}"
                                data-nama="{{ $ijinAbsen->nama ?? '' }}"
                                data-jabatan="{{ $ijinAbsen->jabatan ?? '' }}"
                                data-unit="{{ $ijinAbsen->unit_kerja ?? '' }}"
                                data-kategori="{{ $ijinAbsen->kategori_izin ?? '' }}"
                                data-kategori-label="{{ $kategoriLabel }}"
                                data-status="{{ $ijinAbsen->status ?? '' }}"
                                data-status-label="{{ $statusLabel }}">
                                <td class="py-4 px-6 text-slate-800 font-medium">{{ $nomorTampilan }}</td>
                                <td class="py-4 px-6 text-slate-600 whitespace-nowrap">
                                    {{ $tanggalBuat ? $tanggalBuat->format('d-m-Y H:i') : '-' }}
                                </td>
                                <td class="py-4 px-6 text-slate-800">{{ $ijinAbsen->nama ?? '-' }}</td>
                                <td class="py-4 px-6 text-slate-600">{{ $ijinAbsen->jabatan ?? '-' }}</td>
                                <td class="py-4 px-6 text-slate-600">{{ $ijinAbsen->unit_kerja ?? '-' }}</td>
                                <td class="py-4 px-6 text-slate-600">{{ $kategoriLabel }}</td>
                                <td class="py-4 px-6">
                                    @if (($ijinAbsen->status ?? '') === 'Rejected')
                                        <span class="badge badge-danger">Ditolak</span>
                                    @elseif (($ijinAbsen->status ?? '') === 'Approved')
                                        <span class="badge badge-success">Disetujui</span>
                                    @elseif (($ijinAbsen->status ?? '') === 'Waiting')
                                        <span class="badge badge-warning">Menunggu Persetujuan</span>
                                    @else
                                        <span class="badge">Tidak diketahui</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
                                        <a href="{{ route('b_ijin_absen.detail', ['id' => $ijinAbsen->id]) }}"
                                            class="text-white bg-gradient-to-r from-green-500 via-green-600 to-green-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 shadow-lg shadow-green-500/30 transition">
                                            <i class="fa-solid fa-eye text-xs mr-1"></i> Lihat
                                        </a>

                                        @if (($ijinAbsen->status ?? '') === 'Waiting')
                                            <a href="{{ route('b_ijin_absen.validasi', ['id' => $ijinAbsen->id]) }}"
                                                class="text-white bg-gradient-to-r from-violet-500 via-violet-600 to-violet-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-violet-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 shadow-lg shadow-violet-500/30 transition">
                                                <i class="fa-solid fa-pen-alt text-xs mr-1"></i> Validasi
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr data-server-empty>
                                <td colspan="8" class="py-10 text-center text-slate-400">
                                    <i class="fa-solid fa-folder-open text-3xl mb-2 block"></i>
                                    Belum ada data izin absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
                <div data-role="pagination-info">Menampilkan data...</div>
                <div data-role="pagination-controls" class="flex items-center flex-wrap gap-1"></div>
            </div>
        </section>
    @endforeach
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-izin-table]').forEach(function (container) {
                const tbody = container.querySelector('[data-role="tbody"]');
                const searchInput = container.querySelector('[data-role="global-search"]');
                const perPageSelect = container.querySelector('[data-role="per-page"]');
                const resetButton = container.querySelector('[data-role="reset"]');
                const infoElement = container.querySelector('[data-role="pagination-info"]');
                const paginationElement = container.querySelector('[data-role="pagination-controls"]');
                const filterElements = {
                    id: container.querySelector('[data-filter="id"]'),
                    tanggal: container.querySelector('[data-filter="tanggal"]'),
                    nama: container.querySelector('[data-filter="nama"]'),
                    jabatan: container.querySelector('[data-filter="jabatan"]'),
                    unit: container.querySelector('[data-filter="unit"]'),
                    kategori: container.querySelector('[data-filter="kategori"]'),
                    status: container.querySelector('[data-filter="status"]')
                };

                let currentPage = 1;
                let perPage = parseInt(perPageSelect.value, 10) || 10;

                const normalize = value => String(value ?? '').toLocaleLowerCase('id-ID').trim();
                const getRows = () => Array.from(tbody.querySelectorAll('[data-row]'));

                function getFilteredRows() {
                    const globalQuery = normalize(searchInput.value);
                    const filters = {};

                    Object.keys(filterElements).forEach(key => {
                        filters[key] = normalize(filterElements[key].value);
                    });

                    return getRows().filter(row => {
                        const data = {
                            id: normalize(row.dataset.id),
                            tanggal: normalize(row.dataset.tanggal),
                            nama: normalize(row.dataset.nama),
                            jabatan: normalize(row.dataset.jabatan),
                            unit: normalize(row.dataset.unit),
                            kategori: normalize(row.dataset.kategori),
                            kategoriLabel: normalize(row.dataset.kategoriLabel),
                            status: normalize(row.dataset.status),
                            statusLabel: normalize(row.dataset.statusLabel)
                        };

                        const globalText = [
                            data.id, data.tanggal, data.nama, data.jabatan,
                            data.unit, data.kategori, data.kategoriLabel,
                            data.status, data.statusLabel
                        ].join(' ');

                        const matchesGlobal = !globalQuery || globalText.includes(globalQuery);
                        const matchesId = !filters.id || data.id.includes(filters.id);
                        const matchesTanggal = !filters.tanggal || data.tanggal.includes(filters.tanggal);
                        const matchesNama = !filters.nama || data.nama.includes(filters.nama);
                        const matchesJabatan = !filters.jabatan || data.jabatan.includes(filters.jabatan);
                        const matchesUnit = !filters.unit || data.unit.includes(filters.unit);
                        const matchesKategori = !filters.kategori || data.kategori === filters.kategori;
                        const matchesStatus = !filters.status || data.status === filters.status;

                        return matchesGlobal && matchesId && matchesTanggal && matchesNama &&
                            matchesJabatan && matchesUnit && matchesKategori && matchesStatus;
                    });
                }

                function createPageButton(label, page, disabled, active, ariaLabel) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.textContent = label;
                    button.disabled = disabled;
                    button.setAttribute('aria-label', ariaLabel || ('Halaman ' + label));

                    button.className = [
                        'px-3 py-2 rounded-xl border text-sm font-medium transition-all',
                        active ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-500/20' :
                        disabled ? 'bg-slate-50 text-slate-300 border-slate-100 cursor-not-allowed' :
                        'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                    ].join(' ');

                    if (!disabled && !active) {
                        button.addEventListener('click', function () {
                            currentPage = page;
                            renderTable();
                        });
                    }

                    paginationElement.appendChild(button);
                }

                function renderPagination(totalPages) {
                    paginationElement.innerHTML = '';

                    createPageButton('‹', currentPage - 1, currentPage <= 1, false, 'Halaman sebelumnya');

                    const pages = new Set([1, totalPages]);
                    for (let page = currentPage - 1; page <= currentPage + 1; page++) {
                        if (page >= 1 && page <= totalPages) pages.add(page);
                    }

                    const sortedPages = Array.from(pages).sort((a, b) => a - b);
                    let previousPage = 0;

                    sortedPages.forEach(page => {
                        if (previousPage && page - previousPage > 1) {
                            const dots = document.createElement('span');
                            dots.textContent = '...';
                            dots.className = 'px-2 text-slate-400';
                            paginationElement.appendChild(dots);
                        }

                        createPageButton(String(page), page, false, page === currentPage);
                        previousPage = page;
                    });

                    createPageButton('›', currentPage + 1, currentPage >= totalPages, false, 'Halaman berikutnya');
                }

                function renderTable() {
                    const allRows = getRows();
                    const filteredRows = getFilteredRows();
                    const totalRecords = filteredRows.length;
                    const totalPages = Math.max(1, Math.ceil(totalRecords / perPage));

                    if (currentPage > totalPages) currentPage = totalPages;

                    const startIndex = (currentPage - 1) * perPage;
                    const endIndex = Math.min(startIndex + perPage, totalRecords);
                    const visibleRows = new Set(filteredRows.slice(startIndex, endIndex));

                    allRows.forEach(row => {
                        row.hidden = !visibleRows.has(row);
                    });

                    const serverEmpty = tbody.querySelector('[data-server-empty]');
                    if (serverEmpty) serverEmpty.hidden = allRows.length > 0;

                    let emptyRow = tbody.querySelector('[data-client-empty]');
                    if (totalRecords === 0 && allRows.length > 0) {
                        if (!emptyRow) {
                            emptyRow = document.createElement('tr');
                            emptyRow.dataset.clientEmpty = 'true';
                            emptyRow.innerHTML = `
                                <td colspan="8" class="py-10 text-center text-slate-400">
                                    <i class="fa-solid fa-magnifying-glass text-3xl mb-2 block"></i>
                                    Tidak ada data yang sesuai dengan pencarian atau filter.
                                </td>`;
                            tbody.appendChild(emptyRow);
                        }
                        emptyRow.hidden = false;
                    } else if (emptyRow) {
                        emptyRow.hidden = true;
                    }

                    infoElement.textContent = totalRecords === 0
                        ? 'Menampilkan 0 dari 0 data'
                        : `Menampilkan ${startIndex + 1} sampai ${endIndex} dari ${totalRecords} data`;

                    renderPagination(totalPages);
                }

                searchInput.addEventListener('input', function () {
                    currentPage = 1;
                    renderTable();
                });

                Object.values(filterElements).forEach(element => {
                    element.addEventListener('input', function () {
                        currentPage = 1;
                        renderTable();
                    });
                    element.addEventListener('change', function () {
                        currentPage = 1;
                        renderTable();
                    });
                });

                perPageSelect.addEventListener('change', function () {
                    perPage = parseInt(this.value, 10) || 10;
                    currentPage = 1;
                    renderTable();
                });

                resetButton.addEventListener('click', function () {
                    searchInput.value = '';
                    Object.values(filterElements).forEach(element => element.value = '');
                    perPageSelect.value = '10';
                    perPage = 10;
                    currentPage = 1;
                    renderTable();
                });

                renderTable();
            });
        });
    </script>
@endsection
