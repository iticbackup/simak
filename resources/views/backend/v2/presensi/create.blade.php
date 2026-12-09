@extends('layouts.backend.v2.app')

@section('title')
    Buat Absensi Karyawan
@endsection

@section('css')
    <link href="
https://cdn.jsdelivr.net/npm/lobibox@1.2.7/dist/css/lobibox.min.css
" rel="stylesheet">
@endsection

@section('content')
    <div class="min-h-screen bg-slate-50/70 py-6 px-4 sm:px-6 lg:px-8">
        <div class="mx-auto">

            {{-- Top Page Header & Breadcrumb/Back Action --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div class="flex items-center gap-3.5">
                    <div
                        class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shadow-md shadow-indigo-200 shrink-0">
                        <i class="fas fa-calendar-plus text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">
                            Buat Absensi Karyawan
                        </h1>
                        <p class="text-sm text-slate-500 mt-0.5">
                            Input data perizinan, keterlambatan, dan penyesuaian jadwal kerja karyawan.
                        </p>
                    </div>
                </div>

                <a href="{{ url()->previous() }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 rounded-xl shadow-xs transition">
                    <i class="fas fa-arrow-left text-sm"></i>
                    <span>Kembali</span>
                </a>
            </div>

            {{-- Main Form Card --}}
            <form id="form-simpan" method="POST" enctype="multipart/form-data"
                class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden">
                @csrf

                <div class="p-6 sm:p-8 space-y-8">

                    {{-- Step 1: Identitas Karyawan --}}
                    <div class="space-y-4">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                            <span
                                class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-bold flex items-center justify-center border border-indigo-200">
                                1
                            </span>
                            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                                Informasi Karyawan
                            </h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                            {{-- Pilihan Nama Karyawan dengan fitur pencarian langsung --}}
                            <div class="md:col-span-12 space-y-2">
                                <label for="input_nama_karyawan"
                                    class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                    Pilih Nama Karyawan <span class="text-rose-500">*</span>
                                </label>

                                <div class="relative w-full" id="dropdown_karyawan">
                                    <span
                                        class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i class="fas fa-user text-sm"></i>
                                    </span>

                                    {{-- Input pencarian sekaligus pilihan nama karyawan --}}
                                    <input type="text" id="input_nama_karyawan" required
                                        placeholder="Ketik atau pilih nama karyawan..."
                                        autocomplete="off" role="combobox" aria-autocomplete="list"
                                        aria-haspopup="listbox" aria-expanded="false"
                                        aria-controls="daftar_karyawan"
                                        class="w-full pl-10 pr-10 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition">

                                    <span
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="bx bx-chevron-down text-xl"></i>
                                    </span>

                                    {{-- Daftar hasil pencarian nama --}}
                                    <ul id="daftar_karyawan" role="listbox"
                                        class="hidden absolute z-50 w-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl max-h-60 overflow-y-auto divide-y divide-slate-100">
                                    </ul>

                                    {{-- NIK tetap dikirim ke controller melalui field ini --}}
                                    <select id="select_karyawan" name="nik" class="hidden" tabindex="-1"
                                        aria-hidden="true">
                                        <option value="">-- Pilih Karyawan --</option>
                                        @if (isset($biodata_karyawans))
                                            @foreach ($biodata_karyawans as $biodata_karyawan)
                                                <option value="{{ $biodata_karyawan->nik }}">
                                                    {{ $biodata_karyawan->nik.' - '.$biodata_karyawan->nama }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <p id="info_karyawan" class="text-xs text-slate-400" aria-live="polite">
                                    Ketik nama untuk mencari, lalu pilih karyawan dari daftar.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Step 2: Waktu & Status Kehadiran --}}
                    <div class="space-y-4">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                            <span
                                class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-bold flex items-center justify-center border border-indigo-200">
                                2
                            </span>
                            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                                Detail Waktu & Status Kehadiran
                            </h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            {{-- Tanggal --}}
                            <div>
                                <label for="tanggal"
                                    class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                    Tanggal <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" id="tanggal" name="tanggal"
                                    class="w-full px-3.5 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition">
                            </div>

                            {{-- Pukul (Jam & Menit) --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                    Pukul Datang / Ijin <span class="text-rose-500">*</span>
                                </label>
                                <div class="grid grid-cols-2 gap-2">
                                    <select name="waktu_datang_jam"
                                        class="w-full px-3 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition">
                                        <option value="">-- Jam --</option>
                                        @for ($i = 0; $i <= 23; $i++)
                                            @php
                                                $value = $i < 10 ? "0$i" : ($i >= 24 ? '0' . ($i - 24) : $i);
                                            @endphp
                                            <option value="{{ $value }}">{{ $value }}</option>
                                        @endfor
                                    </select>
                                    <select name="waktu_datang_menit"
                                        class="w-full px-3 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition">
                                        <option value="">-- Menit --</option>
                                        @for ($i = 0; $i <= 59; $i++)
                                            @php
                                                $value = $i < 10 ? "0$i" : $i;
                                            @endphp
                                            <option value="{{ $value }}">{{ $value }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            {{-- Status Kehadiran --}}
                            <div>
                                <label for="detail_masuk_jam_masuk_status"
                                    class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                    Status Kehadiran <span class="text-rose-500">*</span>
                                </label>
                                <select name="status" id="detail_masuk_jam_masuk_status"
                                    class="w-full px-3.5 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition">
                                    <option value="">-- Pilih Status --</option>
                                    @if (isset($status_absensis))
                                        @foreach ($status_absensis as $status_absensi)
                                            <option value="{{ $status_absensi->status_id }}">
                                                {{ $status_absensi->status_info }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Step 3: Penyesuaian Jam Kerja --}}
                    <div class="space-y-4">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span
                                    class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-bold flex items-center justify-center border border-indigo-200">
                                    3
                                </span>
                                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                                    Penyesuaian Jadwal Jam Kerja
                                </h2>
                            </div>
                            <span class="text-xs text-slate-400 italic">Opsional</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            {{-- Card Jam Masuk --}}
                            <div
                                class="p-4 bg-slate-50/80 border border-slate-200/80 rounded-xl hover:border-indigo-200 transition">
                                <div class="flex items-center gap-2 mb-2.5">
                                    <span class="p-1.5 rounded-lg bg-emerald-100 text-emerald-700">
                                        <i class="bx bx-log-in-circle text-base"></i>
                                    </span>
                                    <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">
                                        Jam Masuk
                                    </label>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <select name="jam_masuk_jam"
                                        class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                        <option value="">Jam</option>
                                        @for ($i = 0; $i <= 23; $i++)
                                            @php
                                                $value = $i < 10 ? "0$i" : ($i >= 24 ? '0' . ($i - 24) : $i);
                                            @endphp
                                            <option value="{{ $value }}">{{ $value }}</option>
                                        @endfor
                                    </select>
                                    <select name="jam_masuk_menit"
                                        class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                        <option value="">Menit</option>
                                        @for ($i = 0; $i <= 59; $i++)
                                            @php
                                                $value = $i < 10 ? "0$i" : $i;
                                            @endphp
                                            <option value="{{ $value }}">{{ $value }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            {{-- Card Jam Istirahat --}}
                            <div
                                class="p-4 bg-slate-50/80 border border-slate-200/80 rounded-xl hover:border-indigo-200 transition">
                                <div class="flex items-center gap-2 mb-2.5">
                                    <span class="p-1.5 rounded-lg bg-amber-100 text-amber-700">
                                        <i class="bx bx-coffee text-base"></i>
                                    </span>
                                    <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">
                                        Jam Istirahat
                                    </label>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <select name="jam_istirahat_jam"
                                        class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                        <option value="">Jam</option>
                                        @for ($i = 0; $i <= 23; $i++)
                                            @php
                                                $value = $i < 10 ? "0$i" : ($i >= 24 ? '0' . ($i - 24) : $i);
                                            @endphp
                                            <option value="{{ $value }}">{{ $value }}</option>
                                        @endfor
                                    </select>
                                    <select name="jam_istirahat_menit"
                                        class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                        <option value="">Menit</option>
                                        @for ($i = 0; $i <= 59; $i++)
                                            @php
                                                $value = $i < 10 ? "0$i" : $i;
                                            @endphp
                                            <option value="{{ $value }}">{{ $value }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            {{-- Card Jam Pulang --}}
                            <div
                                class="p-4 bg-slate-50/80 border border-slate-200/80 rounded-xl hover:border-indigo-200 transition">
                                <div class="flex items-center gap-2 mb-2.5">
                                    <span class="p-1.5 rounded-lg bg-rose-100 text-rose-700">
                                        <i class="bx bx-log-out-circle text-base"></i>
                                    </span>
                                    <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">
                                        Jam Pulang
                                    </label>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <select name="jam_pulang_jam"
                                        class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                        <option value="">Jam</option>
                                        @for ($i = 0; $i <= 23; $i++)
                                            @php
                                                $value = $i < 10 ? "0$i" : ($i >= 24 ? '0' . ($i - 24) : $i);
                                            @endphp
                                            <option value="{{ $value }}">{{ $value }}</option>
                                        @endfor
                                    </select>
                                    <select name="jam_pulang_menit"
                                        class="w-full px-3 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                        <option value="">Menit</option>
                                        @for ($i = 0; $i <= 59; $i++)
                                            @php
                                                $value = $i < 10 ? "0$i" : $i;
                                            @endphp
                                            <option value="{{ $value }}">{{ $value }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Step 4: Keterangan --}}
                    <div class="space-y-4">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                            <span
                                class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 text-xs font-bold flex items-center justify-center border border-indigo-200">
                                4
                            </span>
                            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                                Keterangan Tambahan
                            </h2>
                        </div>

                        <div>
                            <label for="keterangan"
                                class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                Alasan / Catatan <span class="text-rose-500">*</span>
                            </label>
                            <textarea id="keterangan" name="keterangan" rows="3"
                                placeholder="Tuliskan alasan ijin, keterlambatan, atau catatan penyesuaian absensi secara jelas..."
                                class="w-full px-4 py-3 text-sm text-slate-700 bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition"></textarea>
                        </div>
                    </div>

                </div>

                {{-- Form Action Footer --}}
                <div
                    class="px-6 sm:px-8 py-4 bg-slate-50 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                    <button type="reset" id="btn-reset"
                        class="w-full sm:w-auto px-5 py-2.5 text-sm font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 rounded-xl transition cursor-pointer">
                        Reset Form
                    </button>
                    <button type="submit" id="btn-submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 rounded-xl shadow-sm shadow-indigo-200 transition cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                        <i class="fas fa-upload text-sm"></i>
                        <span>Simpan Absensi</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
@endsection

@section('js')
<script src="https://code.jquery.com/jquery-4.1.0.js" integrity="sha256-P4IlcYIfOn3YB0zga4ZJhrt/OdwjOrKSQsdxQykVcM4=" crossorigin="anonymous"></script>
<script src="
https://cdn.jsdelivr.net/npm/lobibox@1.2.7/dist/js/lobibox.min.js
"></script>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Search dan pilihan karyawan berada dalam satu input.
            // Pencarian hanya berdasarkan NAMA; NIK tetap menjadi value yang dikirim.
            const inputNamaKaryawan = document.getElementById('input_nama_karyawan');
            const selectKaryawan = document.getElementById('select_karyawan');
            const daftarKaryawanElement = document.getElementById('daftar_karyawan');
            const infoKaryawan = document.getElementById('info_karyawan');
            const formSimpan = document.getElementById('form-simpan');
            const dropdownKaryawan = document.getElementById('dropdown_karyawan');

            if (inputNamaKaryawan && selectKaryawan && daftarKaryawanElement) {
                const daftarKaryawan = Array.from(selectKaryawan.options)
                    .filter(option => option.value !== '')
                    .map(option => ({
                        nik: option.value,
                        nama: option.textContent.trim()
                    }));

                function tutupDaftarKaryawan() {
                    daftarKaryawanElement.classList.add('hidden');
                    inputNamaKaryawan.setAttribute('aria-expanded', 'false');
                }

                function tampilkanDaftarKaryawan(keyword = '') {
                    const kataKunci = keyword.trim().toLocaleLowerCase('id-ID');
                    const hasil = daftarKaryawan.filter(karyawan =>
                        karyawan.nama.toLocaleLowerCase('id-ID').includes(kataKunci)
                    );

                    daftarKaryawanElement.innerHTML = '';

                    if (hasil.length === 0) {
                        const itemKosong = document.createElement('li');
                        itemKosong.className = 'px-4 py-3 text-sm text-slate-400 italic';
                        itemKosong.textContent = 'Nama karyawan tidak ditemukan.';
                        daftarKaryawanElement.appendChild(itemKosong);
                    } else {
                        hasil.forEach(karyawan => {
                            const item = document.createElement('li');
                            const tombol = document.createElement('button');

                            tombol.type = 'button';
                            tombol.className = 'w-full px-4 py-2.5 text-left text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-700 transition';
                            tombol.setAttribute('role', 'option');
                            tombol.dataset.nik = karyawan.nik;
                            tombol.dataset.nama = karyawan.nama;
                            tombol.textContent = karyawan.nama;

                            item.appendChild(tombol);
                            daftarKaryawanElement.appendChild(item);
                        });
                    }

                    daftarKaryawanElement.classList.remove('hidden');
                    inputNamaKaryawan.setAttribute('aria-expanded', 'true');

                    if (infoKaryawan) {
                        infoKaryawan.textContent = kataKunci
                            ? `${hasil.length} nama karyawan ditemukan.`
                            : `Menampilkan ${daftarKaryawan.length} nama karyawan.`;
                    }
                }

                // Buka daftar ketika input dipilih.
                inputNamaKaryawan.addEventListener('focus', function() {
                    if (selectKaryawan.value) {
                        this.select();
                    }
                    tampilkanDaftarKaryawan(this.value);
                });

                // Saat mengetik, cari nama dan batalkan pilihan lama sampai pengguna memilih hasil.
                inputNamaKaryawan.addEventListener('input', function() {
                    selectKaryawan.value = '';
                    this.setCustomValidity('');
                    tampilkanDaftarKaryawan(this.value);
                });

                // Simpan NIK saat nama dipilih dari daftar.
                daftarKaryawanElement.addEventListener('click', function(event) {
                    const pilihan = event.target.closest('button[data-nik]');
                    if (!pilihan) return;

                    selectKaryawan.value = pilihan.dataset.nik;
                    inputNamaKaryawan.value = pilihan.dataset.nama;
                    inputNamaKaryawan.setCustomValidity('');

                    if (infoKaryawan) {
                        infoKaryawan.textContent = 'Karyawan terpilih: ' + pilihan.dataset.nama;
                    }

                    tutupDaftarKaryawan();
                });

                // Enter memilih hasil pertama; Escape menutup daftar.
                inputNamaKaryawan.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape') {
                        tutupDaftarKaryawan();
                    } else if (event.key === 'Enter' && !daftarKaryawanElement.classList.contains('hidden')) {
                        const pilihanPertama = daftarKaryawanElement.querySelector('button[data-nik]');
                        if (pilihanPertama) {
                            event.preventDefault();
                            pilihanPertama.click();
                        }
                    }
                });

                // Tutup daftar jika pengguna menekan area di luar komponen.
                document.addEventListener('click', function(event) {
                    if (dropdownKaryawan && !dropdownKaryawan.contains(event.target)) {
                        tutupDaftarKaryawan();
                    }
                });

                // Reset input nama dan NIK bersama-sama.
                if (formSimpan) {
                    formSimpan.addEventListener('reset', function() {
                        window.setTimeout(function() {
                            inputNamaKaryawan.value = '';
                            selectKaryawan.value = '';
                            inputNamaKaryawan.setCustomValidity('');
                            tutupDaftarKaryawan();
                            if (infoKaryawan) {
                                infoKaryawan.textContent = `Menampilkan ${daftarKaryawan.length} nama karyawan.`;
                            }
                        }, 0);
                    });
                }
            }

            // Submit Form Simpan via AJAX
            $('#form-simpan').on('submit', function(e) {
                e.preventDefault();

                const inputNama = document.getElementById('input_nama_karyawan');
                const selectNik = document.getElementById('select_karyawan');
                if (!selectNik || !selectNik.value) {
                    if (inputNama) {
                        inputNama.setCustomValidity('Silakan pilih nama karyawan dari daftar.');
                        inputNama.reportValidity();
                        inputNama.focus();
                    }
                    return;
                }
                if (inputNama) inputNama.setCustomValidity('');

                let formData = new FormData(this);
                let btnSubmit = $('#btn-submit');
                let originalHtml = btnSubmit.html();

                btnSubmit.prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin text-sm"></i><span>Menyimpan...</span>');

                $.ajax({
                    type: 'POST',
                    url: "{{ route('b_presensiKaryawan.simpan') }}",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(result) {
                        btnSubmit.prop('disabled', false).html(originalHtml);

                        if (result.success === true) {
                            if (typeof Lobibox !== 'undefined') {
                                Lobibox.notify('success', {
                                    pauseDelayOnHover: true,
                                    continueDelayOnInactiveTab: false,
                                    position: 'top right',
                                    icon: 'bx bx-check-circle',
                                    msg: result.message_content
                                });
                            }
                            setTimeout(function() {
                                window.location.href = "{{ url()->previous() }}";
                            }, 1200);
                        } else {
                            let errorTxt = Array.isArray(result.error) ?
                                result.error.join('<br>') :
                                (result.message_content || 'Terjadi kesalahan validasi.');

                            if (typeof Lobibox !== 'undefined') {
                                Lobibox.notify('error', {
                                    pauseDelayOnHover: true,
                                    continueDelayOnInactiveTab: false,
                                    position: 'top right',
                                    icon: 'bx bx-x-circle',
                                    msg: errorTxt
                                });
                            }
                        }
                    },
                    error: function(xhr) {
                        btnSubmit.prop('disabled', false).html(originalHtml);
                        let errMsg = xhr.responseJSON?.message ||
                            'Terjadi kesalahan pada server.';
                        if (typeof Lobibox !== 'undefined') {
                            Lobibox.notify('error', {
                                pauseDelayOnHover: true,
                                continueDelayOnInactiveTab: false,
                                position: 'top right',
                                icon: 'bx bx-x-circle',
                                msg: errMsg
                            });
                        }
                    }
                });
            });
        });
    </script>
@endsection
