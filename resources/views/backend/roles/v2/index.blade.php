@extends('layouts.backend.v2.app')
@section('title')
    Roles
@endsection
@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endsection
@section('content')
    <div class="mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Manajemen Role & Hak Akses</h1>
                <p class="text-sm text-slate-500">Kelola role pengguna dan daftar permission akses sistem.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Form Tambah Role -->
            <div class="lg:col-span-5">
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="mb-4 text-base font-semibold text-slate-900">Tambah Role Baru</h2>

                    <form id="formCreateRole" action="{{ route('roles.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label for="roleName" class="mb-1.5 block text-sm font-medium text-slate-700">
                                Nama Role <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" id="roleName" name="name" placeholder="Contoh: admin, editor" required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        </div>

                        <div class="mb-2 flex items-center justify-between">
                            <span class="block text-sm font-medium text-slate-700">
                                Hak Akses (Permissions) <span class="text-rose-600">*</span>
                            </span>
                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
                                <input type="checkbox" id="checkAllGlobal"
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                Pilih Semua
                            </label>
                        </div>

                        <div
                            class="mb-5 max-h-96 space-y-4 overflow-y-auto rounded-lg border border-slate-200 bg-slate-50/60 p-3.5">
                            @forelse($custom_permission as $group => $perms)
                                <div class="border-b border-slate-200 pb-3 last:border-b-0 last:pb-0">
                                    <div class="mb-2 flex items-center justify-between">
                                        <span class="text-xs font-bold uppercase tracking-wider text-slate-700">
                                            {{ str_replace('_', ' ', $group) }}
                                        </span>
                                        <label
                                            class="inline-flex cursor-pointer items-center gap-1.5 text-xs text-slate-600">
                                            <input type="checkbox" id="group_{{ $group }}"
                                                data-group="{{ $group }}"
                                                class="group-check-all h-3.5 w-3.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                            Semua {{ $group }}
                                        </label>
                                    </div>

                                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                        @foreach ($perms as $perm)
                                            <label for="perm_{{ $perm->id }}"
                                                class="inline-flex cursor-pointer items-center gap-2 text-xs text-slate-700">
                                                <input type="checkbox" name="permission[]" value="{{ $perm->name }}"
                                                    id="perm_{{ $perm->id }}"
                                                    class="permission-checkbox group-{{ $group }} h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                                <span>{{ $perm->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500">Belum ada data permission.</p>
                            @endforelse
                        </div>

                        <button type="submit" id="btnSaveRole"
                            class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition">
                            Simpan Role
                        </button>
                    </form>
                </div>
            </div>

            <!-- Tabel Daftar Role -->
            <div class="lg:col-span-7">
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="mb-4 text-base font-semibold text-slate-900">Daftar Role</h2>

                    <div class="overflow-x-auto">
                        <table id="rolesTable" class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                                <tr>
                                    <th class="px-3 py-3">No</th>
                                    <th class="px-3 py-3">Nama Role</th>
                                    <th class="px-3 py-3">Total Akses</th>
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

    <!-- Modal Detail Role -->
    <div id="detailRoleModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4"
        aria-hidden="true">
        <div class="w-full max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-xl">
            <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-lg font-semibold text-slate-900">Detail Role</h3>
                <button type="button" id="closeDetailModal"
                    class="rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    &times;
                </button>
            </div>
            <div class="space-y-3 text-sm">
                <div>
                    <span class="font-semibold text-slate-700">Nama Role:</span>
                    <span id="detailRoleName" class="ml-1 text-slate-900"></span>
                </div>
                <div>
                    <p class="mb-2 font-semibold text-slate-700">Daftar Permission:</p>
                    <div id="detailPermissionList" class="flex flex-wrap gap-1.5"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            const table = $('#rolesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('roles.index') }}",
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
                        data: 'permissions_count',
                        name: 'permissions_count',
                        orderable: false,
                        searchable: false,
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

            $('#checkAllGlobal').on('change', function() {
                const checked = $(this).is(':checked');
                $('.permission-checkbox, .group-check-all').prop('checked', checked);
            });

            $('.group-check-all').on('change', function() {
                const group = $(this).data('group');
                $('.group-' + group).prop('checked', $(this).is(':checked'));
                syncGlobalCheckbox();
            });

            $('.permission-checkbox').on('change', function() {
                syncGlobalCheckbox();
            });

            function syncGlobalCheckbox() {
                const total = $('.permission-checkbox').length;
                const checked = $('.permission-checkbox:checked').length;
                $('#checkAllGlobal').prop('checked', total > 0 && total === checked);
            }

            $('#formCreateRole').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const btn = $('#btnSaveRole');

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
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        let msg = 'Terjadi kesalahan.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            msg = xhr.responseJSON.errors.join('<br>');
                        } else if (xhr.responseJSON && xhr.responseJSON.message_content) {
                            msg = xhr.responseJSON.message_content;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: xhr.responseJSON?.message_title || 'Gagal',
                            html: msg
                        });
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Simpan Role');
                    }
                });
            });

            const detailModal = $('#detailRoleModal');

            $('#rolesTable').on('click', '.btn-detail', function() {
                const id = $(this).data('id');
                $.get("{{ url('backend/roles') }}/" + id, function(res) {
                    if (res.success) {
                        $('#detailRoleName').text(res.data.role.name);
                        const badges = res.data.permissions.map(p =>
                            `<span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">${p}</span>`
                        ).join('');
                        $('#detailPermissionList').html(badges ||
                            '<span class="text-xs text-slate-400">Tidak ada permission</span>');
                        detailModal.removeClass('hidden').addClass('flex');
                    }
                });
            });

            $('#closeDetailModal, #detailRoleModal').on('click', function(e) {
                if (e.target === this) {
                    detailModal.addClass('hidden').removeClass('flex');
                }
            });

            $('#rolesTable').on('submit', '.form-delete', function(e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Hapus Role?',
                    text: 'Data role dan relasi permission-nya akan dihapus.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
