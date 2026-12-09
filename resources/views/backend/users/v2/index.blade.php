@extends('layouts.backend.v2.app')
@section('title')
    Users
@endsection
@section('content')
    {{-- <div class="page-header animate-slideInUp">
        <div>
            <div class="breadcrumb"><a href="{{ route('v2.dashboard') }}">Dashboard</a><span class="sep">/</span><span
                    class="current">Users</span></div>
            <h1 class="page-title">Users</h1>
        </div>
        <div class="page-header-actions">
            <button type="button" onclick="openModalTambah()" class="btn btn-primary" aria-label="Tambah user baru">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Tambah Baru
            </button>
        </div>
    </div> --}}
    <div class="page-header animate-slideInUp mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="breadcrumb flex items-center gap-2 text-xs font-medium text-slate-500 mb-1">
                <a href="{{ route('v2.dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <span class="sep text-slate-300">/</span>
                <span class="current text-blue-600 font-semibold">Users</span>
            </div>
            <div class="flex items-center gap-3">
                <div
                    class="p-2.5 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-xl shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h1 class="page-title text-2xl font-bold text-slate-800 tracking-tight">Users</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola user karyawan.</p>
                </div>
            </div>
        </div>

        <div class="page-header-actions">
            <button type="button" onclick="openModalTambah()"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer"
                aria-label="Tambah periode baru">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>Tambah Baru</span>
            </button>
        </div>
    </div>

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
                    <tr
                        class="bg-slate-50/70 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-6">No</th>
                        <th class="py-3.5 px-6">NIK</th>
                        <th class="py-3.5 px-6">Nama</th>
                        <th class="py-3.5 px-6">Email</th>
                        <th class="py-3.5 px-6">No. Telpon</th>
                        <th class="py-3.5 px-6">Terakhir Login</th>
                        <th class="py-3.5 px-6">Roles</th>
                        <th class="py-3.5 px-6 text-center">Action</th>
                    </tr>
                    <tr class="bg-slate-100/70 border-b border-slate-200 text-xs">
                        <th class="py-2 px-4"></th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-nik" oninput="renderTable()" placeholder="Filter NIK..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-nama" oninput="renderTable()" placeholder="Filter Nama..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-email" oninput="renderTable()" placeholder="Filter Email..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-no-telpon" oninput="renderTable()"
                                placeholder="Filter No. Telpon..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4">
                        </th>
                        <th class="py-2 px-4">
                            <input type="text" id="filter-roles" oninput="renderTable()" placeholder="Filter Roles..."
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-normal focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </th>
                        <th class="py-2 px-4 text-center">
                            <button type="button" onclick="resetFilters()" title="Reset Semua Filter"
                                class="px-2.5 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-xs transition-all">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-slate-100 text-sm">
                    @foreach ($users as $key => $user)
                        <tr class="hover:bg-slate-50/80 transition-colors data-row" data-id="{{ $user->id }}"
                            data-id-generate="{{ $user->id_generate }}" data-nik="{{ $user->nik }}"
                            data-nama="{{ $user->name }}" data-email="{{ $user->email }}"
                            data-no-telpon="{{ $user->no_telp }}" data-departemen="{{ $user->departemen }}"
                            data-roles="{{ $user->getRoleNames()->toJson() }}">
                            <td class="py-4 px-6 text-slate-800 row-number">{{ $key + 1 }}</td>
                            <td class="py-4 px-6 text-slate-800">{{ $user->nik }}</td>
                            <td class="py-4 px-6 text-slate-800">
                                <div class="font-bold">{{ $user->name }}</div>
                                <div class="text-xs text-slate-400">Departemen : {{ $user->departemen }}</div>
                            </td>
                            <td class="py-4 px-6 text-slate-800">{!! empty($user->email) ? '<span class="text-red-500">Email Belum Tersedia</span>' : $user->email !!}</td>
                            <td class="py-4 px-6 text-slate-800">{!! empty($user->no_telp) ? '<span class="text-red-500">No. Telpon Belum Tersedia</span>' : $user->no_telp !!}</td>
                            <td class="py-4 px-6 text-slate-800">
                                @if (Cache::has('user-is-online-' . $user->id_generate))
                                    <span class="inline-flex items-center gap-1.5 text-emerald-600 font-medium">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        Online
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-red-500 font-medium">
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                        Offline
                                    </span>

                                    <div class="text-xs text-slate-400 mt-1">
                                        {{ $user->last_seen ?? 'Belum pernah login' }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-slate-800">
                                @if (!empty($user->getRoleNames()))
                                    @foreach ($user->getRoleNames() as $role_name)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $role_name }}
                                        </span>
                                    @endforeach
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <!-- Tempat tombol Edit / Delete -->
                                <button type="button" onclick="openModalEdit(this)"
                                    class="inline-flex items-center gap-1.5 text-white bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 font-semibold rounded-xl text-xs px-3.5 py-2 shadow-md shadow-amber-500/20 transition-all active:scale-95">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    Edit
                                </button>
                                <form action="{{ route('b_user.reset_password', $user->id_generate) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin mereset password user ini? Password akan dikembalikan menjadi NIK.');">
                                    @csrf
                                    <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 text-white bg-gradient-to-r from-button-100 to-button-200 hover:from-button-200 hover:to-button-100 focus:ring-4 focus:outline-none focus:ring-button-100 font-semibold rounded-xl text-xs px-3.5 py-2 shadow-md shadow-button-100 transition-all transform active:scale-95"
                                            aria-label="Reset Password">
                                            <i class="fa-solid fa-sync-alt text-xs"></i> Reset Password
                                        </button>
                                    </div>
                                </form>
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

    @include('backend.users.v2.modalBuat')
    @include('backend.users.v2.modalEdit')

    <!-- Toast Notification Realtime -->
    <div id="toast-notification"
        class="fixed bottom-5 right-5 z-50 hidden transform transition-all duration-300 translate-y-4 opacity-0">
        <div id="toast-box"
            class="flex items-center space-x-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium bg-emerald-50 border-emerald-200 text-emerald-800">
            <i id="toast-icon" class="fa-solid fa-circle-check text-emerald-500 text-base"></i>
            <span id="toast-message">User berhasil ditambahkan!</span>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let currentPage = 1;
        let perPage = 10;
        let searchQuery = "";

        document.addEventListener('DOMContentLoaded', function() {
            renderTable();
        });

        // Helper escape HTML untuk mencegah XSS saat render DOM realtime
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return String(text).replace(/[&<>"']/g, function(m) {
                return map[m];
            });
        }

        // ==========================================
        // SCRIPT SEARCHABLE DROPDOWN NAMA KARYAWAN
        // ==========================================
        function toggleNamaDropdown() {
            const list = document.getElementById('nama-dropdown-list');
            if (list) {
                if (list.classList.contains('hidden')) {
                    openNamaDropdown();
                    document.getElementById('search-nama-input').focus();
                } else {
                    list.classList.add('hidden');
                }
            }
        }

        function openNamaDropdown() {
            const list = document.getElementById('nama-dropdown-list');
            if (list) {
                list.classList.remove('hidden');
                filterNamaOptions();
            }
        }

        function filterNamaOptions() {
            const keyword = document.getElementById('search-nama-input').value.toLowerCase();
            const options = document.querySelectorAll('.nama-option');
            let visibleCount = 0;

            // Reset nilai hidden jika user mengubah teks pencarian secara manual
            const currentHiddenVal = document.getElementById('input-nama').value.toLowerCase();
            if (keyword !== currentHiddenVal) {
                document.getElementById('input-nama').value = '';
            }

            options.forEach(opt => {
                const text = (opt.getAttribute('data-value') || '').toLowerCase();
                if (text.includes(keyword)) {
                    opt.classList.remove('hidden');
                    visibleCount++;
                } else {
                    opt.classList.add('hidden');
                }
            });

            const emptyState = document.getElementById('nama-empty-state');
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        function selectNamaOption(nama) {
            document.getElementById('input-nama').value = nama;
            document.getElementById('search-nama-input').value = nama;
            document.getElementById('nama-dropdown-list').classList.add('hidden');
        }

        // Tutup dropdown nama jika klik di luar area dropdown
        document.addEventListener('click', function(event) {
            const wrapper = document.getElementById('nama-dropdown-wrapper');
            const list = document.getElementById('nama-dropdown-list');
            if (wrapper && list && !wrapper.contains(event.target)) {
                list.classList.add('hidden');
            }
        });

        // ==========================================
        // SCRIPT MODAL TAMBAH USER
        // ==========================================
        function openModalTambah() {
            const modal = document.getElementById('modal-tambah-user');
            modal.classList.remove('hidden');
            // Fokus otomatis ke input pencarian Nama Karyawan
            setTimeout(() => {
                const namaSearchInput = document.getElementById('search-nama-input');
                if (namaSearchInput) namaSearchInput.focus();
            }, 100);
        }

        function closeModalTambah() {
            const modal = document.getElementById('modal-tambah-user');
            const form = document.getElementById('form-tambah-user');
            const namaInput = document.getElementById('input-nama');
            const dropdown = document.getElementById('nama-dropdown-list');
            const searchInput = document.getElementById('search-nama-input');

            if (modal) {
                modal.classList.add('hidden');
            }

            if (form) {
                form.reset();
            }

            if (namaInput) {
                namaInput.value = '';
            }

            if (searchInput) {
                searchInput.value = '';
            }

            if (dropdown) {
                dropdown.classList.add('hidden');
            }
        }

        // Tutup modal jika menekan tombol ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModalTambah();
                closeModalEdit();
            }
        });

        // ==========================================
        // MODAL EDIT USER
        // ==========================================

        function openModalEdit(button) {

            const row = button.closest('.data-row');

            if (!row) {
                showToast('Data user tidak ditemukan.', false);
                return;
            }

            const form = document.getElementById('form-edit-user');
            const modal = document.getElementById('modal-edit-user');

            const userId = row.getAttribute('data-id');

            // Tentukan URL update berdasarkan ID user
            const urlTemplate = form.getAttribute('data-url-template');

            form.action = urlTemplate.replace(
                '__USER_ID__',
                encodeURIComponent(userId)
            );

            // Ambil data user
            const nama = row.getAttribute('data-nama') || '';
            const departemen = row.getAttribute('data-departemen') || '';

            // Isi input
            document.getElementById('edit-user-id').value = userId;
            document.getElementById('edit-input-nama').value = nama;
            document.getElementById('edit-input-departemen').value = departemen;

            // Ambil roles dari data attribute
            let selectedRoles = [];

            try {
                selectedRoles = JSON.parse(
                    row.getAttribute('data-roles') || '[]'
                );
            } catch (error) {
                selectedRoles = (row.getAttribute('data-roles') || '')
                    .split(',')
                    .map(role => role.trim())
                    .filter(Boolean);
            }

            // Reset pilihan roles
            const rolesSelect = document.getElementById('edit-input-roles');

            Array.from(rolesSelect.options).forEach(option => {

                option.selected =
                    selectedRoles.includes(option.value) ||
                    selectedRoles.includes(option.textContent.trim());

            });

            // Tampilkan modal
            modal.classList.remove('hidden');

            setTimeout(() => {
                document.getElementById('edit-input-nama').focus();
            }, 100);
        }


        // Tutup modal edit
        function closeModalEdit() {

            const modal = document.getElementById('modal-edit-user');
            const form = document.getElementById('form-edit-user');

            if (modal) {
                modal.classList.add('hidden');
            }

            if (form) {
                form.reset();
            }

            document.getElementById('edit-user-id').value = '';

        }

        // Helper Notifikasi Toast (Tanpa Alert)
        function showToast(message, isSuccess = true) {
            const toast = document.getElementById('toast-notification');
            const box = document.getElementById('toast-box');
            const icon = document.getElementById('toast-icon');
            const msg = document.getElementById('toast-message');

            msg.textContent = message;
            if (isSuccess) {
                box.className =
                    'flex items-center space-x-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium bg-emerald-50 border-emerald-200 text-emerald-800';
                icon.className = 'fa-solid fa-circle-check text-emerald-500 text-base';
            } else {
                box.className =
                    'flex items-center space-x-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium bg-red-50 border-red-200 text-red-800';
                icon.className = 'fa-solid fa-circle-exclamation text-red-500 text-base';
            }

            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.remove('translate-y-4', 'opacity-0');
            }, 10);

            setTimeout(() => {
                toast.classList.add('translate-y-4', 'opacity-0');
                setTimeout(() => toast.classList.add('hidden'), 300);
            }, 3500);
        }

        // Helper Render Baris Baru ke Tabel secara Realtime
        function appendUserRowRealtime(userData) {
            const tbody = document.getElementById('table-body');

            const nik = userData.nik || '-';
            const nama = userData.name || '-';
            const departemen = userData.departemen || '';
            const email = userData.email || '';
            const noTelp = userData.no_telp || '';
            const lastSeen = userData.last_seen || '';

            const rolesList = Array.isArray(userData.roles) ?
                userData.roles : [];

            // HTML Role
            const rolesBadgesHtml = rolesList.map(role => `
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-1 mb-1">
                    ${escapeHtml(role)}
                </span>
            `).join('');

            const emailHtml = email ?
                escapeHtml(email) :
                '<span class="text-red-500">Email Belum Tersedia</span>';

            const noTelpHtml = noTelp ?
                escapeHtml(noTelp) :
                '<span class="text-red-500">No. Telpon Belum Tersedia</span>';

            const newRow = document.createElement('tr');

            newRow.className =
                'bg-blue-50/60 hover:bg-slate-50/80 transition-colors duration-700 data-row';

            newRow.setAttribute('data-nik', nik);
            newRow.setAttribute('data-nama', nama);
            newRow.setAttribute('data-email', email);
            newRow.setAttribute('data-no-telpon', noTelp);
            newRow.setAttribute('data-departemen', departemen);
            newRow.setAttribute('data-roles', rolesList.join(', '));

            newRow.innerHTML = `

                <!-- 1. Nomor -->
                <td class="py-4 px-6 text-slate-800 row-number"></td>

                <!-- 2. NIK -->
                <td class="py-4 px-6 text-slate-800">
                    ${escapeHtml(nik)}
                </td>

                <!-- 3. Nama -->
                <td class="py-4 px-6 text-slate-800">
                    <div class="font-bold">
                        ${escapeHtml(nama)}
                    </div>

                    <div class="text-xs text-slate-400">
                        Departemen : ${escapeHtml(departemen)}
                    </div>
                </td>

                <!-- 4. Email -->
                <td class="py-4 px-6 text-slate-800">
                    ${emailHtml}
                </td>

                <!-- 5. No Telepon -->
                <td class="py-4 px-6 text-slate-800">
                    ${noTelpHtml}
                </td>

                <!-- 6. Terakhir Login -->
                <td class="py-4 px-6 text-slate-800">
                    <span class="inline-flex items-center gap-1.5 text-red-500 font-medium">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                        Offline
                    </span>

                    <div class="text-xs text-slate-400 mt-1">
                        ${lastSeen ? escapeHtml(lastSeen) : 'Belum pernah login'}
                    </div>
                </td>

                <!-- 7. Roles -->
                <td class="py-4 px-6 text-slate-800">
                    ${rolesBadgesHtml}
                </td>

                <!-- 8. Action -->
                <td class="py-4 px-6 text-center">
                    <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">

                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 text-white bg-gradient-to-r from-button-100 to-button-200 font-semibold rounded-xl text-xs px-3.5 py-2 shadow-md"
                            aria-label="Reset Password"
                            disabled
                            title="Muat ulang halaman untuk mengakses tindakan ini"
                        >
                            <i class="fa-solid fa-sync-alt text-xs"></i>
                            Reset Password
                        </button>

                    </div>
                </td>
            `;

            // Masukkan data baru
            tbody.prepend(newRow);

            // Kembali ke halaman pertama
            currentPage = 1;

            // Render ulang tabel
            renderTable();

            // Highlight data baru
            setTimeout(() => {
                newRow.classList.remove('bg-blue-50/60');
            }, 2500);
        }

        // Handler submit form secara Realtime (AJAX Fetch + Fallback Client-Side)
        async function handleFormSubmit(event) {
            event.preventDefault();

            const form = event.target;
            const namaVal = document.getElementById('input-nama').value.trim();

            // Validasi pastikan user memilih nama dari daftar dropdown
            if (!namaVal) {
                const searchInput = document.getElementById('search-nama-input');
                searchInput.focus();
                openNamaDropdown();
                showToast('Silakan pilih Nama Lengkap dari daftar terlebih dahulu.', false);
                return;
            }

            const departemenVal = document.getElementById('input-departemen').value.trim();
            if (!departemenVal) {
                document.getElementById('input-departemen').focus();
                showToast('Silakan pilih Departemen terlebih dahulu.', false);
                return;
            }

            const rolesSelect = document.getElementById('input-roles');
            const selectedRolesText = Array.from(rolesSelect.selectedOptions).map(opt => opt.text);
            if (selectedRolesText.length === 0) {
                rolesSelect.focus();
                showToast('Silakan pilih minimal satu Role.', false);
                return;
            }

            // Konfirmasi SweetAlert2 sebelum submit
            const confirmResult = await Swal.fire({
                title: 'Konfirmasi Simpan Data',
                html: `Apakah Anda yakin ingin menambahkan user <b>${escapeHtml(namaVal)}</b> (${escapeHtml(departemenVal)})?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl px-4 py-2.5 text-sm font-semibold',
                    cancelButton: 'rounded-xl px-4 py-2.5 text-sm font-medium'
                }
            });

            if (!confirmResult.isConfirmed) {
                return;
            }

            const actionUrl = form.getAttribute('action');

            // Jika action belum diisi route Laravel (masih kosong / '#'), langsung update tabel di UI
            if (!actionUrl || actionUrl.trim() === '' || actionUrl === '#') {
                showToast('URL penyimpanan user belum dikonfigurasi.', false);
                return;
            }

            // Jika action sudah diisi route Laravel, kirim via AJAX Fetch agar tanpa reload halaman
            const submitBtn = document.getElementById('btn-submit-user');
            const originalBtnHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i><span>Menyimpan...</span>`;

            try {
                const formData = new FormData(form);
                const csrfInput = form.querySelector('input[name="_token"]');
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfInput ? csrfInput.value : (csrfMeta ? csrfMeta.getAttribute('content') : '');

                const response = await fetch(actionUrl, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        ...(csrfToken ? {
                            'X-CSRF-TOKEN': csrfToken
                        } : {})
                    },
                    body: formData
                });

                // Cek apakah server mengembalikan JSON atau HTML redirect
                const contentType = response.headers.get('content-type') || '';
                let result = {};
                if (contentType.includes('application/json')) {
                    result = await response.json();
                } else if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Server Error Response:', errorText);
                    throw new Error(`Server Error (${response.status})`);
                }

                if (!response.ok) {
                    // Ambil pesan validasi pertama dari Laravel (422 Unprocessable Entity) jika ada
                    let errorMsg = result.message || 'Gagal menyimpan data user.';
                    if (result.errors) {
                        const firstKey = Object.keys(result.errors)[0];
                        if (firstKey && result.errors[firstKey][0]) {
                            errorMsg = result.errors[firstKey][0];
                        }
                    }
                    showToast(errorMsg, false);
                    return;
                }

                // Ambil data kembalian dari JSON controller Laravel (jika ada), atau gunakan input form
                const savedUser = result.user || {};
                appendUserRowRealtime({
                    nik: savedUser.nik || '-',
                    name: savedUser.name || namaVal,
                    departemen: savedUser.departemen || departemenVal,
                    email: savedUser.email || '',
                    no_telp: savedUser.no_telp || '',
                    roles: result.roles || selectedRolesText
                });

                closeModalTambah();
                showToast(result.message || 'User berhasil disimpan secara realtime!');
            } catch (error) {
                console.error('Error submitting form:', error);
                showToast('Terjadi kesalahan koneksi atau server saat menyimpan data.', false);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        }

        // ==========================================
        // SCRIPT FILTER & PAGINATION TABEL
        // ==========================================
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
            document.getElementById('filter-nik').value = '';
            document.getElementById('filter-nama').value = '';
            document.getElementById('filter-email').value = '';
            document.getElementById('filter-no-telpon').value = '';
            document.getElementById('filter-roles').value = '';
            searchQuery = '';
            currentPage = 1;
            renderTable();
        }

        function renderTable() {
            const rows = Array.from(document.querySelectorAll('.data-row'));

            // Ambil nilai dari kolom filter thead
            const fNik = document.getElementById('filter-nik').value.toLowerCase();
            const fNama = document.getElementById('filter-nama').value.toLowerCase();
            const fEmail = document.getElementById('filter-email').value.toLowerCase();
            const fNoTelpon = document.getElementById('filter-no-telpon').value.toLowerCase();
            const fRoles = document.getElementById('filter-roles').value.toLowerCase();

            // 1. Filter rows
            const filteredRows = rows.filter(row => {
                const nik = (row.getAttribute('data-nik') || '').toLowerCase();
                const nama = (row.getAttribute('data-nama') || '').toLowerCase();
                const email = (row.getAttribute('data-email') || '').toLowerCase();
                const noTelpon = (row.getAttribute('data-no-telpon') || '').toLowerCase();
                const roles = (row.getAttribute('data-roles') || '').toLowerCase();
                const departemen = (row.getAttribute('data-departemen') || '').toLowerCase();

                // Cek kecocokan pencarian global
                const matchesGlobal = !searchQuery ||
                    nik.includes(searchQuery) ||
                    nama.includes(searchQuery) ||
                    email.includes(searchQuery) ||
                    noTelpon.includes(searchQuery) ||
                    departemen.includes(searchQuery) ||
                    roles.includes(searchQuery);

                // Cek kecocokan per kolom (thead filters)
                const matchesNik = !fNik || nik.includes(fNik);
                const matchesNama = !fNama || nama.includes(fNama);
                const matchesEmail = !fEmail || email.includes(fEmail);
                const matchesNoTelpon = !fNoTelpon || noTelpon.includes(fNoTelpon);
                const matchesRoles = !fRoles || roles.includes(fRoles);

                return matchesGlobal && matchesNik && matchesNama && matchesEmail && matchesNoTelpon &&
                    matchesRoles;
            });

            // 2. Pagination calculation
            const totalPages = Math.ceil(filteredRows.length / perPage) || 1;
            if (currentPage > totalPages) currentPage = totalPages;

            const startIndex = (currentPage - 1) * perPage;
            const endIndex = startIndex + perPage;

            // 3. Hide / Show rows & Update nomor urut
            rows.forEach(row => row.style.display = 'none');
            const paginatedRows = filteredRows.slice(startIndex, endIndex);
            paginatedRows.forEach((row, index) => {
                row.style.display = '';
                const numCell = row.querySelector('.row-number');
                if (numCell) numCell.textContent = startIndex + index + 1;
            });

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
            prevBtn.type = 'button';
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
                    pageBtn.type = 'button';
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
            nextBtn.type = 'button';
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
        // SUBMIT FORM EDIT USER (AJAX)
        // ==========================================

        async function handleEditFormSubmit(event) {

            event.preventDefault();

            const form = event.target;

            const userId = document.getElementById('edit-user-id').value;
            const nama = document.getElementById('edit-input-nama').value.trim();
            const departemen = document.getElementById('edit-input-departemen').value;

            const rolesSelect = document.getElementById('edit-input-roles');

            const selectedRoles = Array.from(rolesSelect.selectedOptions)
                .map(option => option.value);

            const selectedRolesText = Array.from(rolesSelect.selectedOptions)
                .map(option => option.textContent.trim());

            // Validasi
            if (!nama) {
                showToast('Nama lengkap wajib diisi.', false);
                return;
            }

            if (!departemen) {
                showToast('Silakan pilih departemen.', false);
                return;
            }

            if (selectedRoles.length === 0) {
                showToast('Silakan pilih minimal satu Role.', false);
                return;
            }

            // Konfirmasi update
            const confirmResult = await Swal.fire({
                title: 'Konfirmasi Update Data',
                html: `Apakah Anda yakin ingin memperbarui data user <b>${escapeHtml(nama)}</b>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d97706',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Update!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl px-4 py-2.5 text-sm font-semibold',
                    cancelButton: 'rounded-xl px-4 py-2.5 text-sm font-medium'
                }
            });

            if (!confirmResult.isConfirmed) {
                return;
            }

            const submitBtn = document.getElementById('btn-update-user');
            const originalBtnHtml = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = `
        <i class="fa-solid fa-spinner fa-spin"></i>
        <span>Mengupdate...</span>
    `;

            try {

                const formData = new FormData(form);

                const csrfInput = form.querySelector('input[name="_token"]');
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');

                const csrfToken = csrfInput ?
                    csrfInput.value :
                    (csrfMeta ? csrfMeta.getAttribute('content') : '');

                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        ...(csrfToken ? {
                            'X-CSRF-TOKEN': csrfToken
                        } : {})
                    },
                    body: formData
                });

                const contentType = response.headers.get('content-type') || '';

                let result = {};

                if (contentType.includes('application/json')) {
                    result = await response.json();
                } else if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Update error:', errorText);
                    throw new Error(`Server Error (${response.status})`);
                }

                if (!response.ok) {

                    let errorMsg = result.message || 'Gagal memperbarui data user.';

                    if (result.errors) {
                        const firstKey = Object.keys(result.errors)[0];

                        if (firstKey && result.errors[firstKey][0]) {
                            errorMsg = result.errors[firstKey][0];
                        }
                    }

                    showToast(errorMsg, false);
                    return;
                }

                // Data hasil update dari controller
                const savedUser = result.user || {};

                const updatedRoles = Array.isArray(result.roles) ?
                    result.roles :
                    selectedRolesText;

                // Perbarui baris tabel tanpa reload
                updateUserRowRealtime({
                    id: userId,
                    id_generate: savedUser.id_generate || '',
                    nik: savedUser.nik || '',
                    name: savedUser.name || nama,
                    departemen: savedUser.departemen || departemen,
                    email: savedUser.email || '',
                    no_telp: savedUser.no_telp || '',
                    roles: updatedRoles
                });

                closeModalEdit();

                showToast(result.message || 'Data user berhasil diperbarui!');

            } catch (error) {

                console.error('Error update user:', error);

                showToast(
                    'Terjadi kesalahan koneksi atau server saat memperbarui user.',
                    false
                );

            } finally {

                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;

            }
        }

        // ==========================================
        // UPDATE BARIS TABEL SECARA REALTIME
        // ==========================================

        function updateUserRowRealtime(userData) {

            const rows = Array.from(
                document.querySelectorAll('#table-body .data-row')
            );

            const row = rows.find(item =>
                item.getAttribute('data-id') === String(userData.id)
            );

            if (!row) {
                renderTable();
                return;
            }

            const nik = userData.nik || '-';
            const nama = userData.name || '-';
            const departemen = userData.departemen || '';
            const email = userData.email || '';
            const noTelp = userData.no_telp || '';

            const rolesList = Array.isArray(userData.roles) ?
                userData.roles :
                [];

            // Update atribut baris
            row.setAttribute('data-nik', nik);
            row.setAttribute('data-nama', nama);
            row.setAttribute('data-email', email);
            row.setAttribute('data-no-telpon', noTelp);
            row.setAttribute('data-departemen', departemen);
            row.setAttribute('data-roles', JSON.stringify(rolesList));

            if (userData.id_generate) {
                row.setAttribute('data-id-generate', userData.id_generate);
            }

            // Update kolom NIK
            row.children[1].textContent = nik;

            // Update kolom Nama dan Departemen
            row.children[2].innerHTML = `
        <div class="font-bold">${escapeHtml(nama)}</div>
        <div class="text-xs text-slate-400">
            Departemen : ${escapeHtml(departemen)}
        </div>
    `;

            // Update kolom Email
            row.children[3].innerHTML = email ?
                escapeHtml(email) :
                '<span class="text-red-500">Email Belum Tersedia</span>';

            // Update kolom Nomor Telepon
            row.children[4].innerHTML = noTelp ?
                escapeHtml(noTelp) :
                '<span class="text-red-500">No. Telpon Belum Tersedia</span>';

            // Update kolom Roles
            const rolesHtml = rolesList.map(role => `
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-1 mb-1">
            ${escapeHtml(role)}
        </span>
    `).join('');

            row.children[6].innerHTML = rolesHtml;

            // Highlight perubahan
            row.classList.add('bg-amber-50');

            setTimeout(() => {
                row.classList.remove('bg-amber-50');
            }, 2000);

            // Render ulang filter dan pagination
            renderTable();
        }
    </script>
@endsection
