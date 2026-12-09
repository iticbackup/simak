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
                <div class="p-2.5 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-xl shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h1 class="page-title text-2xl font-bold text-slate-800 tracking-tight">Izin Keluar Masuk</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola siklus izin keluar masuk karyawan.</p>
                </div>
            </div>
        </div>
        <div class="page-header-actions">
            <button type="button" onclick="window.location.href='{{ route('b_ijin_keluar_masuk.create') }}'"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer">
                <i class="fas fa-plus"></i>
                <span>Tambah Baru</span>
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
                    <div class="stat-value">{{ $totalIzinKeluarMasuk->total_keseluruhan ?? 0 }}</div>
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
                    <div class="stat-value text-[var(--primary)]">{{ $totalIzinKeluarMasuk->total_pulang_awal ?? 0 }}</div>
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
                    <div class="stat-value text-[var(--warning)]">{{ $totalIzinKeluarMasuk->total_keluar_masuk ?? 0 }}</div>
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
                    <div class="stat-value text-[var(--danger)]">{{ $totalIzinKeluarMasuk->total_terlambat ?? 0 }}</div>
                </div>
            </div>
        </div>
    </section>

    @php
        $renderStatusCell = function ($item) {
            if ($item->status === 'Waiting') {
                return '<span class="badge badge-warning">Menunggu Persetujuan</span>';
            }
            if ($item->status === 'Rejected') {
                return '<span class="badge badge-danger">Ditolak</span>';
            }
            if ($item->status === 'Approved') {
                if ($item->kategori_izin === 'TL') {
                    $badge = '<span class="badge badge-success">Disetujui</span>';
                    if (!empty($item->jam_kerja) && !empty($item->jam_datang)) {
                        $jamKerja = \Carbon\Carbon::parse($item->jam_kerja);
                        $jamDatang = \Carbon\Carbon::parse($item->jam_datang);
                        if ($jamDatang->gt($jamKerja)) {
                            $badge .= ' <span class="badge badge-danger">Terlambat : ' . e($jamDatang->diffForHumans($jamKerja, true)) . '</span>';
                        }
                    }
                    return $badge;
                }

                if ($item->kategori_izin === 'KL') {
                    if (empty($item->jam_datang)) {
                        return '<span class="badge badge-success">Disetujui</span> <span class="badge badge-info">On Going</span>';
                    }

                    $tgl = optional($item->created_at)->format('Y-m-d');
                    if ($tgl && !empty($item->jam_rencana_keluar) && !empty($item->jam_datang)) {
                        $jrk = strtotime($tgl . ' ' . $item->jam_rencana_keluar);
                        $jd = strtotime($tgl . ' ' . $item->jam_datang);

                        if ($item->status_jam_istirahat === 'Ya' && !empty($item->jam_istirahat_awal) && !empty($item->jam_istirahat_selesai)) {
                            $jia = strtotime($tgl . ' ' . $item->jam_istirahat_awal);
                            $jim = strtotime($tgl . ' ' . $item->jam_istirahat_selesai);
                            $hasil = ($jia - $jrk) + ($jd - $jim);
                        } else {
                            $hasil = $jd - $jrk;
                        }

                        if ($hasil > 0) {
                            if ($hasil < 60) {
                                $durasi = number_format($hasil, 2) . ' detik';
                                return '<span class="badge badge-success">Disetujui</span> <span class="badge badge-success">Durasi : ' . e($durasi) . '</span>';
                            } elseif ($hasil < 3600) {
                                $menit = floor($hasil / 60);
                                $color = $item->status_jam_istirahat === 'Ya' ? 'danger' : 'success';
                                return '<span class="badge badge-success">Disetujui</span> <span class="badge badge-' . $color . '">Over Durasi : ' . $menit . ' menit</span>';
                            } else {
                                $jam = floor($hasil / 3600);
                                $menit = floor(($hasil % 3600) / 60);
                                $color = $item->status_jam_istirahat === 'Ya' ? 'danger' : 'success';
                                return '<span class="badge badge-success">Disetujui</span> <span class="badge badge-' . $color . '">Over Durasi : ' . $jam . ' jam ' . $menit . ' menit</span>';
                            }
                        }
                    }

                    return '<span class="badge badge-success">Disetujui</span>';
                }

                if ($item->kategori_izin === 'PA') {
                    $badge = '<span class="badge badge-success">Disetujui</span>';
                    if (!empty($item->jam_rencana_keluar)) {
                        $pulangAwal = \Carbon\Carbon::parse($item->jam_rencana_keluar)->format('H:i');
                        $badge .= ' <span class="badge badge-success">Pulang Awal : ' . e($pulangAwal) . '</span>';
                    }
                    return $badge;
                }

                return '<span class="badge badge-success">Disetujui</span>';
            }

            return '';
        };

        $renderKategoriLabel = function ($kategori) {
            return match ($kategori) {
                'TL' => 'Terlambat',
                'KL' => 'Keluar Masuk',
                'PA' => 'Pulang Awal',
                default => '-',
            };
        };

        $userRoles = auth()->check() && method_exists(auth()->user(), 'getRoleNames')
            ? auth()->user()->getRoleNames()->toArray()
            : [];
        $canInputJamDatangKL = !empty(array_intersect(['Satpam', 'Administrator'], $userRoles));
    @endphp

    {{-- Tabel 1: Semua Data --}}
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden mb-6" data-table-wrapper="table1">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </span>
                <input type="text" class="table-search-input w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
                    placeholder="Cari global semua kolom...">
            </div>

            <div class="flex items-center space-x-2 text-sm text-slate-500 w-full sm:w-auto justify-end">
                <span>Tampilkan</span>
                <select class="table-per-page bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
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
                    <tr class="bg-slate-100/70 border-b border-slate-200 text-xs">
                        <th class="py-2 px-4">
                            <input type="text" class="filter-id w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter ID...">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" class="filter-tanggal w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter Tgl...">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" class="filter-nama w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter Nama...">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" class="filter-jabatan w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter Jabatan...">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" class="filter-unit w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter Unit...">
                        </th>
                        <th class="py-2 px-4">
                            <select class="filter-kategori w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">Semua Kategori</option>
                                <option value="TL">Terlambat</option>
                                <option value="KL">Keluar Masuk</option>
                                <option value="PA">Pulang Awal</option>
                            </select>
                        </th>
                        <th class="py-2 px-4">
                            <select class="filter-status w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">Semua Status</option>
                                <option value="Waiting">Menunggu</option>
                                <option value="Approved">Disetujui</option>
                                <option value="Rejected">Ditolak</option>
                            </select>
                        </th>
                        <th class="py-2 px-4 text-center">
                            <button type="button" class="btn-reset-filters px-2.5 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-xs transition-all" title="Reset Semua Filter">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-slate-100 text-sm">
                    @foreach ($ijinKeluarMasukAlls as $item)
                        @php
                            $noId = ($item->no ?? '') . '-' . (optional($item->created_at)->format('Ymd') ?? '');
                            $tglBuat = optional($item->created_at)->format('Y-m-d H:i:s') ?? '-';
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors data-row"
                            data-id="{{ $noId }}"
                            data-created-at="{{ $tglBuat }}"
                            data-nama="{{ $item->nama }}"
                            data-jabatan="{{ $item->jabatan }}"
                            data-unit-kerja="{{ $item->unit_kerja }}"
                            data-kategori-izin="{{ $item->kategori_izin }}"
                            data-status="{{ $item->status }}">
                            <td class="py-4 px-6 text-slate-800">{{ $noId }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $tglBuat }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $item->nama }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $item->jabatan }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $item->unit_kerja }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $renderKategoriLabel($item->kategori_izin) }}</td>
                            <td class="py-4 px-6 text-slate-800">{!! $renderStatusCell($item) !!}</td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
                                    <button type="button"
                                        onclick="window.location.href='{{ route('b_ijin_keluar_masuk.detail', ['id' => $item->id]) }}'"
                                        class="text-white bg-gradient-to-r from-green-500 via-green-600 to-green-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 shadow-lg shadow-green-500/50 transition"
                                        aria-label="View Detail">
                                        <i class="fa-solid fa-eye text-xs"></i> Lihat
                                    </button>

                                    @if ($item->status === 'Waiting')
                                        <button type="button"
                                            onclick="window.location.href='{{ route('b_ijin_keluar_masuk.b_validasi', ['id' => $item->id]) }}'"
                                            class="text-white bg-gradient-to-r from-violet-500 via-violet-600 to-violet-700 shadow-lg shadow-violet-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-violet-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                            <i class="fa-solid fa-pen-alt text-xs"></i> Validasi
                                        </button>
                                    @endif

                                    @if ($item->status === 'Approved')
                                        @if ($item->kategori_izin === 'TL' && empty($item->jam_datang))
                                            <button type="button" data-payload='@json($item)' onclick="openJamDatangFromButton(this)"
                                                class="text-white bg-gradient-to-r from-teal-500 via-teal-600 to-teal-700 shadow-lg shadow-teal-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                                <i class="fa-solid fa-plus text-xs"></i> Input Jam Datang
                                            </button>
                                        @elseif ($item->kategori_izin === 'KL' && empty($item->jam_datang) && $canInputJamDatangKL)
                                            <button type="button" data-payload='@json($item)' onclick="openJamDatangFromButton(this)"
                                                class="text-white bg-gradient-to-r from-teal-500 via-teal-600 to-teal-700 shadow-lg shadow-teal-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                                <i class="fa-solid fa-plus text-xs"></i> Input Jam Datang
                                            </button>
                                        @endif

                                        <button type="button"
                                            onclick="window.location.href='{{ route('b_ijin_keluar_masuk.detail', ['id' => $item->id]) }}'"
                                            class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 shadow-lg shadow-blue-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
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

        <div class="p-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div class="pagination-info">Menampilkan 1 sampai 10 dari data</div>
            <div class="flex items-center space-x-1 pagination-controls"></div>
        </div>
    </div>

    {{-- Tabel 2: Data Pribadi / Terbatas --}}
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden" data-table-wrapper="table2">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </span>
                <input type="text" class="table-search-input w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
                    placeholder="Cari global semua kolom...">
            </div>

            <div class="flex items-center space-x-2 text-sm text-slate-500 w-full sm:w-auto justify-end">
                <span>Tampilkan</span>
                <select class="table-per-page bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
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
                    <tr class="bg-slate-100/70 border-b border-slate-200 text-xs">
                        <th class="py-2 px-4">
                            <input type="text" class="filter-id w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter ID...">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" class="filter-tanggal w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter Tgl...">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" class="filter-nama w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter Nama...">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" class="filter-jabatan w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter Jabatan...">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" class="filter-unit w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Filter Unit...">
                        </th>
                        <th class="py-2 px-4">
                            <select class="filter-kategori w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">Semua Kategori</option>
                                <option value="TL">Terlambat</option>
                                <option value="KL">Keluar Masuk</option>
                                <option value="PA">Pulang Awal</option>
                            </select>
                        </th>
                        <th class="py-2 px-4">
                            <select class="filter-status w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">Semua Status</option>
                                <option value="Waiting">Menunggu</option>
                                <option value="Approved">Disetujui</option>
                                <option value="Rejected">Ditolak</option>
                            </select>
                        </th>
                        <th class="py-2 px-4 text-center">
                            <button type="button" class="btn-reset-filters px-2.5 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-xs transition-all" title="Reset Semua Filter">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </th>
                    </tr>
                </thead>
                <tbody id="table-body2" class="divide-y divide-slate-100 text-sm">
                    @foreach ($ijinKeluarMasuks as $item)
                        @php
                            $noId = ($item->no ?? '') . '-' . (optional($item->created_at)->format('Ymd') ?? '');
                            $tglBuat = optional($item->created_at)->format('Y-m-d H:i:s') ?? '-';
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors data-row"
                            data-id="{{ $noId }}"
                            data-created-at="{{ $tglBuat }}"
                            data-nama="{{ $item->nama }}"
                            data-jabatan="{{ $item->jabatan }}"
                            data-unit-kerja="{{ $item->unit_kerja }}"
                            data-kategori-izin="{{ $item->kategori_izin }}"
                            data-status="{{ $item->status }}">
                            <td class="py-4 px-6 text-slate-800">{{ $noId }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $tglBuat }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $item->nama }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $item->jabatan }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $item->unit_kerja }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $renderKategoriLabel($item->kategori_izin) }}</td>
                            <td class="py-4 px-6 text-slate-800">{!! $renderStatusCell($item) !!}</td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
                                    <button type="button"
                                        onclick="window.location.href='{{ route('b_ijin_keluar_masuk.detail', ['id' => $item->id]) }}'"
                                        class="text-white bg-gradient-to-r from-green-500 via-green-600 to-green-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 shadow-lg shadow-green-500/50 transition"
                                        aria-label="View Detail">
                                        <i class="fa-solid fa-eye text-xs"></i> Lihat
                                    </button>

                                    @if ($item->status === 'Waiting')
                                        <button type="button"
                                            onclick="window.location.href='{{ route('b_ijin_keluar_masuk.b_validasi', ['id' => $item->id]) }}'"
                                            class="text-white bg-gradient-to-r from-violet-500 via-violet-600 to-violet-700 shadow-lg shadow-violet-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-violet-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                            <i class="fa-solid fa-pen-alt text-xs"></i> Validasi
                                        </button>
                                    @endif

                                    @if ($item->status === 'Approved')
                                        @if ($item->kategori_izin === 'TL' && empty($item->jam_datang))
                                            <button type="button" data-payload='@json($item)' onclick="openJamDatangFromButton(this)"
                                                class="text-white bg-gradient-to-r from-teal-500 via-teal-600 to-teal-700 shadow-lg shadow-teal-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                                <i class="fa-solid fa-plus text-xs"></i> Input Jam Datang
                                            </button>
                                        @elseif ($item->kategori_izin === 'KL' && empty($item->jam_datang) && $canInputJamDatangKL)
                                            <button type="button" data-payload='@json($item)' onclick="openJamDatangFromButton(this)"
                                                class="text-white bg-gradient-to-r from-teal-500 via-teal-600 to-teal-700 shadow-lg shadow-teal-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
                                                <i class="fa-solid fa-plus text-xs"></i> Input Jam Datang
                                            </button>
                                        @endif

                                        <button type="button"
                                            onclick="window.location.href='{{ route('b_ijin_keluar_masuk.detail', ['id' => $item->id]) }}'"
                                            class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 shadow-lg shadow-blue-500/50 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-xl text-xs px-3 py-2 text-center leading-5 transition">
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

        <div class="p-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div class="pagination-info">Menampilkan 1 sampai 10 dari data</div>
            <div class="flex items-center space-x-1 pagination-controls"></div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        class TableController {
            constructor(wrapperEl) {
                this.wrapper = wrapperEl;
                this.tbody = wrapperEl.querySelector('tbody');
                this.rows = Array.from(this.tbody.querySelectorAll('.data-row'));
                this.searchInput = wrapperEl.querySelector('.table-search-input');
                this.perPageSelect = wrapperEl.querySelector('.table-per-page');
                this.filterId = wrapperEl.querySelector('.filter-id');
                this.filterTanggal = wrapperEl.querySelector('.filter-tanggal');
                this.filterNama = wrapperEl.querySelector('.filter-nama');
                this.filterJabatan = wrapperEl.querySelector('.filter-jabatan');
                this.filterUnit = wrapperEl.querySelector('.filter-unit');
                this.filterKategori = wrapperEl.querySelector('.filter-kategori');
                this.filterStatus = wrapperEl.querySelector('.filter-status');
                this.resetBtn = wrapperEl.querySelector('.btn-reset-filters');
                this.infoEl = wrapperEl.querySelector('.pagination-info');
                this.controlsEl = wrapperEl.querySelector('.pagination-controls');

                this.currentPage = 1;
                this.perPage = parseInt(this.perPageSelect?.value || 10, 10);
                this.searchQuery = '';

                this.bindEvents();
                this.render();
            }

            bindEvents() {
                this.searchInput?.addEventListener('input', () => {
                    this.searchQuery = this.searchInput.value.trim().toLowerCase();
                    this.currentPage = 1;
                    this.render();
                });

                this.perPageSelect?.addEventListener('change', () => {
                    this.perPage = parseInt(this.perPageSelect.value, 10);
                    this.currentPage = 1;
                    this.render();
                });

                [
                    this.filterId,
                    this.filterTanggal,
                    this.filterNama,
                    this.filterJabatan,
                    this.filterUnit,
                    this.filterKategori,
                    this.filterStatus,
                ].forEach(el => {
                    el?.addEventListener('input', () => {
                        this.currentPage = 1;
                        this.render();
                    });
                    el?.addEventListener('change', () => {
                        this.currentPage = 1;
                        this.render();
                    });
                });

                this.resetBtn?.addEventListener('click', () => this.resetFilters());
            }

            resetFilters() {
                if (this.searchInput) this.searchInput.value = '';
                if (this.filterId) this.filterId.value = '';
                if (this.filterTanggal) this.filterTanggal.value = '';
                if (this.filterNama) this.filterNama.value = '';
                if (this.filterJabatan) this.filterJabatan.value = '';
                if (this.filterUnit) this.filterUnit.value = '';
                if (this.filterKategori) this.filterKategori.value = '';
                if (this.filterStatus) this.filterStatus.value = '';
                this.searchQuery = '';
                this.currentPage = 1;
                this.render();
            }

            render() {
                const fId = (this.filterId?.value || '').toLowerCase();
                const fTgl = (this.filterTanggal?.value || '').toLowerCase();
                const fNama = (this.filterNama?.value || '').toLowerCase();
                const fJabatan = (this.filterJabatan?.value || '').toLowerCase();
                const fUnit = (this.filterUnit?.value || '').toLowerCase();
                const fKategori = (this.filterKategori?.value || '').toLowerCase();
                const fStatus = (this.filterStatus?.value || '').toLowerCase();

                const filteredRows = this.rows.filter(row => {
                    const id = (row.dataset.id || '').toLowerCase();
                    const tgl = (row.dataset.createdAt || '').toLowerCase();
                    const nama = (row.dataset.nama || '').toLowerCase();
                    const jabatan = (row.dataset.jabatan || '').toLowerCase();
                    const unit = (row.dataset.unitKerja || '').toLowerCase();
                    const kategori = (row.dataset.kategoriIzin || '').toLowerCase();
                    const status = (row.dataset.status || '').toLowerCase();

                    const matchesGlobal = !this.searchQuery ||
                        id.includes(this.searchQuery) ||
                        tgl.includes(this.searchQuery) ||
                        nama.includes(this.searchQuery) ||
                        jabatan.includes(this.searchQuery) ||
                        unit.includes(this.searchQuery) ||
                        kategori.includes(this.searchQuery) ||
                        status.includes(this.searchQuery);

                    const matchesColumns =
                        (!fId || id.includes(fId)) &&
                        (!fTgl || tgl.includes(fTgl)) &&
                        (!fNama || nama.includes(fNama)) &&
                        (!fJabatan || jabatan.includes(fJabatan)) &&
                        (!fUnit || unit.includes(fUnit)) &&
                        (!fKategori || kategori === fKategori) &&
                        (!fStatus || status === fStatus);

                    return matchesGlobal && matchesColumns;
                });

                const totalPages = Math.max(1, Math.ceil(filteredRows.length / this.perPage));
                if (this.currentPage > totalPages) this.currentPage = totalPages;

                const startIndex = (this.currentPage - 1) * this.perPage;
                const endIndex = startIndex + this.perPage;

                this.rows.forEach(row => {
                    row.style.display = 'none';
                });
                filteredRows.slice(startIndex, endIndex).forEach(row => {
                    row.style.display = '';
                });

                let emptyRow = this.tbody.querySelector('.empty-row');
                if (filteredRows.length === 0) {
                    if (!emptyRow) {
                        emptyRow = document.createElement('tr');
                        emptyRow.className = 'empty-row';
                        emptyRow.innerHTML = `
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-folder-open text-3xl mb-2 block"></i>
                                Tidak ada data yang ditemukan.
                            </td>
                        `;
                        this.tbody.appendChild(emptyRow);
                    }
                    emptyRow.style.display = '';
                } else if (emptyRow) {
                    emptyRow.style.display = 'none';
                }

                if (this.infoEl) {
                    this.infoEl.textContent = filteredRows.length === 0 ?
                        'Menampilkan 0 dari 0 data' :
                        `Menampilkan ${startIndex + 1} sampai ${Math.min(endIndex, filteredRows.length)} dari ${filteredRows.length} data`;
                }

                this.renderPagination(totalPages);
            }

            renderPagination(totalPages) {
                if (!this.controlsEl) return;
                this.controlsEl.innerHTML = '';

                const prevBtn = document.createElement('button');
                prevBtn.type = 'button';
                prevBtn.innerHTML = `<i class="fa-solid fa-chevron-left text-xs"></i>`;
                prevBtn.className = `px-3 py-2 rounded-xl border text-sm font-medium transition-all ${
                    this.currentPage === 1
                        ? 'bg-slate-50 text-slate-300 border-slate-100 cursor-not-allowed'
                        : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                }`;
                prevBtn.disabled = this.currentPage === 1;
                prevBtn.addEventListener('click', () => {
                    this.currentPage -= 1;
                    this.render();
                });
                this.controlsEl.appendChild(prevBtn);

                for (let i = 1; i <= totalPages; i++) {
                    if (i === 1 || i === totalPages || (i >= this.currentPage - 1 && i <= this.currentPage + 1)) {
                        const pageBtn = document.createElement('button');
                        pageBtn.type = 'button';
                        pageBtn.textContent = i;
                        pageBtn.className = `px-3.5 py-2 rounded-xl text-sm font-semibold transition-all ${
                            i === this.currentPage
                                ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20'
                                : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'
                        }`;
                        pageBtn.addEventListener('click', () => {
                            this.currentPage = i;
                            this.render();
                        });
                        this.controlsEl.appendChild(pageBtn);
                    } else if (i === this.currentPage - 2 || i === this.currentPage + 2) {
                        const dots = document.createElement('span');
                        dots.textContent = '...';
                        dots.className = 'px-2 text-slate-400';
                        this.controlsEl.appendChild(dots);
                    }
                }

                const nextBtn = document.createElement('button');
                nextBtn.type = 'button';
                nextBtn.innerHTML = `<i class="fa-solid fa-chevron-right text-xs"></i>`;
                nextBtn.className = `px-3 py-2 rounded-xl border text-sm font-medium transition-all ${
                    this.currentPage === totalPages
                        ? 'bg-slate-50 text-slate-300 border-slate-100 cursor-not-allowed'
                        : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                }`;
                nextBtn.disabled = this.currentPage === totalPages;
                nextBtn.addEventListener('click', () => {
                    this.currentPage += 1;
                    this.render();
                });
                this.controlsEl.appendChild(nextBtn);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-table-wrapper]').forEach(el => new TableController(el));
        });

        function openJamDatangFromButton(btn) {
            try {
                const item = JSON.parse(btn.getAttribute('data-payload') || '{}');
                inputJamDatang(item);
            } catch (e) {
                showToast('Gagal memuat data item.', 'error');
            }
        }

        function escapeHtml(val) {
            return String(val ?? '-')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function inputJamDatang(item) {
            const existingModal = document.getElementById('custom-modal');
            if (existingModal) existingModal.remove();

            const modal = document.createElement('div');
            modal.id = 'custom-modal';
            modal.className = 'fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 z-50';

            const jamDatangVal = escapeHtml(item.jam_datang || '');

            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 text-center space-y-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto text-xl">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <form id="form-update" action="{{ route('b_ijin_keluar_masuk.b_input_jam_datang_update') }}" method="post" onsubmit="submitJamDatangForm(event)" enctype="multipart/form-data">
                        @csrf
                        <div>
                            <h3 class="font-bold text-slate-800 text-base mb-4">Input Jam Datang</h3>
                            <input type="hidden" name="detail_jam_datang_id" value="${escapeHtml(item.id || '')}">
                            <table class="table-fixed text-left w-full">
                                <tbody>
                                    <tr>
                                        <td class="font-bold text-sm w-40 py-1">Tanggal</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.created_at)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">NIK</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.nik)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Nama</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.nama)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Jabatan</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.jabatan)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Unit Kerja</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.unit_kerja)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Jenis Izin</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.jenis_izin)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Keperluan</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.keperluan)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Jam Kerja</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.jam_kerja)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Jam Mulai Istirahat</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.jam_istirahat_awal)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Jam Selesai Istirahat</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.jam_istirahat_selesai)}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Jam Datang</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">
                                            <input type="time" name="detail_jam_datang" value="${jamDatangVal}" class="form-input w-full text-[15px] px-2 py-1 border rounded-lg border-slate-300" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-sm py-1">Status</td>
                                        <td>:</td>
                                        <td class="text-sm pl-2">${escapeHtml(item.status)}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex gap-2 pt-4">
                            <button type="submit" class="flex-1 py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl text-sm transition-all shadow-md shadow-green-500/20">
                                Submit
                            </button>
                            <button type="button" onclick="document.getElementById('custom-modal').remove()" class="flex-1 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold rounded-xl transition-all text-sm">
                                Tutup
                            </button>
                        </div>
                    </form>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function showToast(message, type = 'success') {
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'fixed top-5 right-5 z-50 flex flex-col gap-2 max-w-xs w-full pointer-events-none';
                document.body.appendChild(container);
            }

            const isSuccess = type === 'success';
            const bgColor = isSuccess ? 'bg-emerald-600' : 'bg-red-600';
            const icon = isSuccess
                ? `<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`
                : `<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`;

            const toast = document.createElement('div');
            toast.className = `flex items-center gap-3 p-4 rounded-lg shadow-lg text-white ${bgColor} transition-all duration-300 transform opacity-0 translate-y-[-10px] pointer-events-auto`;
            toast.innerHTML = `
                <div class="flex-shrink-0">${icon}</div>
                <div class="text-sm font-medium flex-1">${escapeHtml(message)}</div>
                <button type="button" class="text-white opacity-70 hover:opacity-100 transition-opacity" onclick="this.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            `;

            container.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.remove('opacity-0', 'translate-y-[-10px]');
                toast.classList.add('opacity-100', 'translate-y-0');
            });

            setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-[-10px]');
                toast.addEventListener('transitionend', () => toast.remove());
            }, 3500);
        }

        function submitJamDatangForm(event) {
            event.preventDefault();

            const form = event.target;
            const formData = new FormData(form);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || formData.get('_token');

            if (!csrfToken) {
                showToast('CSRF token tidak ditemukan di halaman!', 'error');
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Menyimpan...';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData,
            })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw new Error(data.message || 'Terjadi kesalahan pada server.');
                    }
                    return data;
                })
                .then(data => {
                    showToast(data.message || 'Data berhasil disimpan!', 'success');
                    const modal = document.getElementById('custom-modal');
                    if (modal) modal.remove();
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast(error.message || 'Gagal menyimpan data.', 'error');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                });
        }
    </script>
@endsection
