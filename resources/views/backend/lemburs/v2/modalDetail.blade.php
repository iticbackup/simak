<div id="detailModal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" onclick="closeDetailModal()"></div>

    <!-- Modal Content -->
    <div id="detailModalContent"
        class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden transform transition-all">

        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-5 bg-gradient-to-r from-brand-600 to-brand-700">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-white/20 text-white">
                    <i class="fa-solid fa-clock text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">
                        Detail Pengajuan Lembur
                    </h3>
                    <p class="text-xs text-slate-100">
                        Informasi lengkap pengajuan lembur karyawan
                    </p>
                </div>
            </div>

            <button type="button" onclick="closeDetailModal()"
                class="w-9 h-9 flex items-center justify-center rounded-lg text-white hover:bg-white/20 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">

            <!-- Kode & Status -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">
                        Nomor Pengajuan
                    </p>
                    <h4 id="detail-kode" class="mt-1 text-xl font-bold text-blue-600">
                        -
                    </h4>
                </div>

                <div id="detail-status" class="px-4 py-2 rounded-xl text-xs font-bold">
                    -
                </div>
            </div>

            <div class="border-t border-slate-100"></div>

            <!-- Informasi Karyawan -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <h4 class="font-bold text-slate-800">
                        Informasi Karyawan
                    </h4>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-400 mb-1">Nama Karyawan</p>
                        <p id="detail-nama" class="text-sm font-bold text-slate-800">
                            -
                        </p>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-400 mb-1">Jabatan</p>
                        <p id="detail-jabatan" class="text-sm font-semibold text-slate-800">
                            -
                        </p>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-4 sm:col-span-2">
                        <p class="text-xs text-slate-400 mb-1">Unit Kerja</p>
                        <p id="detail-unit" class="text-sm font-semibold text-slate-800">
                            -
                        </p>
                    </div>

                </div>
            </div>

            <!-- Informasi Waktu -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <h4 class="font-bold text-slate-800">
                        Informasi Waktu Lembur
                    </h4>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="bg-slate-50 rounded-xl p-4 sm:col-span-2">
                        <p class="text-xs text-slate-400 mb-1">Tanggal Lembur</p>
                        <p id="detail-tanggal" class="text-sm font-bold text-slate-800">
                            -
                        </p>
                    </div>

                    <div class="bg-blue-50 rounded-xl p-4">
                        <p class="text-xs text-blue-500 mb-1">Jam Mulai</p>
                        <p id="detail-mulai" class="text-lg font-bold text-blue-700">
                            -
                        </p>
                    </div>

                    <div class="bg-indigo-50 rounded-xl p-4">
                        <p class="text-xs text-indigo-500 mb-1">Jam Berakhir</p>
                        <p id="detail-berakhir" class="text-lg font-bold text-indigo-700">
                            -
                        </p>
                    </div>

                    <div class="bg-emerald-50 rounded-xl p-4 sm:col-span-2">
                        <p class="text-xs text-emerald-600 mb-1">Total Durasi Lembur</p>
                        <p id="detail-durasi" class="text-xl font-bold text-emerald-700">
                            -
                        </p>
                    </div>

                </div>
            </div>

            <!-- Keterangan -->
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <h4 class="font-bold text-slate-800">
                        Keterangan Pekerjaan Lembur
                    </h4>
                </div>

                <div class="bg-slate-50 border border-slate-100 rounded-xl p-4">
                    <p id="detail-keterangan" class="text-sm leading-relaxed text-slate-600 whitespace-pre-line">
                        -
                    </p>
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="flex justify-end px-6 py-4 bg-slate-50 border-t border-slate-100">
            <button type="button" onclick="closeDetailModal()"
                class="px-5 py-2.5 text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl transition">
                <i class="fa-solid fa-xmark mr-1"></i>
                Tutup
            </button>
        </div>

    </div>
</div>
