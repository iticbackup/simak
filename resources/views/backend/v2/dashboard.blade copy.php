@extends('layouts.backend.v2.app')
@section('title')
    Dashboard
@endsection
@section('css')
    <style>
        @keyframes pulse-glow {

            0%,
            100% {
                opacity: 0.4;
                transform: scale(1);
            }

            50% {
                opacity: 0.8;
                transform: scale(1.03);
            }
        }

        .animate-glow {
            animation: pulse-glow 4s ease-in-out infinite;
        }

        /* Analog Clock Hands Smooth Transition */
        .hand {
            transform-origin: bottom center;
            transition: transform 0.05s cubic-bezier(0.4, 2.08, 0.55, 0.44);
        }
    </style>
@endsection
@section('content')
    <div class="welcome-banner animate-slideInUp">
        <div class="welcome-banner-content">
            <div class="welcome-banner-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    <polyline points="9 22 9 12 15 12 15 22" />
                </svg>
            </div>
            <div>
                <h1 class="welcome-title">Selamat Datang, {{ empty(auth()->user()->name) ? '-' : auth()->user()->name }}
                </h1>
                <!-- Menambahkan class whitespace-nowrap agar teks berada dalam satu lajur -->
                <p class="welcome-subtitle whitespace-nowrap">
                    Sistem Informasi Manajemen Absensi Karyawan adalah sistem digital untuk mencatat, memantau, dan merekap
                    kehadiran karyawan secara otomatis, akurat, dan efisien guna mendukung administrasi HRD.
                </p>
            </div>
        </div>
    </div>
    <section class="relative group mb-4">
        <div
            class="relative bg-gradient-to-br from-emerald-950/80 via-emerald-900 to-emerald-950 border border-emerald-500/20 rounded-3xl p-6 sm:p-8 backdrop-blur-xl shadow-xl">
            <!-- Clock Display Content -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">

                <!-- Left: Greeting & Location -->
                <div class="space-y-1 text-center md:text-left">
                    <div
                        class="text-amber-400 text-xs font-semibold tracking-wider uppercase flex items-center justify-center md:justify-start space-x-1.5">
                        <i id="t3-greeting-icon" class="fa-solid fa-sun text-sm"></i>
                        <span id="t3-greeting-text">Selamat Pagi</span>
                    </div>
                    <p id="t3-date" class="text-sm font-semibold text-white">12 Oktober 2026</p>
                    <p class="text-xs text-slate-400 flex items-center justify-center md:justify-start space-x-1">
                        <i class="fa-solid fa-location-dot text-emerald-400"></i>
                        <span>Malang, Indonesia</span>
                    </p>
                </div>

                <!-- Center: Big Time Display -->
                <div class="text-center py-2 bg-slate-900/60 rounded-2xl border border-emerald-500/10 p-4">
                    <div id="t3-time-main"
                        class="text-4xl sm:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-200 via-white to-purple-200 font-display tracking-tight">
                        00:00
                    </div>
                    <div class="text-xs text-emerald-400 font-mono font-medium mt-1">
                        <span id="t3-seconds-tag">00</span> DETIK
                    </div>
                </div>

                <!-- Right: Info Details -->
                <div class="flex justify-center md:justify-end space-x-3 text-center">
                    <div class="bg-slate-900/30 border border-slate-800/40 rounded-xl p-2.5 min-w-[75px]">
                        <i class="fa-solid fa-calendar-day text-slate-400 text-sm block mb-1"></i>
                        <span class="text-[10px] text-slate-400 block uppercase">Hari Ke</span>
                        <span id="t3-day-of-year" class="text-xs font-bold text-white">--</span>
                    </div>
                    <div class="bg-slate-900/30 border border-slate-800/40 rounded-xl p-2.5 min-w-[75px]">
                        <i class="fa-solid fa-layer-group text-purple-400 text-sm block mb-1"></i>
                        <span class="text-[10px] text-slate-400 block uppercase">Minggu Ke</span>
                        <span id="t3-week-of-year" class="text-xs font-bold text-white">--</span>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <div class="grid grid-cols-3 gap-2.5">
        <!-- Card 1: CCTV Live -->
        <button
            class="p-3 bg-emerald-50 hover:bg-emerald-100 border border-emerald-100 rounded-2xl text-center transition-all duration-200 active:scale-[0.95] group flex flex-col items-center justify-between min-h-[110px]">
            <div
                class="w-14 h-14 bg-emerald-600 text-white rounded-xl flex items-center justify-center shadow-md shadow-emerald-500/20 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-file-circle-check text-base"></i>
            </div>
            <div class="mt-2 w-full">
                <span class="font-bold text-gray-800 text-xs block truncate">Keluar Masuk</span>
            </div>
        </button>

        <!-- Card 2: Keamanan -->
        <button
            class="p-3 bg-emerald-50 hover:bg-emerald-100 border border-emerald-100 rounded-2xl text-center transition-all duration-200 active:scale-[0.95] group flex flex-col items-center justify-between min-h-[110px]">
            <div
                class="w-14 h-14 bg-emerald-600 text-white rounded-xl flex items-center justify-center shadow-md shadow-emerald-500/20 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-file-circle-check text-base"></i>
            </div>
            <div class="mt-2 w-full">
                <span class="font-bold text-gray-800 text-xs block truncate">Absensi</span>
            </div>
        </button>

        <!-- Card 3: Rekaman -->
        <button
            class="p-3 bg-emerald-50 hover:bg-emerald-100 border border-emerald-100 rounded-2xl text-center transition-all duration-200 active:scale-[0.95] group flex flex-col items-center justify-between min-h-[110px]">
            <div
                class="w-14 h-14 bg-emerald-600 text-white rounded-xl flex items-center justify-center shadow-md shadow-emerald-500/20 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-file-circle-check text-base"></i>
            </div>
            <div class="mt-2 w-full">
                <span class="font-bold text-gray-800 text-xs block truncate">Lembur</span>
            </div>
        </button>
    </div>
    {{-- <!-- Welcome Banner -->
    <div class="welcome-banner animate-slideInUp">
        <div class="welcome-banner-content">
            <div class="welcome-banner-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    <polyline points="9 22 9 12 15 12 15 22" />
                </svg>
            </div>
            <div>
                <h1 class="welcome-title">Selamat Datang, {{ empty(auth()->user()->name) ? '-' : auth()->user()->name }}
                </h1>
                <p class="welcome-subtitle">Sistem Informasi Manajemen Absensi Karyawan adalah sistem digital untuk
                    mencatat, memantau, dan merekap kehadiran karyawan secara otomatis, akurat, dan efisien guna mendukung
                    administrasi HRD.
                </p>
            </div>
        </div>
    </div>

    <!-- Row 1: Stats Cards -->
    <div class="page-section grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4 md:gap-5">
        <!-- Total Sales Card -->
        <div class="dash-stat-card animate-slideInUp stagger-1">
            <div class="dash-stat-top">
                <div class="dash-stat-icon icon-bg-success">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
                <div class="trend-up">↑ 8.2%</div>
            </div>
            <div class="dash-stat-value" data-count="786">786</div>
            <div class="dash-stat-label">Total Sales</div>
            <div class="dash-stat-bar">
                <div class="dash-stat-bar-fill" style="width:78%;background:var(--primary)"></div>
            </div>
        </div>

        <!-- Revenue Card -->
        <div class="dash-stat-card animate-slideInUp stagger-2">
            <div class="dash-stat-top">
                <div class="dash-stat-icon icon-bg-info">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                        <polyline points="17 6 23 6 23 12" />
                    </svg>
                </div>
                <div class="trend-up">↑ 12.5%</div>
            </div>
            <div class="dash-stat-value">$<span data-count="17584">17,584</span></div>
            <div class="dash-stat-label">Revenue</div>
            <div class="dash-stat-bar">
                <div class="dash-stat-bar-fill" style="width:85%;background:var(--info)"></div>
            </div>
        </div>

        <!-- Cost Card -->
        <div class="dash-stat-card animate-slideInUp stagger-3">
            <div class="dash-stat-top">
                <div class="dash-stat-icon icon-bg-danger">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6" />
                        <polyline points="17 18 23 18 23 12" />
                    </svg>
                </div>
                <div class="trend-down">↓ 3.1%</div>
            </div>
            <div class="dash-stat-value">$<span data-count="12487">12,487</span></div>
            <div class="dash-stat-label">Cost</div>
            <div class="dash-stat-bar">
                <div class="dash-stat-bar-fill" style="width:62%;background:var(--danger)"></div>
            </div>
        </div>


        <!-- Profit Card -->
        <div class="dash-stat-card animate-slideInUp stagger-4">
            <div class="dash-stat-top">
                <div class="dash-stat-icon icon-bg-warning">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10" />
                        <line x1="12" y1="20" x2="12" y2="4" />
                        <line x1="6" y1="20" x2="6" y2="14" />
                    </svg>
                </div>
                <div class="trend-up">↑ 18.4%</div>
            </div>
            <div class="dash-stat-value dash-stat-profit">$<span data-count="5097">5,097</span></div>
            <div class="dash-stat-label">Profit</div>
            <div class="dash-stat-bar">
                <div class="dash-stat-bar-fill" style="width:45%;background:var(--warning)"></div>
            </div>
        </div>
    </div>

    <!-- Row 2: Charts -->
    <div class="page-section grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-5">

        <!-- Sales Chart — takes 2 cols -->
        <div class="card lg:col-span-2 animate-slideInUp stagger-3">
            <div class="card-header">
                <div class="flex items-center gap-2">
                    <div class="stat-card-icon icon-bg-primary w-8 h-8 rounded-lg">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--primary)"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="card-title">Sales Statistics</h2>
                        <p class="card-subtitle">Monthly revenue overview</p>
                    </div>
                </div>
                <div class="flex gap-1.5">
                    <button data-sales-period="daily" class="btn btn-secondary btn-sm"
                        aria-label="View daily sales">Daily</button>
                    <button data-sales-period="weekly" class="btn btn-secondary btn-sm"
                        aria-label="View weekly sales">Weekly</button>
                    <button data-sales-period="monthly" class="btn btn-primary btn-sm"
                        aria-label="View monthly sales">Monthly</button>
                </div>
            </div>
            <div class="flex items-baseline gap-3 mb-5">
                <div class="dash-chart-total">$ 67,347</div>
                <span class="trend-up" style="font-size:12px">↑ 8.2% vs last period</span>
            </div>
            <div class="chart-container h-[240px]">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Sales Summary Card -->
        <div class="card animate-slideInUp stagger-4">
            <div class="card-header">
                <div class="flex items-center gap-2">
                    <div class="stat-card-icon icon-bg-success w-8 h-8 rounded-lg">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--primary)"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="1" x2="12" y2="23" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </div>
                    <h2 class="card-title">Revenue Breakdown</h2>
                </div>
            </div>
            <div class="flex flex-col gap-3">
                <div class="dash-revenue-item">
                    <div class="flex items-center gap-3">
                        <div class="dash-revenue-dot" style="background:var(--primary)"></div>
                        <div>
                            <div class="dash-revenue-label">Total Sales</div>
                            <div class="dash-revenue-desc">786 transactions</div>
                        </div>
                    </div>
                    <div class="dash-revenue-amount">$17,584</div>
                </div>
                <div class="dash-revenue-item">
                    <div class="flex items-center gap-3">
                        <div class="dash-revenue-dot" style="background:var(--info)"></div>
                        <div>
                            <div class="dash-revenue-label">Revenue</div>
                            <div class="dash-revenue-desc">Net income</div>
                        </div>
                    </div>
                    <div class="dash-revenue-amount">$17,584</div>
                </div>
                <div class="dash-revenue-item">
                    <div class="flex items-center gap-3">
                        <div class="dash-revenue-dot" style="background:var(--danger)"></div>
                        <div>
                            <div class="dash-revenue-label">Cost</div>
                            <div class="dash-revenue-desc">Operating expenses</div>
                        </div>
                    </div>
                    <div class="dash-revenue-amount">$12,487</div>
                </div>
                <div class="dash-revenue-item">
                    <div class="flex items-center gap-3">
                        <div class="dash-revenue-dot" style="background:var(--warning)"></div>
                        <div>
                            <div class="dash-revenue-label">Profit</div>
                            <div class="dash-revenue-desc">Net profit margin</div>
                        </div>
                    </div>
                    <div class="dash-revenue-amount dash-stat-profit">$5,097</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Inventory + Users + Stock -->
    <div class="page-section grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">

        <!-- Inventory Overview -->
        <div class="card animate-slideInUp stagger-2">
            <div class="card-header">
                <div class="flex items-center gap-2">
                    <div class="stat-card-icon icon-bg-primary w-8 h-8 rounded-lg">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--primary)"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                            <line x1="12" y1="22.08" x2="12" y2="12" />
                        </svg>
                    </div>
                    <h2 class="card-title">Inventory Overview</h2>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="dash-metric-card flex-1">
                    <div class="dash-metric-icon icon-bg-primary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        </svg>
                    </div>
                    <div class="dash-metric-value">214</div>
                    <div class="dash-metric-label">Qty in Hand</div>
                </div>
                <div class="dash-metric-card flex-1">
                    <div class="dash-metric-icon icon-bg-warning">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </div>
                    <div class="dash-metric-value">64</div>
                    <div class="dash-metric-label">Will Be Received</div>
                </div>
            </div>
        </div>

        <!-- Users Overview -->
        <div class="card animate-slideInUp stagger-3">
            <div class="card-header">
                <div class="flex items-center gap-2">
                    <div class="stat-icon icon-bg-info w-8 h-8 rounded-lg">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>
                    <h2 class="card-title">No. of Users</h2>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="dash-metric-card flex-1">
                    <div class="dash-metric-icon icon-bg-info">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                        </svg>
                    </div>
                    <div class="dash-metric-value">1.8K</div>
                    <div class="dash-metric-label">Total Customers</div>
                </div>
                <div class="dash-metric-card flex-1">
                    <div class="dash-metric-icon icon-bg-purple">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="3" width="15" height="13" />
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                            <circle cx="5.5" cy="18.5" r="2.5" />
                            <circle cx="18.5" cy="18.5" r="2.5" />
                        </svg>
                    </div>
                    <div class="dash-metric-value">27</div>
                    <div class="dash-metric-label">Total Suppliers</div>
                </div>
            </div>
        </div>

        <!-- Stock Overview -->
        <div class="card animate-slideInUp stagger-4">
            <div class="card-header">
                <div class="flex items-center gap-2">
                    <div class="stat-icon icon-bg-danger w-8 h-8 rounded-lg">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                            <line x1="12" y1="9" x2="12" y2="13" />
                            <line x1="12" y1="17" x2="12.01" y2="17" />
                        </svg>
                    </div>
                    <h2 class="card-title">Stock Overview</h2>
                </div>
            </div>
            <div class="flex flex-col gap-3">
                <div class="dash-stock-item">
                    <div class="flex items-center justify-between mb-2">
                        <div class="dash-stock-info">
                            <div class="dash-stock-dot" style="background:var(--danger)"></div>
                            <span class="text-[13px] font-medium">Low Stock Items</span>
                        </div>
                        <span class="text-[18px] font-bold text-[var(--danger)]">02</span>
                    </div>
                    <div class="dash-progress-track">
                        <div class="dash-progress-fill" style="width:20%;background:var(--danger)"></div>
                    </div>
                </div>
                <div class="dash-stock-item">
                    <div class="flex items-center justify-between mb-2">
                        <div class="dash-stock-info">
                            <div class="dash-stock-dot" style="background:var(--info)"></div>
                            <span class="text-[13px] font-medium">Item Groups</span>
                        </div>
                        <span class="text-[18px] font-bold">14</span>
                    </div>
                    <div class="dash-progress-track">
                        <div class="dash-progress-fill" style="width:55%;background:var(--info)"></div>
                    </div>
                </div>
                <div class="dash-stock-item">
                    <div class="flex items-center justify-between mb-2">
                        <div class="dash-stock-info">
                            <div class="dash-stock-dot" style="background:var(--primary)"></div>
                            <span class="text-[13px] font-medium">No. of Items</span>
                        </div>
                        <span class="text-[18px] font-bold">104</span>
                    </div>
                    <div class="dash-progress-track">
                        <div class="dash-progress-fill" style="width:85%;background:var(--primary)"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: Customer Chart + Purchase Overview -->
    <div class="page-section grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-5">

        <!-- Customer Chart -->
        <div class="card lg:col-span-2 animate-slideInUp stagger-3">
            <div class="card-header">
                <div class="flex items-center gap-2">
                    <div class="stat-icon icon-bg-info w-8 h-8 rounded-lg">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="card-title">Customer Statistics</h2>
                        <p class="card-subtitle">New vs returning customers</p>
                    </div>
                </div>
                <div class="flex gap-1.5">
                    <button data-customer-period="weekly" class="btn btn-secondary btn-sm"
                        aria-label="View weekly customers">Weekly</button>
                    <button data-customer-period="monthly" class="btn btn-primary btn-sm"
                        aria-label="View monthly customers">Monthly</button>
                </div>
            </div>
            <div class="flex items-baseline gap-3 mb-5">
                <div class="dash-chart-total">1,377</div>
                <span class="dash-chart-subtitle">peak month customers</span>
            </div>
            <div class="chart-container h-[240px]">
                <canvas id="customerChart"></canvas>
            </div>
        </div>

        <!-- Purchase Overview -->
        <div class="card animate-slideInUp stagger-4">
            <div class="card-header">
                <div class="flex items-center gap-2">
                    <div class="stat-icon icon-bg-warning w-8 h-8 rounded-lg">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                        </svg>
                    </div>
                    <h2 class="card-title">Purchase Overview</h2>
                </div>
            </div>
            <div class="flex flex-col gap-3">
                <div class="dash-purchase-item">
                    <div class="flex items-center gap-3">
                        <div class="dash-purchase-icon icon-bg-purple">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                                <line x1="3" y1="6" x2="21" y2="6" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[13px] font-medium">No. of Purchases</span>
                                <span class="text-[15px] font-bold">45</span>
                            </div>
                            <div class="dash-progress-track">
                                <div class="dash-progress-fill" style="width:65%;background:#8B5CF6"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="dash-purchase-item">
                    <div class="flex items-center gap-3">
                        <div class="dash-purchase-icon icon-bg-warning">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="1" x2="12" y2="23" />
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[13px] font-medium">Purchase Cost</span>
                                <span class="text-[15px] font-bold">$786</span>
                            </div>
                            <div class="dash-progress-track">
                                <div class="dash-progress-fill" style="width:40%;background:var(--warning)">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="dash-purchase-item">
                    <div class="flex items-center gap-3">
                        <div class="dash-purchase-icon icon-bg-danger">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[13px] font-medium">Cancelled Orders</span>
                                <span class="text-[15px] font-bold text-[var(--danger)]">04</span>
                            </div>
                            <div class="dash-progress-track">
                                <div class="dash-progress-fill" style="width:12%;background:var(--danger)">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="dash-purchase-item">
                    <div class="flex items-center gap-3">
                        <div class="dash-purchase-icon icon-bg-success">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="1 4 1 10 7 10" />
                                <path d="M3.51 15a9 9 0 1 0 .49-3.51" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[13px] font-medium">Returns</span>
                                <span class="text-[15px] font-bold">07</span>
                            </div>
                            <div class="dash-progress-track">
                                <div class="dash-progress-fill" style="width:18%;background:var(--primary)">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 5: Recent Sales -->
    <section class="page-section card animate-slideInUp stagger-4" aria-label="Recent sales">
        <div class="card-header">
            <div class="flex items-center gap-2">
                <div class="stat-card-icon icon-bg-primary w-8 h-8 rounded-lg">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--primary)"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg>
                </div>
                <div>
                    <h2 class="card-title">Recent Sales</h2>
                    <p class="card-subtitle">Latest transactions</p>
                </div>
            </div>
            <a href="sales/sales.html" class="btn btn-secondary btn-sm" aria-label="View all sales">View All
                Sales</a>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <caption class="sr-only">Recent sales transactions</caption>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><a href="invoices/invoice-details.html"
                                class="text-[13px] font-semibold text-[var(--primary)] no-underline">INV-000125</a>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('new_assets') }}/assets/img/avator/1.jpg" alt="John Smith"
                                    class="w-8 h-8 rounded-full object-cover">
                                <span class="text-[13px] font-medium text-[var(--text)]">John Smith</span>
                            </div>
                        </td>
                        <td class="text-[13px] text-[var(--muted)]">Aug 24, 2026</td>
                        <td class="text-[13px] font-semibold text-[var(--text)]">$845.00</td>
                        <td class="text-[13px] text-[var(--muted)]">Cash</td>
                        <td><span class="badge badge-success">Paid</span></td>
                        <td><a href="invoices/invoice-details.html" class="btn btn-secondary btn-sm"
                                aria-label="View invoice INV-000125">View</a></td>
                    </tr>
                    <tr>
                        <td><a href="invoices/invoice-details.html"
                                class="text-[13px] font-semibold text-[var(--primary)] no-underline">INV-000124</a>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('new_assets') }}/assets/img/avator/2.jpg" alt="Michael Brown"
                                    class="w-8 h-8 rounded-full object-cover">
                                <span class="text-[13px] font-medium text-[var(--text)]">Michael Brown</span>
                            </div>
                        </td>
                        <td class="text-[13px] text-[var(--muted)]">Aug 23, 2026</td>
                        <td class="text-[13px] font-semibold text-[var(--text)]">$1,240.00</td>
                        <td class="text-[13px] text-[var(--muted)]">Credit Card</td>
                        <td><span class="badge badge-warning">Pending</span></td>
                        <td><a href="invoices/invoice-details.html" class="btn btn-secondary btn-sm"
                                aria-label="View invoice INV-000124">View</a></td>
                    </tr>
                    <tr>
                        <td><a href="invoices/invoice-details.html"
                                class="text-[13px] font-semibold text-[var(--primary)] no-underline">INV-000123</a>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('new_assets') }}/assets/img/avator/3.jpg" alt="Sarah Wilson"
                                    class="w-8 h-8 rounded-full object-cover">
                                <span class="text-[13px] font-medium text-[var(--text)]">Sarah Wilson</span>
                            </div>
                        </td>
                        <td class="text-[13px] text-[var(--muted)]">Aug 22, 2026</td>
                        <td class="text-[13px] font-semibold text-[var(--text)]">$620.00</td>
                        <td class="text-[13px] text-[var(--muted)]">Bank Transfer</td>
                        <td><span class="badge badge-info">Partial</span></td>
                        <td><a href="invoices/invoice-details.html" class="btn btn-secondary btn-sm"
                                aria-label="View invoice INV-000123">View</a></td>
                    </tr>
                    <tr>
                        <td><a href="invoices/invoice-details.html"
                                class="text-[13px] font-semibold text-[var(--primary)] no-underline">INV-000122</a>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('new_assets') }}/assets/img/avator/1.jpg" alt="David Miller"
                                    class="w-8 h-8 rounded-full object-cover">
                                <span class="text-[13px] font-medium text-[var(--text)]">David Miller</span>
                            </div>
                        </td>
                        <td class="text-[13px] text-[var(--muted)]">Aug 21, 2026</td>
                        <td class="text-[13px] font-semibold text-[var(--text)]">$380.00</td>
                        <td class="text-[13px] text-[var(--muted)]">Cash</td>
                        <td><span class="badge badge-danger">Cancelled</span></td>
                        <td><a href="invoices/invoice-details.html" class="btn btn-secondary btn-sm"
                                aria-label="View invoice INV-000122">View</a></td>
                    </tr>
                    <tr>
                        <td><a href="invoices/invoice-details.html"
                                class="text-[13px] font-semibold text-[var(--primary)] no-underline">INV-000121</a>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('new_assets') }}/assets/img/avator/2.jpg" alt="Emma Johnson"
                                    class="w-8 h-8 rounded-full object-cover">
                                <span class="text-[13px] font-medium text-[var(--text)]">Emma Johnson</span>
                            </div>
                        </td>
                        <td class="text-[13px] text-[var(--muted)]">Aug 20, 2026</td>
                        <td class="text-[13px] font-semibold text-[var(--text)]">$1,895.00</td>
                        <td class="text-[13px] text-[var(--muted)]">Credit Card</td>
                        <td><span class="badge badge-success">Paid</span></td>
                        <td><a href="invoices/invoice-details.html" class="btn btn-secondary btn-sm"
                                aria-label="View invoice INV-000121">View</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Row 6: Low Stock -->
    <section class="page-section card animate-slideInUp stagger-5" aria-label="Low stock products">
        <div class="card-header">
            <div class="flex items-center gap-2">
                <div class="stat-icon icon-bg-danger w-8 h-8 rounded-lg">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="card-title">Low Stock Products</h2>
                    <p class="card-subtitle">Items requiring restocking</p>
                </div>
                <span class="badge badge-danger">5 items</span>
            </div>
            <a href="inventory/products.html" class="btn btn-secondary btn-sm" aria-label="View all products">View
                All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <caption class="sr-only">Products with low stock levels</caption>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Current Stock</th>
                        <th>Min Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <img src="{{ asset('new_assets') }}/assets/img/products/mouse.jpg" alt="Wireless Mouse"
                                    class="w-9 h-9 rounded-[10px] object-cover bg-slate-100">
                                <span class="text-[13px] font-semibold text-[var(--text)]">Wireless
                                    Mouse</span>
                            </div>
                        </td>
                        <td class="text-xs text-[var(--muted)] font-mono">WM-001</td>
                        <td class="text-sm font-bold text-[var(--danger)]">3</td>
                        <td class="text-[13px] text-[var(--muted)]">10</td>
                        <td><span class="badge badge-danger">Critical</span></td>
                        <td><a href="purchases/add-purchase.html" class="btn btn-outline btn-sm"
                                aria-label="Reorder Wireless Mouse">Reorder</a></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <img src="{{ asset('new_assets') }}/assets/img/products/speeker.jpg"
                                    alt="Bluetooth Speaker" class="w-9 h-9 rounded-[10px] object-cover bg-slate-100">
                                <span class="text-[13px] font-semibold text-[var(--text)]">Bluetooth
                                    Speaker</span>
                            </div>
                        </td>
                        <td class="text-xs text-[var(--muted)] font-mono">BS-005</td>
                        <td class="text-sm font-bold text-[var(--danger)]">0</td>
                        <td class="text-[13px] text-[var(--muted)]">5</td>
                        <td><span class="badge badge-danger">Out of Stock</span></td>
                        <td><a href="purchases/add-purchase.html" class="btn btn-outline btn-sm"
                                aria-label="Reorder Bluetooth Speaker">Reorder</a></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <img src="{{ asset('new_assets') }}/assets/img/products/headphone.jpg"
                                    alt="Wireless Headphones" class="w-9 h-9 rounded-[10px] object-cover bg-slate-100">
                                <span class="text-[13px] font-semibold text-[var(--text)]">Wireless
                                    Headphones</span>
                            </div>
                        </td>
                        <td class="text-xs text-[var(--muted)] font-mono">WH-009</td>
                        <td class="text-sm font-bold text-[var(--warning)]">5</td>
                        <td class="text-[13px] text-[var(--muted)]">8</td>
                        <td><span class="badge badge-warning">Low Stock</span></td>
                        <td><a href="purchases/add-purchase.html" class="btn btn-outline btn-sm"
                                aria-label="Reorder Wireless Headphones">Reorder</a></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <img src="{{ asset('new_assets') }}/assets/img/products/powerbank.jpg"
                                    alt="Wireless Charger" class="w-9 h-9 rounded-[10px] object-cover bg-slate-100">
                                <span class="text-[13px] font-semibold text-[var(--text)]">Wireless
                                    Charger</span>
                            </div>
                        </td>
                        <td class="text-xs text-[var(--muted)] font-mono">WCH-015</td>
                        <td class="text-sm font-bold text-[var(--warning)]">2</td>
                        <td class="text-[13px] text-[var(--muted)]">8</td>
                        <td><span class="badge badge-warning">Low Stock</span></td>
                        <td><a href="purchases/add-purchase.html" class="btn btn-outline btn-sm"
                                aria-label="Reorder Wireless Charger">Reorder</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section> --}}
@endsection
@section('js')
    <script>
        function updateClocks() {
            const now = new Date();
            // Common Date Formats
            const daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const monthsIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
                'Oktober', 'November', 'Desember'
            ];

            const dayName = daysIndo[now.getDay()];
            const dateNum = now.getDate();
            const monthName = monthsIndo[now.getMonth()];
            const yearNum = now.getFullYear();

            const hours = now.getHours();
            const minutes = now.getMinutes();
            const seconds = now.getSeconds();

            // Zero Padding Helper
            const pad = (num) => String(num).padStart(2, '0');

            // ----------------------------------------------------
            // 3. DASHBOARD WIDGET CLOCK UPDATES
            // ----------------------------------------------------
            document.getElementById('t3-time-main').textContent = `${pad(hours)}:${pad(minutes)}`;
            document.getElementById('t3-seconds-tag').textContent = pad(seconds);
            document.getElementById('t3-date').textContent = `${dayName}, ${dateNum} ${monthName} ${yearNum}`;

            // Greeting Logic
            const greetingIcon = document.getElementById('t3-greeting-icon');
            const greetingText = document.getElementById('t3-greeting-text');

            if (hours >= 3 && hours < 11) {
                greetingText.textContent = "Selamat Pagi";
                greetingIcon.className = "fa-solid fa-sun text-amber-400";
            } else if (hours >= 11 && hours < 15) {
                greetingText.textContent = "Selamat Siang";
                greetingIcon.className = "fa-solid fa-cloud-sun text-yellow-400";
            } else if (hours >= 15 && hours < 18) {
                greetingText.textContent = "Selamat Sore";
                greetingIcon.className = "fa-solid fa-cloud-sun-rain text-orange-400";
            } else {
                greetingText.textContent = "Selamat Malam";
                greetingIcon.className = "fa-solid fa-moon text-indigo-400";
            }

            // Day of Year calculation
            const startOfYear = new Date(yearNum, 0, 0);
            const diff = now - startOfYear;
            const oneDay = 1000 * 60 * 60 * 24;
            const dayOfYear = Math.floor(diff / oneDay);
            document.getElementById('t3-day-of-year').textContent = dayOfYear;

            // Week of Year calculation
            const weekOfYear = Math.ceil(dayOfYear / 7);
            document.getElementById('t3-week-of-year').textContent = weekOfYear;
        }

        // Initialize and tick every second
        window.onload = function() {
            updateClocks();
            setInterval(updateClocks, 1000);
        };
    </script>
@endsection
