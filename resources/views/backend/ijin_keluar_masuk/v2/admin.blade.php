@extends('layouts.backend.v2.app')
@section('title')
    Izin Keluar Masuk
@endsection
@section('content')
    <div class="page-header animate-slideInUp mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="breadcrumb flex items-center gap-2 text-xs font-medium text-slate-500 mb-1">
                <a href="{{ route('v2.dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <span class="sep text-slate-300">/</span>
                <span class="current text-blue-600 font-semibold">Izin Keluar Masuk</span>
            </div>
            <div class="flex items-center gap-3">
                <div
                    class="p-2.5 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-xl shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h1 class="page-title text-2xl font-bold text-slate-800 tracking-tight">Izin Keluar Masuk</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola siklus absensi karyawan dan validasi status absensi
                        karyawan.</p>
                </div>
            </div>
        </div>
        <div class="page-header-actions">
            <button type="button" onclick="window.location.href='{{ route('b_ijinKeluarMasukPeriod') }}'"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer">
                <i class="fas fa-angle-left"></i>
                <span>Back</span>
            </button>
        </div>
    </div>
    <section class="page-section" aria-label="Permit statistics">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            <div class="stat-card animate-slideInUp stagger-1">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-info">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin</div>
                    <div class="stat-value">{{ empty($totalIzinKeluarMasuk->total_keseluruhan) ? 0 : $totalIzinKeluarMasuk->total_keseluruhan }}</div>
                </div>
            </div>
            <div class="stat-card animate-slideInUp stagger-2">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-success">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Pulang Awal</div>
                    <div class="stat-value text-[var(--primary)]">{{ empty($totalIzinKeluarMasuk->total_pulang_awal) ? 0 : $totalIzinKeluarMasuk->total_pulang_awal }}</div>
                </div>
            </div>
            <div class="stat-card animate-slideInUp stagger-3">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-warning">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Keluar Masuk</div>
                    <div class="stat-value text-[var(--warning)]">{{ empty($totalIzinKeluarMasuk->total_keluar_masuk) ? 0 : $totalIzinKeluarMasuk->total_keluar_masuk }}</div>
                </div>
            </div>
            <div class="stat-card animate-slideInUp stagger-4">
                <div class="stat-card-header">
                    <div class="stat-card-icon icon-bg-danger">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-label">Total Izin Terlambat</div>
                    <div class="stat-value text-[var(--danger)]">{{ empty($totalIzinKeluarMasuk->total_terlambat) ? 0 : $totalIzinKeluarMasuk->total_terlambat }}</div>
                </div>
            </div>
        </div>
    </section>

    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <!-- Search Input Global -->
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </span>
                <input type="text" id="search-input" oninput="handleSearch()" placeholder="Cari global semua kolom..."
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
                    <!-- Judul Kolom -->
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
                    <!-- Baris Filter Kolom di dalam THEAD -->
                    <tr class="bg-slate-100/70 border-b border-slate-200 text-xs">
                        <th class="py-2 px-4">
                            <input type="text" id="filter-id" oninput="renderTable()" placeholder="Filter ID..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-tanggal" oninput="renderTable()"
                                placeholder="Filter Tgl..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-nama" oninput="renderTable()" placeholder="Filter Nama..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-jabatan" oninput="renderTable()"
                                placeholder="Filter Jabatan..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-unit" oninput="renderTable()" placeholder="Filter Unit..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <select id="filter-kategori" onchange="renderTable()"
                                class="w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">Semua Kategori</option>
                                <option value="TL">Terlambat</option>
                                <option value="KL">Keluar Masuk</option>
                                <option value="PA">Pulang Awal</option>
                            </select>
                        </th>
                        <th class="py-2 px-4">
                            <select id="filter-status" onchange="renderTable()"
                                class="w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">Semua Status</option>
                                <option value="Waiting">Menunggu</option>
                                <option value="Approved">Disetujui</option>
                                <option value="Rejected">Ditolak</option>
                            </select>
                        </th>
                        <th class="py-2 px-4 text-center">
                            <button onclick="resetFilters()" title="Reset Semua Filter"
                                class="px-2.5 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-xs transition-all">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-slate-100 text-sm">
                    @foreach ($ijinKeluarMasuks as $ijinKeluarMasuk)
                        <tr class="hover:bg-slate-50/80 transition-colors data-row"
                            data-id="{{ $ijinKeluarMasuk->no . '-' . $ijinKeluarMasuk->created_at->format('Ymd') }}"
                            data-created-at="{{ $ijinKeluarMasuk->created_at->format('Y-m-d H:i:s') }}"
                            data-nama="{{ $ijinKeluarMasuk->nama }}" data-jabatan="{{ $ijinKeluarMasuk->jabatan }}"
                            data-unit-kerja="{{ $ijinKeluarMasuk->unit_kerja }}"
                            data-kategori-izin="{{ $ijinKeluarMasuk->kategori_izin }}"
                            data-status="{{ $ijinKeluarMasuk->status }}">

                            <td class="py-4 px-6 text-slate-800">
                                {{ $ijinKeluarMasuk->no . '-' . $ijinKeluarMasuk->created_at->format('Ymd') }}
                            </td>
                            <td class="py-4 px-6 text-slate-800">
                                {{ $ijinKeluarMasuk->created_at->format('Y-m-d H:i:s') }}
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
                                                        <span class="badge badge-success">Disetujui</span>
                                                    @else
                                                        @if ($ijinKeluarMasuk->status_jam_istirahat == 'Ya')
                                                            @php $data_hasil = $hasil_perhitungan; @endphp
                                                            @if ($data_hasil > 0 && $data_hasil < 60)
                                                                @php
                                                                    $lama = number_format($data_hasil, 2) . ' detik';
                                                                    $color_notif = 'success';
                                                                    $notif_message = 'Durasi';
                                                                @endphp
                                                                <span class="badge badge-success">Disetujui</span>
                                                                <span
                                                                    class="badge badge-{{ $color_notif }}">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @elseif ($data_hasil > 60 && $data_hasil < 3600)
                                                                @php
                                                                    $detik = fmod($data_hasil, 60);
                                                                    $menit = ($data_hasil - $detik) / 60;
                                                                    $lama = $menit . ' menit ';
                                                                    $color_notif = 'danger';
                                                                    $notif_message = 'Over Durasi';
                                                                @endphp
                                                                <span class="badge badge-success">Disetujui</span>
                                                                <span
                                                                    class="badge badge-{{ $color_notif }}">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @elseif ($data_hasil > 3600)
                                                                @php
                                                                    $detik = fmod($data_hasil, 60);
                                                                    $tempmenit = ($data_hasil - $detik) / 60;
                                                                    $menit = fmod($tempmenit, 60);
                                                                    $jam = ($tempmenit - $menit) / 60;
                                                                    $lama = $jam . ' jam ' . $menit . ' menit ';
                                                                    $color_notif = 'danger';
                                                                    $notif_message = 'Over Durasi';
                                                                @endphp
                                                                <span class="badge badge-success">Disetujui</span>
                                                                <span
                                                                    class="badge badge-{{ $color_notif }}">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @endif
                                                        @elseif ($ijinKeluarMasuk->status_jam_istirahat == 'Tidak')
                                                            @php
                                                                $data_hasil = strtotime($jd) - strtotime($jrk);
                                                            @endphp
                                                            @if ($data_hasil > 0 && $data_hasil < 60)
                                                                @php
                                                                    $lama = number_format($data_hasil, 2) . ' detik';
                                                                    $notif_message = 'Durasi';
                                                                @endphp
                                                                <span class="badge badge-success">Disetujui</span>
                                                                <span
                                                                    class="badge badge-success">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @elseif ($data_hasil > 60 && $data_hasil < 3600)
                                                                @php
                                                                    $detik = fmod($data_hasil, 60);
                                                                    $menit = ($data_hasil - $detik) / 60;
                                                                    $lama = $menit . ' menit ';
                                                                    $notif_message = 'Over Durasi';
                                                                @endphp
                                                                <span class="badge badge-success">Disetujui</span>
                                                                <span
                                                                    class="badge badge-success">{{ $notif_message . ' : ' . $lama }}</span>
                                                            @elseif ($data_hasil > 3600)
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

                                            @default
                                        @endswitch
                                    @break

                                    @case('Rejected')
                                        <span class="badge badge-danger">Ditolak</span>
                                    @break

                                    @default
                                @endswitch
                            </td>

                            <!-- Bagian Tombol Aksi yang Dibuat Button Group -->
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
                                    <!-- Tombol View -->
                                    <button
                                        onclick="window.location.href='{{ route('b_ijin_keluar_masuk.detail', ['id' => $ijinKeluarMasuk->id]) }}'"
                                        class="text-white bg-gradient-to-r from-green-500 via-green-600 to-green-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 shadow-lg shadow-green-500/50 transition"
                                        aria-label="View Detail">
                                        <i class="fa-solid fa-eye text-xs"></i> Lihat
                                    </button>

                                    <!-- Tombol Validasi -->
                                    @if ($ijinKeluarMasuk->status == 'Waiting')
                                        <button
                                            onclick="window.location.href='{{ route('b_ijin_keluar_masuk.b_validasi', ['id' => $ijinKeluarMasuk->id]) }}'"
                                            class="text-white bg-gradient-to-r from-violet-500 via-violet-600 to-violet-700 shadow-lg shadow-violet-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-violet-300 dark:focus:ring-violet-800 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                            <i class="fa-solid fa-pen-alt text-xs"></i> Validasi
                                        </button>
                                    @endif

                                    <!-- Tombol Input Jam Datang -->
                                    @if ($ijinKeluarMasuk->status == 'Approved')
                                        @switch($ijinKeluarMasuk->kategori_izin)
                                            @case('TL')
                                                @if (empty($ijinKeluarMasuk->jam_datang))
                                                    <button onclick="inputJamDatang('{{ $ijinKeluarMasuk->id }}')"
                                                        class="text-white bg-gradient-to-r from-teal-500 via-teal-600 to-teal-700 shadow-lg shadow-teal-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-teal-300 dark:focus:ring-teal-800 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                                        <i class="fa-solid fa-plus text-xs"></i> Input Jam Datang
                                                    </button>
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
                                                            class="text-white bg-gradient-to-r from-teal-500 via-teal-600 to-teal-700 shadow-lg shadow-teal-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-teal-300 dark:focus:ring-teal-800 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                                            <i class="fa-solid fa-plus text-xs"></i> Input Jam Datang
                                                        </button>
                                                    @endif
                                                @endif
                                            @break

                                            @default
                                        @endswitch
                                        <!-- Tombol Cetak -->
                                        <button type="button"
                                            onclick="window.location.href='{{ route('b_ijin_keluar_masuk.detail', ['id' => $ijinKeluarMasuk->id]) }}'"
                                            class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 shadow-lg shadow-blue-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                            <i class="fa-solid fa-print text-xs"></i> Cetak
                                        </button>
                                    @endif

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
            document.getElementById('filter-id').value = '';
            document.getElementById('filter-tanggal').value = '';
            document.getElementById('filter-nama').value = '';
            document.getElementById('filter-jabatan').value = '';
            document.getElementById('filter-unit').value = '';
            document.getElementById('filter-kategori').value = '';
            document.getElementById('filter-status').value = '';
            searchQuery = '';
            currentPage = 1;
            renderTable();
        }

        function renderTable() {
            const rows = Array.from(document.querySelectorAll('.data-row'));

            // Ambil nilai dari kolom filter thead
            const fId = document.getElementById('filter-id').value.toLowerCase();
            const fTgl = document.getElementById('filter-tanggal').value.toLowerCase();
            const fNama = document.getElementById('filter-nama').value.toLowerCase();
            const fJabatan = document.getElementById('filter-jabatan').value.toLowerCase();
            const fUnit = document.getElementById('filter-unit').value.toLowerCase();
            const fKategori = document.getElementById('filter-kategori').value.toLowerCase();
            const fStatus = document.getElementById('filter-status').value.toLowerCase();

            // 1. Filter rows
            const filteredRows = rows.filter(row => {
                const id = (row.getAttribute('data-id') || '').toLowerCase();
                const tgl = (row.getAttribute('data-created-at') || '').toLowerCase();
                const nama = (row.getAttribute('data-nama') || '').toLowerCase();
                const jabatan = (row.getAttribute('data-jabatan') || '').toLowerCase();
                const unit = (row.getAttribute('data-unit-kerja') || '').toLowerCase();
                const kategori = (row.getAttribute('data-kategori-izin') || '').toLowerCase();
                const status = (row.getAttribute('data-status') || '').toLowerCase();

                // Cek kecocokan pencarian global
                const matchesGlobal = !searchQuery ||
                    id.includes(searchQuery) || tgl.includes(searchQuery) ||
                    nama.includes(searchQuery) || jabatan.includes(searchQuery) ||
                    unit.includes(searchQuery) || kategori.includes(searchQuery) || status.includes(searchQuery);

                // Cek kecocokan per kolom (thead filters)
                const matchesId = !fId || id.includes(fId);
                const matchesTgl = !fTgl || tgl.includes(fTgl);
                const matchesNama = !fNama || nama.includes(fNama);
                const matchesJabatan = !fJabatan || jabatan.includes(fJabatan);
                const matchesUnit = !fUnit || unit.includes(fUnit);
                const matchesKategori = !fKategori || kategori === fKategori;
                const matchesStatus = !fStatus || status === fStatus;

                return matchesGlobal && matchesId && matchesTgl && matchesNama && matchesJabatan && matchesUnit &&
                    matchesKategori && matchesStatus;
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
            const icon = isSuccess ?
                `<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>` :
                `<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`;

            // Buat elemen Toast
            const toast = document.createElement('div');
            toast.className =
                `flex items-center gap-3 p-4 rounded-lg shadow-lg text-white ${bgColor} transition-all duration-300 transform opacity-0 translate-y-[-10px] pointer-events-auto`;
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
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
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
