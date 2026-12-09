@extends('layouts.backend.v2.app')
@section('title')
    Buat Lembur Karyawan
@endsection
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.25s ease-out forwards;
        }
    </style>
@endsection
@section('content')
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep">/</span>
                <a href="{{ route('b_ijin_keluar_masuk') }}">Lembur</a>
                <span class="sep">/</span>
                <span class="current">Buat Baru</span>
            </div>
            <h1 class="page-title">Buat Baru - Lembur</h1>
        </div>
    </div>
    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="grid grid-cols-1 lg:grid-cols-1 gap-6">
        <div class="lg:col-span-2 flex flex-col gap-6">
            <div
                class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-6 hover:shadow-lg transition-shadow">
                <form action="{{ route('b_lembur.simpan') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="flex items-center gap-3 pb-4 mb-5 border-b border-[var(--border)]">
                    <div class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center flex-shrink-0">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#3B82F6"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-[17px] font-bold text-[var(--text)]">Personal Data</h3>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                    <div>
                        <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="nik-karyawan">NIK
                            Karyawan <span class="text-[var(--danger)]">*</span></label>
                        <input id="nik-karyawan" type="text" name="nik" class="form-input" placeholder="NIK Karyawan"
                            value="{{ $biodata_karyawan->nik }}" readonly>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="nama-karyawan">Nama
                            Karyawan</label>
                        <input id="nama-karyawan" type="text" name="nama" class="form-input"
                            placeholder="Nama Karyawan" value="{{ $biodata_karyawan->nama }}" readonly>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                            for="departemen">Departemen</label>
                        <input id="departemen" type="text" name="unit_kerja" class="form-input" placeholder="Departemen"
                            value="{{ $biodata_karyawan->hrga_biodata_karyawan->departemen_dept }}" readonly>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                            for="jabatan">Jabatan</label>
                        <input id="jabatan" type="text" name="jabatan" class="form-input" placeholder="Jabatan"
                            value="{{ $biodata_karyawan->hrga_biodata_karyawan->departemen_bagian }}" readonly>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                            for="persetujuan-manager">Persetujuan Manajer
                            <span class="text-[var(--danger)]">*</span></label>
                        <select id="persetujuan-manager" name="persetujuan_lembur"
                            class="form-input form-select searchable-select">
                            <option value="">-- Pilih Persetujuan --</option>
                            @foreach ($persetujuan_managers as $persetujuan_manager)
                                <option value="{{ $persetujuan_manager->nama . '|' . $persetujuan_manager->nik }}"
                                    {{ old('persetujuan_lembur') == $persetujuan_manager->nama . '|' . $persetujuan_manager->nik ? 'selected' : '' }}>
                                    {{ $persetujuan_manager->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <hr class="border-slate-100">
                <div class="space-y-4 mt-4 mb-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                        <i class="fas fa-clock" class="w-3.5 h-3.5 text-blue-600"></i>
                        Jadwal & Kategori Lembur
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Lembur <span
                                    class="text-rose-500">*</span></label>
                            <input type="date" id="input-date" name="tanggal_lembur"
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                value="{{ old('tanggal_lembur') }}">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Hari Lembur <span
                                    class="text-rose-500">*</span></label>
                            <select
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                name="kategori_hari_lembur">
                                <option value="">-- Pilih Kategori Lembur --</option>
                                <option value="Weekday" {{ old('persetujuan_lembur') == 'Weekday' ? 'selected' : '' }}>Hari Kerja Normal</option>
                                <option value="Weekend" {{ old('persetujuan_lembur') == 'Weekend' ? 'selected' : '' }}>Akhir Pekan / Libur Nasional</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jam Mulai <span
                                    class="text-rose-500">*</span></label>
                            <input type="time" id="input-start" name="jam_mulai"  value="{{ old('jam_mulai') }}"
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jam Selesai <span
                                    class="text-rose-500">*</span></label>
                            <input type="time" id="input-end" name="jam_berakhir"  value="{{ old('jam_berakhir') }}"
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Uraian Lembur <span
                                    class="text-rose-500">*</span></label>
                            <textarea name="deskripsi_lembur" class="form-input" id="" cols="30" rows="5" placeholder="Uraian Lembur">{{ old('deskripsi_lembur') }}</textarea>
                        </div>
                    </div>

                    <!-- Lokasi Kerja Radio Buttons -->
                    {{-- <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Lokasi Pelaksanaan Lembur <span
                                class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="work-location" value="Kantor (WFO)" checked
                                    class="peer sr-only">
                                <div
                                    class="p-2.5 text-center border border-slate-200 rounded-xl text-xs font-medium text-slate-600 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 transition-all">
                                    🏢 Kantor (WFO)
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="work-location" value="Kunjungan Klien / Site"
                                    class="peer sr-only">
                                <div
                                    class="p-2.5 text-center border border-slate-200 rounded-xl text-xs font-medium text-slate-600 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 transition-all">
                                    📍 Site / Klien
                                </div>
                            </label>
                        </div>
                    </div> --}}
                </div>
                <label class="flex items-start gap-2.5 cursor-pointer pt-1">
                    <input type="checkbox" name="syarat_ketentuan"  class="mt-0.5 w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                    <span class="text-xs text-slate-600 leading-relaxed">
                        Saya menyatakan bahwa data lembur yang diinput adalah benar dan telah mendapat instruksi/persetujuan awal dari atasan terkait.
                    </span>
                </label>
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 mt-5 border-t border-[var(--border)]">
                    <a href="{{ route('b_lembur') }}"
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
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.searchable-select').forEach(function(element) {
                new TomSelect(element, {
                    create: false,
                    allowEmptyOption: true,
                    placeholder: 'Cari nama karyawan...',
                    searchField: ['text'],
                    maxOptions: 100,
                    render: {
                        no_results: function(data, escape) {
                            return '<div class="no-results p-3 text-sm text-gray-500">' +
                                'Nama karyawan tidak ditemukan' +
                                '</div>';
                        }
                    }
                });
            });
        });
    </script>
@endsection
