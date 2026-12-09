@extends('layouts.backend.v2.app')
@section('title')
    Roles
@endsection
@section('content')
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Role: {{ $role->name }}</h1>
                <p class="text-sm text-slate-500">Perbarui nama role dan hak akses yang diberikan.</p>
            </div>
            <a href="{{ route('roles.index') }}"
                class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Nama Role <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $role->name) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                </div>

                <div class="mb-2 flex items-center justify-between">
                    <span class="block text-sm font-medium text-slate-700">
                        Hak Akses (Permissions) <span class="text-rose-600">*</span>
                    </span>
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
                        <input type="checkbox" id="checkAllEdit"
                            class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Pilih Semua
                    </label>
                </div>

                @php
                    $selectedPermissions = old('permission', $rolePermissions ?? []);
                @endphp

                <div class="mb-6 space-y-4 rounded-lg border border-slate-200 bg-slate-50/60 p-4">
                    @foreach ($custom_permission as $group => $perms)
                        <div class="border-b border-slate-200 pb-3 last:border-b-0 last:pb-0">
                            <span class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-700">
                                {{ str_replace('_', ' ', $group) }}
                            </span>
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3">
                                @foreach ($perms as $perm)
                                    <label for="edit_perm_{{ $perm->id }}"
                                        class="inline-flex cursor-pointer items-center gap-2 text-xs text-slate-700">
                                        <input type="checkbox" name="permission[]" value="{{ $perm->name }}"
                                            id="edit_perm_{{ $perm->id }}"
                                            {{ in_array($perm->name, $selectedPermissions) ? 'checked' : '' }}
                                            class="edit-perm-checkbox h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                        <span>{{ $perm->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('roles.index') }}"
                        class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
