@extends('layouts.backend.v2.app')
@section('title')
    Izin Keluar Masuk
@endsection
@section('content')
    <!-- Page Header -->
    <div class="page-header animate-slideInUp">
        <div>
            <div class="breadcrumb"><a href="{{ route('v2.dashboard') }}">Dashboard</a><span class="sep">/</span><span
                    class="current">Izin Keluar Masuk</span></div>
            <h1 class="page-title">Izin Keluar Masuk</h1>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-secondary" aria-label="Export products" onclick="Toast.info('Exporting data...','Export')">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="17 8 12 3 7 8" />
                    <line x1="12" y1="3" x2="12" y2="15" />
                </svg>
                Export
            </button>
            <a href="#" class="btn btn-primary" aria-label="Add new permit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Tambah Baru
            </a>
        </div>
    </div>
    <section class="page-section" aria-label="Permit statistics">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            <div class="stat-card animate-slideInUp stagger-1">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-info">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        </svg>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Karyawan</div>
                    <div class="stat-value">15</div>
                </div>
            </div>
            <div class="stat-card animate-slideInUp stagger-2">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-success">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Approved</div>
                    <div class="stat-value text-[var(--primary)]">11</div>
                </div>
            </div>
            <div class="stat-card animate-slideInUp stagger-3">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-warning">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                            <line x1="12" y1="9" x2="12" y2="13" />
                            <line x1="12" y1="17" x2="12.01" y2="17" />
                        </svg>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Menunggu</div>
                    <div class="stat-value text-[var(--warning)]">3</div>
                </div>
            </div>
            <div class="stat-card animate-slideInUp stagger-4">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-danger">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Ditolak</div>
                    <div class="stat-value text-[var(--danger)]">1</div>
                </div>
            </div>
        </div>
    </section>

    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <!-- Search Input -->
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </span>
                <input type="text" id="search-input" oninput="handleSearch()"
                    placeholder="Cari nama, jabatan, atau unit kerja..."
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>

            <!-- Per Page Dropdown -->
            <div class="flex items-center space-x-2 text-sm text-slate-500 w-full sm:w-auto justify-end">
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
                        <th class="py-3.5 px-6">Tanggal Buat</th>
                        <th class="py-3.5 px-6">Nama</th>
                        <th class="py-3.5 px-6">Jabatan</th>
                        <th class="py-3.5 px-6">Unit Kerja</th>
                        <th class="py-3.5 px-6">Kategori Izin</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-slate-100 text-sm">
                    @foreach ($ijinKeluarMasuks as $ijinKeluarMasuk)
                        <tr class="hover:bg-slate-50/80 transition-colors data-row"
                            data-id="{{ $ijinKeluarMasuk->no . '-' . $ijinKeluarMasuk->created_at->format('Ymd') }}"
                            data-created-at="{{ $ijinKeluarMasuk->created_at->format('Y-m-d H:i:s') }}"
                            data-nama="{{ $ijinKeluarMasuk->nama }}" data-jabatan="{{ $ijinKeluarMasuk->jabatan }}"
                            data-unit-kerja="{{ $ijinKeluarMasuk->unit_kerja }}"
                            data-kategori-izin="{{ $ijinKeluarMasuk->jenis_izin }}">
                            <td class="py-4 px-6 text-slate-800">
                                {{ $ijinKeluarMasuk->no . '-' . $ijinKeluarMasuk->created_at->format('Ymd') }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $ijinKeluarMasuk->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td class="py-4 px-6 text-slate-800">{{ $ijinKeluarMasuk->nama }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $ijinKeluarMasuk->jabatan }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $ijinKeluarMasuk->unit_kerja }}</td>
                            <td class="py-4 px-6 text-slate-800">
                                @switch($ijinKeluarMasuk->kategori_izin)
                                    @case('TL')
                                        Terlambat
                                    @break

                                    @case('KL')
                                        Keluar Masuk
                                    @break

                                    @case('PA')
                                        Pulang Awal
                                    @break

                                    @default
                                @endswitch
                            </td>
                            <td class="py-4 px-6 text-slate-800">
                                @switch($ijinKeluarMasuk->status)
                                    @case('Waiting')
                                        <span class="badge badge-warning">Menunggu Persetujuan</span>
                                    @break

                                    @case('Approved')
                                        @switch($ijinKeluarMasuk->kategori_izin)
                                            @case('TL')
                                                @php
                                                    $jam_kerja = \Carbon\Carbon::create($ijinKeluarMasuk->jam_kerja);
                                                    $jam_datang = \Carbon\Carbon::create($ijinKeluarMasuk->jam_datang);
                                                @endphp
                                                <span class="badge badge-success">Disetujui</span>
                                                <span
                                                    class="badge badge-danger">{{ 'Terlambat : ' . $jam_datang->diffForHumans($jam_kerja, true) }}</span>
                                            @break

                                            @case('KL')
                                                @if (empty($ijinKeluarMasuk->jam_datang))
                                                    <span class="badge badge-success">Disetujui</span>
                                                    <span class="badge badge-info">On Going</span>
                                                @else
                                                    @php
                                                        $jrk =
                                                            $ijinKeluarMasuk->created_at->format('Y-m-d') .
                                                            ' ' .
                                                            $ijinKeluarMasuk->jam_rencana_keluar;
                                                        $jia =
                                                            $ijinKeluarMasuk->created_at->format('Y-m-d') .
                                                            ' ' .
                                                            $ijinKeluarMasuk->jam_istirahat_awal;
                                                        $jim =
                                                            $ijinKeluarMasuk->created_at->format('Y-m-d') .
                                                            ' ' .
                                                            $ijinKeluarMasuk->jam_istirahat_selesai;
                                                        $jd =
                                                            $ijinKeluarMasuk->created_at->format('Y-m-d') .
                                                            ' ' .
                                                            $ijinKeluarMasuk->jam_datang;

                                                        $hasil_perhitungan =
                                                            strtotime($jia) -
                                                            strtotime($jrk) +
                                                            (strtotime($jd) - strtotime($jim));
                                                    @endphp
                                                    @if ($hasil_perhitungan < 60)
                                                        @php
                                                            $color_notif = 'success';
                                                        @endphp
                                                        <span class="badge badge-{{ $color_notif }}">Disetujui</span>
                                                    @else
                                                        @if ($ijinKeluarMasuk->status_jam_istirahat == 'Ya')
                                                            @php
                                                                $data_hasil = $hasil_perhitungan;
                                                            @endphp
                                                            @if ($data_hasil > 0 and $data_hasil < 60)
                                                                @php
                                                                    $lama = number_format($data_hasil, 2) . ' detik';
                                                                    $color_notif = 'success';
                                                                    $notif_message = 'Durasi';
                                                                @endphp
                                                                <span class="badge badge-{{ $color_notif }}">Disetujui</span>
                                                                <span
                                                                    class="badge badge-{{ $color_notif }}">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @endif
                                                            @if ($data_hasil > 60 and $data_hasil < 3600)
                                                                @php
                                                                    $detik = fmod($data_hasil, 60);
                                                                    $menit = $data_hasil - $detik;
                                                                    $menit = $menit / 60;
                                                                    $lama = $menit . ' menit ';
                                                                    $color_notif = 'danger';
                                                                    $notif_message = 'Over Durasi';
                                                                @endphp
                                                                <span class="badge badge-success">Disetujui</span>
                                                                <span
                                                                    class="badge badge-{{ $color_notif }}">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @elseif($data_hasil > 3600)
                                                                @php
                                                                    $detik = fmod($data_hasil, 60);
                                                                    $tempmenit = ($data_hasil - $detik) / 60;
                                                                    $menit = fmod($tempmenit, 60);
                                                                    $jam = ($tempmenit - $menit) / 60;
                                                                    $lama = $jam . ' jam ' . $menit . ' menit ';
                                                                    $color_notif = 'danger';
                                                                    $notif_message = 'Over Durasi';
                                                                @endphp
                                                                <span class="badge badge-{{ $color_notif }}">Disetujui</span>
                                                                <span
                                                                    class="badge badge-{{ $color_notif }}">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @endif
                                                        @elseif($ijinKeluarMasuk->status_jam_istirahat == 'Tidak')
                                                            @php
                                                                $hasil_perhitungan = strtotime($jd) - strtotime($jrk);
                                                                $data_hasil = $hasil_perhitungan;
                                                            @endphp
                                                            @if ($data_hasil > 0 and $data_hasil < 60)
                                                                @php
                                                                    $lama = number_format($data_hasil, 2) . ' detik';
                                                                    $notif_message = 'Durasi';
                                                                @endphp
                                                                <span class="badge badge-success">Disetujui</span>
                                                                <span
                                                                    class="badge badge-success">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @elseif($data_hasil > 60 and $data_hasil < 3600)
                                                                @php
                                                                    $detik = fmod($data_hasil, 60);
                                                                    $menit = $data_hasil - $detik;
                                                                    $menit = $menit / 60;
                                                                    $lama = $menit . ' menit ';
                                                                    $notif_message = 'Over Durasi';
                                                                @endphp
                                                                <span class="badge badge-success">Disetujui</span>
                                                                <span
                                                                    class="badge badge-success">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @elseif($data_hasil > 3600)
                                                                @php
                                                                    $detik = fmod($data_hasil, 60);
                                                                    $tempmenit = ($data_hasil - $detik) / 60;
                                                                    $menit = fmod($tempmenit, 60);
                                                                    $jam = ($tempmenit - $menit) / 60;
                                                                    $lama = $jam . ' jam ' . $menit . ' menit ';
                                                                    $notif_message = 'Over Durasi';
                                                                @endphp
                                                                <span class="badge badge-success">Disetujui</span>
                                                                <span
                                                                    class="badge badge-success">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @else
                                                                <span class="badge badge-success">Disetujui</span>
                                                            @endif
                                                        @endif
                                                    @endif
                                                @endif
                                            @break

                                            @case('PA')
                                                @php
                                                    $pulangAwal = \Carbon\Carbon::create(
                                                        $ijinKeluarMasuk->jam_rencana_keluar,
                                                    )->format('H:i');
                                                @endphp
                                                <span class="badge badge-success">Disetujui</span>
                                                <span class="badge badge-success">{{ 'Pulang Awal : ' . $pulangAwal }}</span>
                                            @break

                                            @case('Rejected')
                                                <span class="badge badge-danger">Ditolak</span>
                                            @break

                                            @default
                                        @endswitch
                                    @break

                                    @default
                                @endswitch
                            </td>
                            <!-- Added missing Action column TD -->
                            <td class="py-4 px-6 text-center">
                                <button
                                    onclick="viewDetail(
                                    '{{ $ijinKeluarMasuk->no . '-' . $ijinKeluarMasuk->created_at->format('Ymd') }}',
                                    '{{ $ijinKeluarMasuk->created_at->format('Y-m-d H:i:s') ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->nama ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->jabatan ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->unit_kerja ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->keperluan ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->jam_kerja ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->jam_istirahat_awal ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->jam_istirahat_selesai ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->jam_datang ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->kategori_izin ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->jenis_izin ?? '-' }}',
                                    '{{ $ijinKeluarMasuk->status ?? '-' }}'
                                )"
                                    class="p-3 bg-violet-500 hover:bg-violet-400 text-slate-50 rounded-xl transition-all"
                                    aria-label="View Detail">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </button>
                                @if ($ijinKeluarMasuk->status == 'Approved')
                                    @switch($ijinKeluarMasuk->kategori_izin)
                                        @case('TL')
                                            @if (empty($ijinKeluarMasuk->jam_datang))
                                                <button
                                                    onclick="inputJamDatang(
                                                '{{ $ijinKeluarMasuk->id }}',
                                                )"
                                                    class="p-3 bg-violet-500 hover:bg-violet-400 text-slate-50 rounded-xl transition-all">Input
                                                    Jam Datang</button>
                                            @endif
                                        @break

                                        @case('KL')
                                            @if (empty($ijinKeluarMasuk->jam_datang))
                                                @if (auth()->user()->getRoleNames()[0] == 'Satpam' || auth()->user()->getRoleNames()[0] == 'Administrator')
                                                    <button
                                                        onclick="inputJamDatang(
                                                '{{ $ijinKeluarMasuk->id }}',
                                                '{{ $ijinKeluarMasuk->created_at->format('Y-m-d H:i:s') ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->nik ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->nama ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->jabatan ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->unit_kerja ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->keperluan ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->jam_kerja ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->jam_istirahat_awal ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->jam_istirahat_selesai ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->jam_datang ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->kategori_izin ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->jenis_izin ?? '-' }}',
                                                '{{ $ijinKeluarMasuk->status ?? '-' }}'
                                                )"
                                                        class="p-3 bg-cyan-500 hover:bg-slate-400 text-slate-50 rounded-xl transition-all"><i
                                                            class="fa-solid fa-plus text-xs"></i> Input Jam Datang</button>
                                                @endif
                                            @endif
                                        @break

                                        @default
                                    @endswitch
                                @endif
                                <a href="{{ route('b_ijin_keluar_masuk.detail', ['id' => $ijinKeluarMasuk->id]) }}"
                                    class="p-3 bg-blue-500 hover:bg-blue-400 text-slate-50 rounded-xl transition-all"><i
                                        class="fa-solid fa-print text-xs"></i> Cetak Surat</a>
                                <a href="{{ route('b_ijin_keluar_masuk.detail', ['id' => $ijinKeluarMasuk->id]) }}"
                                    class="p-3 bg-green-700 hover:bg-green-600 text-slate-50 rounded-xl transition-all"><i
                                        class="fa-solid fa-envelope text-xs"></i> Kirim Email</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div
            class="p-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div id="pagination-info">
                Menampilkan 1 sampai 10 dari data
            </div>

            <!-- Pagination Buttons -->
            <div class="flex items-center space-x-1" id="pagination-controls">
                <!-- Dynamic Pagination Buttons -->
            </div>
        </div>

    </div>
@endsection
@section('js')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        let currentPage = 1;
        let perPage = 10;
        let searchQuery = "";

        // Initialize on window load
        window.onload = function() {
            renderTable();
        };

        function handleSearch() {
            searchQuery = document.getElementById('search-input').value.toLowerCase();
            currentPage = 1; // Reset to first page on search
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

        function renderTable() {
            const rows = Array.from(document.querySelectorAll('.data-row'));

            // 1. Filter rows based on search query (Converted all attributes to lowercase to avoid case-sensitivity issues)
            const filteredRows = rows.filter(row => {
                const id_keluar_masuk = (row.getAttribute('data-id') || '').toLowerCase();
                const created_at_keluar_masuk = (row.getAttribute('data-created-at') || '').toLowerCase();
                const nama_keluar_masuk = (row.getAttribute('data-nama') || '').toLowerCase();
                const jabatan_keluar_masuk = (row.getAttribute('data-jabatan') || '').toLowerCase();
                const unit_kerja_keluar_masuk = (row.getAttribute('data-unit-kerja') || '').toLowerCase();
                const kategori_izin_keluar_masuk = (row.getAttribute('data-kategori-izin') || '').toLowerCase();

                return id_keluar_masuk.includes(searchQuery) ||
                    created_at_keluar_masuk.includes(searchQuery) ||
                    nama_keluar_masuk.includes(searchQuery) ||
                    jabatan_keluar_masuk.includes(searchQuery) ||
                    unit_kerja_keluar_masuk.includes(searchQuery) ||
                    kategori_izin_keluar_masuk.includes(searchQuery);
            });

            // 2. Pagination calculation
            const totalPages = Math.ceil(filteredRows.length / perPage) || 1;
            if (currentPage > totalPages) currentPage = totalPages;

            const startIndex = (currentPage - 1) * perPage;
            const endIndex = startIndex + perPage;

            // 3. Hide all rows first, then show only paginated filtered rows
            rows.forEach(row => row.style.display = 'none');

            const paginatedRows = filteredRows.slice(startIndex, endIndex);
            paginatedRows.forEach(row => row.style.display = '');

            // Handle empty state row if needed (Colspan updated to 8 matching the table columns)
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

        function viewDetail(
            id,
            date,
            name,
            jabatan,
            unit_kerja,
            keperluan,
            jam_masuk,
            jam_istirahat_awal,
            jam_istirahat_selesai,
            jam_datang,
            kategori_izin,
            jenis_izin,
            status
        ) {
            const existingModal = document.getElementById('custom-modal');
            if (existingModal) existingModal.remove();

            const modal = document.createElement('div');
            modal.id = 'custom-modal';
            modal.className = 'fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 z-50';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-6 max-w-sm w-full shadow-2xl border border-slate-100 text-center space-y-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto text-xl">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-base mb-4">Detail Izin Keluar Masuk</h3>
                        <table class="table-fixed text-left">
                            <tbody>
                                <tr>
                                    <td class="font-bold text-sm w-36">ID</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${id}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Tanggal Pengajuan</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${date}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Nama</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${name}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Jabatan</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${jabatan}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Unit Kerja</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${unit_kerja}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Jenis Izin</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${jenis_izin}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Keperluan</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${keperluan}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Jam Masuk</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${jam_masuk}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Jam Mulai Istirahat</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${jam_istirahat_awal}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Jam Selesai Istirahat</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${jam_istirahat_selesai}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Jam Datang</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${jam_datang}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold text-sm">Status</td>
                                    <td>:</td>
                                    <td class="text-sm pl-2">${status}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button onclick="document.getElementById('custom-modal').remove()" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm transition-all shadow-md shadow-blue-500/20">
                        Tutup
                    </button>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function inputJamDatang(
            id,
            date,
            nik,
            name,
            jabatan,
            unit_kerja,
            keperluan,
            jam_masuk,
            jam_istirahat_awal,
            jam_istirahat_selesai,
            jam_datang,
            kategori_izin,
            jenis_izin,
            status
        ) {
            const existingModal = document.getElementById('custom-modal');
            if (existingModal) existingModal.remove();

            const modal = document.createElement('div');
            modal.id = 'custom-modal';
            modal.className = 'fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 z-50';

            modal.innerHTML = `
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 text-center space-y-4">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto text-xl">
                <i class="fa-solid fa-circle-info"></i>
            </div>
                <form id="form-update" action="{{ route('b_ijin_keluar_masuk.b_input_jam_datang_update') }}" method="post" onsubmit="submitJamDatangForm(event)" enctype="multipart/form-data">
                    @csrf
                <div>
                    <h3 class="font-bold text-slate-800 text-base mb-4">Input Jam Datang</h3>
                    <input type="hidden" name="detail_jam_datang_id" value="${id}">
                    <table class="table-fixed text-left">
                        <tbody>
                            <tr>
                                <td class="font-bold text-sm w-40 py-1">Tanggal</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${date || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">NIK</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${nik || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Nama</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${name || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Jabatan</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${jabatan || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Unit Kerja</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${unit_kerja || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Jenis Izin</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${jenis_izin || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Keperluan</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${keperluan || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Jam Masuk</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${jam_masuk || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Jam Mulai Istirahat</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${jam_istirahat_awal || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Jam Selesai Istirahat</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${jam_istirahat_selesai || '-'}</td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Jam Datang</td>
                                <td>:</td>
                                <td class="text-sm pl-2">
                                    <input type="time" name="detail_jam_datang" value="${jam_datang || ''}" class="form-input w-full text-[15px] px-2 py-1 border rounded-lg border-slate-300" required>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-bold text-sm py-1">Status</td>
                                <td>:</td>
                                <td class="text-sm pl-2">${status || '-'}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl text-sm transition-all shadow-md shadow-green-500/20">
                        Submit
                    </button>
                    <button type="button" onclick="document.getElementById('custom-modal').remove()" class="flex-1 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold rounded-xl transition-all">
                        Tutup
                    </button>
                </div>
                </form>
        </div>
    `;
            document.body.appendChild(modal);
        }
    </script>
    <script>
        // $('#form-update').submit(function(e) {
        //     e.preventDefault();
        //     let formData = new FormData(this);
        //     $('#image-input-error').text('');
        //     $.ajax({
        //         type: 'POST',
        //         url: "{{ route('b_ijin_keluar_masuk.b_input_jam_datang_update') }}",
        //         data: formData,
        //         contentType: false,
        //         processData: false,
        //         beforeSend: function() {
        //             Swal.fire({
        //                 icon: 'info',
        //                 title: 'Waiting',
        //                 text: 'Sedang Proses'
        //             });
        //         },
        //         success: (result) => {
        //             if (result.success != false) {
        //                 // alert(result.message_title+" - "+result.message_content);
        //                 // Swal.fire({
        //                 //     icon: 'success',
        //                 //     title: result.message_title,
        //                 //     text: result.message_content
        //                 // });
        //                 // table.ajax.reload();
        //                 alert(result.message_title, result.message_content);
        //             } else {
        //                 // alert(result.success+" - "+JSON.stringify(result.error));
        //                 // Swal.fire({
        //                 //     icon: 'error',
        //                 //     title: result.success,
        //                 //     text: result.error
        //                 // });
        //                 alert(result.success);
        //             }
        //         },
        //         error: function(request, status, error) {
        //             alert("Error - " + error);
        //             // Swal.fire({
        //             //     icon: 'error',
        //             //     title: 'Error',
        //             //     text: error
        //             // });
        //         }
        //     });
        // });

        // Fungsi Helper Toast Notification dengan Tailwind CSS
        function showToast(message, type = 'success') {
            // Cari kontainer toast, jika belum ada buat kontainer baru
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'fixed top-5 right-5 z-50 flex flex-col gap-2 max-w-xs w-full pointer-events-none';
                document.body.appendChild(container);
            }

            // Tentukan warna berdasarkan tipe notification
            const isSuccess = type === 'success';
            const bgColor = isSuccess ? 'bg-emerald-600' : 'bg-red-600';
            const icon = isSuccess
                ? `<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`
                : `<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`;

            // Buat elemen Toast
            const toast = document.createElement('div');
            toast.className = `flex items-center gap-3 p-4 rounded-lg shadow-lg text-white ${bgColor} transition-all duration-300 transform opacity-0 translate-y-[-10px] pointer-events-auto`;
            toast.innerHTML = `
                <div class="flex-shrink-0">${icon}</div>
                <div class="text-sm font-medium flex-1">${message}</div>
                <button type="button" class="text-white opacity-70 hover:opacity-100 transition-opacity" onclick="this.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            `;

            container.appendChild(toast);

            // Animasikan masuk (Fade-in & slide down)
            requestAnimationFrame(() => {
                toast.classList.remove('opacity-0', 'translate-y-[-10px]');
                toast.classList.add('opacity-100', 'translate-y-0');
            });

            // Otomatis hilangkan toast setelah 3.5 detik
            setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-[-10px]');
                toast.addEventListener('transitionend', () => toast.remove());
            }, 3500);
        }

        function submitJamDatangForm(event) {
            event.preventDefault(); // Mencegah form melakukan reload halaman secara default

            const form = event.target;
            const formData = new FormData(form);

            // Ambil CSRF Token dari tag <meta> HTML
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            if (!csrfToken) {
                showToast('CSRF token tidak ditemukan di halaman!', 'error');
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Menyimpan...';

            // Kirim data menggunakan Fetch API
            fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw new Error(data.message || 'Terjadi kesalahan pada server.');
                    }
                    return data;
                })
                .then(data => {
                    // Tampilkan toast notification sukses
                    showToast(data.message || 'Data berhasil disimpan!', 'success');

                    const modal = document.getElementById('custom-modal');
                    if (modal) modal.remove();

                    // Muat ulang halaman atau perbarui tabel data Anda di sini
                    // location.reload();
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Tampilkan toast notification error
                    showToast(error.message || 'Gagal menyimpan data.', 'error');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                });
        }
    </script>
@endsection
