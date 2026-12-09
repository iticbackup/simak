@extends('layouts.backend.v2.app')
@section('title')
    Buat Izin Absensi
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
                <a href="{{ route('b_ijin_keluar_masuk') }}">Izin Absensi</a>
                <span class="sep">/</span>
                <span class="current">Buat Baru</span>
            </div>
            <h1 class="page-title">Buat Baru - Izin Absensi</h1>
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
                <form action="{{ route('b_ijin_absen.simpan') }}" method="post" enctype="multipart/form-data">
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
                    <div>
                        <p class="text-sm mb-4">Kami yang bertanda tangan di bawah ini :</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-5">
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
                                for="hari">Hari
                                <span class="text-[var(--danger)]">*</span></label>
                            <select id="hari" name="hari" class="form-input form-select">
                                <option value="">-- Pilih Hari --</option>
                                <option value="Senin" {{ old('hari') == 'Senin' ? 'selected' : '' }}>Senin</option>
                                <option value="Selasa" {{ old('hari') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                                <option value="Rabu" {{ old('hari') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                                <option value="Kamis" {{ old('hari') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                                <option value="Jumat" {{ old('hari') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                                <option value="Sabtu" {{ old('hari') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                                <option value="Minggu" {{ old('hari') == 'Minggu' ? 'selected' : '' }}>Minggu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="tgl_mulai">Tanggal
                                Mulai <span class="text-[var(--danger)]">*</span></label>
                            <input id="tgl_mulai" type="date" name="tgl_mulai" class="form-input"
                                value="{{ old('tgl_mulai') }}">
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                                for="tgl_berakhir">Tanggal
                                Berakhir <span class="text-[var(--danger)]">*</span></label>
                            <input id="tgl_berakhir" type="date" name="tgl_berakhir" class="form-input"
                                value="{{ old('tgl_berakhir') }}">
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                                for="kategori-izin">Kategori
                                Izin <span class="text-[var(--danger)]">*</span></label>
                            <select id="kategori-izin" name="kategori_izin" class="form-input form-select">
                                <option value="">-- Pilih Kategori Izin --</option>
                                <option value="CT" {{ old('kategori_izin') == 'CT' ? 'selected' : '' }}>Cuti</option>
                                <option value="IP" {{ old('kategori_izin') == 'IP' ? 'selected' : '' }}>Izin Pulang
                                    Awal
                                </option>
                                <option value="IS" {{ old('kategori_izin') == 'IS' ? 'selected' : '' }}>Izin Sakit
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="saksi-1">Saksi 1
                                <span class="text-[var(--danger)]">*</span></label>
                            <select id="saksi-1" name="saksi_1" class="form-input form-select searchable-select">
                                <option value="">-- Pilih Saksi 1 --</option>
                                @foreach ($saksis as $saksi_1)
                                    <option value="{{ $saksi_1->nama . '|' . $saksi_1->nik }}"
                                        {{ old('saksi_1') == $saksi_1->nama . '|' . $saksi_1->nik ? 'selected' : '' }}>
                                        {{ $saksi_1->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2" for="saksi-2">Saksi 2
                                <span class="text-[var(--danger)]">*</span></label>
                            <select id="saksi-2" name="saksi_2" class="form-input form-select searchable-select">
                                <option value="">-- Pilih Saksi 2 --</option>
                                @foreach ($saksis as $saksi_2)
                                    <option value="{{ $saksi_2->nama . '|' . $saksi_2->nik }}"
                                        {{ old('saksi_2') == $saksi_2->nama . '|' . $saksi_2->nik ? 'selected' : '' }}>
                                        {{ $saksi_2->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                                for="mengetahui-manager-bagian">Mengetahui Manajer Bagian
                                <span class="text-[var(--danger)]">*</span></label>
                            <select id="mengetahui-manager-bagian" name="manager_bagian"
                                class="form-input form-select searchable-select">
                                <option value="">-- Pilih Manajer Bagian --</option>
                                @foreach ($managers as $manager)
                                    <option value="{{ $manager->nama . '|' . $manager->nik }}"
                                        {{ old('manager_bagian') == $manager->nama . '|' . $manager->nik ? 'selected' : '' }}>
                                        {{ $manager->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-1 gap-4 mb-5">
                        <div>
                            <label class="block text-[13px] font-semibold text-[var(--text)] mb-2"
                                for="tgl_berakhir">Deskripsi Keperluan</label>
                            <textarea name="keperluan" class="form-input" id="" cols="30" rows="5"
                                placeholder="Deskripsi Keperluan"></textarea>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-1 gap-4 mb-5">
                        <!-- Header -->
                        <div class="mb-6">
                            <h2 class="text-xl sm:text-1xl font-bold text-slate-900">Lampirkan Dokumen</h2>
                            <p class="text-sm text-slate-500 mt-1">Unggah beberapa file sekaligus. Mendukung JPG, PDF
                                (Maks. 10MB per file).</p>
                        </div>
                        <!-- Area Notifikasi / Pesan Error (Pengganti alert) -->
                        <div id="notification-box"
                            class="hidden mb-4 p-3.5 rounded-xl text-sm font-medium flex items-center justify-between transition-all">
                            <span id="notification-text"></span>
                            <button type="button" onclick="hideNotification()"
                                class="ml-3 text-current opacity-70 hover:opacity-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <!-- Area Dropzone -->
                        <div id="dropzone"
                            class="relative border-2 border-dashed border-slate-300 hover:border-indigo-500 bg-slate-50/50 hover:bg-indigo-50/30 rounded-xl p-8 text-center transition-all duration-200 cursor-pointer group">
                            <!-- Input File Tersembunyi (Multiple) -->
                            <input type="file" name="file_attachment[]" id="file-input" multiple
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                accept="image/*,.pdf">
                            <div class="flex flex-col items-center justify-center pointer-events-none">
                                <!-- Ikon Upload -->
                                <div
                                    class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                        </path>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-700">
                                    <span class="text-indigo-600">Klik untuk memilih file</span> atau seret dan
                                    lepas di sini
                                </p>
                                <p class="text-xs text-slate-400 mt-1">PNG, JPG (Maks. 10MB)</p>
                            </div>
                        </div>
                        <!-- Header Daftar File (Muncul jika ada file) -->
                        <div id="file-list-header" class="hidden flex items-center justify-between mt-6 mb-3">
                            <span class="text-sm font-semibold text-slate-700">
                                File Terpilih (<span id="file-count">0</span>)
                            </span>
                            <button type="button" onclick="clearAllFiles()"
                                class="text-xs font-medium text-rose-600 hover:text-rose-700 hover:underline">
                                Hapus Semua
                            </button>
                        </div>
                        <!-- Kontainer Daftar Pratinjau File -->
                        <ul id="file-list" class="space-y-2.5 max-h-64 overflow-y-auto pr-1">
                            <!-- Item file akan dirender di sini melalui JavaScript -->
                        </ul>
                    </div>
                    <div class="mb-4">
                        <p class="text-sm mb-4">Dengan surat permohonan izin ini saya sampaikan. Atas perhatian dan kerja
                            sama yang
                            diberikan saya ucapkan terimakasih.</p>
                        <p class="text-sm">Hormat Saya,</p>
                        <p class="text-sm font-bold">{{ auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm"><span class="text-red-500">*</span> Bersedia bersaksi dan dikenakan sanksi
                            apabila dalam kesaksian ini saya berbohong.</p>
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
    <script>
        // ==========================================
        // FILE UPLOAD MANAGEMENT
        // ==========================================

        let selectedFiles = [];
        const MAX_FILE_SIZE = 10 * 1024 * 1024; // 10MB

        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('file-input');
        const fileList = document.getElementById('file-list');
        const fileListHeader = document.getElementById('file-list-header');
        const fileCount = document.getElementById('file-count');
        const notificationBox = document.getElementById('notification-box');
        const notificationText = document.getElementById('notification-text');

        const form = fileInput.closest('form');

        // Sinkronisasi selectedFiles dengan input file HTML
        function syncFileInput() {
            const dataTransfer = new DataTransfer();

            selectedFiles.forEach(file => {
                dataTransfer.items.add(file);
            });

            fileInput.files = dataTransfer.files;
        }

        // ==========================================
        // PILIH FILE
        // ==========================================

        fileInput.addEventListener('change', function(e) {
            handleFiles(e.target.files);
        });

        // ==========================================
        // DRAG & DROP
        // ==========================================

        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();

                dropzone.classList.add(
                    'border-indigo-500',
                    'bg-indigo-50/60'
                );
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();

                dropzone.classList.remove(
                    'border-indigo-500',
                    'bg-indigo-50/60'
                );
            });
        });

        dropzone.addEventListener('drop', function(e) {
            handleFiles(e.dataTransfer.files);
        });

        // ==========================================
        // PROSES FILE
        // ==========================================

        function handleFiles(files) {
            hideNotification();

            const newFiles = Array.from(files);
            let errorMessages = [];

            newFiles.forEach(file => {

                // Validasi ukuran
                if (file.size > MAX_FILE_SIZE) {
                    errorMessages.push(
                        `"${file.name}" melebihi batas 10MB.`
                    );
                    return;
                }

                // Validasi tipe file
                const allowedExtensions = [
                    'jpg', 'jpeg', 'png', 'gif',
                    'pdf', 'doc', 'docx',
                    'xls', 'xlsx', 'txt'
                ];

                const extension = file.name
                    .split('.')
                    .pop()
                    .toLowerCase();

                if (!allowedExtensions.includes(extension)) {
                    errorMessages.push(
                        `"${file.name}" memiliki format yang tidak didukung.`
                    );
                    return;
                }

                // Cek duplikasi
                const isDuplicate = selectedFiles.some(f =>
                    f.name === file.name && f.size === file.size
                );

                if (isDuplicate) {
                    errorMessages.push(
                        `"${file.name}" sudah ada dalam daftar.`
                    );
                    return;
                }

                // ID unik
                file.id = Math.random()
                    .toString(36)
                    .substring(2, 9);

                selectedFiles.push(file);
            });

            // PENTING: Sinkronisasi file ke input HTML
            syncFileInput();

            if (errorMessages.length > 0) {
                showNotification(
                    errorMessages.join(' '),
                    'error'
                );
            }

            renderFileList();
        }

        // ==========================================
        // TAMPILKAN DAFTAR FILE
        // ==========================================

        function renderFileList() {
            fileList.innerHTML = '';
            fileCount.textContent = selectedFiles.length;

            fileListHeader.classList.toggle(
                'hidden',
                selectedFiles.length === 0
            );

            selectedFiles.forEach(file => {

                const li = document.createElement('li');

                li.className =
                    'animate-fade-in flex items-center justify-between p-3 bg-slate-50 border border-slate-200/80 rounded-xl hover:bg-slate-100/70 transition-colors';

                const isImage = file.type.startsWith('image/');

                let previewHTML = '';

                if (isImage) {
                    const objectUrl = URL.createObjectURL(file);

                    previewHTML = `
                <img src="${objectUrl}"
                    alt=""
                    class="w-10 h-10 rounded-lg object-cover border border-slate-200 flex-shrink-0">
            `;
                } else {
                    previewHTML = `
                <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center flex-shrink-0 font-bold text-xs uppercase">
                    ${getFileExtension(file.name)}
                </div>
            `;
                }

                // Gunakan DOM textContent untuk nama file
                const wrapper = document.createElement('div');
                wrapper.className = 'flex items-center gap-3 min-w-0 pr-3';

                const preview = document.createElement('div');
                preview.innerHTML = previewHTML;

                const detail = document.createElement('div');
                detail.className = 'min-w-0';

                const name = document.createElement('p');
                name.className = 'text-sm font-medium text-slate-800 truncate';
                name.textContent = file.name;

                const size = document.createElement('p');
                size.className = 'text-xs text-slate-400';
                size.textContent = formatFileSize(file.size);

                detail.append(name, size);
                wrapper.append(preview, detail);

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className =
                    'p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg';

                removeButton.textContent = 'Hapus';

                removeButton.addEventListener('click', function() {
                    removeFile(file.id);
                });

                li.append(wrapper, removeButton);
                fileList.appendChild(li);
            });
        }

        // ==========================================
        // HAPUS SATU FILE
        // ==========================================

        function removeFile(id) {
            selectedFiles = selectedFiles.filter(
                file => file.id !== id
            );

            syncFileInput();
            renderFileList();
        }

        // ==========================================
        // HAPUS SEMUA FILE
        // ==========================================

        function clearAllFiles() {
            selectedFiles = [];

            syncFileInput();
            hideNotification();
            renderFileList();
        }

        // ==========================================
        // FORMAT UKURAN FILE
        // ==========================================

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';

            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];

            const i = Math.floor(Math.log(bytes) / Math.log(k));

            return parseFloat(
                (bytes / Math.pow(k, i)).toFixed(2)
            ) + ' ' + sizes[i];
        }

        // ==========================================
        // EKSTENSI FILE
        // ==========================================

        function getFileExtension(filename) {
            return filename
                .slice((filename.lastIndexOf('.') - 1 >>> 0) + 2)
                .substring(0, 4) || 'FILE';
        }

        // ==========================================
        // NOTIFIKASI
        // ==========================================

        function showNotification(message, type = 'success') {
            notificationText.textContent = message;

            notificationBox.classList.remove(
                'hidden',
                'bg-rose-50',
                'text-rose-700',
                'border-rose-200',
                'bg-emerald-50',
                'text-emerald-700',
                'border-emerald-200'
            );

            if (type === 'error') {
                notificationBox.classList.add(
                    'bg-rose-50',
                    'text-rose-700',
                    'border',
                    'border-rose-200'
                );
            } else {
                notificationBox.classList.add(
                    'bg-emerald-50',
                    'text-emerald-700',
                    'border',
                    'border-emerald-200'
                );
            }
        }

        function hideNotification() {
            notificationBox.classList.add('hidden');
        }

        // ==========================================
        // VALIDASI SEBELUM SUBMIT
        // ==========================================

        form.addEventListener('submit', function(e) {

            // Sinkronisasi terakhir sebelum dikirim
            syncFileInput();

            if (selectedFiles.length !== fileInput.files.length) {
                e.preventDefault();

                showNotification(
                    'File belum berhasil diproses. Silakan pilih ulang.',
                    'error'
                );

                return;
            }

            // Form dapat dilanjutkan ke Laravel
        });
    </script>
@endsection
