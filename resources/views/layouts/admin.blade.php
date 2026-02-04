<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Trans19 Adventure</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Nunito:wght@200;300;400;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Custom Styles for SB Admin Look -->
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #858796;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #212529;
            --sidebar-bg: #212529;
            --sidebar-color: #adb5bd;
            --accent-red: #e74a3b;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            overflow-x: hidden;
            font-size: 14px;
        }

        /* Font weight 400 and size 14px for everything */
        * {
            font-weight: 400 !important;
            font-size: 14px !important;
        }


        .sidebar .nav-item .nav-link span {
            font-size: 14px;
        }

        .topbar .nav-link span {
            font-size: 14px;
        }

        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 14rem;
            background-color: var(--sidebar-bg);
            /* background-image removed to match image solid color */
            min-height: 100vh;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding-left: 0;
            margin-bottom: 0;
            list-style: none;
            transition: all 0.3s;
            position: sticky;
            top: 0;
            align-self: flex-start;
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar.toggled {
            width: 6.5rem;
        }

        .sidebar .sidebar-brand {
            height: 4.375rem;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 400;
            padding: 1.5rem 1rem;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: .05rem;
            z-index: 1;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar .sidebar-brand .sidebar-brand-icon {
            font-size: 2rem;
            margin-right: 0.5rem;
        }

        .sidebar .nav-item {
            position: relative;
        }

        .sidebar .nav-item .nav-link {
            display: block;
            width: 100%;
            text-align: left;
            padding: 0.8rem 1rem;
            color: rgba(255,255,255,.55);
            text-decoration: none;
            font-weight: 400;
        }

        .sidebar .nav-item .nav-link:hover {
            color: rgba(255,255,255,.8);
        }

        .sidebar .nav-item .nav-link i {
            font-size: 0.9rem;
            margin-right: 0.75rem;
            vertical-align: middle;
            width: 20px;
            display: inline-block;
            text-align: center;
            opacity: 0.5;
        }

        .sidebar .nav-item .nav-link:hover i {
            opacity: 0.8;
        }

        .sidebar .nav-item .nav-link span {
            font-size: 0.9rem;
            display: inline;
        }

        .sidebar .nav-item.active .nav-link {
            font-weight: 400;
            color: #fff;
        }
        
        .sidebar .nav-item.active .nav-link i {
            color: var(--primary);
            opacity: 1;
        }

        .sidebar-heading {
            color: rgba(255, 255, 255, 0.4);
            font-weight: 400;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1rem;
            padding: 1.5rem 1rem 0.5rem;
        }

        .sidebar-divider {
            margin: 0 1rem 1rem;
            border-top: 1px solid rgba(255,255,255,.15);
        }

        /* Content Wrapper */
        #content-wrapper {
            background-color: var(--light);
            width: 100%;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        #content {
            flex: 1 0 auto;
        }

        /* Topbar */
        .topbar {
            height: 4.375rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 .15rem 1.75rem 0 rgba(0,0,0,.15)!important;
            background-color: #212529;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .topbar .nav-link {
            color: rgba(255, 255, 255, 0.5);
            height: 4.375rem;
            display: flex;
            align-items: center;
            padding: 0 0.75rem;
        }

        .topbar .nav-link:hover {
            color: #fff;
        }
        
        .topbar-divider {
            width: 0;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            height: calc(4.375rem - 2rem);
            margin: auto 1rem;
        }
        
        .text-gray-600 {
            color: rgba(255, 255, 255, 0.6) !important;
        }

        .img-profile {
            height: 2rem;
            width: 2rem;
            border-radius: 999px;
        }

        /* Footer */
        .sticky-footer {
            padding: 2rem 0;
            flex-shrink: 0;
            background-color: #fff;
        }

        .copyright {
            line-height: 1;
            font-size: .8rem;
        }

        /* Utilities */
        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.15)!important;
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }

        .text-gray-800 { color: #5a5c69!important; }
        .text-gray-300 { color: #dddfeb!important; }
        .border-left-primary { border-left: .25rem solid #4e73df!important; }
        .border-left-success { border-left: .25rem solid #1cc88a!important; }
        .border-left-info { border-left: .25rem solid #36b9cc!important; }
        .border-left-warning { border-left: .25rem solid #f6c23e!important; }
        
        .text-primary { color: #4e73df!important; }
        .text-success { color: #1cc88a!important; }
        .text-info { color: #36b9cc!important; }
        .text-warning { color: #f6c23e!important; }

        @media (min-width: 768px) {
            .sidebar.toggled .nav-item .nav-link span {
                display: none;
            }
            .sidebar.toggled .sidebar-brand-text {
                display: none;
            }
        }
    </style>
    @yield('styles')
</head>
<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="sidebar navbar-nav" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/admin/dashboard">
                <div class="sidebar-brand-icon">
                    <i data-lucide="zap"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Admin Panel</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="/admin/dashboard">
                    <i data-lucide="layout-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading text-white-50 px-3 py-2 small">
                Pengelolaan
            </div>

            <!-- Nav Item - Unit Rental -->
            <li class="nav-item {{ request()->is('admin/units*') ? 'active' : '' }}">
                <a class="nav-link" href="/admin/units">
                    <i data-lucide="bike"></i>
                    <span>Unit Rental</span>
                </a>
            </li>

            <!-- Nav Item - Trip Wisata -->
            <li class="nav-item {{ request()->is('admin/trips*') ? 'active' : '' }}">
                <a class="nav-link" href="/admin/trips">
                    <i data-lucide="map-pinned"></i>
                    <span>Trip Wisata</span>
                </a>
            </li>

            <!-- Nav Item - Video Adventure -->
            <li class="nav-item {{ request()->is('admin/videos*') ? 'active' : '' }}">
                <a class="nav-link" href="/admin/videos">
                    <i data-lucide="video"></i>
                    <span>Video Adventure</span>
                </a>
            </li>

            <!-- Nav Item - Pemesanan -->
            <li class="nav-item {{ request()->is('admin/orders*') ? 'active' : '' }}">
                <a class="nav-link" href="/admin/orders">
                    <i data-lucide="shopping-bag"></i>
                    <span>Pemesanan</span>
                </a>
            </li>

            <!-- Nav Item - Laporan -->
            <li class="nav-item {{ request()->is('admin/reports*') ? 'active' : '' }}">
                <a class="nav-link" href="/admin/reports">
                    <i data-lucide="bar-chart-3"></i>
                    <span>Laporan</span>
                </a>
            </li>
            
            <!-- Nav Item - User Management -->
            <li class="nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                <a class="nav-link" href="/admin/users">
                    <i data-lucide="users"></i>
                    <span>Manajemen User</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light topbar static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i data-lucide="menu" class="text-dark"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ms-auto">

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small me-2">Administrator</span>
                                <img class="img-profile rounded-circle"
                                    src="https://ui-avatars.com/api/?name=Admin&background=4e73df&color=fff">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i data-lucide="log-out" class="me-2 text-gray-400" style="width: 16px;"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('admin_content')

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Trans19 Adventure 2026</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Bootstrap core JavaScript-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Sidebar Toggle
        const sidebar = document.querySelector('.sidebar');
        const sidebarToggleTop = document.getElementById('sidebarToggleTop');
        
        if(sidebarToggleTop) {
            sidebarToggleTop.addEventListener('click', () => {
                sidebar.classList.toggle('toggled');
            });
        }
    </script>
    
    @yield('scripts')

</body>
</html>
