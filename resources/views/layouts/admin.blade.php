<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Trans19 Adventure</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-teal: #063d41;
            --primary-orange: #f57c00;
            --sidebar-bg: #063d41;
            --sidebar-hover: rgba(255, 255, 255, 0.1);
            --content-bg: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --sidebar-width: 280px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
            background-color: var(--content-bg);
            color: var(--text-main);
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: white;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(0,0,0,0.05);
        }

        .sidebar-header {
            padding: 2.5rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-mark {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-orange), #ff9800);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(245, 124, 0, 0.3);
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .nav-list {
            list-style: none;
            padding: 1rem;
            flex-grow: 1;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.85rem 1rem;
            text-decoration: none;
            color: rgba(255,255,255,0.7);
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background-color: var(--sidebar-hover);
            color: white;
        }

        .nav-item.active .nav-link {
            background-color: var(--primary-orange);
            color: white;
            box-shadow: 0 4px 12px rgba(245, 124, 0, 0.2);
        }

        .nav-link i {
            width: 20px;
            height: 20px;
        }

        .logout-section {
            padding: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .logout-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.85rem 1rem;
            text-decoration: none;
            color: #ef4444;
            font-weight: 600;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
        }

        .logout-link:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        /* Main Content */
        .main-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            position: relative;
        }

        .top-navbar {
            background: white;
            padding: 1.25rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-info h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #e2e8f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-teal);
            font-weight: 700;
        }

        .canvas {
            padding: 2.5rem;
        }

        /* Forms */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            outline: none;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 4px rgba(245, 124, 0, 0.1);
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='currentColor'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.25rem;
        }

        .btn-secondary { background: #f1f5f9; color: var(--text-main); }
        .btn-secondary:hover { background: #e2e8f0; }

        /* Alerts */
        .alert-container {
            margin-bottom: 1.5rem;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .alert-success { background: #dcfce7; color: #166534; border-left: 4px solid #22c55e; }
        .alert-error { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

        /* Shared Components */
        .card {
            background: white;
            border-radius: var(--radius-lg);
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary { background: var(--primary-orange); color: white; }
        .btn-primary:hover { filter: brightness(1.1); transform: translateY(-1px); }

        .status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-active { background: #dcfce7; color: #166534; }
        .status-rented { background: #fef9c3; color: #854d0e; }
        .status-inactive { background: #fee2e2; color: #991b1b; }

        @media (max-width: 1024px) {
            .sidebar { width: 100px; }
            .sidebar-brand, .nav-link span, .logout-link span { display: none; }
            .sidebar-header { justify-content: center; }
            .nav-list { padding: 0.5rem; }
            .nav-link { justify-content: center; padding: 1rem; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-mark">
                <i data-lucide="zap" style="color: white; width: 20px; height: 20px;"></i>
            </div>
            <span class="sidebar-brand">Trans19</span>
        </div>

        <nav class="nav-list">
            <div class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a href="/admin/dashboard" class="nav-link">
                    <i data-lucide="layout-grid"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item {{ request()->is('admin/units*') ? 'active' : '' }}">
                <a href="/admin/units" class="nav-link">
                    <i data-lucide="bike"></i>
                    <span>Unit Rental</span>
                </a>
            </div>
            <div class="nav-item {{ request()->is('admin/trips*') ? 'active' : '' }}">
                <a href="/admin/trips" class="nav-link">
                    <i data-lucide="map-pinned"></i>
                    <span>Trip Wisata</span>
                </a>
            </div>
            <div class="nav-item {{ request()->is('admin/orders*') ? 'active' : '' }}">
                <a href="/admin/orders" class="nav-link">
                    <i data-lucide="shopping-bag"></i>
                    <span>Pemesanan</span>
                </a>
            </div>
            <div class="nav-item {{ request()->is('admin/reports*') ? 'active' : '' }}">
                <a href="/admin/reports" class="nav-link">
                    <i data-lucide="bar-chart-3"></i>
                    <span>Laporan</span>
                </a>
            </div>
        </nav>

        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                @csrf
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="logout-link">
                    <i data-lucide="log-out"></i>
                    <span>Keluar Sesi</span>
                </a>
            </form>
        </div>
    </aside>

    <main class="main-container">
        @if(!isset($hideTopBar))
        <header class="top-navbar">
            <div class="page-info">
                <h1>@yield('page_title', 'Admin Panel')</h1>
            </div>
            <div class="admin-profile">
                <div class="admin-info">
                    <div style="font-weight: 700; font-size: 0.9rem;">Administrator</div>
                </div>
                <div class="avatar">A</div>
            </div>
        </header>
        @endif

        <div class="canvas">
            @if(session('success'))
                <div class="alert-container">
                    <div class="alert alert-success">
                        <i data-lucide="check-circle-2"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-container">
                    <div class="alert alert-error">
                        <i data-lucide="alert-circle"></i>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @yield('admin_content')
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
