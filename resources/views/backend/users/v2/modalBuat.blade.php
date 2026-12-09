<div id="modal-tambah-user" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
    aria-modal="true">
    <!-- Backdrop Overlay -->
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" onclick="closeModalTambah()"></div>

    <!-- Modal Container -->
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div
            class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl border border-slate-200 transition-all sm:my-8 sm:w-full sm:max-w-lg">

            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-user-plus text-sm"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-800" id="modal-title">Tambah User Baru</h3>
                </div>
                <button type="button" onclick="closeModalTambah()"
                    class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-1.5 rounded-lg transition-colors">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            <!-- Form Tambah User -->
            <form
                id="form-tambah-user"
                action="{{ route('b_user.simpan') }}"
                method="POST"
                onsubmit="handleFormSubmit(event)">
                @csrf
                <div class="px-6 py-5 space-y-4">

                    <!-- Input 1: Nama Karyawan (Searchable Dropdown) -->
                    <div class="relative" id="nama-dropdown-wrapper">
                        <label for="search-nama-input"
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <!-- Hidden input untuk menampung nilai yang dikirim ke backend (tanpa required agar tidak memicu error focusable HTML5) -->
                        <input type="hidden" name="name" id="input-nama">

                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-user text-sm"></i>
                            </span>
                            <input type="text" id="search-nama-input" autocomplete="off"
                                placeholder="-- Ketik atau Pilih Nama Karyawan --" onfocus="openNamaDropdown()"
                                oninput="filterNamaOptions()"
                                class="w-full pl-10 pr-9 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer">
                            <button type="button" onclick="toggleNamaDropdown()"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </button>
                        </div>

                        <!-- Dropdown List Hasil Filter -->
                        <div id="nama-dropdown-list"
                            class="hidden absolute z-30 mt-1.5 w-full max-h-48 overflow-y-auto bg-white border border-slate-200 rounded-xl shadow-lg divide-y divide-slate-50 text-sm">
                            @if (!empty($names))
                                @foreach ($names as $name)
                                    <div onclick="selectNamaOption(this.getAttribute('data-value'))"
                                        data-value="{{ $name->nama }}"
                                        class="nama-option px-4 py-2.5 hover:bg-blue-50 hover:text-blue-700 text-slate-700 cursor-pointer transition-colors flex items-center justify-between">
                                        <span>{{ $name->nama }}</span>
                                    </div>
                                @endforeach
                            @endif
                            <div id="nama-empty-state" class="hidden px-4 py-3 text-center text-xs text-slate-400">
                                Nama karyawan tidak ditemukan.
                            </div>
                        </div>
                    </div>

                    <!-- Input 2: Departemen -->
                    <div>
                        <label for="input-departemen"
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            Departemen <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-building text-sm"></i>
                            </span>
                            <select name="departemen" id="input-departemen" required autocomplete="off"
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                                <option value="" disabled selected>-- Pilih Departemen --</option>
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

                    <!-- Input 3: Roles (Multiple) -->
                    <div>
                        <label for="input-roles"
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            Roles <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute top-3 left-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-shield-halved text-sm"></i>
                            </span>
                            <select name="roles[]" id="input-roles" required multiple
                                class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all min-h-[110px]">
                                @if (!empty($roles))
                                    @foreach ($roles as $key => $role)
                                        <option value="{{ is_string($key) ? $key : $role }}">{{ $role }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <p class="mt-1 text-[11px] text-slate-400">Tahan tombol <kbd
                                class="px-1 py-0.5 bg-slate-100 border border-slate-200 rounded text-slate-600">Ctrl</kbd>
                            (Windows) atau <kbd
                                class="px-1 py-0.5 bg-slate-100 border border-slate-200 rounded text-slate-600">Cmd</kbd>
                            (Mac) untuk memilih lebih dari satu role.</p>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <button type="button" onclick="closeModalTambah()"
                        class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-xl text-sm font-medium transition-all">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-user"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold shadow-md shadow-blue-500/20 transition-all flex items-center space-x-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Data</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
