@extends('layouts.backend.v2.app')
@section('title')
    Validasi - Izin Absensi
@endsection
@section('content')
    <div class="max-w-1xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
            <div class="bg-gradient-to-r from-green-600 to-tail-700 px-6 py-5 text-white flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/10 rounded-lg backdrop-blur-sm">
                        <i class="fa-solid me-0 fa-id-card text-xl text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-tight">Validasi Ijin Absensi</h1>
                        <p class="text-xs text-blue-100 mt-0.5">{{ 'Kode ID : '.$ijinAbsen->created_at->format('Ymd').$ijinAbsen->no }}</p>
                    </div>
                </div>
                @switch($ijinAbsen->status)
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
            <div class="p-6 md:p-8 space-y-8">
                <form action="{{ route('b_ijin_absen.b_validasi_simpan',['id' => $ijinAbsen->id]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-user-gear text-blue-500"></i> Informasi Pemohon & Detail Izin
                        </h2>
                        <div class="grid lg:grid-cols-2 sm:grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Nama & NIK -->
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Nama / NIK</span>
                                <div class="text-slate-800 font-semibold text-sm">{{ $ijinAbsen->nama }} <span class="text-slate-500 font-normal">({{ $ijinAbsen->nik }})</span></div>
                            </div>
                            <!-- Jabatan -->
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Jabatan</span>
                                <div class="text-slate-800 font-semibold text-sm">{{ $ijinAbsen->jabatan }}</div>
                            </div>
                            <!-- Unit Kerja -->
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Unit Kerja</span>
                                <div class="text-slate-800 font-semibold text-sm">{{ $ijinAbsen->unit_kerja }}</div>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Hari</span>
                                <div class="text-slate-800 font-semibold text-sm">{{ $ijinAbsen->hari }}</div>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Kategori Izin</span>
                                <div class="text-slate-800 font-semibold text-sm">
                                    @switch($ijinAbsen->kategori_izin)
                                        @case('CT')
                                            Cuti
                                            @break
                                        @case('IP')
                                            Izin Pulang Awal
                                            @break
                                        @case('IS')
                                            Izin Sakit
                                            @break
                                        @default

                                    @endswitch
                                </div>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Deskripsi Keperluan</span>
                                <div class="text-slate-800 font-semibold text-sm">{{ $ijinAbsen->keperluan }}</div>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Saksi 1</span>
                                <div class="text-slate-800 font-semibold text-sm">{{ explode('|',$ijinAbsen->saksi_1)[0].' - '.explode('|',$ijinAbsen->saksi_1)[1] }}</div>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Saksi 2</span>
                                <div class="text-slate-800 font-semibold text-sm">{{ explode('|',$ijinAbsen->saksi_2)[0].' - '.explode('|',$ijinAbsen->saksi_2)[1] }}</div>
                            </div>
                        </div>
                    </div>
                    <hr class="border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-clock text-blue-500"></i> Rencana & Realisasi Waktu
                        </h2>
                        <div class="grid lg:grid-cols-2 sm:grid-cols-2 md:grid-cols-2 gap-4">
                            <div class="bg-green-50/50 p-4 rounded-xl border border-green-100">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs font-semibold text-green-600 uppercase">Tanggal Mulai</span>
                                    <i class="fa-regular fa-clock text-green-400 text-xs"></i>
                                </div>
                                <div class="text-lg font-bold text-slate-800">{{ \Carbon\Carbon::create($ijinAbsen->tgl_mulai)->format('d-m-Y') }}</div>
                            </div>
                            <div class="bg-green-50/50 p-4 rounded-xl border border-green-100">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs font-semibold text-green-600 uppercase">Tanggal Berakhir</span>
                                    <i class="fa-regular fa-clock text-green-400 text-xs"></i>
                                </div>
                                <div class="text-lg font-bold text-slate-800">{{ \Carbon\Carbon::create($ijinAbsen->tgl_berakhir)->format('d-m-Y') }}</div>
                            </div>
                        </div>
                    </div>
                    <hr class="border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-clock text-blue-500"></i> Lampiran Surat Absen
                        </h2>
                        <div class="grid lg:grid-cols-4 sm:grid-cols-4 md:grid-cols-2 gap-4">
                            @foreach (json_decode($ijinAbsen->ijin_absen_attachment->attachment) as $key => $ijinAbsenAttachment)
                            <a href="{{ asset('ijin_absensi/'.$ijinAbsen->nik.'/'.$ijinAbsen->created_at->format('Ymd').'/'.$ijinAbsenAttachment) }}" class="bg-blue-50/50 p-4 rounded-xl border border-blue-100" target="_blank">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs font-semibold text-blue-600 uppercase">Lampiran {{ $key+1 }}</span>
                                    <i class="fa-regular fa-file text-blue-400 text-xs"></i>
                                </div>
                                <div class="text-sm font-bold text-blue-800">
                                    {{ $ijinAbsenAttachment }}
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    <hr class="border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-signature text-blue-500"></i> Matriks Otorisasi & Persetujuan
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                            <div class="border border-tail-200 rounded-xl p-4 flex flex-col items-center justify-between text-center bg-tail-50/20 shadow-sm relative">
                                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">Pemohon</span>
                                <div class="w-23 h-23 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                    @php
                                        $detail = [
                                            'identifier' =>
                                                'ID: ' .
                                                $ijinAbsen->id .
                                                "\n" .
                                                'Kode Formulir: ' .
                                                $ijinAbsen->no .
                                                '-' .
                                                $ijinAbsen->created_at->format('Ymd') .
                                                "\n" .
                                                'Signature: ' .
                                                $ijinAbsen->nama .
                                                ' (' .
                                                $ijinAbsen->nik .
                                                ')' .
                                                "\n" .
                                                'Tanggal Formulir: ' .
                                                $ijinAbsen->created_at->isoFormat('LL'),
                                        ];
                                    @endphp
                                    {!! DNS2D::getBarcodeHTML($detail['identifier'], 'QRCODE', 3, 3) !!}
                                </div>
                                <span class="text-sm font-bold mb-4">({{ $ijinAbsen->nama }})</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="fa-solid fa-check text-[10px] mr-1"></i> Diajukan
                                </span>
                            </div>
                            <div class="border border-tail-200 rounded-xl p-4 flex flex-col items-center justify-between text-center bg-tail-50/20 shadow-sm relative">
                                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">PIC / Manajer Bagian</span>
                                @switch(explode('|',$ijinAbsen->ijin_absen_ttd->signature_bersangkutan)[2])
                                    @case('Approved')
                                        <div class="w-23 h-23 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                            @php
                                                $detail = [
                                                    'manajer_bagian' =>
                                                        'ID: ' .
                                                        $ijinAbsen->id .
                                                        "\n" .
                                                        'Kode Formulir: ' .
                                                        $ijinAbsen->no .
                                                        '-' .
                                                        $ijinAbsen->created_at->format('Ymd') .
                                                        "\n" .
                                                        'Signature: ' .
                                                        explode('|',$ijinAbsen->ijin_absen_ttd->signature_bersangkutan)[0] .
                                                        ' (' .
                                                        explode('|',$ijinAbsen->ijin_absen_ttd->signature_bersangkutan)[1] .
                                                        ')' .
                                                        "\n" .
                                                        'Tanggal Formulir: ' .
                                                        $ijinAbsen->created_at->isoFormat('LL'),
                                                ];
                                            @endphp
                                            {!! DNS2D::getBarcodeHTML($detail['manajer_bagian'], 'QRCODE', 3, 3) !!}
                                        </div>
                                        <span class="text-sm font-bold mb-4">({{ explode('|',$ijinAbsen->ijin_absen_ttd->signature_bersangkutan)[0] }})</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class="fa-solid fa-check text-[10px] mr-1"></i> Valid
                                        </span>
                                        @break
                                    @case('Rejected')
                                        <i class="fas fa-times text-5xl text-red-500"></i>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                            <i class="fas fa-times text-[10px] mr-1"></i> Ditolak
                                        </span>
                                        @break
                                    @default
                                        @if (explode('|',$ijinAbsen->ijin_absen_ttd->signature_bersangkutan)[1] == auth()->user()->nik || auth()->user()->departemen == 'Administrator')
                                        <div class="w-full my-auto py-2">
                                            <label for="status_signature_bersangkutan" class="sr-only">Pilih Status</label>
                                            <select id="status_signature_bersangkutan" name="signature_bersangkutan"
                                                class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm">
                                                <option value="" selected disabled>-- Pilih Status --</option>
                                                <option value="Approved">Disetujui</option>
                                                <option value="Rejected">Ditolak</option>
                                            </select>
                                        </div>
                                        <span class="text-[11px] text-blue-600 font-medium">Aksi Dibutuhkan</span>
                                        @else
                                        <i class="fas fa-marker text-5xl text-yellow-500"></i>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-200">
                                            <i class="fas fa-marker text-[10px] mr-1"></i> Menunggu Validasi
                                        </span>
                                        @break
                                        @endif
                                @endswitch
                            </div>
                            <div class="border border-tail-200 rounded-xl p-4 flex flex-col items-center justify-between text-center bg-tail-50/20 shadow-sm relative">
                                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">Admin HR</span>
                                @empty($ijinAbsen->ijin_absen_ttd->signature_manager)
                                    @if (auth()->user()->departemen == 'HRD' || auth()->user()->departemen == 'Administrator')
                                    <div class="w-full my-auto py-2">
                                        <label for="status_signature_hr" class="sr-only">Pilih Status</label>
                                        <select id="status_signature_hr" name="signature_hr"
                                            class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm">
                                            <option value="" selected disabled>-- Pilih Status --</option>
                                            <option value="Approved">Disetujui</option>
                                            <option value="Rejected">Ditolak</option>
                                        </select>
                                    </div>
                                    <span class="text-[11px] text-blue-600 font-medium">Aksi Dibutuhkan</span>
                                    @else
                                    <i class="fas fa-marker text-5xl text-yellow-500"></i>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-200">
                                        <i class="fas fa-marker text-[10px] mr-1"></i> Menunggu Validasi
                                    </span>
                                    @endif
                                @else
                                @switch(explode('|',$ijinAbsen->ijin_absen_ttd->signature_manager)[2])
                                    @case('Approved')
                                        <div class="w-23 h-23 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                            @php
                                                $detail = [
                                                    'manager_bagian' =>
                                                        'ID: ' .$ijinAbsen->id .
                                                        "\n" .
                                                        'Kode Formulir: ' .$ijinAbsen->no .'-' .$ijinAbsen->created_at->format('Ymd') .
                                                        "\n" .
                                                        'Signature: ' .explode('|',$ijinAbsen->ijin_absen_ttd->signature_manager)[0] .' (' .explode('|',$ijinAbsen->ijin_absen_ttd->signature_manager)[1] .')' .
                                                        "\n" .
                                                        'Tanggal Formulir: ' .$ijinAbsen->created_at->isoFormat('LL')
                                                ];
                                            @endphp
                                            {!! DNS2D::getBarcodeHTML($detail['manager_bagian'], 'QRCODE', 3, 3) !!}
                                        </div>
                                        @break
                                    @case('Rejected')
                                        <i class="fas fa-times text-5xl text-red-500"></i>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                            <i class="fas fa-times text-[10px] mr-1"></i> Ditolak
                                        </span>
                                        @break
                                    @default
                                @endswitch
                                @endempty
                            </div>
                            <div class="border border-tail-200 rounded-xl p-4 flex flex-col items-center justify-between text-center bg-tail-50/20 shadow-sm relative">
                                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">Saksi 1</span>
                                @switch(explode('|',$ijinAbsen->ijin_absen_ttd->signature_saksi_1)[2])
                                    @case('Approved')
                                        <div class="w-23 h-23 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                            @php
                                                $detail = [
                                                    'saksi_1' =>
                                                        'ID: ' .$ijinAbsen->id .
                                                        "\n" .
                                                        'Kode Formulir: ' .$ijinAbsen->no .'-' .$ijinAbsen->created_at->format('Ymd') .
                                                        "\n" .
                                                        'Signature: ' .explode('|',$ijinAbsen->ijin_absen_ttd->signature_saksi_1)[0] .' (' .explode('|',$ijinAbsen->ijin_absen_ttd->signature_saksi_1)[1] .')' .
                                                        "\n" .
                                                        'Tanggal Formulir: ' .$ijinAbsen->created_at->isoFormat('LL')
                                                ];
                                            @endphp
                                            {!! DNS2D::getBarcodeHTML($detail['saksi_1'], 'QRCODE', 3, 3) !!}
                                        </div>
                                        <span class="text-sm font-bold mb-4">({{ explode('|',$ijinAbsen->ijin_absen_ttd->signature_saksi_1)[0] }})</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class="fa-solid fa-check text-[10px] mr-1"></i> Valid
                                        </span>
                                        @break
                                    @case('Rejected')
                                        <i class="fas fa-times text-5xl text-red-500"></i>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                            <i class="fas fa-times text-[10px] mr-1"></i> Ditolak
                                        </span>
                                        @break
                                    @default
                                        @if (explode('|',$ijinAbsen->ijin_absen_ttd->signature_saksi_1)[0] == auth()->user()->nik || auth()->user()->departemen == 'Administrator')
                                        <div class="w-full my-auto py-2">
                                            <label for="status_signature_saksi_1" class="sr-only">Pilih Status</label>
                                            <select id="status_signature_saksi_1" name="signature_saksi_1"
                                                class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm">
                                                <option value="" selected disabled>-- Pilih Status --</option>
                                                <option value="Approved">Disetujui</option>
                                                <option value="Rejected">Ditolak</option>
                                            </select>
                                        </div>
                                        <span class="text-[11px] text-blue-600 font-medium">Aksi Dibutuhkan</span>
                                        @else
                                        <i class="fas fa-marker text-5xl text-yellow-500"></i>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-200">
                                            <i class="fas fa-marker text-[10px] mr-1"></i> Menunggu Validasi
                                        </span>
                                        @break
                                        @endif
                                @endswitch
                            </div>
                            <div class="border border-tail-200 rounded-xl p-4 flex flex-col items-center justify-between text-center bg-tail-50/20 shadow-sm relative">
                                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-3">Saksi 2</span>
                                @switch(explode('|',$ijinAbsen->ijin_absen_ttd->signature_saksi_1)[2])
                                    @case('Approved')
                                        <div class="w-23 h-23 bg-slate-50 p-1.5 rounded-lg border border-slate-200 mb-3">
                                            @php
                                                $detail = [
                                                    'saksi_2' =>
                                                        'ID: ' .$ijinAbsen->id .
                                                        "\n" .
                                                        'Kode Formulir: ' .$ijinAbsen->no .'-' .$ijinAbsen->created_at->format('Ymd') .
                                                        "\n" .
                                                        'Signature: ' .explode('|',$ijinAbsen->saksi_2)[0] .' (' .explode('|',$ijinAbsen->saksi_2)[1] .')' .
                                                        "\n" .
                                                        'Tanggal Formulir: ' .$ijinAbsen->created_at->isoFormat('LL')
                                                ];
                                            @endphp
                                            {!! DNS2D::getBarcodeHTML($detail['saksi_2'], 'QRCODE', 3, 3) !!}
                                        </div>
                                        <span class="text-sm font-bold mb-4">({{ explode('|',$ijinAbsen->saksi_2)[0] }})</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class="fa-solid fa-check text-[10px] mr-1"></i> Valid
                                        </span>
                                        @break
                                    @case('Rejected')
                                        <i class="fas fa-times text-5xl text-red-500"></i>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                            <i class="fas fa-times text-[10px] mr-1"></i> Ditolak
                                        </span>
                                        @break
                                    @default
                                        @if (explode('|',$ijinAbsen->ijin_absen_ttd->signature_saksi_2)[0] == auth()->user()->nik || auth()->user()->departemen == 'Administrator')
                                        <div class="w-full my-auto py-2">
                                            <label for="status_signature_saksi_2" class="sr-only">Pilih Status</label>
                                            <select id="status_signature_saksi_2" name="signature_saksi_2"
                                                class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-blue-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm">
                                                <option value="" selected disabled>-- Pilih Status --</option>
                                                <option value="Approved">Disetujui</option>
                                                <option value="Rejected">Ditolak</option>
                                            </select>
                                        </div>
                                        <span class="text-[11px] text-blue-600 font-medium">Aksi Dibutuhkan</span>
                                        @else
                                        <i class="fas fa-marker text-5xl text-yellow-500"></i>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-200">
                                            <i class="fas fa-marker text-[10px] mr-1"></i> Menunggu Validasi
                                        </span>
                                        @break
                                        @endif
                                @endswitch
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 mt-5 border-t border-[var(--border)]">
                        <a href="{{ route('b_ijin_absen') }}"
                            class="btn btn-secondary flex items-center justify-center gap-2">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M19 12H5"></path>
                                <path d="M12 19l-7-7 7-7"></path>
                            </svg>
                            Back
                        </a>
                        <button type="submit" class="btn btn-primary flex items-center justify-center gap-2">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                <polyline points="7 3 7 8 15 8"></polyline>
                            </svg>
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
