@extends('layouts.backend.v2.app')

@section('title')
    Lembur Period
@endsection

@section('content')
    <!-- Header Halaman -->
    <div class="page-header animate-slideInUp mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="breadcrumb flex items-center gap-2 text-xs font-medium text-slate-500 mb-1">
                <a href="{{ route('v2.dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <span class="sep text-slate-300">/</span>
                <span class="current text-blue-600 font-semibold">Lembur Period</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-xl shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h1 class="page-title text-2xl font-bold text-slate-800 tracking-tight">Lembur Period</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola siklus cutoff penggajian dan validasi status lembur karyawan.</p>
                </div>
            </div>
        </div>

        <div class="page-header-actions">
            <button type="button" onclick="openCreateModal()"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer"
                aria-label="Tambah periode baru">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>Tambah Baru</span>
            </button>
        </div>
    </div>

    <!-- Ringkasan Statistik Cepat (Summary Cards) -->
    @php
        $totalPeriods = $lemburPeriods->count();
        $openPeriods = $lemburPeriods->where('status', 'Open')->count() + $lemburPeriods->whereNull('status')->count();
        $closedPeriods = $lemburPeriods->where('status', 'Close')->count();
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <!-- Total Periode -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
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
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Periode Berjalan (Open)</p>
                <h3 class="text-2xl font-extrabold text-amber-600 mt-1" id="stat-open">{{ $openPeriods }}</h3>
                <p class="text-xs text-slate-500 mt-1">Menunggu validasi & tutup buku</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl relative">
                <i class="fa-solid fa-clock-rotate-left"></i>
                @if($openPeriods > 0)
                    <span class="absolute top-2.5 right-2.5 flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
                    </span>
                @endif
            </div>
        </div>

        <!-- Periode Selesai (Close) -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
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

    <!-- Card Tabel Utama -->
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 overflow-hidden">
        <!-- Toolbar Pencarian & Jumlah Data -->
        <div class="p-5 bg-gradient-to-r from-white to-slate-50/50 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </span>
                <input type="text" id="search-input" oninput="handleSearch()" placeholder="Cari tanggal atau status period..."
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
                    <tr class="bg-slate-50/90 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-4 px-6 w-14 text-center">#</th>
                        <th class="py-4 px-6">Rentang Tanggal Period</th>
                        <th class="py-4 px-6">Status Periode</th>
                        <th class="py-4 px-6">Validasi HR</th>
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
                        <th class="py-2.5 px-6"></th>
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
                            data-id="{{ $lemburPeriod->id }}"
                            data-tgl-period="{{ $tglRentang }}"
                            data-status="{{ $currentStatus }}">

                            <!-- Nomor Urut -->
                            <td class="py-4 px-6 text-center text-xs font-semibold text-slate-400 row-number">
                                {{ $key + 1 }}
                            </td>

                            <!-- Tanggal Period dengan Icon Kalender -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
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
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Open
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Close
                                    </span>
                                @endif
                            </td>

                            <!-- Kolom Aksi HR (Close Period) -->
                            <td class="py-4 px-6 hr-action-cell">
                                @if ($currentStatus === 'Open')
                                    <form class="form-validasi-lembur inline-flex items-center"
                                        data-id="{{ $lemburPeriod->id }}">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $lemburPeriod->id }}">
                                        <input type="hidden" name="status" class="input-status" value="">

                                        <button type="button"
                                            onclick="submitValidasi(this, '{{ $lemburPeriod->id }}', 'Close')"
                                            class="btn-approve inline-flex items-center gap-1.5 text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-semibold rounded-xl text-xs px-3.5 py-2 shadow-md shadow-blue-500/25 transition-all transform active:scale-95"
                                            title="Tutup Periode Lembur">
                                            <i class="fa-solid fa-lock text-[11px]"></i>
                                            <span>Close Period</span>
                                        </button>
                                    </form>
                                @else
                                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200/70">
                                        <i class="fa-solid fa-circle-check text-emerald-500"></i>
                                        <span>Terkunci / Selesai</span>
                                    </div>
                                @endif
                            </td>

                            <!-- Kolom Action (Lihat Detail) -->
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-2 justify-center">
                                    <a href="{{ route('b_lemburPeriod.detail', ['tanggalAwal' => $lemburPeriod->tanggal_mulai, 'tanggalBerakhir' => $lemburPeriod->tanggal_berakhir]) }}"
                                        class="inline-flex items-center gap-1.5 text-white bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 focus:ring-4 focus:outline-none focus:ring-emerald-300 font-semibold rounded-xl text-xs px-3.5 py-2 shadow-md shadow-emerald-500/25 transition-all transform active:scale-95"
                                        aria-label="View Detail">
                                        <i class="fa-solid fa-eye text-[11px]"></i>
                                        <span>Lihat Detail</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Pagination -->
        <div class="p-5 bg-slate-50/50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div id="pagination-info" class="text-xs font-medium text-slate-500">
                Menampilkan 0 dari 0 data
            </div>
            <div class="flex items-center space-x-1.5" id="pagination-controls"></div>
        </div>
    </div>

    <!-- Modal Tambah Periode Lembur Baru -->
    <div id="create-period-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeCreateModal()"></div>

        <!-- Konten Modal -->
        <div class="relative bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200/80 overflow-hidden transform transition-all z-10 animate-slideInUp">
            <!-- Header Modal -->
            <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-calendar-plus text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-800" id="modal-title">Tambah Periode Lembur</h3>
                        <p class="text-xs text-slate-500">Tentukan rentang tanggal cutoff lembur baru.</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Form Modal (Sesuaikan action dengan route store Anda, misal: route('b_lemburPeriod.store')) -->
            <form id="form-create-period" action="{{ route('b_lemburPeriod.periodSimpan') }}" method="POST" onsubmit="submitCreatePeriod(event)" class="p-6 space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Tanggal Mulai -->
                    <div>
                        <label for="tanggal_mulai" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Tanggal Mulai <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" required onchange="validatePeriodDates()"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>

                    <!-- Tanggal Berakhir -->
                    <div>
                        <label for="tanggal_berakhir" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Tanggal Berakhir <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="date" id="tanggal_berakhir" name="tanggal_berakhir" required onchange="validatePeriodDates()"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- Preview Durasi Hari -->
                <div id="period-duration-preview" class="hidden p-3.5 rounded-xl bg-blue-50/70 border border-blue-100 flex items-center justify-between text-xs">
                    <span class="text-blue-700 font-medium flex items-center gap-2">
                        <i class="fa-solid fa-circle-info"></i>
                        Total Rentang Siklus:
                    </span>
                    <span id="period-days-count" class="font-bold text-blue-800 bg-white px-2.5 py-1 rounded-lg border border-blue-200/60">0 Hari</span>
                </div>

                <!-- Status Awal -->
                <div>
                    <label for="status_period" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Status Awal Periode
                    </label>
                    <select id="status_period" name="status"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer transition-all">
                        <option value="Open" selected>Open (Aktif / Berjalan)</option>
                        <option value="Close">Close (Terkunci / Selesai)</option>
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1.5">Periode dengan status <b>Open</b> memungkinkan karyawan & admin menginput data lembur.</p>
                </div>

                <!-- Footer Tombol Modal -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeCreateModal()"
                        class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-create"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-md shadow-blue-500/25 transition-all transform active:scale-95">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Periode</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        // Submit Form Tambah Periode via AJAX
        function submitCreatePeriod(e) {
            e.preventDefault();
            const form = $('#form-create-period');
            const btn = $('#btn-submit-create');
            const startVal = $('#tanggal_mulai').val();
            const endVal = $('#tanggal_berakhir').val();
            const statusVal = $('#status_period').val() || 'Open';

            if (new Date(endVal) < new Date(startVal)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tanggal Tidak Valid',
                    text: 'Tanggal berakhir tidak boleh lebih awal dari tanggal mulai.',
                    customClass: { popup: 'rounded-2xl' }
                });
                return;
            }

            const originalHtml = btn.html();
            btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    // Ambil data dari response JSON Laravel (jika ada), atau fallback ke input form
                    const newData = response?.data || response || {};
                    const newId = newData.id || Date.now();
                    const tglMulai = newData.tanggal_mulai || startVal;
                    const tglBerakhir = newData.tanggal_berakhir || endVal;
                    const finalStatus = newData.status || statusVal;
                    const tglRentang = `${tglMulai} sd ${tglBerakhir}`;

                    // Format tanggal Indonesia (d M Y) secara real-time
                    const formatIndoDate = (dateStr) => {
                        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                        const parts = dateStr.split('-');
                        if (parts.length !== 3) return dateStr;
                        return `${parts[2]} ${months[parseInt(parts[1], 10) - 1]} ${parts[0]}`;
                    };

                    // URL detail dari response atau bangun dinamis sesuai pola route
                    const detailUrl = newData.detail_url || `{{ url('backend/lembur-period/detail') }}/${tglMulai}/${tglBerakhir}`;
                    const csrfToken = form.find('input[name="_token"]').val();

                    // Susun badge status
                    const statusHtml = finalStatus === 'Open'
                        ? `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
                               <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                               Open
                           </span>`
                        : `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                               <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                               Close
                           </span>`;

                    // Susun kolom validasi HR
                    const hrActionHtml = finalStatus === 'Open'
                        ? `<form class="form-validasi-lembur inline-flex items-center" data-id="${newId}">
                               <input type="hidden" name="_token" value="${csrfToken}">
                               <input type="hidden" name="id" value="${newId}">
                               <input type="hidden" name="status" class="input-status" value="">
                               <button type="button"
                                   onclick="submitValidasi(this, '${newId}', 'Close')"
                                   class="btn-approve inline-flex items-center gap-1.5 text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-semibold rounded-xl text-xs px-3.5 py-2 shadow-md shadow-blue-500/25 transition-all transform active:scale-95"
                                   title="Tutup Periode Lembur">
                                   <i class="fa-solid fa-lock text-[11px]"></i>
                                   <span>Close Period</span>
                               </button>
                           </form>`
                        : `<div class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200/70">
                               <i class="fa-solid fa-circle-check text-emerald-500"></i>
                               <span>Terkunci / Selesai</span>
                           </div>`;

                    // Susun elemen baris tabel (<tr>) baru dengan highlight animasi sementara
                    const newRowHtml = `
                        <tr class="bg-blue-50/70 hover:bg-blue-50/30 transition-colors duration-700 data-row group"
                            data-id="${newId}"
                            data-tgl-period="${tglRentang}"
                            data-status="${finalStatus}">
                            <td class="py-4 px-6 text-center text-xs font-semibold text-slate-400 row-number">1</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                        <i class="fa-regular fa-calendar-days text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors">
                                            ${formatIndoDate(tglMulai)}
                                            <span class="mx-1.5 text-slate-400 font-normal">&rarr;</span>
                                            ${formatIndoDate(tglBerakhir)}
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono mt-0.5">
                                            ${tglRentang}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 status-cell">${statusHtml}</td>
                            <td class="py-4 px-6 hr-action-cell">${hrActionHtml}</td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-2 justify-center">
                                    <a href="${detailUrl}"
                                        class="inline-flex items-center gap-1.5 text-white bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 focus:ring-4 focus:outline-none focus:ring-emerald-300 font-semibold rounded-xl text-xs px-3.5 py-2 shadow-md shadow-emerald-500/25 transition-all transform active:scale-95"
                                        aria-label="View Detail">
                                        <i class="fa-solid fa-eye text-[11px]"></i>
                                        <span>Lihat Detail</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    `;

                    // Sisipkan baris baru di paling atas tbody & hapus highlight setelah 2 detik
                    const $newRow = $(newRowHtml);
                    $('#table-body').prepend($newRow);
                    setTimeout(() => $newRow.removeClass('bg-blue-50/70'), 2000);

                    // Reset tombol, tutup modal, perbarui kartu statistik & render ulang tabel/pagination
                    btn.prop('disabled', false).html(originalHtml);
                    closeCreateModal();
                    currentPage = 1;
                    updateSummaryCards();
                    renderTable();

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Ditambahkan!',
                        text: 'Periode lembur baru telah ditambahkan ke tabel.',
                        timer: 1600,
                        showConfirmButton: false,
                        customClass: { popup: 'rounded-2xl' }
                    });
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html(originalHtml);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan',
                        text: xhr.responseJSON?.message || 'Pastikan route action pada form modal sudah sesuai dengan controller Anda.',
                        customClass: { popup: 'rounded-2xl' }
                    });
                }
            });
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

        // Konfirmasi & Validasi Close Period menggunakan SweetAlert2
        function submitValidasi(btn, id, pilihan) {
            const form = $(btn).closest('form');
            const row = $(btn).closest('tr');
            const periodeText = row.attr('data-tgl-period');

            Swal.fire({
                title: 'Tutup Periode Lembur?',
                html: `Anda akan menutup periode <br> <b>${periodeText}</b>.<br><span class="text-xs text-slate-500">Data yang sudah ditutup tidak dapat diubah lagi oleh karyawan.</span>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fa-solid fa-lock mr-1"></i> Ya, Close Period!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl text-sm font-semibold px-4 py-2.5',
                    cancelButton: 'rounded-xl text-sm font-semibold px-4 py-2.5'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.find('.input-status').val(pilihan);

                    // Ubah tampilan tombol menjadi loading
                    const originalHtml = $(btn).html();
                    $(btn).prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Memproses...');

                    // Sesuaikan URL endpoint validasi Anda di sini jika diperlukan
                    // Contoh: "{{ url('backend/lembur-period/validasi') }}" atau route yang sesuai
                    $.ajax({
                        url: "{{ route('b_lemburPeriod.statusPeriodSimpan') }}",
                        type: 'POST',
                        data: form.serialize(),
                        success: function(response) {
                            // Update UI Baris Secara Real-time tanpa reload halaman
                            row.attr('data-status', 'Close');
                            row.find('.status-cell').html(`
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Close
                                </span>
                            `);
                            row.find('.hr-action-cell').html(`
                                <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200/70">
                                    <i class="fa-solid fa-circle-check text-emerald-500"></i>
                                    <span>Terkunci / Selesai</span>
                                </div>
                            `);

                            updateSummaryCards();
                            renderTable();

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Periode lembur berhasil ditutup (Close).',
                                timer: 1800,
                                showConfirmButton: false,
                                customClass: { popup: 'rounded-2xl' }
                            });
                        },
                        error: function(xhr) {
                            $(btn).prop('disabled', false).html(originalHtml);
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Memproses',
                                text: xhr.responseJSON?.message || 'Terjadi kesalahan saat menutup periode lembur.',
                                customClass: { popup: 'rounded-2xl' }
                            });
                        }
                    });
                }
            });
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
