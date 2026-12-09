@extends('layouts.auth.v2.master')

@section('title')
    Login Portal
@endsection

@section('content')
    <!-- Kolom Kiri: Panel Informasi Waktu & Status Absensi (Desktop & Tablet) -->
    <section
        class="lg:col-span-5 bg-gradient-to-br from-slate-900 via-slate-900 to-emerald-950/60 p-6 sm:p-8 lg:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800/80">
        <div>
            <!-- Badge Status Server / Sistem -->
            <div
                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-medium mb-6">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Sistem Presensi Online
            </div>

            <!-- Widget Jam Digital Real-Time -->
            <div class="bg-slate-950/70 border border-slate-800/90 rounded-2xl p-5 shadow-inner">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold mb-1">
                    Waktu Server Saat Ini
                </p>
                <div id="liveClock" class="font-mono text-3xl sm:text-4xl font-bold text-white tracking-tight">
                    00:00:00
                </div>
                <p id="liveDate" class="text-xs sm:text-sm text-emerald-400/90 font-medium mt-1.5">
                    Memuat tanggal...
                </p>
            </div>
        </div>

        <!-- Panduan Singkat Absensi (Sembunyikan di layar HP kecil agar ringkas) -->
        <div class="hidden sm:block mt-8 space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Informasi Presensi
            </h2>
            <ul class="space-y-3 text-xs text-slate-300">
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Gunakan <strong>NIK Karyawan</strong> resmi yang terdaftar pada bagian HRD.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>Pastikan izin akses lokasi (GPS) aktif saat melakukan Check-In / Check-Out.</span>
                </li>
            </ul>
        </div>
    </section>

    <!-- Kolom Kanan: Formulir Login Absensi -->
    <section class="lg:col-span-7 p-6 sm:p-8 lg:p-10 flex flex-col justify-center">
        <!-- Header Form -->
        <div class="mb-7">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-11 h-11 rounded-xl bg-gradient-to-tr from-emerald-600 to-cyan-500 flex items-center justify-center shadow-lg shadow-emerald-600/25">
                    <!-- Ikon Sidik Jari / Absensi -->
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7.864 4.243A7.5 7.5 0 0119.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 004.5 10.5a7.464 7.464 0 01-1.15 3.993m1.989 3.559A11.209 11.209 0 008.25 10.5a3.75 3.75 0 117.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 01-3.6 9.75m6.633-4.596a18.666 18.666 0 01-2.485 5.33" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">
                        SIMAK
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-400">
                        Sistem Informasi Manajemen Absensi Karyawan
                    </p>
                </div>
            </div>
        </div>

        <!-- Kotak Notifikasi Error / Sukses (Pengganti alert) -->
        @if ($errors->any())
            <div id="statusBox"
                class="mb-5 p-3.5 rounded-xl text-sm flex items-start gap-3 border bg-red-500/10 border-red-500/30 text-red-300 transition-all duration-300"
                role="alert">
                <span id="statusIconWrapper" class="shrink-0 mt-0.5">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </span>
                <span id="statusMessage" class="leading-relaxed">{{ $errors->first() }}</span>
            </div>
        @else
            <div id="statusBox"
                class="hidden mb-5 p-3.5 rounded-xl text-sm items-start gap-3 border transition-all duration-300"
                role="alert">
                <span id="statusIconWrapper" class="shrink-0 mt-0.5"></span>
                <span id="statusMessage" class="leading-relaxed"></span>
            </div>
        @endif

        <!-- Form Login (Siap disesuaikan dengan action backend / Laravel) -->
        <form id="attendanceLoginForm" action="{{ route('login') }}" method="POST" class="space-y-5" novalidate>
            @csrf
            <!-- Input NIK Karyawan -->
            <div>
                <label for="nik" class="block text-sm font-medium text-slate-300 mb-1.5">
                    NIK Karyawan
                </label>
                <div class="relative group">
                    <div
                        class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 group-focus-within:text-emerald-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" />
                        </svg>
                    </div>
                    <input type="text" id="nik" name="nik" inputmode="numeric" autocomplete="username" required
                        placeholder="Contoh: 202601045"
                        class="w-full pl-11 pr-4 py-3 bg-slate-950/70 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all duration-200">
                </div>
            </div>

            <!-- Input Kata Sandi / PIN -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-sm font-medium text-slate-300">
                        Kata Sandi
                    </label>
                    <button type="button" id="forgotBtn"
                        class="text-xs font-medium text-emerald-400 hover:text-emerald-300 transition-colors">
                        Lupa kata sandi?
                    </button>
                </div>
                <div class="relative group">
                    <div
                        class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 group-focus-within:text-emerald-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <input type="password" id="password" name="password" autocomplete="current-password" required
                        placeholder="Masukkan kata sandi Anda"
                        class="w-full pl-11 pr-12 py-3 bg-slate-950/70 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all duration-200">
                    <!-- Tombol Lihat / Sembunyikan Kata Sandi -->
                    <button type="button" id="togglePassword" aria-label="Tampilkan kata sandi"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-300 focus:outline-none transition-colors">
                        <!-- Ikon Mata Terbuka (Default) -->
                        <svg id="iconEyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <!-- Ikon Mata Tertutup (Hidden) -->
                        <svg id="iconEyeClosed" class="w-5 h-5 hidden text-emerald-400" fill="none"
                            stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Ingat Perangkat -->
            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2.5 cursor-pointer select-none group">
                    <input type="checkbox" id="remember" name="remember"
                        class="w-4 h-4 rounded border-slate-700 bg-slate-950 text-emerald-500 focus:ring-emerald-500/40 focus:ring-offset-0 cursor-pointer">
                    <span class="text-sm text-slate-400 group-hover:text-slate-300 transition-colors">
                        Ingat sesi di perangkat ini
                    </span>
                </label>
            </div>

            <!-- Tombol Masuk -->
            <button type="submit" id="submitBtn"
                class="w-full py-3.5 px-4 bg-gradient-to-r from-emerald-600 to-teal-500 hover:from-emerald-500 hover:to-cyan-500 text-white font-semibold text-sm rounded-xl shadow-lg shadow-emerald-600/25 hover:shadow-emerald-500/40 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 focus:ring-offset-slate-900 transform active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2">
                <span id="btnText">Sign In</span>
                <svg id="btnArrow" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
                <!-- Spinner Loading (Tersembunyi secara default) -->
                <svg id="btnSpinner" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </button>
        </form>

        <!-- Footer Hak Cipta -->
        <p class="text-center text-xs text-slate-500 mt-7 pt-5 border-t border-slate-800/70">
            &copy; 2026 PT Indonesian Tobacco Tbk. Powered By IT
        </p>
    </section>
@endsection
@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Update Jam & Tanggal Real-Time (Format Indonesia)
            const clockEl = document.getElementById('liveClock');
            const dateEl = document.getElementById('liveDate');

            function updateDateTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                }).replace(/\./g, ':');

                const dateString = now.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });

                if (clockEl) clockEl.textContent = timeString + ' WIB';
                if (dateEl) dateEl.textContent = dateString;
            }

            updateDateTime();
            setInterval(updateDateTime, 1000);

            // 2. Referensi Elemen Form & Notifikasi
            const form = document.getElementById('attendanceLoginForm');
            const nikInput = document.getElementById('nik');
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const iconEyeOpen = document.getElementById('iconEyeOpen');
            const iconEyeClosed = document.getElementById('iconEyeClosed');
            const forgotBtn = document.getElementById('forgotBtn');
            const statusBox = document.getElementById('statusBox');
            const statusIconWrapper = document.getElementById('statusIconWrapper');
            const statusMessage = document.getElementById('statusMessage');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnArrow = document.getElementById('btnArrow');
            const btnSpinner = document.getElementById('btnSpinner');

            // Fungsi menampilkan notifikasi dalam kartu
            function showNotification(message, type = 'error') {
                if (!statusBox || !statusMessage) return;

                statusBox.classList.remove(
                    'hidden', 'flex',
                    'bg-red-500/10', 'border-red-500/30', 'text-red-300',
                    'bg-emerald-500/10', 'border-emerald-500/30', 'text-emerald-300',
                    'bg-amber-500/10', 'border-amber-500/30', 'text-amber-300'
                );
                statusBox.classList.add('flex');

                if (type === 'error') {
                    statusBox.classList.add('bg-red-500/10', 'border-red-500/30', 'text-red-300');
                    statusIconWrapper.innerHTML = `<svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>`;
                } else if (type === 'success') {
                    statusBox.classList.add('bg-emerald-500/10', 'border-emerald-500/30', 'text-emerald-300');
                    statusIconWrapper.innerHTML = `<svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
                } else {
                    statusBox.classList.add('bg-amber-500/10', 'border-amber-500/30', 'text-amber-300');
                    statusIconWrapper.innerHTML = `<svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>`;
                }

                statusMessage.textContent = message;
            }

            // 3. Toggle Lihat / Sembunyikan Kata Sandi
            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', () => {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    iconEyeOpen.classList.toggle('hidden', isPassword);
                    iconEyeClosed.classList.toggle('hidden', !isPassword);
                });
            }

            // 4. Info Lupa Kata Sandi
            if (forgotBtn) {
                forgotBtn.addEventListener('click', () => {
                    showNotification('Silakan hubungi Admin HRD atau Tim IT dengan menyertakan NIK Anda untuk reset kata sandi.', 'info');
                });
            }

            // 5. Validasi & Simulasi Submit Form Absensi
            if (form) {
                form.addEventListener('submit', (e) => {
                    const nik = nikInput.value.trim();
                    const password = passwordInput.value;

                    if (!nik) {
                        e.preventDefault();
                        showNotification('NIK Karyawan wajib diisi sebelum masuk.', 'error');
                        nikInput.focus();
                        return;
                    }

                    if (!password) {
                        e.preventDefault();
                        showNotification('Kata sandi tidak boleh kosong.', 'error');
                        passwordInput.focus();
                        return;
                    }

                    // Tampilkan status loading pada tombol saat form dikirim ke {{ route('login') }}
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
                    btnText.textContent = 'Memverifikasi NIK...';
                    btnArrow.classList.add('hidden');
                    btnSpinner.classList.remove('hidden');
                });
            }
        });
    </script>
@endsection
