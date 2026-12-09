<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Invenza dashboard with real-time sales, inventory, and purchase overview.">
    <link rel="stylesheet" href="{{ asset('new_assets') }}/assets/css/app.css">
    {{-- <link rel="stylesheet" href="{{ asset('new_assets') }}/assets/css/tailwind.css"> --}}
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- <script src="{{ asset('new_assets/assets/css/tailwind_3_4.css') }}"></script> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        try {
            if (localStorage.getItem('sf_theme') === "dark") {
                document.documentElement.classList.add("dark")
            } else {
                document.documentElement.classList.remove("dark")
            }
        } catch (e) {}
    </script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary:{
                            100: '#005A9C',
                        },
                        button:{
                            100: '#005A9C',
                            200: '#22396F',
                        },
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        accent: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Smooth Fade Animations */
        .fade-in {
            animation: fadeIn 0.4s ease-out forwards;
        }
        .fade-out {
            animation: fadeOut 0.4s ease-in forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-10px); }
        }
    </style>
    @yield('css')
</head>

<body class="form">
    <div id="sidebar-container"></div>
    <div id="main-wrapper">
        <div id="header-container"></div>
        <main class="flex-1 p-4 md:p-6">
            <div id="notificationContainer" class="fixed top-5 right-5 space-y-4 z-50"></div>
            @yield('content')
        </main>
        @include('layouts.backend.v2.footer')
    </div>

    <div id="toast-container" class="fixed bottom-5 right-5 z-[200] flex flex-col gap-2.5"></div>
    <script src="{{ asset('new_assets') }}/assets/js/chart.min.js"></script>
    {{-- <script src="{{ asset('new_assets') }}/assets/js/app.js"></script> --}}
    <script src="{{ asset('new_assets') }}/assets/js/dashboard.js"></script>
    @yield('js')
    <script>
        'use strict';

        /* ============================================
           Configuration
           ============================================ */
        const BASE_PATH = window.BASE_PATH || './';

        /* ============================================
           Sidebar HTML Template
           ============================================ */
        function getSidebarHTML() {
            const bp = BASE_PATH;
            const userAccess = '{{ empty(auth()->user()->name) ? "-" : auth()->user()->name }}';
            const roleAccess = '{{ empty(auth()->user()->name) ? "-" : auth()->user()->roles[0]["name"] }}';
            return `@include('layouts.backend.v2.menu')`;
        }

        /* ============================================
           Header HTML Template
           ============================================ */
        function getHeaderHTML() {
            const bp = BASE_PATH;
            return `@include('layouts.backend.v2.header')`;
        }

        /* ============================================
           Layout Initialization
           ============================================ */
        function initLayout() {
            const sidebarContainer = document.getElementById('sidebar-container');
            const headerContainer = document.getElementById('header-container');

            if (sidebarContainer) {
                const aside = document.createElement('aside');
                aside.id = 'sidebar';
                aside.innerHTML = getSidebarHTML();
                document.body.insertBefore(aside, document.body.firstChild);
            }

            if (headerContainer) {
                const header = document.createElement('header');
                header.id = 'app-header';
                header.innerHTML = getHeaderHTML();
                headerContainer.appendChild(header);
            }

            // Mobile overlay
            let overlay = document.getElementById('mobile-overlay');
            if (!overlay) {
                overlay = document.createElement('div');
                overlay.id = 'mobile-overlay';
                document.body.appendChild(overlay);
                overlay.addEventListener('click', closeMobileSidebar);
            }

            initSidebar();
            initDarkMode();
            initDropdowns();
            initSearch();
            setActiveNav();
        }

        /* ============================================
           Sidebar Functionality
           ============================================ */
        function initSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainWrapper = document.getElementById('main-wrapper');
            const toggleBtn = document.getElementById('sidebar-toggle-btn');

            if (!sidebar) return;

            // Restore state
            let collapsed = false;
            try {
                collapsed = localStorage.getItem('sf_sidebar_collapsed') === 'true';
            } catch (e) {}
            if (collapsed) {
                sidebar.classList.add('collapsed');
                mainWrapper && mainWrapper.classList.add('sidebar-collapsed');
            }

            // Toggle button
            toggleBtn && toggleBtn.addEventListener('click', () => {
                const isCollapsed = sidebar.classList.contains('collapsed');
                if (window.innerWidth < 1024) {
                    toggleMobileSidebar();
                } else {
                    if (isCollapsed) {
                        sidebar.classList.remove('collapsed');
                        mainWrapper && mainWrapper.classList.remove('sidebar-collapsed');
                        try {
                            localStorage.setItem('sf_sidebar_collapsed', 'false');
                        } catch (e) {}
                    } else {
                        sidebar.classList.add('collapsed');
                        mainWrapper && mainWrapper.classList.add('sidebar-collapsed');
                        try {
                            localStorage.setItem('sf_sidebar_collapsed', 'true');
                        } catch (e) {}
                    }
                }
            });

            // Submenu toggles
            document.querySelectorAll('.submenu-toggle').forEach(btn => {
                btn.addEventListener('click', function() {
                    const group = this.closest('.submenu-group');
                    if (!group) return;
                    const submenuId = 'submenu-' + group.dataset.submenu;
                    const submenu = document.getElementById(submenuId);
                    if (!submenu) return;

                    const isOpen = submenu.classList.contains('open');
                    const iconPlus = this.querySelector('.icon-plus');
                    const iconMinus = this.querySelector('.icon-minus');

                    // Close all other submenus
                    document.querySelectorAll('.submenu.open').forEach(sm => {
                        if (sm !== submenu) {
                            sm.classList.remove('open');
                            const sibBtn = sm.previousElementSibling;
                            if (sibBtn) {
                                const sibPlus = sibBtn.querySelector('.icon-plus');
                                const sibMinus = sibBtn.querySelector('.icon-minus');
                                if (sibPlus) sibPlus.style.display = 'block';
                                if (sibMinus) sibMinus.style.display = 'none';
                            }
                        }
                    });

                    submenu.classList.toggle('open', !isOpen);

                    // Toggle +/- icons
                    if (iconPlus && iconMinus) {
                        iconPlus.style.display = isOpen ? 'block' : 'none';
                        iconMinus.style.display = isOpen ? 'none' : 'block';
                    }
                });
            });
        }

        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            sidebar && sidebar.classList.toggle('mobile-open');
            overlay && overlay.classList.toggle('show');
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            sidebar && sidebar.classList.remove('mobile-open');
            overlay && overlay.classList.remove('show');
        }

        /* ============================================
           Active Navigation
           ============================================ */
        function setActiveNav() {
            const currentPage = window.CURRENT_PAGE || '';
            if (!currentPage) return;

            // Direct nav items
            const directLink = document.querySelector(`[data-page="${currentPage}"]`);
            if (directLink) {
                directLink.classList.add('active');
                return;
            }

            // Submenu items
            const submenuLink = document.querySelector(`.submenu-item[data-page="${currentPage}"]`);
            if (submenuLink) {
                submenuLink.classList.add('active');
                // Open parent submenu
                const submenu = submenuLink.closest('.submenu');
                if (submenu) {
                    submenu.classList.add('open');
                    const toggleBtn = submenu.previousElementSibling;
                    toggleBtn && toggleBtn.classList.add('active');
                    // Toggle +/- icons
                    const iconPlus = toggleBtn && toggleBtn.querySelector('.icon-plus');
                    const iconMinus = toggleBtn && toggleBtn.querySelector('.icon-minus');
                    if (iconPlus) iconPlus.style.display = 'none';
                    if (iconMinus) iconMinus.style.display = 'block';
                }
            }
        }

        /* ============================================
           Dark Mode & Chart Theming
           ============================================ */
        function applyChartTheme(isDark) {
            if (typeof Chart !== 'undefined') {
                try {
                    Chart.defaults.color = isDark ? '#94A3B8' : '#6B7280';
                    Chart.defaults.borderColor = isDark ? 'rgba(51,65,85,0.8)' : 'rgba(232,237,241,0.8)';
                    if (Chart.instances) {
                        Object.values(Chart.instances).forEach(chart => {
                            try {
                                if (chart.options && chart.options.scales) {
                                    Object.values(chart.options.scales).forEach(scale => {
                                        if (scale.ticks) scale.ticks.color = isDark ? '#94A3B8' : '#6B7280';
                                        if (scale.grid && scale.grid.display !== false) {
                                            scale.grid.color = isDark ? 'rgba(51,65,85,0.8)' :
                                                'rgba(232,237,241,0.8)';
                                        }
                                    });
                                }
                                if (chart.options && chart.options.plugins && chart.options.plugins.legend) {
                                    chart.options.plugins.legend.labels = chart.options.plugins.legend.labels || {};
                                    chart.options.plugins.legend.labels.color = isDark ? '#F1F5F9' : '#17212B';
                                }
                                chart.update();
                            } catch (e) {}
                        });
                    }
                } catch (e) {}
            }
        }

        function initDarkMode() {
            let savedTheme = 'light';
            try {
                savedTheme = localStorage.getItem('sf_theme') || 'light';
            } catch (e) {}
            const isDark = savedTheme === 'dark';
            if (isDark) {
                document.documentElement.classList.add('dark');
                updateDarkModeIcon(true);
            } else {
                document.documentElement.classList.remove('dark');
                updateDarkModeIcon(false);
            }
            applyChartTheme(isDark);

            const btn = document.getElementById('dark-mode-btn');
            if (btn && !btn._hasDarkModeListener) {
                btn._hasDarkModeListener = true;
                btn.addEventListener('click', () => {
                    const isDarkNow = document.documentElement.classList.toggle('dark');
                    try {
                        localStorage.setItem('sf_theme', isDarkNow ? 'dark' : 'light');
                    } catch (e) {}
                    updateDarkModeIcon(isDarkNow);
                    applyChartTheme(isDarkNow);
                    // Notify charts + other components to refresh colors
                    document.dispatchEvent(new CustomEvent('themechange', {
                        detail: {
                            dark: isDarkNow
                        }
                    }));
                });
            }
        }

        function updateDarkModeIcon(isDark) {
            const moon = document.getElementById('dark-mode-icon-moon');
            const sun = document.getElementById('dark-mode-icon-sun');
            if (moon) moon.style.display = isDark ? 'none' : 'block';
            if (sun) sun.style.display = isDark ? 'block' : 'none';
        }

        // Apply dark mode immediately (before layout injection to avoid flash)
        (function() {
            var isDark = false;
            try {
                isDark = localStorage.getItem('sf_theme') === 'dark';
            } catch (e) {}
            if (isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            if (typeof Chart !== 'undefined' && typeof applyChartTheme === 'function') {
                applyChartTheme(isDark);
            }
        })();

        /* ============================================
           Dropdowns
           ============================================ */
        function initDropdowns() {
            // Close all dropdowns on outside click
            document.addEventListener('click', (e) => {
                if (!e.target.closest('#notification-dropdown-wrapper')) {
                    document.getElementById('notification-dropdown') && (document.getElementById(
                        'notification-dropdown').style.display = 'none');
                }
                if (!e.target.closest('#user-dropdown-wrapper')) {
                    document.getElementById('user-dropdown') && (document.getElementById('user-dropdown').style
                        .display = 'none');
                }
                if (!e.target.closest('.action-dropdown-wrapper')) {
                    document.querySelectorAll('.action-dropdown-menu').forEach(m => m.style.display = 'none');
                }
            });

            setTimeout(() => {
                const notifBtn = document.getElementById('notification-btn');
                const notifDropdown = document.getElementById('notification-dropdown');
                notifBtn && notifBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isVisible = notifDropdown.style.display !== 'none';
                    document.getElementById('user-dropdown').style.display = 'none';
                    notifDropdown.style.display = isVisible ? 'none' : 'block';
                });

                const userBtn = document.getElementById('user-menu-btn');
                const userDropdown = document.getElementById('user-dropdown');
                userBtn && userBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isVisible = userDropdown.style.display !== 'none';
                    notifDropdown.style.display = 'none';
                    userDropdown.style.display = isVisible ? 'none' : 'block';
                });
            }, 100);
        }

        /* ============================================
           Global Search
           ============================================ */
        const SEARCH_DATA = [{
                type: 'Product',
                label: 'Wireless Mouse',
                sub: 'SKU: WM-001 · Stock: 3',
                url: 'inventory/products.html'
            },
            {
                type: 'Product',
                label: 'Mechanical Keyboard',
                sub: 'SKU: MK-002 · Stock: 45',
                url: 'inventory/products.html'
            },
            {
                type: 'Product',
                label: 'USB-C Hub',
                sub: 'SKU: UH-003 · Stock: 22',
                url: 'inventory/products.html'
            },
            {
                type: 'Product',
                label: 'Laptop Stand',
                sub: 'SKU: LS-004 · Stock: 18',
                url: 'inventory/products.html'
            },
            {
                type: 'Product',
                label: 'Bluetooth Speaker',
                sub: 'SKU: BS-005 · Stock: 31',
                url: 'inventory/products.html'
            },
            {
                type: 'Product',
                label: 'Webcam HD',
                sub: 'SKU: WC-006 · Stock: 14',
                url: 'inventory/products.html'
            },
            {
                type: 'Product',
                label: 'Power Bank',
                sub: 'SKU: PB-007 · Stock: 27',
                url: 'inventory/products.html'
            },
            {
                type: 'Customer',
                label: 'John Smith',
                sub: 'john.smith@email.com · Active',
                url: 'customers/customers.html'
            },
            {
                type: 'Customer',
                label: 'Michael Brown',
                sub: 'michael.b@email.com · Active',
                url: 'customers/customers.html'
            },
            {
                type: 'Customer',
                label: 'Sarah Wilson',
                sub: 'sarah.w@email.com · Active',
                url: 'customers/customers.html'
            },
            {
                type: 'Customer',
                label: 'David Miller',
                sub: 'david.m@email.com · Active',
                url: 'customers/customers.html'
            },
            {
                type: 'Supplier',
                label: 'Tech Supply Ltd.',
                sub: 'tech@supply.com · Active',
                url: 'suppliers/suppliers.html'
            },
            {
                type: 'Supplier',
                label: 'Global Electronics',
                sub: 'global@elect.com · Active',
                url: 'suppliers/suppliers.html'
            },
            {
                type: 'Invoice',
                label: 'INV-000125',
                sub: 'John Smith · $845.00 · Paid',
                url: 'invoices/invoices.html'
            },
            {
                type: 'Invoice',
                label: 'INV-000124',
                sub: 'Michael Brown · $1,240.00 · Pending',
                url: 'invoices/invoices.html'
            },
            {
                type: 'Invoice',
                label: 'INV-000119',
                sub: 'Sarah Wilson · $620.00 · Overdue',
                url: 'invoices/invoices.html'
            },
        ];

        const TYPE_BADGES = {
            'Product': 'badge badge-success',
            'Customer': 'badge badge-info',
            'Supplier': 'badge badge-warning',
            'Invoice': 'badge badge-purple',
        };

        function initSearch() {
            setTimeout(() => {
                const input = document.getElementById('global-search-input');
                const dropdown = document.getElementById('global-search-dropdown');
                if (!input || !dropdown) return;

                input.addEventListener('input', function() {
                    const q = this.value.trim().toLowerCase();
                    if (q.length < 1) {
                        dropdown.style.display = 'none';
                        return;
                    }

                    const results = SEARCH_DATA.filter(d =>
                        d.label.toLowerCase().includes(q) || d.sub.toLowerCase().includes(q) || d.type
                        .toLowerCase().includes(q)
                    );

                    if (results.length === 0) {
                        dropdown.innerHTML =
                            `<div style="padding:20px;text-align:center;color:var(--muted);font-size:13px;">No results found for "<strong>${q}</strong>"</div>`;
                        dropdown.style.display = 'block';
                        return;
                    }

                    // Group by type
                    const grouped = {};
                    results.forEach(r => {
                        (grouped[r.type] = grouped[r.type] || []).push(r);
                    });

                    let html = '';
                    Object.entries(grouped).forEach(([type, items]) => {
                        html += `<div class="search-group-label">${type}s</div>`;
                        items.forEach(item => {
                            const badgeClass = TYPE_BADGES[type] || 'badge badge-gray';
                            html += `
            <div class="search-result-item" onclick="window.location.href='${BASE_PATH}${item.url}'">
              <span class="${badgeClass}" style="font-size:11px;">${type}</span>
              <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:600;color:var(--text);">${item.label}</div>
                <div style="font-size:11px;color:var(--muted);">${item.sub}</div>
              </div>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--muted);flex-shrink:0;"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
          `;
                        });
                    });

                    dropdown.innerHTML = html;
                    dropdown.style.display = 'block';
                });

                document.addEventListener('click', (e) => {
                    if (!e.target.closest('#global-search-box')) dropdown.style.display = 'none';
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') dropdown.style.display = 'none';
                });
            }, 150);
        }

        /* ============================================
           Toast System
           ============================================ */
        const Toast = {
            container: null,

            init() {
                this.container = document.getElementById('toast-container');
                if (!this.container) {
                    this.container = document.createElement('div');
                    this.container.id = 'toast-container';
                    this.container.style.cssText =
                        'position:fixed;bottom:20px;right:20px;z-index:200;display:flex;flex-direction:column;gap:10px;';
                    document.body.appendChild(this.container);
                }
            },

            show(message, type = 'success', title = '', duration = 4000) {
                if (!this.container) this.init();

                const icons = {
                    success: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
                    error: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
                    warning: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
                    info: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
                };

                const defaultTitles = {
                    success: 'Success',
                    error: 'Error',
                    warning: 'Warning',
                    info: 'Information'
                };

                const toast = document.createElement('div');
                toast.className = `toast toast-${type}`;
                toast.innerHTML = `
      <div class="toast-icon">${icons[type] || icons.info}</div>
      <div style="flex:1;min-width:0;">
        <div style="font-size:13px;font-weight:600;color:var(--text);">${title || defaultTitles[type]}</div>
        <div style="font-size:12px;color:var(--muted);margin-top:2px;">${message}</div>
      </div>
      <button class="toast-close" onclick="this.parentElement.remove()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    `;

                this.container.appendChild(toast);

                setTimeout(() => {
                    toast.classList.add('removing');
                    setTimeout(() => toast.remove(), 350);
                }, duration);

                return toast;
            },

            success(msg, title) {
                return this.show(msg, 'success', title);
            },
            error(msg, title) {
                return this.show(msg, 'error', title);
            },
            warning(msg, title) {
                return this.show(msg, 'warning', title);
            },
            info(msg, title) {
                return this.show(msg, 'info', title);
            },
        };

        /* ============================================
           Modal System
           ============================================ */
        const Modal = {
            show(options = {}) {
                const {
                    title = '', body = '', size = '', footer = null, onClose
                } = options;

                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop';
                backdrop.innerHTML = `
      <div class="modal-box ${size ? 'modal-' + size : ''}">
        <div class="modal-header">
          <h3 style="font-size:17px;font-weight:700;color:var(--text);">${title}</h3>
          <button class="btn btn-ghost btn-icon modal-close-btn" style="padding:6px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>
        <div class="modal-body">${body}</div>
        ${footer ? `<div class="modal-footer">${footer}</div>` : ''}
      </div>
    `;

                const closeModal = () => {
                    backdrop.style.opacity = '0';
                    setTimeout(() => {
                        backdrop.remove();
                        onClose && onClose();
                    }, 150);
                };

                backdrop.addEventListener('click', (e) => {
                    if (e.target === backdrop) closeModal();
                });
                backdrop.querySelector('.modal-close-btn').addEventListener('click', closeModal);

                document.body.appendChild(backdrop);
                return {
                    close: closeModal,
                    el: backdrop
                };
            },

            confirm(options = {}) {
                const {
                    title = 'Confirm Action', message = 'Are you sure?', confirmText = 'Confirm', cancelText = 'Cancel',
                        type = 'danger', onConfirm, onCancel
                } = options;

                const icons = {
                    danger: '<div style="width:52px;height:52px;border-radius:50%;background:#FEE2E2;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></div>',
                    warning: '<div style="width:52px;height:52px;border-radius:50%;background:#FEF3C7;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>',
                };

                const btnClass = type === 'danger' ? 'btn-danger' : 'btn-warning';

                const modal = this.show({
                    size: 'sm',
                    title,
                    body: `
        <div style="text-align:center;">
          ${icons[type] || icons.danger}
          <p style="font-size:14px;color:var(--muted);line-height:1.6;">${message}</p>
        </div>
      `,
                    footer: `
        <button class="btn btn-secondary" id="modal-cancel-btn">${cancelText}</button>
        <button class="btn ${btnClass}" id="modal-confirm-btn">${confirmText}</button>
      `,
                });

                modal.el.querySelector('#modal-cancel-btn').addEventListener('click', () => {
                    modal.close();
                    onCancel && onCancel();
                });

                modal.el.querySelector('#modal-confirm-btn').addEventListener('click', () => {
                    modal.close();
                    onConfirm && onConfirm();
                });

                return modal;
            },
        };

        /* ============================================
           Action Dropdowns (table rows)
           ============================================ */
        function initActionDropdowns() {
            document.querySelectorAll('.action-dropdown-wrapper').forEach(wrapper => {
                const btn = wrapper.querySelector('.action-btn');
                const menu = wrapper.querySelector('.action-dropdown-menu');
                if (!btn || !menu) return;

                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    document.querySelectorAll('.action-dropdown-menu').forEach(m => {
                        if (m !== menu) m.style.display = 'none';
                    });
                    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
                });
            });
        }

        /* ============================================
           Tabs
           ============================================ */
        function initTabs(containerSelector) {
            const containers = document.querySelectorAll(containerSelector || '.tabs-wrapper');
            containers.forEach(container => {
                const btns = container.querySelectorAll('.tab-btn');
                const panels = container.querySelectorAll('.tab-panel');

                btns.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const target = btn.dataset.tab;
                        btns.forEach(b => b.classList.remove('active'));
                        panels.forEach(p => p.classList.remove('active'));
                        btn.classList.add('active');
                        const panel = container.querySelector(`#tab-${target}`);
                        panel && panel.classList.add('active');
                    });
                });
            });
        }

        /* ============================================
           Init on DOM Ready
           ============================================ */
        document.addEventListener('DOMContentLoaded', () => {
            initLayout();
            Toast.init();
            setTimeout(() => {
                initActionDropdowns();
                initTabs();
            }, 200);
        });

        // Export globals
        window.Toast = Toast;
        window.Modal = Modal;
        window.initActionDropdowns = initActionDropdowns;
        window.initTabs = initTabs;
        window.closeMobileSidebar = closeMobileSidebar;
    </script>
</body>

</html>
