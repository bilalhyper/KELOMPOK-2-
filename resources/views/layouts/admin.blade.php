<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Trans19 Adventure</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --sidebar-bg: #063d41; /* Darker teal from image */
            --active-orange: #f57c00;
            --text-white: #ffffff;
            --text-muted: rgba(255, 255, 255, 0.7);
            --content-bg: #ffffff;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', 'Inter', sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
            background-color: var(--content-bg);
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: var(--text-white);
            display: flex;
            flex-direction: column;
            padding: 0;
            flex-shrink: 0;
            z-index: 100;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 3rem 2rem;
            margin-bottom: 0.5rem;
        }

        .sidebar-logo-box {
            width: 38px;
            height: 38px;
            background-color: var(--active-orange);
            border-radius: 0; /* Square as in image */
        }

        .sidebar-brand {
            font-size: 1.8rem;
            font-weight: 600;
            color: white;
            letter-spacing: 0;
            font-family: 'Outfit', sans-serif;
        }

        .nav-list {
            list-style: none;
            padding: 0 1rem;
        }

        .nav-item {
            margin-bottom: 0.25rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 0.8rem 1rem;
            text-decoration: none;
            color: #ffffff; /* White text for inactive items */
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 0;
            transition: 0.3s;
        }

        .nav-link i {
            width: 20px;
            height: 20px;
            color: #ffffff;
        }

        /* Active State */
        .nav-item.active .nav-link {
            color: var(--active-orange) !important;
        }
        
        .nav-item.active .nav-link i {
            color: var(--active-orange) !important;
        }

        .nav-link:hover {
            color: var(--active-orange);
        }
        
        .nav-link:hover i {
            color: var(--active-orange);
        }

        .logout-section {
            margin-top: auto;
            padding: 1.5rem 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .logout-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-white);
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .logout-link:hover {
            color: var(--active-orange);
        }

        /* Content Area */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .top-bar {
            background: white;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            padding: 1.5rem 2.5rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-title h2 {
            margin: 0; /* Clear default margins */
            font-size: 1.8rem;
            font-weight: 800;
            color: #000000;
            letter-spacing: -0.5px;
            line-height: 1; /* Reset line-height to ensure perfect centering */
        }

        .canvas-area {
            padding: 2.5rem;
        }

        /* Page Actions */
        .page-actions {
            margin-bottom: 2rem;
        }

        .btn-tambah {
            display: inline-block;
            background-color: var(--active-orange);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: 0.3s;
        }

        .btn-tambah:hover {
            background-color: #e67300;
        }

        /* Dashboard Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: #f3f0ff;
            color: var(--sidebar-bg);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-info .value {
            font-size: 1.5rem;
            font-weight: 800;
            display: block;
        }

        .stat-info .label {
            font-size: 0.85rem;
            color: #666;
        }

        /* Table Styles */
        .admin-table-card {
            background: #ffffff;
            border-radius: 0;
            margin-top: 1rem;
            max-width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #dcdcdc;
        }

        th {
            background: #ffffff;
            text-align: center;
            padding: 1.2rem 1rem;
            font-size: 1.1rem;
            font-weight: 700;
            color: #000;
            border: 1px solid #dcdcdc;
        }

        td {
            padding: 1.2rem 1rem;
            font-size: 1rem;
            border: 1px solid #dcdcdc;
            text-align: center;
            font-weight: 400;
            color: #333;
            background: rgba(173, 173, 173, 0.09);
        }
        
        tbody tr td {
            background: rgba(173, 173, 173, 0.09);
        }

        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-success { background: #e6fcf5; color: #0ca678; }
        .status-warning { background: #fff9db; color: #f08c00; }

        @media (max-width: 768px) {
            .sidebar { width: 80px; padding: 2rem 1rem; }
            .sidebar-brand, .nav-link span, .logout-link span { display: none; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo-box"></div>
            <span class="sidebar-brand">Trans 19</span>
        </div>

        <nav class="nav-list">
            <div class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a href="/admin/dashboard" class="nav-link">
                    <i data-lucide="home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item {{ request()->is('admin/units') ? 'active' : '' }}">
                <a href="/admin/units" class="nav-link">
                    <i data-lucide="briefcase"></i>
                    <span>Unit Rental</span>
                </a>
            </div>
            <div class="nav-item {{ request()->is('admin/trips') ? 'active' : '' }}">
                <a href="/admin/trips" class="nav-link">
                    <i data-lucide="map"></i>
                    <span>Trip Wisata</span>
                </a>
            </div>
            <div class="nav-item {{ request()->is('admin/orders') ? 'active' : '' }}">
                <a href="/admin/orders" class="nav-link">
                    <i data-lucide="tag"></i>
                    <span>Pemesanan</span>
                </a>
            </div>
            <div class="nav-item {{ request()->is('admin/reports') ? 'active' : '' }}">
                <a href="/admin/reports" class="nav-link">
                    <i data-lucide="mail"></i>
                    <span>Laporan</span>
                </a>
            </div>
        </nav>

        <div class="logout-section">
            <form action="/logout" method="POST" id="admin-logout-form">
                @csrf
                <a href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();" class="logout-link">
                    <i data-lucide="log-out"></i>
                    <span>Log out</span>
                </a>
            </form>
        </div>
    </aside>

    <main class="main-content">
        @if(!isset($hideTopBar))
        <header class="top-bar">
            <div class="page-title">
                <h2>@yield('page_title')</h2>
            </div>
            <div class="top-bar-right">
                <!-- Profile placeholder or search -->
            </div>
        </header>
        @endif

        <div class="canvas-area">
            @yield('admin_content')
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
