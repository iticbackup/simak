@extends('layouts.backend.v2.app')

@section('title', 'Dashboard')

@section('css')
    <style>
        @keyframes pulse-glow {
            0%, 100% { opacity: .4; transform: scale(1); }
            50% { opacity: .8; transform: scale(1.03); }
        }

        .animate-glow { animation: pulse-glow 4s ease-in-out infinite; }

        #toast-container { pointer-events: none; }
        #toast-container > * { pointer-events: auto; }

        button:disabled {
            cursor: not-allowed;
        }
    </style>
@endsection

@section('content')
    <div class="welcome-banner animate-slideInUp bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 shadow-lg shadow-blue-200">
        <div class="welcome-banner-content">
            <div class="welcome-banner-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    <polyline points="9 22 9 12 15 12 15 22" />
                </svg>
            </div>
            <div>
                <h1 class="welcome-title">
                    Halo, {{ filled(auth()->user()->name ?? null) ? auth()->user()->name : '-' }}
                </h1>
                <p class="welcome-subtitle">
                    Sistem Informasi Manajemen Absensi Karyawan adalah sistem digital untuk mencatat, memantau, dan merekap
                    kehadiran karyawan secara otomatis, akurat, dan efisien guna mendukung administrasi HRD.
                </p>
            </div>
        </div>
    </div>

    <main class="flex-grow w-full space-y-6">
        <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Kartu jam dan status --}}
            <section class="lg:col-span-5 bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 rounded-2xl p-6 text-white shadow-lg shadow-blue-200 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl" aria-hidden="true"></div>
                <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-blue-400/20 rounded-full blur-xl" aria-hidden="true"></div>

                <div class="relative">
                    <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-medium mb-4">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Shift Reguler (08:00 - 16:00)</span>
                    </div>
                    <p id="current-date" class="text-indigo-100 text-xl font-medium">Memuat tanggal...</p>
                    <div id="current-time" class="text-7xl sm:text-7xl font-bold tracking-tight my-2 font-mono">00:00:00</div>
                </div>

                <div class="relative mt-6 pt-4 border-t border-white/15 space-y-3">
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="text-indigo-200 flex items-center gap-1.5 shrink-0">
                            <i class="fas fa-map-pin w-4 h-4" aria-hidden="true"></i> Lokasi GPS:
                        </span>
                        <span id="location-status" class="font-medium text-right truncate">Belum diambil</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="text-indigo-200 flex items-center gap-1.5 shrink-0">
                            <i class="fas fa-check-circle w-4 h-4" aria-hidden="true"></i> Status Hari Ini:
                        </span>
                        <span id="today-status-badge" class="bg-white/20 px-2.5 py-0.5 rounded-lg text-xs font-semibold">Memuat...</span>
                    </div>
                </div>
            </section>

            {{-- Form presensi --}}
            <section class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 mb-1">Catat Kehadiran</h2>
                    <p class="text-sm text-slate-500 mb-5">
                        Pilih tipe kehadiran, ambil lokasi GPS terbaru, lalu lakukan presensi.
                    </p>

                    <fieldset class="mb-4">
                        <legend class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                            Mode / Status Kehadiran
                        </legend>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            <label class="cursor-pointer">
                                <input type="radio" name="work_mode" value="WFO" class="peer sr-only" checked>
                                <span class="block p-3 rounded-xl border border-slate-200 text-center hover:bg-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 transition-all">
                                    <i class="fas fa-building w-5 h-5 mx-auto mb-1" aria-hidden="true"></i>
                                    <span class="text-xs font-semibold block">Kantor</span>
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="work_mode" value="WFH" class="peer sr-only">
                                <span class="block p-3 rounded-xl border border-slate-200 text-center hover:bg-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 transition-all">
                                    <i class="fas fa-home w-5 h-5 mx-auto mb-1" aria-hidden="true"></i>
                                    <span class="text-xs font-semibold block">Rumah</span>
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="work_mode" value="Dinas Luar" class="peer sr-only">
                                <span class="block p-3 rounded-xl border border-slate-200 text-center hover:bg-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 transition-all">
                                    <i class="fas fa-briefcase w-5 h-5 mx-auto mb-1" aria-hidden="true"></i>
                                    <span class="text-xs font-semibold block">Dinas Luar</span>
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="mb-5">
                        <label for="attendance-note" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                            Catatan Aktivitas / Keterangan (Opsional)
                        </label>
                        <input type="text" id="attendance-note" maxlength="2000"
                            placeholder="Contoh: Mengerjakan modul laporan bulanan..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    </div>

                    {{-- Informasi GPS --}}
                    <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-3">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-800">Verifikasi Lokasi GPS</h3>
                                <p class="text-xs text-slate-500 mt-1">Lokasi harus diambil sebelum menekan tombol presensi.</p>
                            </div>
                            <button type="button" id="btnAmbilLokasi"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-semibold rounded-lg transition-colors">
                                <i class="fas fa-location-crosshairs" aria-hidden="true"></i>
                                <span>Ambil Lokasi GPS</span>
                            </button>
                        </div>

                        <p id="statusLokasi" role="status" aria-live="polite" class="text-sm text-slate-600 mb-3">
                            Silakan ambil lokasi GPS terlebih dahulu.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                            <div class="rounded-lg bg-white border border-slate-200 p-2">
                                <span class="block text-slate-500">Latitude</span>
                                <strong id="showLatitude" class="text-slate-800 break-all">-</strong>
                            </div>
                            <div class="rounded-lg bg-white border border-slate-200 p-2">
                                <span class="block text-slate-500">Longitude</span>
                                <strong id="showLongitude" class="text-slate-800 break-all">-</strong>
                            </div>
                            <div class="rounded-lg bg-white border border-slate-200 p-2">
                                <span class="block text-slate-500">Akurasi</span>
                                <strong id="showAccuracy" class="text-slate-800">-</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    <button id="btn-checkin" type="button" disabled
                        class="flex items-center justify-center gap-2 w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold rounded-xl shadow-md shadow-emerald-200 transition-all">
                        <i class="fas fa-sign-in-alt w-5 h-5" aria-hidden="true"></i>
                        <span>Presensi Masuk</span>
                    </button>
                    <button id="btn-checkout" type="button" disabled
                        class="flex items-center justify-center gap-2 w-full py-3.5 px-4 bg-rose-600 hover:bg-rose-700 active:scale-[0.99] disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold rounded-xl shadow-md shadow-rose-200 transition-all">
                        <i class="fas fa-sign-out-alt w-5 h-5" aria-hidden="true"></i>
                        <span>Presensi Pulang</span>
                    </button>
                </div>
            </section>
        </div>

        {{-- Ringkasan statistik --}}
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3.5">
                <div class="p-3 bg-emerald-100 text-emerald-600 rounded-xl text-center">
                    <i class="fas fa-calendar-check w-6 h-6" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">Total Hadir Bulan Ini</p>
                    <p id="stat-hadir" class="text-xl font-bold text-slate-900">0 Hari</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3.5">
                <div class="p-3 bg-blue-100 text-blue-600 rounded-xl text-center">
                    <i class="fas fa-clock w-6 h-6" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">Jam Masuk Hari Ini</p>
                    <p id="stat-in-time" class="text-xl font-bold text-slate-900">--:--</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3.5">
                <div class="p-3 bg-purple-100 text-purple-600 rounded-xl text-center">
                    <i class="fas fa-history w-6 h-6" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">Jam Pulang Hari Ini</p>
                    <p id="stat-out-time" class="text-xl font-bold text-slate-900">--:--</p>
                </div>
            </div>
        </section>

        {{-- Riwayat presensi --}}
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 sm:px-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Riwayat Presensi Harian</h3>
                    <p class="text-xs text-slate-500">Log catatan waktu masuk dan pulang kerja Anda pada bulan berjalan.</p>
                </div>
                <button type="button" id="btn-reload-attendance"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600 bg-slate-100 hover:bg-indigo-50 px-3 py-2 rounded-xl transition-colors self-start sm:self-auto">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    <span>Muat Ulang</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-6">Tanggal</th>
                            <th class="py-3.5 px-4">Mode</th>
                            <th class="py-3.5 px-4">Jam Masuk</th>
                            <th class="py-3.5 px-4">Jam Pulang</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-6">Catatan & Lokasi</th>
                        </tr>
                    </thead>
                    <tbody id="attendance-table-body" class="divide-y divide-slate-100 text-sm">
                        <tr>
                            <td colspan="6" class="py-8 px-6 text-center text-slate-400">Memuat riwayat presensi...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection

@section('js')
    <script>
        (() => {
            'use strict';

            // Endpoint tetap menggunakan route Laravel yang sudah ada pada aplikasi.
            const PRESENSI_URLS = {
                data: @json(route('b_absenOnline.data')),
                masuk: @json(route('b_absenOnline.masuk')),
                pulang: @json(route('b_absenOnline.pulang')),
            };

            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                || @json(csrf_token());

            const LOCATION_MAX_AGE = 5 * 60 * 1000; // Lokasi berlaku maksimal 5 menit.

            const elements = {
                currentDate: document.getElementById('current-date'),
                currentTime: document.getElementById('current-time'),
                locationStatus: document.getElementById('location-status'),
                todayStatusBadge: document.getElementById('today-status-badge'),
                toastContainer: document.getElementById('toast-container'),
                note: document.getElementById('attendance-note'),
                statusLokasi: document.getElementById('statusLokasi'),
                latitude: document.getElementById('showLatitude'),
                longitude: document.getElementById('showLongitude'),
                accuracy: document.getElementById('showAccuracy'),
                btnAmbilLokasi: document.getElementById('btnAmbilLokasi'),
                btnCheckin: document.getElementById('btn-checkin'),
                btnCheckout: document.getElementById('btn-checkout'),
                btnReload: document.getElementById('btn-reload-attendance'),
                tbody: document.getElementById('attendance-table-body'),
                statHadir: document.getElementById('stat-hadir'),
                statInTime: document.getElementById('stat-in-time'),
                statOutTime: document.getElementById('stat-out-time'),
            };

            const state = {
                location: null,
                records: [],
                today: null,
                stats: { hadir: 0 },
                isGettingLocation: false,
                isSubmitting: false,
                isLoading: false,
            };

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, (character) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;',
                })[character]);
            }

            function formatIndoDate(date) {
                return new Intl.DateTimeFormat('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    timeZone: 'Asia/Jakarta',
                }).format(date);
            }

            function updateClock() {
                const now = new Date();

                elements.currentDate.textContent = formatIndoDate(now);
                elements.currentTime.textContent = new Intl.DateTimeFormat('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Jakarta',
                }).format(now);
            }

            function showToast(title, message, type = 'success') {
                const isSuccess = type === 'success';
                const toast = document.createElement('div');
                toast.className = [
                    'bg-slate-900 text-white border-l-4 p-4 rounded-xl shadow-xl',
                    'flex items-start gap-3',
                    isSuccess ? 'border-emerald-500' : 'border-amber-500',
                ].join(' ');

                const icon = document.createElement('i');
                icon.className = `fas ${isSuccess ? 'fa-check-circle text-emerald-400' : 'fa-info-circle text-amber-400'} mt-0.5`;
                icon.setAttribute('aria-hidden', 'true');

                const content = document.createElement('div');
                content.className = 'flex-1 min-w-0';

                const heading = document.createElement('h4');
                heading.className = 'text-sm font-bold';
                heading.textContent = title;

                const paragraph = document.createElement('p');
                paragraph.className = 'text-xs text-slate-300 mt-0.5';
                paragraph.textContent = message;

                content.append(heading, paragraph);
                toast.append(icon, content);
                elements.toastContainer.appendChild(toast);

                window.setTimeout(() => toast.remove(), 4000);
            }

            function getLocationErrorMessage(error) {
                if (!error) return 'Terjadi kesalahan saat mengambil lokasi GPS.';

                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        return 'Izin lokasi ditolak. Aktifkan izin lokasi pada browser Anda.';
                    case error.POSITION_UNAVAILABLE:
                        return 'Informasi lokasi tidak tersedia. Periksa GPS atau layanan lokasi perangkat.';
                    case error.TIMEOUT:
                        return 'Waktu pengambilan lokasi habis. Silakan coba kembali.';
                    default:
                        return 'Terjadi kesalahan saat mengambil lokasi GPS.';
                }
            }

            function getCurrentPosition() {
                return new Promise((resolve, reject) => {
                    if (!('geolocation' in navigator)) {
                        reject(new Error('Browser ini tidak mendukung fitur GPS Geolocation.'));
                        return;
                    }

                    // Geolocation pada browser umumnya wajib berjalan melalui HTTPS atau localhost.
                    if (!window.isSecureContext) {
                        reject(new Error('Fitur GPS membutuhkan koneksi HTTPS (atau localhost).'));
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(resolve, reject, {
                        enableHighAccuracy: true,
                        timeout: 20000,
                        maximumAge: 0,
                    });
                });
            }

            function hasFreshLocation() {
                if (!state.location) return false;

                const age = Date.now() - state.location.timestamp;
                return Number.isFinite(age) && age >= 0 && age <= LOCATION_MAX_AGE;
            }

            function updateLocationUI() {
                const location = state.location;

                if (!location) {
                    elements.locationStatus.textContent = 'Belum diambil';
                    elements.latitude.textContent = '-';
                    elements.longitude.textContent = '-';
                    elements.accuracy.textContent = '-';
                    return;
                }

                if (!hasFreshLocation()) {
                    elements.locationStatus.textContent = 'Lokasi kedaluwarsa';
                    elements.statusLokasi.textContent = 'Lokasi sudah lebih dari 5 menit. Ambil ulang lokasi sebelum presensi.';
                } else {
                    elements.locationStatus.textContent = `Akurasi ±${Math.round(location.accuracy)} meter`;
                }

                elements.latitude.textContent = Number(location.latitude).toFixed(6);
                elements.longitude.textContent = Number(location.longitude).toFixed(6);
                elements.accuracy.textContent = `${Math.round(location.accuracy)} meter`;
            }

            async function ambilLokasi() {
                if (state.isGettingLocation || state.isSubmitting) return;

                state.isGettingLocation = true;
                state.location = null;
                elements.btnAmbilLokasi.disabled = true;
                elements.btnAmbilLokasi.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Mengambil lokasi...</span>';
                elements.statusLokasi.textContent = 'Sedang mengambil lokasi GPS dengan akurasi tinggi...';
                updateLocationUI();
                renderUI();

                try {
                    const position = await getCurrentPosition();
                    const latitude = Number(position.coords.latitude);
                    const longitude = Number(position.coords.longitude);
                    const accuracy = Number(position.coords.accuracy);
                    const timestamp = Number(position.timestamp) || Date.now();

                    if (!Number.isFinite(latitude) || !Number.isFinite(longitude) || !Number.isFinite(accuracy)) {
                        throw new Error('Data koordinat GPS yang diterima tidak valid. Silakan ulangi.');
                    }

                    state.location = {
                        latitude,
                        longitude,
                        accuracy,
                        timestamp,
                        timestampIso: new Date(timestamp).toISOString(),
                    };

                    elements.statusLokasi.textContent = 'Lokasi berhasil didapatkan. Anda dapat melanjutkan presensi.';
                    updateLocationUI();
                    showToast('Lokasi Berhasil', 'Koordinat GPS berhasil diperoleh.');
                } catch (error) {
                    state.location = null;
                    const message = error instanceof Error ? error.message : getLocationErrorMessage(error);
                    elements.statusLokasi.textContent = message;
                    elements.locationStatus.textContent = 'Gagal mengambil lokasi';
                    updateLocationUI();
                    showToast('Lokasi GPS Gagal', message, 'warning');
                } finally {
                    state.isGettingLocation = false;
                    elements.btnAmbilLokasi.disabled = false;
                    elements.btnAmbilLokasi.innerHTML = '<i class="fas fa-location-crosshairs" aria-hidden="true"></i><span>Ambil Lokasi GPS</span>';
                    renderUI();
                }
            }

            async function apiRequest(url, method = 'GET', payload = null) {
                const headers = {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                };

                const options = {
                    method,
                    headers,
                    credentials: 'same-origin',
                    cache: method === 'GET' ? 'no-store' : 'default',
                };

                if (method !== 'GET') {
                    headers['Content-Type'] = 'application/json';
                    headers['X-CSRF-TOKEN'] = CSRF_TOKEN;
                    options.body = JSON.stringify(payload || {});
                }

                const response = await fetch(url, options);
                const responseText = await response.text();
                let result = {};

                if (responseText) {
                    try {
                        result = JSON.parse(responseText);
                    } catch (parseError) {
                        if (response.ok) {
                            throw new Error('Server tidak mengembalikan format JSON yang valid. Periksa route dan controller.');
                        }
                    }
                }

                if (!response.ok) {
                    const validationMessage = result.errors
                        ? Object.values(result.errors).flat().join(' ')
                        : '';
                    throw new Error(result.message || validationMessage || `Permintaan gagal (${response.status}).`);
                }

                return result;
            }

            function isCheckOutDone(todayRecord) {
                const value = todayRecord?.checkOut;
                return value !== null && value !== undefined && value !== '' && value !== '-';
            }

            function renderStatusBadge(text, className) {
                elements.todayStatusBadge.textContent = text;
                elements.todayStatusBadge.className = `px-2.5 py-0.5 rounded-lg text-xs font-semibold ${className}`;
            }

            function renderHistory() {
                const records = Array.isArray(state.records) ? state.records : [];

                if (!records.length) {
                    elements.tbody.innerHTML = `
                        <tr>
                            <td colspan="6" class="py-10 px-6 text-center text-slate-400">
                                Belum ada riwayat presensi pada bulan ini.
                            </td>
                        </tr>`;
                    return;
                }

                elements.tbody.innerHTML = records.map((item) => {
                    const status = String(item.status ?? '-');
                    const badgeClass = status.toLowerCase() === 'terlambat'
                        ? 'bg-rose-100 text-rose-700'
                        : 'bg-emerald-100 text-emerald-700';
                    const isToday = Boolean(item.rawDate && state.today?.rawDate && item.rawDate === state.today.rawDate);
                    const dateText = escapeHtml(item.dateStr || '-');
                    const modeText = escapeHtml(item.mode || '-');
                    const checkInText = escapeHtml(item.checkIn || '-');
                    const checkOutText = escapeHtml(item.checkOut || '-');
                    const noteText = escapeHtml(item.note || '-');
                    const locationText = escapeHtml(item.location || '-');

                    return `
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 font-medium text-slate-900 whitespace-nowrap">
                                ${dateText}
                                ${isToday ? '<span class="ml-2 text-[10px] bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full font-bold">HARI INI</span>' : ''}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-700">${modeText == 'WFO' ? 'Kantor' : 'WFH' ? 'Rumah' : '-'}</span>
                            </td>
                            <td class="py-4 px-4 font-mono text-slate-700 whitespace-nowrap">${checkInText}</td>
                            <td class="py-4 px-4 font-mono text-slate-700 whitespace-nowrap">${checkOutText}</td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold ${badgeClass}">${escapeHtml(status)}</span>
                            </td>
                            <td class="py-4 px-6 text-slate-600 max-w-xs">
                                <p class="truncate font-medium text-slate-700" title="${noteText}">${noteText}</p>
                                <p class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                    <i data-lucide="map-pin" class="w-3 h-3" aria-hidden="true"></i>
                                    <span class="truncate">${locationText}</span>
                                </p>
                            </td>
                        </tr>`;
                }).join('');

                if (window.lucide?.createIcons) window.lucide.createIcons();
            }

            function renderUI() {
                const todayRecord = state.today;
                const hasLocation = hasFreshLocation();
                const hasCheckedIn = Boolean(todayRecord);
                const hasCheckedOut = isCheckOutDone(todayRecord);

                elements.statHadir.textContent = `${Number(state.stats?.hadir || 0)} Hari`;

                if (!todayRecord) {
                    elements.statInTime.textContent = '--:--';
                    elements.statOutTime.textContent = '--:--';
                    renderStatusBadge('Belum Presensi', 'bg-amber-400/20 text-amber-200');
                } else {
                    const checkIn = todayRecord.checkIn && todayRecord.checkIn !== '-'
                        ? String(todayRecord.checkIn).slice(0, 5)
                        : '--:--';
                    const checkOut = hasCheckedOut
                        ? String(todayRecord.checkOut).slice(0, 5)
                        : '--:--';

                    elements.statInTime.textContent = checkIn;
                    elements.statOutTime.textContent = checkOut;

                    if (hasCheckedOut) {
                        renderStatusBadge('Selesai Bekerja', 'bg-white/20 text-white');
                    } else {
                        renderStatusBadge(`Sedang Bekerja (${todayRecord.mode || '-'})`, 'bg-emerald-400/20 text-emerald-200');
                    }
                }

                elements.btnCheckin.disabled = state.isSubmitting || state.isGettingLocation || hasCheckedIn || !hasLocation;
                elements.btnCheckout.disabled = state.isSubmitting || state.isGettingLocation || !hasCheckedIn || hasCheckedOut || !hasLocation;
                elements.btnAmbilLokasi.disabled = state.isGettingLocation || state.isSubmitting;

                renderHistory();
            }

            async function loadAttendance() {
                if (state.isLoading) return;

                state.isLoading = true;
                elements.btnReload.disabled = true;
                elements.btnReload.classList.add('opacity-50');
                elements.tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-8 px-6 text-center text-slate-400">
                            Memuat riwayat presensi...
                        </td>
                    </tr>`;

                try {
                    const result = await apiRequest(PRESENSI_URLS.data);
                    state.records = Array.isArray(result.records) ? result.records : [];
                    state.today = result.today || null;
                    state.stats = result.stats && typeof result.stats === 'object'
                        ? result.stats
                        : { hadir: 0 };
                    renderUI();
                } catch (error) {
                    const message = error instanceof Error ? error.message : 'Terjadi kesalahan saat memuat data.';
                    elements.tbody.innerHTML = `
                        <tr>
                            <td colspan="6" class="py-8 px-6 text-center text-rose-600">
                                ${escapeHtml(message)}
                                <button type="button" id="btn-retry-attendance" class="underline font-semibold ml-1">Coba lagi</button>
                            </td>
                        </tr>`;
                    showToast('Gagal Memuat Data', message, 'warning');
                } finally {
                    state.isLoading = false;
                    elements.btnReload.disabled = false;
                    elements.btnReload.classList.remove('opacity-50');
                }
            }

            async function handleAttendance(type) {
                if (state.isSubmitting) return;

                const isCheckIn = type === 'MASUK';
                const button = isCheckIn ? elements.btnCheckin : elements.btnCheckout;

                if (!hasFreshLocation()) {
                    elements.statusLokasi.textContent = 'Lokasi GPS belum tersedia atau sudah kedaluwarsa. Silakan ambil lokasi kembali.';
                    showToast('Lokasi Dibutuhkan', 'Ambil lokasi GPS terbaru sebelum melakukan presensi.', 'warning');
                    renderUI();
                    return;
                }

                const location = state.location;
                const selectedMode = document.querySelector('input[name="work_mode"]:checked')?.value || 'WFO';
                const payload = {
                    catatan: elements.note.value.trim(),
                    lokasi: `Lat: ${location.latitude.toFixed(6)}, Lng: ${location.longitude.toFixed(6)}`,
                    latitude: location.latitude,
                    longitude: location.longitude,
                    accuracy: location.accuracy,
                    location_timestamp: location.timestampIso,
                };

                if (isCheckIn) payload.mode = selectedMode;

                state.isSubmitting = true;
                const originalButtonHtml = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Menyimpan...</span>';
                renderUI();

                try {
                    const endpoint = isCheckIn ? PRESENSI_URLS.masuk : PRESENSI_URLS.pulang;
                    const result = await apiRequest(endpoint, 'POST', payload);

                    elements.note.value = '';
                    showToast(
                        isCheckIn ? 'Presensi Masuk Berhasil' : 'Presensi Pulang Berhasil',
                        result.message || 'Data presensi berhasil disimpan.'
                    );

                    await loadAttendance();
                } catch (error) {
                    const message = error instanceof Error ? error.message : 'Presensi tidak dapat diproses.';
                    showToast('Presensi Tidak Berhasil', message, 'warning');
                    // Sinkronkan ulang status untuk menghindari tombol salah aktif setelah error server.
                    await loadAttendance();
                } finally {
                    state.isSubmitting = false;
                    button.innerHTML = originalButtonHtml;
                    renderUI();
                }
            }

            function bindEvents() {
                elements.btnAmbilLokasi.addEventListener('click', ambilLokasi);
                elements.btnCheckin.addEventListener('click', () => handleAttendance('MASUK'));
                elements.btnCheckout.addEventListener('click', () => handleAttendance('PULANG'));
                elements.btnReload.addEventListener('click', loadAttendance);

                elements.tbody.addEventListener('click', (event) => {
                    if (event.target.closest('#btn-retry-attendance')) loadAttendance();
                });
            }

            function initialize() {
                updateClock();
                window.setInterval(updateClock, 1000);
                bindEvents();
                updateLocationUI();
                renderUI();
                loadAttendance();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initialize, { once: true });
            } else {
                initialize();
            }
        })();
    </script>
@endsection
