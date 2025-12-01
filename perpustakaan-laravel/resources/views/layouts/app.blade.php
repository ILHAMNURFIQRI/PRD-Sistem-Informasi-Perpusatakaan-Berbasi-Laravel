
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Early theme apply to avoid flash -->
        <script>
            (function() {
                try {
                    var theme = localStorage.getItem('theme');
                    if (theme === 'dark') {
                        document.documentElement.classList.add('dark');
                    } else if (theme === 'light') {
                        document.documentElement.classList.remove('dark');
                    }
                } catch(e) { /* ignore */ }
            })();
        </script>

        <!-- Prevent Alpine re-initialization on navigation -->
        <script>
            window.alpineInitialized = false;
            // Preserve state on navigation
            window.addEventListener('beforeunload', function() {
                localStorage.setItem('alpineState', JSON.stringify({
                    sidebarOpen: window.innerWidth >= 1024
                }));
            });
        </script>
    <!-- Alpine.js is loaded via resources/js/app.js (Vite) to prevent double initialization -->
    </head>
    <body class="font-sans antialiased bg-gray-50"
          x-data="{ sidebarOpen: window.innerWidth >= 1024 }"
          @keydown.escape.window="if (window.innerWidth < 1024) sidebarOpen = false"
          x-init="window.addEventListener('resize', () => { if (window.innerWidth >= 1024) sidebarOpen = true })">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Content -->
            {{ $slot }}
        </div>

        <!-- Global dark-mode compatibility for Bootstrap-based views (light mode untouched) -->
        <style>
            :root { color-scheme: light dark; }
            /* Base surfaces */
            .dark body { background-color: #0f172a; color: #e5e7eb; }
            .dark .bg-white { background-color: #1f2937 !important; }
            .dark .bg-gray-50 { background-color: #0f172a !important; }
            .dark .bg-gray-100 { background-color: #111827 !important; }
            .dark .bg-light { background-color: #1f2937 !important; color: #e5e7eb !important; }
            .dark nav.bg-white, .dark header.bg-white, .dark aside.bg-white { background-color: #111827 !important; border-color: #374151 !important; }
            .dark main, .dark .min-h-screen, .dark .content-wrapper { background-color: #0f172a !important; }
            .dark .border, .dark .border-gray-200 { border-color: #374151 !important; }
            .dark .card, .dark .modal-content, .dark .dropdown-menu { background-color: #1f2937; color: #e5e7eb; border-color: #374151; }
            .dark .dropdown-item { color: #e5e7eb; }
            .dark .dropdown-item:hover { background-color: #2b3545; color: #fff; }
            .dark .modal-header, .dark .modal-footer { background-color: #111827; border-color: #374151; color: #e5e7eb; }
            .dark hr { border-top-color: #374151; }

            /* Typography */
            .dark, .dark .table, .dark label { color: #e5e7eb !important; }
            .dark h1, .dark h2, .dark h3, .dark h4, .dark h5, .dark h6,
            .dark p, .dark li, .dark dt, .dark dd,
            .dark td, .dark th, .dark legend,
            .dark .card-title, .dark .card-text,
            .dark .form-label, .dark .input-group-text,
            .dark .breadcrumb-item, .dark .nav-link, .dark .dropdown-item,
            .dark .text-dark, .dark .text-body, .dark .text-gray-900,
            .dark .text-black, .dark .text-body-emphasis { color: #e5e7eb !important; }
            .dark .text-muted, .dark .form-text, .dark small,
            .dark .text-secondary, .dark .text-body-secondary,
            .dark .text-body-tertiary, .dark .text-gray-500,
            .dark .text-gray-400 { color: #cbd5e1 !important; }
            .dark a { color: #93c5fd; }
            .dark a:hover { color: #bfdbfe; }
            .dark .text-gray-800,
            .dark .text-gray-700,
            .dark .text-gray-600 { color: #e5e7eb !important; }
            .dark .text-gray-300 { color: #e2e8f0 !important; }
            .dark [style*="color: #000"] { color: #e5e7eb !important; }
            .dark .nav-link { color: #e5e7eb !important; }
            .dark .nav-link.active { color: #ffffff !important; }
            .dark .breadcrumb-item + .breadcrumb-item::before { color: #94a3b8; }

            /* Tables */
            .dark .table { color: #e5e7eb; background-color: #1f2937; }
            .dark .table thead { background-color: #374151; color: #e5e7eb; }
            .dark .table > :not(caption) > * > * { background-color: #1f2937; border-color: #374151; }
            .dark .table tbody tr { border-color: #374151; }
            .dark .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.05); }
            .dark .table-striped > tbody > tr:nth-of-type(odd) { background-color: rgba(255, 255, 255, 0.03); }
            .dark .table-bordered, .dark .table-bordered td, .dark .table-bordered th { border-color: #374151 !important; }

            /* Forms */
            .dark .form-control, .dark .form-select, .dark .form-check-input, .dark .input-group-text {
                background-color: #111827; border-color: #374151; color: #e5e7eb;
            }
            .dark .form-control:focus, .dark .form-select:focus {
                border-color: #6366f1; box-shadow: 0 0 0 .2rem rgba(99, 102, 241, 0.25);
            }
            .dark .form-control::placeholder, .dark textarea::placeholder { color: #94a3b8; }
            .dark .form-check-label { color: #e5e7eb; }
            /* Make the select arrow visible in dark */
            .dark .form-select {
                background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23cbd5e1'%3e%3cpath d='M3.204 5h9.592L8 10.481 3.204 5z'/%3e%3c/svg%3e");
            }

            /* Buttons */
            .dark .btn-secondary { background-color: #374151; color: #e5e7eb; border-color: #4b5563; }
            .dark .btn-outline-secondary { color: #e5e7eb; border-color: #4b5563; }
            .dark .btn-outline-secondary:hover { background-color: #374151; }
            .dark .btn-primary { background-color: #4f46e5; border-color: #4f46e5; }
            .dark .btn-primary:hover { background-color: #4338ca; border-color: #4338ca; }
            .dark .btn-info { background-color: #0ea5e9; border-color: #0ea5e9; color: #07263a; }
            .dark .btn-warning { background-color: #f59e0b; border-color: #f59e0b; color: #1f2937; }
            .dark .btn-success { background-color: #10b981; border-color: #10b981; }
            .dark .btn-danger { background-color: #ef4444; border-color: #ef4444; }
            .dark .btn-light { background-color: #374151; color: #e5e7eb; border-color: #4b5563; }

            /* Alerts */
            .dark .alert { border-color: transparent; }
            .dark .alert-warning { background-color: rgba(245, 158, 11, 0.18); color: #fcd34d; }
            .dark .alert-info { background-color: rgba(14, 165, 233, 0.18); color: #93c5fd; }
            .dark .alert-success { background-color: rgba(16, 185, 129, 0.18); color: #86efac; }
            .dark .alert-danger { background-color: rgba(239, 68, 68, 0.18); color: #fca5a5; }

            /* Badges */
            .dark .badge.bg-light { background-color: #374151 !important; color: #e5e7eb !important; }
            .dark .badge.bg-primary { background-color: #3730a3 !important; }
            .dark .badge.bg-info { background-color: #075985 !important; }
            .dark .badge.bg-warning { background-color: #7c2d12 !important; color: #fde68a !important; }
            .dark .badge.bg-success { background-color: #065f46 !important; }
            .dark .badge.bg-danger { background-color: #7f1d1d !important; }

            /* Pagination */
            .dark .page-link { background-color: #111827; border-color: #374151; color: #e5e7eb; }
            .dark .page-item.active .page-link { background-color: #4f46e5; border-color: #4f46e5; }
            .dark .page-link:hover { background-color: #1f2937; color: #fff; }

            /* Fix inline hard-coded colors in some dashboards */
            .dark [style*="color: #333333"] { color: #e5e7eb !important; }
            .dark [style*="color: #6C757D"] { color: #9ca3af !important; }
            .dark [style*="border-top: 1px solid #DEE2E6"] { border-top: 1px solid #374151 !important; }
            .dark [style*="background-color: #ffffff"],
            .dark [style*="background-color: #fff"] { background-color: #1f2937 !important; }
            .dark [style*="background-color: #f8f9fa"],
            .dark .bg-body { background-color: #111827 !important; color: #e5e7eb !important; }
            .dark .list-group-item { background-color: #111827; color: #e5e7eb; border-color: #374151; }
            .dark .card-header.bg-light { background-color: #111827 !important; border-color: #374151 !important; color: #e5e7eb !important; }

            /* Tabs & Breadcrumbs */
            .dark .nav-tabs { border-bottom-color: #374151; }
            .dark .nav-tabs .nav-link { color: #d1d5db; background-color: transparent; border-color: transparent; }
            .dark .nav-tabs .nav-link.active { color: #fff; background-color: #1f2937; border-color: #374151 #374151 transparent; }
            .dark .tab-content { background-color: #1f2937; color: #e5e7eb; border: 1px solid #374151; }
            .dark .breadcrumb { background-color: #111827; }

            /* Sidebar links (override inline styles) */
            .dark .sidebar-link { color: #9ca3af !important; }
            .dark .sidebar-link.font-semibold { color: #93c5fd !important; background-color: rgba(99,102,241,0.12) !important; }
            .dark .sidebar-link:not(.font-semibold):hover { background-color: rgba(99,102,241,0.08) !important; color: #93c5fd !important; }

            /* Media and thumbnails — soften whites in images on dark */
            .dark img { filter: brightness(0.92) contrast(1.05); }
            .dark .img-thumbnail { background-color: #111827; border-color: #374151; }

            /* Date input calendar icon visibility (light and dark) */
            input[type="date"]::-webkit-calendar-picker-indicator {
                filter: invert(28%) sepia(92%) saturate(2250%) hue-rotate(230deg) brightness(95%) contrast(95%);
                opacity: .9;
                cursor: pointer;
            }
            .dark input[type="date"]::-webkit-calendar-picker-indicator {
                filter: invert(90%) sepia(8%) saturate(170%) hue-rotate(180deg) brightness(105%) contrast(98%);
                opacity: .95;
            }
        </style>
    </body>
</html>
