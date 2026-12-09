<a href="{{ route('v2.dashboard') }}" id="sidebar-logo" class="flex items-center h-16 px-4 border-b"
    style="border-color:var(--border);flex-shrink:0;text-decoration:none;transition:background 0.15s;"
    onmouseover="this.style.background='var(--background)'" onmouseout="this.style.background='transparent'">
    <div class="flex items-center gap-3 min-w-0">
        <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center"
            style="background:linear-gradient(135deg,#22B573 0%,#16A34A 100%);border-radius:12px;box-shadow:0 2px 8px rgba(34,181,115,0.3);">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L3 7v10l9 5 9-5V7l-9-5z" fill="white" fill-opacity="0.2" />
                <path d="M12 2L3 7v10l9 5 9-5V7l-9-5z" stroke="white" stroke-width="1.5" stroke-linejoin="round" />
                <path d="M12 22V12" stroke="white" stroke-width="1.5" stroke-linejoin="round" />
                <path d="M3 7l9 5 9-5" stroke="white" stroke-width="1.5" stroke-linejoin="round" />
                <circle cx="12" cy="12" r="2.5" fill="white" stroke="white" stroke-width="0.5" />
            </svg>
        </div>
        <div class="sidebar-label" style="border-left:1px solid var(--border);padding-left:12px;">
            <div style="font-size:16px;font-weight:700;color:var(--text);line-height:1.1;letter-spacing:-0.3px;">SIMAK
            </div>
            <div
                style="font-size:9.5px;color:var(--primary);font-weight:600;letter-spacing:0.8px;text-transform:uppercase;margin-top:2px;">
                SIM Absensi Karyawan</div>
        </div>
    </div>
</a>

<nav id="sidebar-nav" class="flex-1 overflow-y-auto py-3 px-3" style="gap:2px;">

    <div class="sidebar-section-label">MAIN</div>

    <a href="{{ route('v2.dashboard') }}" class="nav-item" data-page="dashboard">
        <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
        </svg>
        <span class="sidebar-label flex-1">Dashboard</span>
    </a>
    @can('presensi-list')
    <a href="{{ route('b_presensiKaryawan') }}" class="nav-item" data-page="dashboard">
        <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
        </svg>
        <span class="sidebar-label flex-1">Presensi Karyawan</span>
    </a>
    @endcan

    <div class="sidebar-section-label">Izin</div>

    <!-- Izin submenu -->
    @can('ijinkeluarmasuk-list')
    <a href="{{ route('b_ijinKeluarMasukPeriod') }}" class="nav-item" data-page="invoices">
        <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        <span class="sidebar-label flex-1">Izin Keluar / Masuk</span>
    </a>
    @endcan
    @can('ijinabsen-list')
    <a href="{{ route('b_ijinAbsenPeriod') }}" class="nav-item" data-page="invoices">
        <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        <span class="sidebar-label flex-1">Izin Absensi</span>
    </a>
    @endcan
    @can('lembur-list')
    <a href="{{ route('b_lemburPeriod') }}" class="nav-item" data-page="invoices">
        <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        <span class="sidebar-label flex-1">Lembur</span>
    </a>
    @endcan

    @if (auth()->user()->hasRole(['Administrator', 'HRGA Admin']))
        <div class="sidebar-section-label">Rekapitulasi</div>
        <a href="{{ route('b_lap.keluar_masuk') }}" class="nav-item" data-page="invoices">
            <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
                <line x1="16" y1="13" x2="8" y2="13" />
                <line x1="16" y1="17" x2="8" y2="17" />
                <polyline points="10 9 9 9 8 9" />
            </svg>
            <span class="sidebar-label flex-1">Lap. Keluar Masuk</span>
        </a>
        <a href="{{ route('b_lap.absen') }}" class="nav-item" data-page="invoices">
            <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
                <line x1="16" y1="13" x2="8" y2="13" />
                <line x1="16" y1="17" x2="8" y2="17" />
                <polyline points="10 9 9 9 8 9" />
            </svg>
            <span class="sidebar-label flex-1">Lap. Absensi</span>
        </a>
        <a href="{{ route('b_lap.lembur') }}" class="nav-item" data-page="invoices">
            <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
                <line x1="16" y1="13" x2="8" y2="13" />
                <line x1="16" y1="17" x2="8" y2="17" />
                <polyline points="10 9 9 9 8 9" />
            </svg>
            <span class="sidebar-label flex-1">Lap. Lembur</span>
        </a>
    @endif

    @if (auth()->user()->hasRole(['Administrator']))
    <div class="sidebar-section-label">Akses Kontrol</div>

    <!-- Users submenu -->
    <div class="submenu-group" data-submenu="users">
        <button class="nav-item submenu-toggle" data-page-group="users">
            <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
            <span class="sidebar-label flex-1 text-left">Users</span>
            <span class="nav-toggle-icon sidebar-label">
                <svg class="icon-plus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <svg class="icon-minus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    style="display:none;">
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
            </span>
        </button>
        <div class="submenu" id="submenu-users">
            <a href="{{ route('b_user.index') }}" class="submenu-item" data-page="users-list">All Users</a>
            <a href="{{ route('roles.index') }}" class="submenu-item" data-page="roles">Roles</a>
            <a href="{{ route('permissions.index') }}" class="submenu-item" data-page="permissions">Permissions</a>
        </div>
    </div>
    @endif

</nav>

<!-- Sidebar User Profile -->
<div id="sidebar-user" class="p-3 border-t" style="border-color:var(--border);flex-shrink:0;">
    <a href="${bp}pages/profile.html"
        class="flex items-center gap-3 p-2 rounded-xl hover:bg-[var(--background)] transition-colors"
        style="text-decoration:none;">
        <div class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center text-white font-semibold text-sm"
            style="background:var(--primary);">JS</div>
        <div class="sidebar-label min-w-0">
            <div
                style="font-size:13px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                ${userAccess}</div>
            <div style="font-size:11px;color:var(--muted);">${roleAccess}</div>
        </div>
    </a>
</div>
