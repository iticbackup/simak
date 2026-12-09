<div id="modal-edit-user" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-edit-title"
    role="dialog" aria-modal="true">

    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeModalEdit()"></div>

    {{-- Modal Container --}}
    <div class="flex min-h-full items-center justify-center p-4 sm:p-0">

        <div class="relative w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl border border-slate-200">

            {{-- Header --}}
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">

                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-user-pen text-sm"></i>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-slate-800" id="modal-edit-title">
                            Edit User
                        </h3>
                        <p class="text-xs text-slate-400">
                            Perbarui informasi user karyawan
                        </p>
                    </div>
                </div>

                <button type="button" onclick="closeModalEdit()"
                    class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-1.5 rounded-lg">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            {{-- Form Edit --}}
            <form id="form-edit-user" method="POST" data-url-template="{{ route('b_user.update', '__USER_ID__') }}"
                onsubmit="handleEditFormSubmit(event)">

                @csrf
                @method('PUT')

                <input type="hidden" id="edit-user-id" name="id">

                <div class="px-6 py-5 space-y-4">

                    {{-- Nama User --}}
                    <div>
                        <label for="edit-input-nama"
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-user text-sm"></i>
                            </span>

                            <input type="text" name="name" id="edit-input-nama" required
                                placeholder="Masukkan nama lengkap"
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>

                    {{-- Departemen --}}
                    <div>
                        <label for="edit-input-departemen"
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            Departemen <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-building text-sm"></i>
                            </span>

                            <select name="departemen" id="edit-input-departemen" required
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">

                                <option value="">-- Pilih Departemen --</option>
                                <option value="Direktur">Direktur</option>
                                <option value="HRD">HRD</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Purchasing">Purchasing</option>
                                <option value="PPIC">PPIC</option>
                                <option value="Produksi">Produksi</option>
                                <option value="Finance">Finance</option>
                                <option value="Corsec">Corsec</option>
                                <option value="IT">IT</option>
                                <option value="Satpam">Satpam</option>

                            </select>
                        </div>
                    </div>

                    {{-- Roles --}}
                    <div>
                        <label for="edit-input-roles"
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            Roles <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <span class="absolute top-3 left-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-shield-halved text-sm"></i>
                            </span>

                            <select name="roles[]" id="edit-input-roles" required multiple
                                class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all min-h-[110px]">

                                @if (!empty($roles))
                                    @foreach ($roles as $key => $role)
                                        <option value="{{ is_string($key) ? $key : $role }}">
                                            {{ $role }}
                                        </option>
                                    @endforeach
                                @endif

                            </select>
                        </div>

                        <p class="mt-1 text-[11px] text-slate-400">
                            Tahan tombol Ctrl (Windows) atau Cmd (Mac)
                            untuk memilih lebih dari satu role.
                        </p>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end space-x-3">

                    <button type="button" onclick="closeModalEdit()"
                        class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-xl text-sm font-medium transition-all">
                        Batal
                    </button>

                    <button type="submit" id="btn-update-user"
                        class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-sm font-semibold shadow-md shadow-amber-500/20 transition-all flex items-center space-x-2">

                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Update Data</span>
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
