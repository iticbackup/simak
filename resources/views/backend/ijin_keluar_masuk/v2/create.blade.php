@extends('layouts.backend.v2.app')
@section('title')
    Buat Baru - Izin Keluar Masuk
@endsection
@section('content')
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="sep">/</span>
                <a href="{{ route('b_ijin_keluar_masuk') }}">Izin Keluar Masuk</a>
                <span class="sep">/</span>
                <span class="current">Buat Baru</span>
            </div>
            <h1 class="page-title">Buat Baru - Izin Keluar Masuk</h1>
        </div>
    </div>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Berhasil!',
                    text: @json(session('success')),
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#2563eb'
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Gagal!',
                    text: @json(session('error')),
                    icon: 'error',
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#dc2626'
                });
            });
        </script>
    @endif

    <form id="form-simpan" action="{{ route('b_ijin_keluar_masuk.simpan') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-1 gap-6">
            <div class="lg:col-span-2 flex flex-col gap-6">
                <div
                    class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-6 hover:shadow-lg transition-shadow">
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
                            <input id="nik-karyawan" type="text" name="nik" class="form-input"
                                placeholder="NIK Karyawan" value="{{ $biodata_karyawan->nik }}" readonly>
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
                            <input id="departemen" type="text" name="unit_kerja" class="form-input"
                                placeholder="Departemen"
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
                                for="jenis-kendaraan">Jenis Kendaraan <span class="text-[var(--danger)]">*</span></label>
                            <select id="jenis-kendaraan" name="kendaraan" class="form-input form-select" required>
                                <option value="">-- Jenis Kendaraan --</option>
                                <option value="Pribadi" {{ old('kendaraan') == 'Pribadi' ? 'selected' : '' }}>Pribadi</option>
                                <option value="Perusahaan" {{ old('kendaraan') == 'Perusahaan' ? 'selected' : '' }}>Perusahaan</option>
                                <option value="Antar Jemput" {{ old('kendaraan') == 'Antar Jemput' ? 'selected' : '' }}>Antar Jemput</option>
                                <option value="Ojek Online" {{ old('kendaraan') == 'Ojek Online' ? 'selected' : '' }}>Ojek Online</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="jenis-izin">Jenis
                                Izin <span class="text-[var(--danger)]">*</span></label>
                            <select id="jenis-izin" name="kategori_izin" class="form-input form-select" required>
                                <option value="">-- Jenis Izin --</option>
                                <option value="TL" {{ old('kategori_izin') == 'TL' ? 'selected' : '' }}>Terlambat</option>
                                <option value="KL" {{ old('kategori_izin') == 'KL' ? 'selected' : '' }}>Keluar Masuk</option>
                                <option value="PA" {{ old('kategori_izin') == 'PA' ? 'selected' : '' }}>Pulang Awal</option>
                            </select>
                        </div>

                        <!-- Jam Masuk -->
                        <div id="container-jam-masuk">
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="jam-masuk">Jam
                                Masuk <span class="text-[var(--danger)]">*</span></label>
                            <input id="jam-masuk" type="time" name="jam_kerja" class="form-input"
                                value="{{ old('jam_kerja') }}" required>
                        </div>

                        <!-- Jam Rencana Keluar -->
                        <div id="container-jam-rencana-keluar" class="hidden">
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                                for="jam-rencana-keluar">Jam Rencana Keluar <span class="text-[var(--danger)]">*</span></label>
                            <input id="jam-rencana-keluar" type="time" name="jam_rencana_keluar" class="form-input"
                                value="{{ old('jam_rencana_keluar') }}">
                        </div>

                        <!-- Jam Datang -->
                        <div id="container-jam-datang" class="hidden">
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                                for="jam-datang">Jam Datang <span class="text-[var(--danger)]">*</span></label>
                            <input id="jam-datang" type="time" name="jam_datang" class="form-input"
                                value="{{ old('jam_datang') }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="termasuk-istirahat">
                                Apakah Izin Keluar Masuk sudah termasuk jam istirahat?
                                <span class="text-[var(--danger)]">*</span>
                            </label>

                            <select id="termasuk-istirahat" name="status_jam_istirahat" class="form-input form-select"
                                required>
                                <option value="">-- Pilih --</option>
                                <option value="Ya" {{ old('status_jam_istirahat') == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ old('status_jam_istirahat') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>

                        <!-- Input Jam Istirahat -->
                        <div id="container-jam-istirahat" class="hidden sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="jam-istirahat-awal">
                                    Jam Istirahat Awal
                                    <span class="text-[var(--danger)]">*</span>
                                </label>
                                <input id="jam-istirahat-awal" name="jam_istirahat_awal" type="time" class="form-input"
                                    value="{{ old('jam_istirahat_awal') }}">
                            </div>
                            <div>
                                <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="jam-istirahat-selesai">
                                    Jam Istirahat Selesai
                                    <span class="text-[var(--danger)]">*</span>
                                </label>
                                <input id="jam-istirahat-selesai" name="jam_istirahat_selesai" type="time" class="form-input"
                                    value="{{ old('jam_istirahat_selesai') }}">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-1 gap-4 mb-5">
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                                for="keperluan">Deskripsi Keperluan <span class="text-[var(--danger)]">*</span></label>
                            <textarea id="keperluan" name="keperluan" class="form-input" cols="30" rows="5"
                                placeholder="Deskripsi Keperluan" required>{{ old('keperluan') }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2">Mengetahui Manajer
                                Bagian <span class="text-[var(--danger)]">*</span></label>
                            <div class="relative" id="manager-select-container">
                                <button type="button" id="manager-select-button" aria-haspopup="listbox"
                                    aria-expanded="false"
                                    class="w-full bg-slate-50 hover:bg-slate-100/80 border border-slate-200 text-slate-700 font-medium text-sm rounded-xl px-3.5 py-2.5 text-left focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-200 flex items-center justify-between shadow-sm group">
                                    <span id="manager-selected-text" class="text-slate-400">
                                        -- Pilih Manajer Bagian --
                                    </span>
                                    <svg id="manager-chevron"
                                        class="w-4 h-4 text-slate-400 group-hover:text-slate-600 transition-transform duration-200 shrink-0 ml-2"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div id="manager-dropdown"
                                    class="hidden absolute z-50 w-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl overflow-hidden transition-all duration-200 opacity-0 scale-95 origin-top">
                                    <div class="p-2 border-b border-slate-100 bg-slate-50">
                                        <div class="relative flex items-center">
                                            <svg class="w-4 h-4 absolute left-2.5 text-slate-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                            <input type="text" id="manager-search-input" placeholder="Cari..."
                                                autocomplete="off"
                                                class="w-full pl-8 pr-7 py-1.5 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                                            <button type="button" id="manager-clear-search"
                                                class="hidden absolute right-2 text-slate-400 hover:text-slate-600 p-0.5 rounded">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <ul id="manager-options-list"
                                        class="max-h-48 overflow-y-auto p-1 text-xs custom-scrollbar"></ul>

                                    <div id="manager-no-results" class="hidden p-4 text-center text-xs text-slate-400">
                                        Opsi tidak ditemukan
                                    </div>
                                </div>
                            </div>
                            <select id="real-manager-select" class="sr-only" name="signature_manager" required>
                                <option value="">-- Pilih Manajer Bagian --</option>
                                @foreach ($managers as $manager)
                                    <option value="{{ $manager->nama }}" {{ old('signature_manager') == $manager->nama ? 'selected' : '' }}>
                                        {{ $manager->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 mt-5 border-t border-[var(--border)]">
                        <a href="{{ route('b_ijin_keluar_masuk') }}"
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
                </div>
            </div>
        </div>
    </form>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const managerOptions = @json($managers);
        const initialManager = @json(old('signature_manager', ''));

        const mContainer = document.getElementById('manager-select-container');
        const mSelectBtn = document.getElementById('manager-select-button');
        const mSelectedText = document.getElementById('manager-selected-text');
        const mChevron = document.getElementById('manager-chevron');
        const mDropdown = document.getElementById('manager-dropdown');
        const mSearchInput = document.getElementById('manager-search-input');
        const mClearBtn = document.getElementById('manager-clear-search');
        const mOptionsList = document.getElementById('manager-options-list');
        const mNoResults = document.getElementById('manager-no-results');
        const realSelect = document.getElementById('real-manager-select');

        let selectedManager = '';
        let isManagerOpen = false;

        const managers = managerOptions
            .map(item => ({ nama: String(item.nama || '') }))
            .filter(item => item.nama.trim() !== '');

        function renderManagerOptions(filtered) {
            mOptionsList.innerHTML = '';

            if (filtered.length === 0) {
                mNoResults.classList.remove('hidden');
                mOptionsList.classList.add('hidden');
                return;
            }

            mNoResults.classList.add('hidden');
            mOptionsList.classList.remove('hidden');

            filtered.forEach(item => {
                const isSelected = item.nama === selectedManager;
                const li = document.createElement('li');

                li.className = `
                    px-3 py-2 rounded-lg cursor-pointer
                    flex items-center justify-between
                    transition-colors
                    ${isSelected
                        ? 'bg-indigo-50 text-indigo-600 font-semibold'
                        : 'text-slate-700 hover:bg-slate-100'
                    }
                `;

                const span = document.createElement('span');
                span.textContent = item.nama;
                li.appendChild(span);

                if (isSelected) {
                    const icon = document.createElement('span');
                    icon.innerHTML = `
                        <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    `;
                    li.appendChild(icon);
                }

                li.addEventListener('click', () => selectManagerItem(item));
                mOptionsList.appendChild(li);
            });
        }

        function toggleManagerDropdown(show) {
            isManagerOpen = typeof show === 'boolean' ? show : !isManagerOpen;
            mSelectBtn.setAttribute('aria-expanded', isManagerOpen);

            if (isManagerOpen) {
                mDropdown.classList.remove('hidden');
                requestAnimationFrame(() => {
                    mDropdown.classList.remove('opacity-0', 'scale-95');
                    mDropdown.classList.add('opacity-100', 'scale-100');
                });
                mChevron.classList.add('rotate-180');
                setTimeout(() => mSearchInput.focus(), 50);
            } else {
                mDropdown.classList.remove('opacity-100', 'scale-100');
                mDropdown.classList.add('opacity-0', 'scale-95');
                mChevron.classList.remove('rotate-180');
                setTimeout(() => {
                    if (!isManagerOpen) mDropdown.classList.add('hidden');
                }, 150);
            }
        }

        function selectManagerItem(item) {
            selectedManager = item.nama;
            realSelect.value = item.nama;
            mSelectedText.textContent = item.nama;
            mSelectedText.className = 'text-slate-800 font-medium';
            mSearchInput.value = '';
            mClearBtn.classList.add('hidden');
            renderManagerOptions(managers);
            toggleManagerDropdown(false);
        }

        mSelectBtn.addEventListener('click', () => toggleManagerDropdown());

        mSearchInput.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            mClearBtn.classList.toggle('hidden', query.length === 0);
            const filtered = managers.filter(item => item.nama.toLowerCase().includes(query));
            renderManagerOptions(filtered);
        });

        mClearBtn.addEventListener('click', () => {
            mSearchInput.value = '';
            mClearBtn.classList.add('hidden');
            renderManagerOptions(managers);
            mSearchInput.focus();
        });

        document.addEventListener('click', (e) => {
            if (!mContainer.contains(e.target) && isManagerOpen) {
                toggleManagerDropdown(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isManagerOpen) {
                toggleManagerDropdown(false);
                mSelectBtn.focus();
            }
        });

        renderManagerOptions(managers);
        if (initialManager) {
            const found = managers.find(m => m.nama === initialManager);
            if (found) selectManagerItem(found);
        }

        // =====================================
        // TOGGLE JAM BERDASARKAN JENIS IZIN
        // =====================================
        const jenisIzin = document.getElementById('jenis-izin');
        const containerRencanaKeluar = document.getElementById('container-jam-rencana-keluar');
        const inputRencanaKeluar = document.getElementById('jam-rencana-keluar');
        const containerJamDatang = document.getElementById('container-jam-datang');
        const inputJamDatang = document.getElementById('jam-datang');

        function setFieldVisibility(container, input, visible) {
            if (visible) {
                container.classList.remove('hidden');
                input.required = true;
            } else {
                container.classList.add('hidden');
                input.required = false;
                input.value = '';
            }
        }

        function toggleJamByJenisIzin() {
            const val = jenisIzin.value;

            if (val === 'TL') {
                // Terlambat: hanya Jam Datang
                setFieldVisibility(containerRencanaKeluar, inputRencanaKeluar, false);
                setFieldVisibility(containerJamDatang, inputJamDatang, true);
            } else if (val === 'KL') {
                // Keluar Masuk: Jam Rencana Keluar dan Jam Datang
                setFieldVisibility(containerRencanaKeluar, inputRencanaKeluar, true);
                setFieldVisibility(containerJamDatang, inputJamDatang, true);
            } else if (val === 'PA') {
                // Pulang Awal: hanya Jam Rencana Keluar
                setFieldVisibility(containerRencanaKeluar, inputRencanaKeluar, true);
                setFieldVisibility(containerJamDatang, inputJamDatang, false);
            } else {
                // Belum dipilih
                setFieldVisibility(containerRencanaKeluar, inputRencanaKeluar, false);
                setFieldVisibility(containerJamDatang, inputJamDatang, false);
            }
        }

        jenisIzin.addEventListener('change', toggleJamByJenisIzin);
        toggleJamByJenisIzin();

        // =====================================
        // TOGGLE INPUT JAM ISTIRAHAT
        // =====================================
        const termasukIstirahat = document.getElementById('termasuk-istirahat');
        const containerJamIstirahat = document.getElementById('container-jam-istirahat');
        const inputIstirahatAwal = document.getElementById('jam-istirahat-awal');
        const inputIstirahatSelesai = document.getElementById('jam-istirahat-selesai');

        function toggleJamIstirahat() {
            if (termasukIstirahat.value === 'Ya') {
                containerJamIstirahat.classList.remove('hidden');
                inputIstirahatAwal.required = true;
                inputIstirahatSelesai.required = true;
            } else {
                containerJamIstirahat.classList.add('hidden');
                inputIstirahatAwal.required = false;
                inputIstirahatSelesai.required = false;
                inputIstirahatAwal.value = '';
                inputIstirahatSelesai.value = '';
            }
        }

        termasukIstirahat.addEventListener('change', toggleJamIstirahat);
        toggleJamIstirahat();
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('form-simpan');
            if (!form) {
                console.error('Form Izin Keluar Masuk tidak ditemukan!');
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
                    title: 'Konfirmasi Pengajuan',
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
                                Setelah data disubmit, pengajuan akan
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
