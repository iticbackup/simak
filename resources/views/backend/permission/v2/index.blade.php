@extends('layouts.backend.v2.app')
@section('title')
    Permissions
@endsection
@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endsection
@section('content')
    <div class="mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Manajemen Permission</h1>
            <p class="text-sm text-slate-500">Kelola daftar hak akses (permission) dan guard untuk kebutuhan role akses.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Form Tambah Permission -->
            <div class="lg:col-span-4">
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="mb-4 text-base font-semibold text-slate-900">Tambah Permission</h2>

                    <form id="formCreatePermission" action="{{ route('permissions.simpan') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">
                                Nama Permission <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" id="name" name="name"
                                placeholder="Contoh: users-list, users-create" required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            <p class="mt-1 text-xs text-slate-500">Gunakan format <code
                                    class="rounded bg-slate-100 px-1">modul-aksi</code> agar otomatis terkelompok di halaman
                                Role.</p>
                        </div>

                        <div class="mb-5">
                            <label for="guard_name" class="mb-1.5 block text-sm font-medium text-slate-700">
                                Guard Name <span class="text-rose-600">*</span>
                            </label>
                            <select id="guard_name" name="guard_name" required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="web" selected>web</option>
                                <option value="api">api</option>
                            </select>
                        </div>

                        <button type="submit" id="btnSavePermission"
                            class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition">
                            Simpan Permission
                        </button>
                    </form>
                </div>
            </div>

            <!-- Tabel Daftar Permission -->
            <div class="lg:col-span-8">
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="mb-4 text-base font-semibold text-slate-900">Daftar Permission</h2>

                    <div class="overflow-x-auto">
                        <table id="permissionsTable" class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                                <tr>
                                    <th class="px-3 py-3">No</th>
                                    <th class="px-3 py-3">Nama Permission</th>
                                    <th class="px-3 py-3">Grup</th>
                                    <th class="px-3 py-3">Guard</th>
                                    <th class="px-3 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Permission -->
    <div id="editPermissionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4"
        aria-hidden="true">
        <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-xl">
            <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-lg font-semibold text-slate-900">Edit Permission</h3>
                <button type="button" id="closeEditModal"
                    class="rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    &times;
                </button>
            </div>

            <form id="formEditPermission" action="{{ route('permissions.update') }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id" name="edit_id">

                <div class="mb-4">
                    <label for="edit_name" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Nama Permission <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="edit_name" name="edit_name" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                </div>

                <div class="mb-5">
                    <label for="edit_guard_name" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Guard Name <span class="text-rose-600">*</span>
                    </label>
                    <select id="edit_guard_name" name="edit_guard_name" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        <option value="web">web</option>
                        <option value="api">api</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" id="btnCancelEdit"
                        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit" id="btnUpdatePermission"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let permissionsTable;
        const editModal = $('#editPermissionModal');

        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            permissionsTable = $('#permissionsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('permissions.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'px-3 py-3'
                    },
                    {
                        data: 'name',
                        name: 'name',
                        className: 'px-3 py-3 font-medium text-slate-900'
                    },
                    {
                        data: 'group',
                        name: 'group',
                        orderable: false,
                        searchable: false,
                        className: 'px-3 py-3'
                    },
                    {
                        data: 'guard_badge',
                        name: 'guard_name',
                        className: 'px-3 py-3'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'px-3 py-3'
                    }
                ]
            });

            // Simpan permission baru
            $('#formCreatePermission').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const btn = $('#btnSavePermission');

                btn.prop('disabled', true).text('Menyimpan...');

                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    success: function(res) {
                        Swal.fire({
                            icon: res.message_type || 'success',
                            title: res.message_title || 'Berhasil!',
                            text: res.message_content
                        });
                        form[0].reset();
                        $('#guard_name').val('web');
                        permissionsTable.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON?.errors;
                        Swal.fire({
                            icon: 'error',
                            title: xhr.responseJSON?.message_title || 'Gagal',
                            html: Array.isArray(errors) ? errors.join('<br>') : (xhr
                                .responseJSON?.message_content ||
                                'Terjadi kesalahan.')
                        });
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Simpan Permission');
                    }
                });
            });

            // Update permission
            $('#formEditPermission').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const btn = $('#btnUpdatePermission');

                btn.prop('disabled', true).text('Menyimpan...');

                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    success: function(res) {
                        Swal.fire({
                            icon: res.message_type || 'success',
                            title: res.message_title || 'Berhasil!',
                            text: res.message_content
                        });
                        closeEditModal();
                        permissionsTable.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON?.errors;
                        Swal.fire({
                            icon: 'error',
                            title: xhr.responseJSON?.message_title || 'Gagal',
                            html: Array.isArray(errors) ? errors.join('<br>') : (xhr
                                .responseJSON?.message_content ||
                                'Terjadi kesalahan.')
                        });
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Simpan Perubahan');
                    }
                });
            });

            $('#closeEditModal, #btnCancelEdit').on('click', closeEditModal);
            editModal.on('click', function(e) {
                if (e.target === this) {
                    closeEditModal();
                }
            });
        });

        function closeEditModal() {
            editModal.addClass('hidden').removeClass('flex');
        }

        function editPermission(id) {
            $.get("{{ url('permissions') }}/" + id + "/detail", function(res) {
                if (res.success) {
                    $('#edit_id').val(res.data.id);
                    $('#edit_name').val(res.data.name);
                    $('#edit_guard_name').val(res.data.guard_name);
                    editModal.removeClass('hidden').addClass('flex');
                }
            }).fail(function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: xhr.responseJSON?.message_content || 'Gagal memuat detail permission.'
                });
            });
        }

        function deletePermission(id) {
            Swal.fire({
                title: 'Hapus Permission?',
                text: 'Permission yang dihapus akan terlepas dari role terkait.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ url('backend/permissions') }}/" + id,
                        method: 'DELETE',
                        success: function(res) {
                            Swal.fire({
                                icon: res.message_type || 'success',
                                title: res.message_title || 'Berhasil!',
                                text: res.message_content
                            });
                            permissionsTable.ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: xhr.responseJSON?.message_content ||
                                    'Gagal menghapus permission.'
                            });
                        }
                    });
                }
            });
        }
    </script>
@endsection
