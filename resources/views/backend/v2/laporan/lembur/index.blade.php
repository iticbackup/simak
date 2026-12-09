@extends('layouts.backend.v2.app')
@section('title')
    Laporan Lembur Karyawan
@endsection
@section('content')
    <div class="page-header animate-slideInUp mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="breadcrumb flex items-center gap-2 text-xs font-medium text-slate-500 mb-1">
                <a href="{{ route('v2.dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <span class="sep text-slate-300">/</span>
                <span class="current text-blue-600 font-semibold">Laporan Lembur Period</span>
            </div>
            <div class="flex items-center gap-3">
                <div
                    class="p-2.5 bg-gradient-to-br from-primary-100 to-indigo-600 text-white rounded-xl shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h1 class="page-title text-2xl font-bold text-slate-800 tracking-tight">Laporan Lembur Period</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola siklus cutoff penggajian dan laporan status lembur
                        karyawan.</p>
                </div>
            </div>
        </div>
    </div>

    @php
        $totalPeriods = $lemburPeriods->count();
        $openPeriods = $lemburPeriods->where('status', 'Open')->count() + $lemburPeriods->whereNull('status')->count();
        $closedPeriods = $lemburPeriods->where('status', 'Close')->count();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <!-- Total Periode -->
        <div
            class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Periode</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1" id="stat-total">{{ $totalPeriods }}</h3>
                <p class="text-xs text-slate-500 mt-1">Siklus tercatat di sistem</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-layer-group"></i>
            </div>
        </div>

        <!-- Periode Aktif (Open) -->
        <div
            class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Periode Berjalan (Open)</p>
                <h3 class="text-2xl font-extrabold text-amber-600 mt-1" id="stat-open">{{ $openPeriods }}</h3>
                <p class="text-xs text-slate-500 mt-1">Menunggu validasi & tutup buku</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl relative">
                <i class="fa-solid fa-clock-rotate-left"></i>
                @if ($openPeriods > 0)
                    <span class="absolute top-2.5 right-2.5 flex h-2.5 w-2.5">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
                    </span>
                @endif
            </div>
        </div>

        <!-- Periode Selesai (Close) -->
        <div
            class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Periode Selesai (Close)</p>
                <h3 class="text-2xl font-extrabold text-emerald-600 mt-1" id="stat-close">{{ $closedPeriods }}</h3>
                <p class="text-xs text-slate-500 mt-1">Sudah divalidasi oleh HR</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 overflow-hidden">
        <!-- Toolbar Pencarian & Jumlah Data -->
        <div
            class="p-5 bg-gradient-to-r from-white to-slate-50/50 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </span>
                <input type="text" id="search-input" oninput="handleSearch()"
                    placeholder="Cari tanggal atau status period..."
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>

            <div class="flex items-center space-x-2.5 text-sm text-slate-600 w-full sm:w-auto justify-end">
                <span class="text-xs font-medium text-slate-500">Tampilkan</span>
                <select id="per-page-select" onchange="changePerPage()"
                    class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer transition-all">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <span class="text-xs font-medium text-slate-500">baris</span>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-slate-50/90 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-4 px-6 w-14 text-center">#</th>
                        <th class="py-4 px-6">Rentang Tanggal Period</th>
                        <th class="py-4 px-6">Status Periode</th>
                        <th class="py-4 px-6 text-center">Action</th>
                    </tr>
                    <!-- Baris Filter Kolom -->
                    <tr class="bg-slate-100/60 border-b border-slate-200/80 text-xs">
                        <th class="py-2.5 px-4 text-center text-slate-400">
                            <i class="fa-solid fa-filter text-[11px]"></i>
                        </th>
                        <th class="py-2.5 px-6">
                            <div class="relative">
                                <input type="text" id="filter-tanggal" oninput="renderTable()"
                                    placeholder="Filter tanggal (mis: 2026-12)..."
                                    class="w-full px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                            </div>
                        </th>
                        <th class="py-2.5 px-6">
                            <select id="filter-status" onchange="renderTable()"
                                class="w-full px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer transition-all">
                                <option value="">Semua Status</option>
                                <option value="Open">Open (Berjalan)</option>
                                <option value="Close">Close (Selesai)</option>
                            </select>
                        </th>
                        <th class="py-2.5 px-6 text-center">
                            <button onclick="resetFilters()" title="Reset Semua Filter"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200 hover:border-rose-200 rounded-lg text-xs font-medium shadow-2xs transition-all">
                                <i class="fa-solid fa-rotate-right text-[11px]"></i>
                                <span>Reset</span>
                            </button>
                        </th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-slate-100 text-sm">
                    @foreach ($lemburPeriods as $key => $lemburPeriod)
                        @php
                            $currentStatus = $lemburPeriod->status ?: 'Open';
                            $tglRentang = $lemburPeriod->tanggal_mulai . ' sd ' . $lemburPeriod->tanggal_berakhir;
                        @endphp
                        <tr class="hover:bg-blue-50/30 transition-colors duration-150 data-row group"
                            data-id="{{ $lemburPeriod->id }}" data-tgl-period="{{ $tglRentang }}"
                            data-status="{{ $currentStatus }}">

                            <!-- Nomor Urut -->
                            <td class="py-4 px-6 text-center text-xs font-semibold text-slate-400 row-number">
                                {{ $key + 1 }}
                            </td>

                            <!-- Tanggal Period dengan Icon Kalender -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-xl bg-primary-100 text-slate-100 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                        <i class="fa-regular fa-calendar-days text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors">
                                            {{ \Carbon\Carbon::parse($lemburPeriod->tanggal_mulai)->format('d M Y') }}
                                            <span class="mx-1.5 text-slate-400 font-normal">&rarr;</span>
                                            {{ \Carbon\Carbon::parse($lemburPeriod->tanggal_berakhir)->format('d M Y') }}
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono mt-0.5">
                                            {{ $tglRentang }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Status Badge Modern -->
                            <td class="py-4 px-6 status-cell">
                                @if ($currentStatus === 'Open')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Open
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Close
                                    </span>
                                @endif
                            </td>

                            <!-- Kolom Action (Lihat Detail) -->
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-2 justify-center">
                                    <a href="{{ route('b_lap.lembur.downloadRekapLemburStaff', ['tanggalAwal' => $lemburPeriod->tanggal_mulai, 'tanggalBerakhir' => $lemburPeriod->tanggal_berakhir]) }}"
                                        class="inline-flex items-center gap-1.5 text-white bg-gradient-to-r from-button-100 to-button-200 hover:from-blue-600 hover:to-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-semibold rounded-xl text-xs px-3.5 py-2 shadow-md shadow-blue-500/25 transition-all transform active:scale-95"
                                        aria-label="View Detail" target="_blank">
                                        <i class="fa-solid fa-download text-[11px]"></i>
                                        <span>Download Excel Rekap Staff</span>
                                    </a>
                                    <a href="{{ route('b_lap.lembur.downloadRekapLemburOperator', ['tanggalAwal' => $lemburPeriod->tanggal_mulai, 'tanggalBerakhir' => $lemburPeriod->tanggal_berakhir]) }}"
                                        class="inline-flex items-center gap-1.5 text-white bg-gradient-to-r from-red-600 to-red-800 hover:from-red-600 hover:to-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-semibold rounded-xl text-xs px-3.5 py-2 shadow-md shadow-red-500/25 transition-all transform active:scale-95"
                                        aria-label="View Detail" target="_blank">
                                        <i class="fa-solid fa-download text-[11px]"></i>
                                        <span>Download Excel Rekap Operator</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Pagination -->
        <div
            class="p-5 bg-slate-50/50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div id="pagination-info" class="text-xs font-medium text-slate-500">
                Menampilkan 0 dari 0 data
            </div>
            <div class="flex items-center space-x-1.5" id="pagination-controls"></div>
        </div>
    </div>
@endsection
@section('js')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        let currentPage = 1;
        let perPage = 10;
        let searchQuery = "";

        window.onload = function() {
            renderTable();
        };

        function handleSearch() {
            searchQuery = document.getElementById('search-input').value.toLowerCase();
            currentPage = 1;
            renderTable();
        }

        function changePerPage() {
            perPage = parseInt(document.getElementById('per-page-select').value);
            currentPage = 1;
            renderTable();
        }

        function changePage(page) {
            currentPage = page;
            renderTable();
        }

        function resetFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('filter-tanggal').value = '';
            document.getElementById('filter-status').value = '';
            searchQuery = '';
            currentPage = 1;
            renderTable();
        }

        // Kontrol Modal Tambah Periode
        function openCreateModal() {
            const modal = document.getElementById('create-period-modal');
            document.getElementById('form-create-period').reset();
            document.getElementById('period-duration-preview').classList.add('hidden');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCreateModal() {
            const modal = document.getElementById('create-period-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Validasi & Hitung Selisih Hari Otomatis pada Form Modal
        function validatePeriodDates() {
            const startVal = document.getElementById('tanggal_mulai').value;
            const endVal = document.getElementById('tanggal_berakhir').value;
            const previewBox = document.getElementById('period-duration-preview');
            const countBadge = document.getElementById('period-days-count');

            if (startVal) {
                document.getElementById('tanggal_berakhir').min = startVal;
            }

            if (startVal && endVal) {
                const startDate = new Date(startVal);
                const endDate = new Date(endVal);
                const diffTime = endDate - startDate;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

                if (diffDays > 0) {
                    previewBox.classList.remove('hidden');
                    countBadge.textContent = `${diffDays} Hari Kalender`;
                } else {
                    previewBox.classList.add('hidden');
                }
            } else {
                previewBox.classList.add('hidden');
            }
        }

        // Tutup modal jika tombol ESC ditekan
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeCreateModal();
            }
        });

        // Update counter statistik di atas secara dinamis jika status berubah via AJAX
        function updateSummaryCards() {
            const rows = Array.from(document.querySelectorAll('.data-row'));
            const total = rows.length;
            const openCount = rows.filter(r => (r.getAttribute('data-status') || '').toLowerCase() === 'open').length;
            const closeCount = rows.filter(r => (r.getAttribute('data-status') || '').toLowerCase() === 'close').length;

            document.getElementById('stat-total').textContent = total;
            document.getElementById('stat-open').textContent = openCount;
            document.getElementById('stat-close').textContent = closeCount;
        }

        function renderTable() {
            const rows = Array.from(document.querySelectorAll('.data-row'));

            // Ambil nilai dari kolom filter thead
            const fTgl = document.getElementById('filter-tanggal').value.toLowerCase();
            const fStatus = document.getElementById('filter-status').value.toLowerCase();

            // 1. Filter rows
            const filteredRows = rows.filter(row => {
                const tgl = (row.getAttribute('data-tgl-period') || '').toLowerCase();
                const status = (row.getAttribute('data-status') || '').toLowerCase();

                const matchesGlobal = !searchQuery || tgl.includes(searchQuery) || status.includes(searchQuery);
                const matchesTgl = !fTgl || tgl.includes(fTgl);
                const matchesStatus = !fStatus || status === fStatus;

                return matchesGlobal && matchesTgl && matchesStatus;
            });

            // 2. Pagination calculation
            const totalPages = Math.ceil(filteredRows.length / perPage) || 1;
            if (currentPage > totalPages) currentPage = totalPages;

            const startIndex = (currentPage - 1) * perPage;
            const endIndex = startIndex + perPage;

            // 3. Hide / Show rows & perbarui nomor urut
            rows.forEach(row => row.style.display = 'none');
            const paginatedRows = filteredRows.slice(startIndex, endIndex);
            paginatedRows.forEach((row, idx) => {
                row.style.display = '';
                const numCell = row.querySelector('.row-number');
                if (numCell) numCell.textContent = startIndex + idx + 1;
            });

            // Empty state yang lebih menarik
            let emptyRow = document.getElementById('empty-row');
            if (filteredRows.length === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.id = 'empty-row';
                    emptyRow.innerHTML = `
                        <td colspan="5" class="py-14 px-4 text-center">
                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 mb-3">
                                <i class="fa-solid fa-folder-open text-2xl"></i>
                            </div>
                            <h4 class="text-sm font-bold text-slate-700">Data Periode Tidak Ditemukan</h4>
                            <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian atau klik tombol Reset filter.</p>
                        </td>
                    `;
                    document.getElementById('table-body').appendChild(emptyRow);
                }
                emptyRow.style.display = '';
            } else if (emptyRow) {
                emptyRow.style.display = 'none';
            }

            // 4. Render Info Text
            const infoText = filteredRows.length === 0 ?
                "Menampilkan 0 dari 0 data" :
                `Menampilkan <span class="font-bold text-slate-700">${startIndex + 1}</span> sampai <span class="font-bold text-slate-700">${Math.min(endIndex, filteredRows.length)}</span> dari <span class="font-bold text-slate-700">${filteredRows.length}</span> data`;
            document.getElementById('pagination-info').innerHTML = infoText;

            // 5. Render Pagination Controls
            const paginationControls = document.getElementById('pagination-controls');
            paginationControls.innerHTML = '';

            // Previous Button
            const prevBtn = document.createElement('button');
            prevBtn.innerHTML = `<i class="fa-solid fa-chevron-left text-xs"></i>`;
            prevBtn.className =
                `px-3 py-2 rounded-xl border text-xs font-semibold transition-all ${currentPage === 1 ? 'bg-slate-50 text-slate-300 border-slate-100 cursor-not-allowed' : 'bg-white text-slate-600 border-slate-200 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200'}`;
            prevBtn.disabled = currentPage === 1;
            prevBtn.onclick = () => changePage(currentPage - 1);
            paginationControls.appendChild(prevBtn);

            // Page Numbers
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                    const pageBtn = document.createElement('button');
                    pageBtn.textContent = i;
                    pageBtn.className =
                        `px-3.5 py-2 rounded-xl text-xs font-bold transition-all ${i === currentPage ? 'bg-blue-600 text-white shadow-md shadow-blue-500/25' : 'bg-white text-slate-600 border border-slate-200 hover:bg-blue-50 hover:text-blue-600'}`;
                    pageBtn.onclick = () => changePage(i);
                    paginationControls.appendChild(pageBtn);
                } else if (i === currentPage - 2 || i === currentPage + 2) {
                    const dots = document.createElement('span');
                    dots.textContent = '...';
                    dots.className = 'px-2 text-slate-400 text-xs';
                    paginationControls.appendChild(dots);
                }
            }

            // Next Button
            const nextBtn = document.createElement('button');
            nextBtn.innerHTML = `<i class="fa-solid fa-chevron-right text-xs"></i>`;
            nextBtn.className =
                `px-3 py-2 rounded-xl border text-xs font-semibold transition-all ${currentPage === totalPages || totalPages === 0 ? 'bg-slate-50 text-slate-300 border-slate-100 cursor-not-allowed' : 'bg-white text-slate-600 border-slate-200 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200'}`;
            nextBtn.disabled = currentPage === totalPages || totalPages === 0;
            nextBtn.onclick = () => changePage(currentPage + 1);
            paginationControls.appendChild(nextBtn);
        }
    </script>
@endsection
