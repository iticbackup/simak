<!DOCTYPE html>
<html lang="en" class="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard &mdash; Invenza Inventory Management</title>
    <meta name="description" content="Invenza dashboard with real-time sales, inventory, and purchase overview.">
    <link rel="stylesheet" href="{{ asset('new_assets') }}/assets/css/app.css">
    <link rel="stylesheet" href="{{ asset('new_assets') }}/assets/css/tailwind.css">
    <script>
        try {
            if (localStorage.getItem('sf_theme') === "dark") {
                document.documentElement.classList.add("dark")
            } else {
                document.documentElement.classList.remove("dark")
            }
        } catch (e) {}
    </script>
</head>

<body>
    <div id="sidebar-container"></div>
    <div id="main-wrapper">
        <div id="header-container"></div>
        <main class="flex-1 p-4 md:p-6">

            <!-- Welcome Banner -->
            <div class="welcome-banner animate-slideInUp">
                <div class="welcome-banner-content">
                    <div class="welcome-banner-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="welcome-title">Welcome back, John!</h1>
                        <p class="welcome-subtitle">Here's what's happening with your inventory today. You have
                            <strong>5 items</strong> running low on stock.
                        </p>
                    </div>
                </div>
                <div class="welcome-actions">
                    <button data-date-filter="mtd" class="btn-welcome-outline" aria-label="Filter by month to date">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        Month to Date
                    </button>
                    <button data-date-filter="ytd" class="btn-welcome-outline" aria-label="Filter by year to date">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                        </svg>
                        Year to Date
                    </button>
                    <button class="btn-welcome-export" onclick="Toast.info('Exporting dashboard data...','Export')"
                        aria-label="Export dashboard data">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        Export
                    </button>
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
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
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
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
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
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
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
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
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
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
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
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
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
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="var(--primary)" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                </svg>
                            </div>
                            <div class="dash-metric-value">214</div>
                            <div class="dash-metric-label">Qty in Hand</div>
                        </div>
                        <div class="dash-metric-card flex-1">
                            <div class="dash-metric-icon icon-bg-warning">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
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
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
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
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                </svg>
                            </div>
                            <div class="dash-metric-value">1.8K</div>
                            <div class="dash-metric-label">Total Customers</div>
                        </div>
                        <div class="dash-metric-card flex-1">
                            <div class="dash-metric-icon icon-bg-purple">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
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
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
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
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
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
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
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
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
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
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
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
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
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
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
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
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round">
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
                                        <img src="{{ asset('new_assets') }}/assets/img/avator/2.jpg"
                                            alt="Michael Brown" class="w-8 h-8 rounded-full object-cover">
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
                                        <img src="{{ asset('new_assets') }}/assets/img/avator/3.jpg"
                                            alt="Sarah Wilson" class="w-8 h-8 rounded-full object-cover">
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
                                        <img src="{{ asset('new_assets') }}/assets/img/avator/1.jpg"
                                            alt="David Miller" class="w-8 h-8 rounded-full object-cover">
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
                                        <img src="{{ asset('new_assets') }}/assets/img/avator/2.jpg"
                                            alt="Emma Johnson" class="w-8 h-8 rounded-full object-cover">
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
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round">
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
                    <a href="inventory/products.html" class="btn btn-secondary btn-sm"
                        aria-label="View all products">View All</a>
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
                                        <img src="{{ asset('new_assets') }}/assets/img/products/mouse.jpg"
                                            alt="Wireless Mouse"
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
                                            alt="Bluetooth Speaker"
                                            class="w-9 h-9 rounded-[10px] object-cover bg-slate-100">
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
                                            alt="Wireless Headphones"
                                            class="w-9 h-9 rounded-[10px] object-cover bg-slate-100">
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
                                            alt="Wireless Charger"
                                            class="w-9 h-9 rounded-[10px] object-cover bg-slate-100">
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
            </section>

        </main>

        <!-- Footer -->
        <footer class="app-footer">
            <div class="app-footer-text">Copyright &copy; 2026 Invenza All rights reserved.</div>
        </footer>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-[200] flex flex-col gap-2.5"></div>

    {{-- <script>
        window.BASE_PATH = './';
        window.CURRENT_PAGE = 'dashboard';
    </script> --}}
    <script src="{{ asset('new_assets') }}/assets/js/chart.min.js"></script>
    <script src="{{ asset('new_assets') }}/assets/js/app.js"></script>
    <script src="{{ asset('new_assets') }}/assets/js/dashboard.js"></script>
</body>

</html>
