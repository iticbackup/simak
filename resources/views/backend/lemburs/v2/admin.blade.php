@extends('layouts.backend.v2.app')
@section('title')
    Lembur Karyawan
@endsection
@section('content')
    @include('backend.lemburs.v2.modalDetail')
    <div class="page-header animate-slideInUp mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="breadcrumb flex items-center gap-2 text-xs font-medium text-slate-500 mb-1">
                <a href="{{ route('v2.dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <span class="sep text-slate-300">/</span>
                <span class="current text-blue-600 font-semibold">Lembur Karyawan</span>
            </div>
            <div class="flex items-center gap-3">
                <div
                    class="p-2.5 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-xl shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h1 class="page-title text-2xl font-bold text-slate-800 tracking-tight">Lembur Karyawan</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola siklus lembur karyawan dan validasi status lembur
                        karyawan.</p>
                </div>
            </div>
        </div>
        <div class="page-header-actions">
            <button type="button" onclick="window.location.href='{{ route('b_lemburPeriod') }}'"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer">
                <i class="fas fa-angle-left"></i>
                <span>Back</span>
            </button>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden">
        <div
            class="p-5 border-b border-slate-100 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
            <!-- Kiri: Search Input Global + Filter Range Tanggal -->
            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 flex-1">
                <!-- Search Input Global -->
                <div class="relative w-full sm:w-72">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </span>
                    <input type="text" id="search-input" oninput="handleSearch()"
                        placeholder="Cari global semua kolom..."
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                </div>

                <!-- Filter Range Tanggal -->
                <div
                    class="flex flex-wrap sm:flex-nowrap items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5">
                    <span class="text-xs font-medium text-slate-500 whitespace-nowrap">
                        <i class="fa-regular fa-calendar mr-1 text-slate-400"></i>Tanggal:
                    </span>
                    <input type="date" id="filter-tgl-mulai" onchange="handleDateRangeChange()" title="Tanggal Mulai"
                        class="bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    <span class="text-xs text-slate-400 font-semibold">-</span>
                    <input type="date" id="filter-tgl-akhir" onchange="handleDateRangeChange()" title="Tanggal Akhir"
                        class="bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    <button type="button" onclick="clearDateRange()" title="Hapus Range Tanggal"
                        class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors text-xs">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>

            <!-- Kanan: Per Page Dropdown -->
            <div class="flex items-center space-x-2 text-sm text-slate-500 w-full lg:w-auto justify-end shrink-0">
                <span>Tampilkan</span>
                <select id="per-page-select" onchange="changePerPage()"
                    class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <span>data</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-slate-50/70 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-6">No. ID</th>
                        <th class="py-3.5 px-6">Tanggal & Waktu</th>
                        <th class="py-3.5 px-6">Karyawan</th>
                        <th class="py-3.5 px-6">Durasi</th>
                        <th class="py-3.5 px-6">Keterangan Lembur</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6">Validasi HR</th>
                        <th class="py-3.5 px-6 text-center">Action</th>
                    </tr>
                    <tr>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-id" oninput="renderTable()" placeholder="No. ID..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="date" id="filter-tanggal" oninput="renderTable()" placeholder="Filter Tgl..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-nama" oninput="renderTable()" placeholder="Filter Nama..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-durasi" oninput="renderTable()" placeholder="Filter Durasi..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-lembur" oninput="renderTable()" placeholder="Filter Lembur..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <select id="filter-status" onchange="renderTable()"
                                class="w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">Semua Status</option>
                                <option value="Waiting">Menunggu Persetujuan</option>
                                <option value="Approved">Disetujui</option>
                                <option value="Rejected">Ditolak</option>
                            </select>
                        </th>
                        <th></th>
                        <th class="py-2 px-4 text-center">
                            <button onclick="resetFilters()" title="Reset Semua Filter"
                                class="px-2.5 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-xs transition-all">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-slate-100 text-sm">
                    @foreach ($lemburs as $lembur)
                        @php
                            $jamMulai = new DateTime($lembur->jam_mulai);
                            $jamBerakhir = new DateTime($lembur->jam_berakhir);

                            $selisih = $jamMulai->diff($jamBerakhir);

                            // Total jam dalam format desimal (misal: 9.5 jam)
                            $totalJamDesimal = $selisih->days * 24 + $selisih->h + $selisih->i / 60;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors data-row" id="lembur-row-{{ $lembur->id }}"
                            data-id="{{ $lembur->id }}" data-no-id="{{ $lembur->kode_lembur }}"
                            data-kode-lembur="{{ $lembur->kode_lembur }}"
                            data-tgl-lembur="{{ $lembur->tanggal_lembur }}"
                            data-tanggal-format="{{ \Carbon\Carbon::parse($lembur->tanggal_lembur)->isoFormat('DD MMMM YYYY') }}"
                            data-jam-mulai="{{ \Carbon\Carbon::parse($lembur->jam_mulai)->format('H:i') }}"
                            data-jam-berakhir="{{ \Carbon\Carbon::parse($lembur->jam_berakhir)->format('H:i') }}"
                            data-nama="{{ $lembur->nama }}" data-jabatan="{{ $lembur->jabatan }}"
                            data-unit-kerja="{{ $lembur->unit_kerja }}"
                            data-durasi="{{ $selisih->h . ' Jam ' . $selisih->i . ' Menit' }}"
                            data-lembur="{{ $lembur->deskripsi_lembur }}"
                            data-status="{{ $lembur->status }}">
                            <td class="py-4 px-6 text-blue-500 font-bold">{{ $lembur->kode_lembur }}</td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-800">
                                    {{ \Carbon\Carbon::create($lembur->tanggal_lembur)->isoFormat('ll') }}
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    {{ \Carbon\Carbon::create($lembur->jam_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::create($lembur->jam_berakhir)->format('H:i') }}
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-800">
                                    {{ $lembur->nama }}
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    {{ $lembur->jabatan . ' - ' . $lembur->unit_kerja }}
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="inline-flex items-center font-semibold text-slate-800 bg-slate-100 px-2.5 py-1 rounded-lg text-xs">
                                    {{ $selisih->h . ' Jam ' . $selisih->i . ' Menit' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <p class="text-sm text-slate-800">
                                    {{ $lembur->deskripsi_lembur }}
                                </p>
                            </td>
                            <td class="py-4 px-6 text-slate-800 status-cell">
                                @switch($lembur->status)
                                    @case('Rejected')
                                        <span class="badge badge-danger">Ditolak</span>
                                    @break

                                    @case('Approved')
                                        <span class="badge badge-success">Disetujui</span>
                                    @break

                                    @default
                                        <span class="badge badge-warning">Menunggu Persetujuan</span>
                                    @break
                                @endswitch
                            </td>
                            <td class="py-4 px-6 action-cell">
                                @if ($lembur->status === 'Waiting' || empty($lembur->status))
                                    @if ($lembur->status_period == 'Open')
                                    <form class="form-validasi-lembur flex items-center justify-end gap-1.5"
                                        data-id="{{ $lembur->id }}">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $lembur->id }}">
                                        <input type="hidden" name="status_persetujuan" class="input-status-persetujuan"
                                            value="">

                                        <button type="button"
                                            onclick="submitValidasi(this, '{{ $lembur->id }}', 'Approved')"
                                            class="btn-approve p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors disabled:opacity-50"
                                            title="Setujui Lembur">
                                            <i class="fas fa-check w-4 h-4"></i> <span class="text-xs">Disetujui</span>
                                        </button>

                                        <button type="button"
                                            onclick="submitValidasi(this, '{{ $lembur->id }}', 'Rejected')"
                                            class="btn-reject p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors disabled:opacity-50"
                                            title="Tolak Lembur">
                                            <i class="fas fa-times w-4 h-4"></i> <span class="text-xs">Ditolak</span>
                                        </button>
                                    </form>
                                    @else
                                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200/70">
                                        <i class="fa-solid fa-circle-check text-emerald-500"></i>
                                        <span>Terkunci / Selesai</span>
                                    </div>
                                    @endif
                                @else
                                    <div class="text-slate-800 status-cell">
                                        <span class="badge badge-success"><i class="fas fa-check mr-2"></i> Valid</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
                                    <button onclick="openDetailModal(this)"
                                        class="text-white bg-gradient-to-r from-green-500 via-green-600 to-green-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 shadow-lg shadow-green-500/50 transition"
                                        aria-label="View Detail">
                                        <i class="fa-solid fa-eye text-xs"></i> Lihat
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div
            class="p-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div id="pagination-info">Menampilkan 1 sampai 10 dari data</div>
            <div class="flex items-center space-x-1" id="pagination-controls"></div>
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

        function handleDateRangeChange() {
            currentPage = 1;
            renderTable();
        }

        function clearDateRange() {
            document.getElementById('filter-tgl-mulai').value = '';
            document.getElementById('filter-tgl-akhir').value = '';
            currentPage = 1;
            renderTable();
        }

        function resetFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('filter-tgl-mulai').value = '';
            document.getElementById('filter-tgl-akhir').value = '';
            document.getElementById('filter-id').value = '';
            document.getElementById('filter-tanggal').value = '';
            document.getElementById('filter-nama').value = '';
            document.getElementById('filter-durasi').value = '';
            document.getElementById('filter-lembur').value = '';
            document.getElementById('filter-status').value = '';
            searchQuery = '';
            currentPage = 1;
            renderTable();
        }

        function renderTable() {
            const rows = Array.from(document.querySelectorAll('.data-row'));

            // Ambil nilai range tanggal (format YYYY-MM-DD dari input type="date")
            const tglMulai = document.getElementById('filter-tgl-mulai').value;
            const tglAkhir = document.getElementById('filter-tgl-akhir').value;

            // Ambil nilai dari kolom filter thead
            const fId = document.getElementById('filter-id').value.toLowerCase();
            const fTgl = document.getElementById('filter-tanggal').value.toLowerCase();
            const fNama = document.getElementById('filter-nama').value.toLowerCase();
            const fDurasi = document.getElementById('filter-durasi').value.toLowerCase();
            const fLembur = document.getElementById('filter-lembur').value.toLowerCase();
            const fStatus = document.getElementById('filter-status').value.toLowerCase();

            // 1. Filter rows
            const filteredRows = rows.filter(row => {
                const noId = (row.getAttribute('data-no-id') || '').toLowerCase();
                const rawTgl = (row.getAttribute('data-tgl-lembur') || '').trim();
                const tglNormalized = rawTgl.slice(0, 10); // YYYY-MM-DD
                const tgl = rawTgl.toLowerCase();
                const nama = (row.getAttribute('data-nama') || '').toLowerCase();
                const durasi = (row.getAttribute('data-durasi') || '').toLowerCase();
                const lembur = (row.getAttribute('data-lembur') || '').toLowerCase();
                const status = (row.getAttribute('data-status') || '').toLowerCase();

                // Cek range tanggal (jika diisi salah satu saja, tetap berjalan)
                let matchesDateRange = true;
                if (tglMulai && tglAkhir) {
                    if (tglMulai <= tglAkhir) {
                        matchesDateRange = Boolean(tglNormalized) && tglNormalized >= tglMulai && tglNormalized <=
                            tglAkhir;
                    } else {
                        // Jika user terbalik mengisi tanggal mulai > tanggal akhir
                        matchesDateRange = Boolean(tglNormalized) && tglNormalized >= tglAkhir && tglNormalized <=
                            tglMulai;
                    }
                } else if (tglMulai) {
                    matchesDateRange = Boolean(tglNormalized) && tglNormalized >= tglMulai;
                } else if (tglAkhir) {
                    matchesDateRange = Boolean(tglNormalized) && tglNormalized <= tglAkhir;
                }

                // Cek kecocokan pencarian global
                const matchesGlobal = !searchQuery || noId.includes(searchQuery) || tgl.includes(searchQuery) ||
                    nama.includes(searchQuery) || durasi.includes(searchQuery) || lembur.includes(searchQuery) ||
                    status.includes(searchQuery);

                // Cek kecocokan per kolom (thead filters)
                const matchesNoId = !fId || noId.includes(fId);
                const matchesTgl = !fTgl || tgl.includes(fTgl);
                const matchesNama = !fNama || nama.includes(fNama);
                const matchesDurasi = !fDurasi || durasi.includes(fDurasi);
                const matchesLembur = !fLembur || lembur.includes(fLembur);
                const matchesStatus = !fStatus || status === fStatus;

                return matchesDateRange && matchesGlobal && matchesNoId && matchesTgl && matchesNama &&
                    matchesDurasi && matchesLembur && matchesStatus;
            });

            // 2. Pagination calculation
            const totalPages = Math.ceil(filteredRows.length / perPage) || 1;
            if (currentPage > totalPages) currentPage = totalPages;

            const startIndex = (currentPage - 1) * perPage;
            const endIndex = startIndex + perPage;

            // 3. Hide / Show rows
            rows.forEach(row => row.style.display = 'none');
            const paginatedRows = filteredRows.slice(startIndex, endIndex);
            paginatedRows.forEach(row => row.style.display = '');

            // Empty state
            let emptyRow = document.getElementById('empty-row');
            if (filteredRows.length === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.id = 'empty-row';
                    emptyRow.innerHTML = `
            <td colspan="8" class="py-12 text-center text-slate-400">
                <i class="fa-solid fa-folder-open text-3xl mb-2 block"></i>
                Tidak ada data yang ditemukan.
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
                `Menampilkan ${startIndex + 1} sampai ${Math.min(endIndex, filteredRows.length)} dari ${filteredRows.length} data`;
            document.getElementById('pagination-info').textContent = infoText;

            // 5. Render Pagination Controls
            const paginationControls = document.getElementById('pagination-controls');
            paginationControls.innerHTML = '';

            // Previous Button
            const prevBtn = document.createElement('button');
            prevBtn.innerHTML = `<i class="fa-solid fa-chevron-left text-xs"></i>`;
            prevBtn.className =
                `px-3 py-2 rounded-xl border text-sm font-medium transition-all ${currentPage === 1 ? 'bg-slate-50 text-slate-300 border-slate-100 cursor-not-allowed' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'}`;
            prevBtn.disabled = currentPage === 1;
            prevBtn.onclick = () => changePage(currentPage - 1);
            paginationControls.appendChild(prevBtn);

            // Page Numbers
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                    const pageBtn = document.createElement('button');
                    pageBtn.textContent = i;
                    pageBtn.className =
                        `px-3.5 py-2 rounded-xl text-sm font-semibold transition-all ${i === currentPage ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'}`;
                    pageBtn.onclick = () => changePage(i);
                    paginationControls.appendChild(pageBtn);
                } else if (i === currentPage - 2 || i === currentPage + 2) {
                    const dots = document.createElement('span');
                    dots.textContent = '...';
                    dots.className = 'px-2 text-slate-400';
                    paginationControls.appendChild(dots);
                }
            }

            // Next Button
            const nextBtn = document.createElement('button');
            nextBtn.innerHTML = `<i class="fa-solid fa-chevron-right text-xs"></i>`;
            nextBtn.className =
                `px-3 py-2 rounded-xl border text-sm font-medium transition-all ${currentPage === totalPages || totalPages === 0 ? 'bg-slate-50 text-slate-300 border-slate-100 cursor-not-allowed' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'}`;
            nextBtn.disabled = currentPage === totalPages || totalPages === 0;
            nextBtn.onclick = () => changePage(currentPage + 1);
            paginationControls.appendChild(nextBtn);
        }
    </script>
    <script>
        // ==========================================
        // DETAIL MODAL LEMBUR
        // ==========================================

        function openDetailModal(button) {

            // Ambil baris data yang diklik
            const row = button.closest('.data-row');

            if (!row) return;

            // Ambil data dari atribut HTML
            const data = row.dataset;

            // Isi informasi modal
            document.getElementById('detail-kode').textContent =
                data.kodeLembur || '-';

            document.getElementById('detail-nama').textContent =
                data.nama || '-';

            document.getElementById('detail-jabatan').textContent =
                data.jabatan || '-';

            document.getElementById('detail-unit').textContent =
                data.unitKerja || '-';

            document.getElementById('detail-tanggal').textContent =
                data.tanggalFormat || '-';

            document.getElementById('detail-mulai').textContent =
                data.jamMulai || '-';

            document.getElementById('detail-berakhir').textContent =
                data.jamBerakhir || '-';

            document.getElementById('detail-durasi').textContent =
                data.durasi || '-';

            document.getElementById('detail-keterangan').textContent =
                data.lembur || '-';

            // Status pengajuan
            const statusElement = document.getElementById('detail-status');

            const statusConfig = {
                'Approved': {
                    label: 'Disetujui',
                    class: 'bg-emerald-100 text-emerald-700'
                },
                'Rejected': {
                    label: 'Ditolak',
                    class: 'bg-rose-100 text-rose-700'
                },
                'Waiting': {
                    label: 'Menunggu Persetujuan',
                    class: 'bg-amber-100 text-amber-700'
                }
            };

            const status = statusConfig[data.status] || statusConfig['Waiting'];

            statusElement.textContent = status.label;
            statusElement.className =
                'px-4 py-2 rounded-xl text-xs font-bold ' + status.class;

            // Tampilkan modal
            const modal = document.getElementById('detailModal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // Nonaktifkan scroll halaman
            document.body.classList.add('overflow-hidden');
        }

        // Tutup modal
        function closeDetailModal() {

            const modal = document.getElementById('detailModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');

            document.body.classList.remove('overflow-hidden');
        }

        // Tutup menggunakan tombol ESC
        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {
                closeDetailModal();
            }

        });
    </script>
    <script>
        const STATUS_BADGE_MAP = {
            'Approved': '<span class="badge badge-success">Disetujui</span>',
            'Rejected': '<span class="badge badge-danger">Ditolak</span>',
            'Waiting': '<span class="badge badge-warning">Menunggu Persetujuan</span>'
        };

        function submitValidasi(buttonEl, id, statusPersetujuan) {
            const form = buttonEl.closest('form.form-validasi-lembur');
            const row = document.getElementById(`lembur-row-${id}`) || buttonEl.closest('tr.data-row');
            if (!form || !row) return;

            const statusInput = form.querySelector('.input-status-persetujuan');
            if (statusInput) {
                statusInput.value = statusPersetujuan;
            }

            const actionButtons = form.querySelectorAll('button');
            const originalHtml = buttonEl.innerHTML;
            const labelAksi = statusPersetujuan === 'Approved' ? 'menyetujui' : 'menolak';

            Swal.fire({
                title: 'Konfirmasi Validasi',
                text: `Yakin ingin ${labelAksi} pengajuan lembur ini?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Proses',
                cancelButtonText: 'Batal',
                confirmButtonColor: statusPersetujuan === 'Approved' ? '#059669' : '#e11d48'
            }).then((result) => {
                if (!result.isConfirmed) return;

                actionButtons.forEach(btn => btn.disabled = true);
                buttonEl.innerHTML = '<i class="fas fa-spinner fa-spin w-4 h-4"></i>';

                $.ajax({
                    url: "{{ route('b_lembur.validasi') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id,
                        status_persetujuan: statusPersetujuan
                    },
                    success: function(response) {
                        const newStatus = response.status || statusPersetujuan;

                        // 1. Update atribut data-status untuk filter & modal detail
                        row.setAttribute('data-status', newStatus);
                        row.dataset.status = newStatus;

                        // 2. Update badge status secara realtime
                        const statusCell = row.querySelector('.status-cell');
                        if (statusCell && STATUS_BADGE_MAP[newStatus]) {
                            statusCell.innerHTML = STATUS_BADGE_MAP[newStatus];
                        }

                        // 3. Hilangkan tombol aksi pada baris ini setelah aksi dipilih
                        const actionCell = row.querySelector('.action-cell');
                        if (actionCell) {
                            actionCell.innerHTML =
                                '<span class="badge badge-success"><i class="fas fa-check mr-2"></i> Valid</span>';
                        }

                        // 4. Re-render tabel agar filter status aktif tetap sinkron
                        if (typeof renderTable === 'function') {
                            renderTable();
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message || 'Status lembur berhasil diperbarui.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON?.message || xhr.responseText ||
                            'Terjadi kesalahan saat menyimpan status.';
                        buttonEl.innerHTML = originalHtml;
                        actionButtons.forEach(btn => btn.disabled = false);

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: msg
                        });
                    }
                });
            });
        }
    </script>
@endsection
