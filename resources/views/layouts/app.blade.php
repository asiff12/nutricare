<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Rekomendasi Menu</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --navy-900: #0b1b2b;
            --navy-800: #0f2438;
            --navy-700: #173251;
            --accent: #2f61ff;
            --accent-600: #2551d6;
            --bg: #f3f6fb;
            --card: #ffffff;
            --muted: #6b7b8c;
            --border: #e6edf5;
            --success: #16a34a;
            --danger: #ef4444;
        }

        body {
            font-family: 'Montserrat', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;

            background: var(--bg);
            color: #0f172a;
        }

        .app-shell {
            background: var(--bg);
        }

        .sidebar {
            background: linear-gradient(180deg, var(--navy-900) 0%, var(--navy-800) 100%);
        }

        .sidebar-brand {
            letter-spacing: 0.2px;
        }

        .sidebar-active {
            background-color: rgba(255, 255, 255, 0.12);
            border-left: 3px solid var(--accent);
        }

        .nav-link {
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
        }

        .content-shell {
            background: var(--bg);
        }

        .content-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 0.5rem;
        }

        body {
            font-size: 11px;
        }


        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }

        .page-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }


        .page-subtitle {
            font-size: 10px;
            color: var(--muted);
        }

        .badge {
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 600;
        }

        table {
            display: table;

            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: var(--card);
        }

        @media (max-width: 640px) {
            .sidebar { width: 100%; }
            .content-shell { padding-top: 120px; }
            .content-wrap { padding-left: 0.75rem; padding-right: 0.75rem; }
            table { overflow-x: auto; display: block; }
            thead { display: block; }
            tbody { display: block; }
            thead th { display: none; }
            tbody tr { display: block; padding: 0.25rem 0; }
            tbody td { display: block; width: 100%; padding: 0.5rem 0.75rem; }
        }

        thead th {

            text-transform: uppercase;
            letter-spacing: 0.4px;
            font-size: 9px;
            color: var(--muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            padding: 6px 10px;
        }

        tbody td {
            border-bottom: 1px solid var(--border);
            font-size: 11px;
            padding: 6px 10px;
        }

        .btn-primary,
        .btn-secondary,
        .btn-info {
            background: var(--accent);
            color: white;
            border-radius: 6px;
            padding: 5px 10px;
            font-weight: 600;
            font-size: 10px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-primary:hover,
        .btn-secondary:hover,
        .btn-info:hover {
            background: var(--accent-600);
            transform: translateY(-1px);
        }

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 6px;
            padding: 5px 10px;
            font-weight: 600;
            font-size: 10px;
        }

        .badge-success {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-muted {
            background: #f1f5f9;
            color: #64748b;
        }

        .badge-info {
            background: #e0e7ff;
            color: #1e40af;
        }

        .tab-button {
            padding: 5px 9px;
            font-weight: 600;
            font-size: 10px;
            color: #64748b;
            border-bottom: 2px solid transparent;
        }

        .tab-button.active {
            color: var(--accent);
            border-color: var(--accent);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        select,
        textarea {
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 5px 9px;
            font-size: 11px;
            background: #ffffff;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(47, 97, 255, 0.12);
        }
        @media (max-width: 640px) {
            .sidebar { width: 100%; }
            .content-wrap { padding-left: 0.75rem; padding-right: 0.75rem; }
            table { overflow-x: auto; display: block; }
            thead { display: block; }
            tbody { display: block; }
            thead th { display: none; }
            tbody tr { display: block; padding: 0.25rem 0; }
            tbody td { display: block; width: 100%; padding: 0.5rem 0.75rem; }
        }

        /* Sidebar hide/show behavior */
        #sidebar.is-hidden { display: none !important; }

        #sidebar-show-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid var(--border);
            box-shadow: 0 2px 8px rgba(15,23,42,0.08);
            cursor: pointer;
            transition: background 0.15s, box-shadow 0.15s;
            flex-shrink: 0;
        }
        #sidebar-show-btn:hover {
            background: #f0f4ff;
            box-shadow: 0 4px 14px rgba(47,97,255,0.13);
        }
        #sidebar-show-btn svg {
            display: block;
        }

        .sidebar-hide-btn-icon svg {
            display: block;
        }

    </style>
</head>
<body class="app-shell">


    @if(auth()->check())
        <!-- Authenticated Layout -->
        <div class="flex h-screen">
            <!-- SIDEBAR -->
            <div id="sidebar" class="sidebar w-52 text-white px-3 py-4 shadow-lg overflow-y-auto hidden md:flex flex-col">
                <div class="flex-1 flex flex-col">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h2 class="sidebar-brand text-base font-bold">Nutricare</h2>
                                <p class="text-xs text-gray-400" style="font-size:10px;">Sistem Rekomendasi Menu</p>
                            </div>

                            <button id="sidebar-hide-btn" type="button" class="sidebar-hide-btn-icon inline-flex items-center justify-center text-white bg-white bg-opacity-10 hover:bg-opacity-20 rounded-md p-1.5" aria-label="Hide sidebar">
                                <svg width="15" height="15" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="1" y="1" width="16" height="16" rx="2.5" stroke="currentColor" stroke-width="1.6"/>
                                    <line x1="6" y1="1.8" x2="6" y2="16.2" stroke="currentColor" stroke-width="1.6"/>
                                </svg>
                            </button>
                        </div>

                        <!-- User Info -->
                        <div class="bg-white bg-opacity-10 rounded-lg p-2.5 mb-4">
                            <p class="font-semibold" style="font-size:11px;">{{ auth()->user()->name }}</p>
                            <p class="text-gray-200 mt-0.5" style="font-size:10px;">
                                <span class="bg-white bg-opacity-20 px-1.5 py-0.5 rounded">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </p>
                        </div>

                        <nav class="space-y-0.5 flex-1">
                            @if(auth()->user()->role === 'admin')
                                <!-- Admin Menu -->
                                <div class="mb-4">
                                    <h3 class="font-bold text-gray-400 uppercase mb-1.5 px-2 opacity-75" style="font-size:9px; letter-spacing:0.7px;">Sistem</h3>
                                    <a href="/user"
                                       class="nav-link block px-2 py-1.5 rounded-md {{ request()->is('user*') ? 'sidebar-active' : '' }}" style="font-size:11px;">
                                        Manajemen User
                                    </a>
                                </div>

                                <div class="mb-4">
                                    <h3 class="font-bold text-gray-400 uppercase mb-1.5 px-2 opacity-75" style="font-size:9px; letter-spacing:0.7px;">Data Master</h3>
                                    <a href="/pasien"
                                       class="nav-link block px-2 py-1.5 rounded-md {{ request()->is('pasien*') ? 'sidebar-active' : '' }}" style="font-size:11px;">
                                        Data Pasien
                                    </a>
                                    <a href="/resep"
                                       class="nav-link block px-2 py-1.5 rounded-md {{ request()->is('resep*') ? 'sidebar-active' : '' }}" style="font-size:11px;">
                                        Resep Makanan
                                    </a>
                                </div>

                                <div class="mb-4">
                                    <h3 class="font-bold text-gray-400 uppercase mb-1.5 px-2 opacity-75" style="font-size:9px; letter-spacing:0.7px;">Diet Management</h3>
                                    <a href="/aturan-diet"
                                       class="nav-link block px-2 py-1.5 rounded-md {{ request()->is('aturan-diet*') ? 'sidebar-active' : '' }}" style="font-size:11px;">
                                        Aturan Diet
                                    </a>
                                </div>
                            @elseif(auth()->user()->role === 'dapur')
                                <!-- Dapur Menu -->
                                <div class="mb-4">
                                    <h3 class="font-bold text-gray-400 uppercase mb-1.5 px-2 opacity-75" style="font-size:9px; letter-spacing:0.7px;">Dapur</h3>
                                    <a href="/kebutuhan-dapur"
                                       class="nav-link block px-2 py-1.5 rounded-md {{ request()->is('kebutuhan-dapur*') ? 'sidebar-active' : '' }}" style="font-size:11px;">
                                        Kebutuhan Dapur
                                    </a>
                                </div>
                            @else
                                <!-- User Menu -->
                                <div class="mb-4">
                                    <h3 class="font-bold text-gray-400 uppercase mb-1.5 px-2 opacity-75" style="font-size:9px; letter-spacing:0.7px;">Menu</h3>
                                    <a href="/rekomendasi"
                                       class="nav-link block px-2 py-1.5 rounded-md {{ request()->is('rekomendasi*') ? 'sidebar-active' : '' }}" style="font-size:11px;">
                                        Rekomendasi Menu
                                    </a>
                                    <a href="/rekomendasi-menu-issues"
                                       class="nav-link block px-2 py-1.5 rounded-md {{ request()->is('rekomendasi-menu-issues*') ? 'sidebar-active' : '' }}" style="font-size:11px;">
                                        Alergi
                                    </a>
                                    <a href="/kebutuhan-dapur"
                                       class="nav-link block px-2 py-1.5 rounded-md {{ request()->is('kebutuhan-dapur*') ? 'sidebar-active' : '' }}" style="font-size:11px;">
                                        Kebutuhan Dapur
                                    </a>
                                </div>
                            @endif
                        </nav>
                    </div>

                    <!-- Logout Button (always at bottom) -->
                    <form method="POST" action="{{ route('auth.logout') }}" class="pt-3 border-t border-white border-opacity-20">
                        @csrf
                        <button type="submit" class="w-full px-2 py-1.5 rounded-md font-medium bg-white bg-opacity-20 hover:bg-opacity-30 transition" style="font-size:11px;">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="content-shell flex-1 overflow-auto">
                <div class="p-2 md:p-3">
                    <div class="content-wrap px-0">
                        <!-- Sidebar Toggle Button (show, placed above page title) -->
                        <button id="sidebar-show-btn" type="button" aria-label="Show sidebar" style="display:none; margin-bottom:12px;">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="1" y="1" width="16" height="16" rx="2.5" stroke="#2f61ff" stroke-width="1.6"/>
                                <line x1="6" y1="1.8" x2="6" y2="16.2" stroke="#2f61ff" stroke-width="1.6"/>
                            </svg>
                        </button>
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Guest Layout (for login page) -->
        @yield('content')
    @endif

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const hideBtn = document.getElementById('sidebar-hide-btn');
            const showBtn = document.getElementById('sidebar-show-btn');

            if (!sidebar) return;

            function hideSidebar() {
                sidebar.classList.add('is-hidden');
                if (showBtn) {
                    showBtn.style.display = 'inline-flex';
                }
            }

            function showSidebar() {
                sidebar.classList.remove('is-hidden');
                if (showBtn) {
                    showBtn.style.display = 'none';
                }
            }

            if (hideBtn) {
                hideBtn.addEventListener('click', hideSidebar);
            }
            if (showBtn) {
                showBtn.addEventListener('click', showSidebar);
                // ensure hidden on start
                showBtn.style.display = 'none';
            }
        })();
    </script>
</body>
</html>