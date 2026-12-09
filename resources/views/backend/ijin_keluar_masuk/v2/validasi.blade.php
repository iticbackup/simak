@extends('layouts.backend.v2.app')
@section('title')
    Validasi - Izin Keluar Masuk
@endsection
@section('content')
    <div class="max-w-1xl mx-auto">
        <!-- Main Card Container -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">

            <!-- Card Header -->
            <div class="bg-gradient-to-r from-green-600 to-tail-700 px-6 py-5 text-white flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/10 rounded-lg backdrop-blur-sm">
                        <i class="fa-solid me-0 fa-id-card text-xl text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-tight">Validasi Ijin Keluar Masuk</h1>
                        <p class="text-xs text-blue-100 mt-0.5">Form verifikasi & persetujuan izin karyawan</p>
                    </div>
                </div>
                @switch($ijin_keluar_masuk->status)
                    @case('Waiting')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-500 border border-yellow-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5 animate-pulse"></span>
                            Menunggu Validasi
                        </span>
                        @break
                    @case('Approved')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-600 border border-green-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5 animate-pulse"></span>
                            Verified
                        </span>
                        @break
                    @case('Rejected')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-600 border border-red-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5 animate-pulse"></span>
                            Ditolak
                        </span>
                        @break
                    @default

                @endswitch
            </div>

            <!-- Form Content -->
            <form id="form-simpan" class="p-6 md:p-8 space-y-8" method="POST" action="{{ route('b_ijin_keluar_masuk.b_validasi_simpan',['id' => $ijin_keluar_masuk->id]) }}">
                <!-- Section 1: Informasi Pemohon -->
                @csrf
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-user-gear text-blue-500"></i> Informasi Pemohon & Detail Izin
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Nama & NIK -->
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Nama /
                                NIK</span>
                            <div class="text-slate-800 font-semibold text-sm">{{ $ijin_keluar_masuk->nama }} <span
                                    class="text-slate-500 font-normal">({{ $ijin_keluar_masuk->nik }})</span></div>
                        </div>

                        <!-- Jabatan -->
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span
                                class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Jabatan</span>
                            <div class="text-slate-800 font-semibold text-sm">{{ $ijin_keluar_masuk->jabatan }}</div>
                        </div>

                        <!-- Unit Kerja -->
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Unit
                                Kerja</span>
                            <div class="text-slate-800 font-semibold text-sm">{{ $ijin_keluar_masuk->unit_kerja }}</div>
                        </div>

                        <!-- Kendaraan -->
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span
                                class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Kendaraan</span>
                            <div class="text-slate-800 font-semibold text-sm flex items-center gap-1.5">
                                {{ $ijin_keluar_masuk->kendaraan }}
                            </div>
                        </div>

                        <!-- Jenis Keperluan -->
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Jenis
                                Keperluan</span>
                            <div class="text-slate-800 font-semibold text-sm flex items-center gap-1.5">
                                {{ $ijin_keluar_masuk->kategori_keperluan }}
                            </div>
                        </div>

                        <!-- Keperluan Detail -->
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Detail
                                Keperluan</span>
                            <div class="text-slate-800 font-medium text-sm">{{ $ijin_keluar_masuk->keperluan }}</div>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <!-- Section 2: Jadwal Waktu -->
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-clock text-blue-500"></i> Rencana & Realisasi Waktu
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Jam Kerja -->
                        <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-semibold text-blue-600 uppercase">Jam Kerja</span>
                                <i class="fa-regular fa-clock text-blue-400 text-xs"></i>
                            </div>
                            <div class="text-lg font-bold text-slate-800">{{ $ijin_keluar_masuk->jam_kerja }}</div>
                        </div>

                        @if ($ijin_keluar_masuk->kategori_izin != 'TL')
                        <!-- Jam Rencana Keluar -->
                        <div class="bg-amber-50/50 p-4 rounded-xl border border-amber-100">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-semibold text-amber-600 uppercase">Rencana Keluar</span>
                                <i class="fa-solid fa-person-walking-arrow-right text-amber-400 text-xs"></i>
                            </div>
                            <div class="text-lg font-bold text-slate-800">{{ $ijin_keluar_masuk->jam_rencana_keluar }}</div>
                        </div>
                        @endif

                        <!-- Jam Datang -->
                        <div class="bg-green-50 p-4 rounded-xl border border-green-200">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-semibold text-green-600 uppercase">Jam Datang (Realisasi)</span>
                                <i class="fa-solid fa-arrow-right-to-bracket text-green-300 text-xs"></i>
                            </div>
                            <div class="text-lg font-semibold text-slate-900">
                                {{ empty($ijin_keluar_masuk->jam_datang) ? '-' : $ijin_keluar_masuk->jam_datang }}</div>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <!-- Section 3: Persetujuan & QR Codes -->
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-signature text-blue-500"></i> Matriks Otorisasi & Persetujuan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                        <!-- 1. Pemohon -->
                        <div
                            class="border border-slate-200 rounded-xl p-4 flex flex-col items-center text-center bg-white shadow-sm">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">Pemohon</span>
                            <div class="w-23 h-23 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                @php
                                    $detail = [
                                        'identifier' =>
                                            'ID: ' .
                                            $ijin_keluar_masuk->id .
                                            "\n" .
                                            'Kode Formulir: ' .
                                            $ijin_keluar_masuk->no .
                                            '-' .
                                            $ijin_keluar_masuk->created_at->format('Ymd') .
                                            "\n" .
                                            'Signature: ' .
                                            $ijin_keluar_masuk->nama .
                                            ' (' .
                                            $ijin_keluar_masuk->nik .
                                            ')' .
                                            "\n" .
                                            'Tanggal Formulir: ' .
                                            $ijin_keluar_masuk->created_at->isoFormat('LL'),
                                    ];
                                @endphp
                                {!! DNS2D::getBarcodeHTML($detail['identifier'], 'QRCODE', 3, 3) !!}
                                {{-- <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Pemohon-1207514" alt="QR Pemohon" class="w-full h-full object-contain"> --}}
                            </div>
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <i class="fa-solid fa-check text-[10px] mr-1"></i> Diajukan
                            </span>
                        </div>

                        <!-- 2. PIC / Manager Bagian -->
                        <div
                            class="border border-tail-200 rounded-xl p-4 flex flex-col items-center justify-between text-center bg-tail-50/20 shadow-sm relative">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">PIC / Manager
                                Bagian</span>
                            @if (empty($ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_manager))
                                -
                            @else
                                @php
                                    $explode_validasi_manager_bagian = explode(
                                        '|',
                                        $ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_manager,
                                    );
                                    $detail_manager_bagian = [
                                        'identifier' =>
                                            'ID: ' .
                                            $ijin_keluar_masuk->id .
                                            "\n" .
                                            'Kode Formulir: ' .
                                            $ijin_keluar_masuk->no .
                                            '-' .
                                            $ijin_keluar_masuk->created_at->format('Ymd') .
                                            "\n" .
                                            'Signature: ' .
                                            $explode_validasi_manager_bagian[0] .
                                            ' (' .
                                            $explode_validasi_manager_bagian[1] .
                                            ') ' .
                                            "\n" .
                                            'Status Signature: ' .
                                            $explode_validasi_manager_bagian[2] .
                                            "\n" .
                                            'Signature Date: ' .
                                            $ijin_keluar_masuk->ijin_keluar_masuk_ttd->tgl_signature_manager .
                                            "\n" .
                                            'Tanggal Formulir: ' .
                                            $ijin_keluar_masuk->created_at->isoFormat('LL'),
                                    ];
                                @endphp
                                @switch($explode_validasi_manager_bagian[2])
                                    @case('Approved')
                                        <div class="w-23 h-23 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                            {!! DNS2D::getBarcodeHTML($detail_manager_bagian['identifier'], 'QRCODE', 2.5, 2.5) !!}
                                        </div>
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class="fa-solid fa-check text-[10px] mr-1"></i> Validasi
                                        </span>
                                    @break

                                    @case('Rejected')
                                        <i class="fas fa-times text-5xl text-red-500"></i>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                            <i class="fas fa-times text-[10px] mr-1"></i> Ditolak
                                        </span>
                                    @break

                                    @case('Waiting')
                                        @if (auth()->user()->nik == $explode_validasi_manager_bagian[1] || auth()->user()->nik == '0000000')
                                            <div class="w-full my-auto py-2">
                                                <label for="status_pic" class="sr-only">Pilih Status</label>
                                                <select id="status_pic" name="signature_manager"
                                                    class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm">
                                                    <option value="" selected disabled>-- Pilih Status --</option>
                                                    <option value="Approved">Disetujui</option>
                                                    <option value="Rejected">Ditolak</option>
                                                </select>
                                            </div>
                                            <span class="text-[11px] text-blue-600 font-medium">Aksi Dibutuhkan</span>
                                        @endif
                                    @break

                                    @default
                                @endswitch
                            @endif

                        </div>

                        <!-- 3. Personalia -->
                        <div
                            class="border border-tail-200 rounded-xl p-4 flex flex-col items-center justify-between text-center bg-tail-50/20 shadow-sm relative">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">Admin HR</span>
                            @if (empty($ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_personalia))
                                @if (auth()->user()->getRoleNames()[0] == 'HRGA Admin' || auth()->user()->getRoleNames()[0] == 'Administrator')
                                    <div class="w-full my-auto py-2">
                                        <label for="status_personalia" class="sr-only">Pilih Status</label>
                                        <select id="status_personalia" name="signature_personalia"
                                            class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm">
                                            <option value="" selected disabled>-- Pilih Status --</option>
                                            <option value="Approved">Disetujui</option>
                                            <option value="Rejected">Ditolak</option>
                                        </select>
                                    </div>
                                    <span class="text-[11px] text-blue-600 font-medium">Aksi Dibutuhkan</span>
                                @else
                                    <span>-</span>
                                @endif
                            @else
                                @php
                                    $explode_validasi_personalia = explode(
                                        '|',
                                        $ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_personalia,
                                    );
                                    $detail_personalia = [
                                        'identifier' =>
                                            'ID: ' .
                                            $ijin_keluar_masuk->id .
                                            "\n" .
                                            'Kode Formulir: ' .
                                            $ijin_keluar_masuk->no .
                                            '-' .
                                            $ijin_keluar_masuk->created_at->format('Ymd') .
                                            "\n" .
                                            'Signature: ' .
                                            $explode_validasi_personalia[0] .
                                            ' (' .
                                            $explode_validasi_personalia[1] .
                                            ') ' .
                                            "\n" .
                                            'Status Signature: ' .
                                            $explode_validasi_personalia[2] .
                                            "\n" .
                                            'Signature Date: ' .
                                            $ijin_keluar_masuk->ijin_keluar_masuk_ttd->tgl_signature_personalia .
                                            "\n" .
                                            'Tanggal Formulir: ' .
                                            $ijin_keluar_masuk->created_at->isoFormat('LL'),
                                    ];
                                @endphp
                                @switch($explode_validasi_personalia[2])
                                    @case('Approved')
                                        <div class="w-23 h-23 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                            {!! DNS2D::getBarcodeHTML($detail_personalia['identifier'], 'QRCODE', 2.5, 2.5) !!}
                                            {{-- <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Personalia-Approved" alt="QR Personalia" class="w-full h-full object-contain"> --}}
                                        </div>
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class="fa-solid fa-check text-[10px] mr-1"></i> Validasi
                                        </span>
                                    @break

                                    @case('Rejected')
                                        <i class="fas fa-times text-5xl text-red-500"></i>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                            <i class="fas fa-times text-[10px] mr-1"></i> Ditolak
                                        </span>
                                    @break

                                    @case('Waiting')
                                        @if (auth()->user()->getRoleNames()[0] == 'HRGA Admin' || auth()->user()->getRoleNames()[0] == 'Administrator')
                                            <div class="w-full my-auto py-2">
                                                <label for="status_personalia" class="sr-only">Pilih Status</label>
                                                <select id="status_personalia" name="signature_personalia"
                                                    class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm">
                                                    <option value="" selected disabled>-- Pilih Status --</option>
                                                    <option value="Approved">Disetujui</option>
                                                    <option value="Rejected">Ditolak</option>
                                                </select>
                                            </div>
                                            <span class="text-[11px] text-blue-600 font-medium">Aksi Dibutuhkan</span>
                                        @else
                                            <span class="badge badge-warning">Menunggu Persetujuan</span>
                                        @endif
                                    @break

                                    @default
                                @endswitch
                            @endif
                        </div>

                        <!-- 4. Ka. Kend / Satpam -->
                        <div
                            class="border border-tail-200 rounded-xl p-4 flex flex-col items-center justify-between text-center bg-tail-50/20 shadow-sm relative">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">Petugas Satpam</span>
                            @if (empty($ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_kend_satpam))
                                @if (auth()->user()->getRoleNames()[0] == 'Satpam' || auth()->user()->getRoleNames()[0] == 'Administrator')
                                    <div class="w-full my-auto py-2">
                                        <label for="status_satpam" class="sr-only">Pilih Status</label>
                                        <select id="status_satpam" name="signature_kend_satpam"
                                            class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm">
                                            <option value="" selected disabled>-- Pilih Status --</option>
                                            <option value="Approved">Disetujui</option>
                                            <option value="Rejected">Ditolak</option>
                                        </select>
                                    </div>
                                    <span class="text-[11px] text-blue-600 font-medium">Aksi Dibutuhkan</span>
                                @else
                                    <span class="badge badge-warning">Menunggu Persetujuan</span>
                                @endif
                            @else
                                @php
                                    $explode_validasi_kend_satpam = explode(
                                        '|',
                                        $ijin_keluar_masuk->ijin_keluar_masuk_ttd->signature_kend_satpam,
                                    );
                                    $detail_kend_satpam = [
                                        'identifier' =>
                                            'ID: ' .
                                            $ijin_keluar_masuk->id .
                                            "\n" .
                                            'Kode Formulir: ' .
                                            $ijin_keluar_masuk->no .
                                            '-' .
                                            $ijin_keluar_masuk->created_at->format('Ymd') .
                                            "\n" .
                                            'Signature: ' .
                                            $explode_validasi_kend_satpam[0] .
                                            ' (' .
                                            $explode_validasi_kend_satpam[1] .
                                            ') ' .
                                            "\n" .
                                            'Status Signature: ' .
                                            $explode_validasi_kend_satpam[2] .
                                            "\n" .
                                            'Signature Date: ' .
                                            $ijin_keluar_masuk->ijin_keluar_masuk_ttd->tgl_signature_kend_satpam .
                                            "\n" .
                                            'Tanggal Formulir: ' .
                                            $ijin_keluar_masuk->created_at->isoFormat('LL'),
                                    ];
                                @endphp
                                @if ($explode_validasi_kend_satpam[2] == 'Approved')
                                    <div class="w-23 h-23 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                        {!! DNS2D::getBarcodeHTML($detail_kend_satpam['identifier'], 'QRCODE', 2.5, 2.5) !!}
                                    </div>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-check text-[10px] mr-1"></i> Validasi
                                    </span>
                                @elseif ($explode_validasi_kend_satpam[2] == 'Rejected')
                                    <i class="fas fa-times text-5xl text-red-500"></i>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                        <i class="fas fa-times text-[10px] mr-1"></i> Ditolak
                                    </span>
                                @elseif ($explode_validasi_kend_satpam[2] == 'Waiting')
                                    @if (auth()->user()->getRoleNames()[0] == 'Satpam' || auth()->user()->getRoleNames()[0] == 'Administrator')
                                        <div class="w-full my-auto py-2">
                                            <label for="status_satpam" class="sr-only">Pilih Status</label>
                                            <select id="status_satpam" name="signature_kend_satpam"
                                                class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm">
                                                <option value="" selected disabled>-- Pilih Status --</option>
                                                <option value="Approved">Disetujui</option>
                                                <option value="Rejected">Ditolak</option>
                                            </select>
                                        </div>
                                        <span class="text-[11px] text-blue-600 font-medium">Aksi Dibutuhkan</span>
                                    @else
                                        <span class="badge badge-warning">Menunggu Persetujuan</span>
                                    @endif
                                @endif
                            @endif
                            {{-- <div class="w-24 h-24 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Satpam-Approved" alt="QR Satpam" class="w-full h-full object-contain">
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <i class="fa-solid fa-check text-[10px] mr-1"></i> Verified
                            </span> --}}
                        </div>

                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-100">
                    <button type="button" onclick="window.location.href='{{ route('b_ijin_keluar_masuk') }}'"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 font-semibold text-sm transition-all focus:ring-2 focus:ring-slate-200">
                        <i class="fa-solid fa-arrow-left mr-2 text-slate-500"></i> Kembali
                    </button>

                    @if (auth()->user()->nik == $explode_validasi_manager_bagian[1] || auth()->user()->hasRole(['Administrator', 'HRGA Admin', 'Satpam']))
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-lg shadow-blue-500/25 transition-all focus:ring-2 focus:ring-blue-400">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Submit Validasi
                    </button>
                    @endif
                </div>

            </form>
        </div>
    </div>
@endsection
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('form-simpan');
            if (!form) {
                console.error('Validasi Izin Keluar Masuk tidak ditemukan!');
                return;
            }

            const submitButton = form.querySelector('button[type="submit"]');
            let isSubmitting = false;

            form.addEventListener('submit', async function(e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return;
                }

                if (!form.checkValidity()) {
                    e.preventDefault();
                    form.reportValidity();
                    return;
                }

                e.preventDefault();

                const result = await Swal.fire({
                    title: 'Konfirmasi Validasi',
                    html: `
                        <div style="font-size:14px; color:#64748b;">
                            Apakah seluruh data Izin Keluar Masuk
                            yang Anda masukkan sudah benar?
                            <br><br>
                            <div style="
                                background:#fff7ed;
                                border:1px solid #fed7aa;
                                border-radius:10px;
                                padding:12px;
                                color:#c2410c;
                                text-align:left;
                            ">
                                <strong>Perhatian!</strong><br>
                                Setelah data disubmit, validasi akan
                                disimpan secara permanen dan tidak dapat
                                diubah kembali.
                            </div>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Submit',
                    cancelButtonText: 'Periksa Kembali',
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true,
                    focusCancel: true
                });

                if (!result.isConfirmed) {
                    return;
                }

                isSubmitting = true;

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = `
                        <span class="flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity=".25"></circle>
                                <path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4"></path>
                            </svg>
                            Menyimpan...
                        </span>
                    `;
                }

                HTMLFormElement.prototype.submit.call(form);
            });
        });
    </script>
@endsection
