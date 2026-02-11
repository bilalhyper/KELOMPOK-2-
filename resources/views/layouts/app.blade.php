<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Trans19 Adventure') - Sewa Trail & Jeep Bromo</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Lenis Smooth Scroll CDN -->
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css">

    <style>
        :root {
            --primary: #8e8cf7;
            --primary-light: #f3f2ff;
            --accent: #ff7eb3;
            --bg: #ffffff;
            --text: #1a1a1a;
            --text-muted: #717171;
            --surface: #f9f9fb;
            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --booking-orange: #ff8c00;
        }

        html {
            font-size: 14px;
        }

        /* Anchor scroll offset for navbar */
        [id] {
            scroll-margin-top: 100px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 14px;
        }

        /* Global Heading Styles */
        h1,
        h2,
        h4,
        h5,
        h6,
        .hero-title-new,
        .section-title,
        .welcome-title,
        .features-title,
        .banner-title-new,
        .support-title-new,
        .cinema-title,
        .product-title-big,
        .card-title-with-emoji,
        .support-heading-new,
        .trip-title-gradient,
        .user-display-name,
        .dashboard-title {
            font-size: 30px !important;
            font-weight: 700 !important;
        }

        /* Ensure spans inside headings inherit the size */
        h1 span,
        h2 span,
        h3 span,
        h4 span,
        h5 span,
        h6 span,
        .features-title span {
            font-size: inherit !important;
            font-weight: inherit !important;
        }

        /* Global Scroll Reveal Animations */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-delay-1 {
            transition-delay: 0.1s;
        }

        .reveal-delay-2 {
            transition-delay: 0.2s;
        }

        .reveal-delay-3 {
            transition-delay: 0.3s;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.5;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar-main {
            position: sticky;
            top: 0;
            z-index: 9999;
            background: #0e0e11;
            padding: 1rem 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            width: 100%;
        }

        .nav-left {
            display: flex;
            align-items: center;
        }

        .brand-logo {
            text-decoration: none;
            display: flex;
            align-items: center;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 2.2rem;
            font-style: italic;
            letter-spacing: -1px;
        }

        .logo-trans {
            color: #26a69a;
            font-size: 1.5rem;
            font-weight: 700;
            text-shadow: 0 0 10px rgba(38, 166, 154, 0.3);
        }

        .logo-19 {
            color: #ff9800;
            font-size: 2rem;
            font-weight: 600;
            text-shadow: 0 0 10px rgba(255, 152, 0, 0.3);
        }

        .nav-center {
            display: flex;
            gap: 2.5rem;
            align-items: center;
        }

        .nav-link {
            color: #a0a0a0;
            text-decoration: none;
            font-weight: 600 !important;
            font-size: 14px !important;
            padding: 4px 0;
            transition: var(--transition);
            white-space: nowrap;
        }

        .nav-link:hover {
            color: white;
        }

        .nav-link.active {
            color: #ff8c00;
            border-bottom: 2px solid #ff8c00;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .menu-toggle {
            display: none;
            cursor: pointer;
            color: white;
        }

        /* Profile Dropdown */
        .profile-dropdown {
            position: relative;
        }

        .profile-dropdown:hover .dropdown-menu {
            display: flex;
            /* Changed from block to flex to match original dropdown-menu flex-direction */
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 15px);
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 200px;
            display: none;
            flex-direction: column;
            padding: 0.5rem;
            z-index: 1001;
            border: 1px solid rgba(0, 0, 0, 0.05);
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-10px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .profile-circle {
            width: 42px;
            height: 42px;
            background-color: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            color: #333;
            border: 2px solid transparent;
            overflow: hidden;
            text-decoration: none;
        }

        .profile-circle:hover {
            border-color: #ff9800;
            background-color: white;
        }

        .dropdown-menu.show {
            display: flex;
        }

        .dropdown-item {
            padding: 1rem 1.2rem;
            text-decoration: none;
            color: #1a1a1a;
            font-weight: 400 !important;
            font-size: 14px !important;
            border-radius: 12px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .dropdown-item i {
            width: 24px;
            height: 24px;
            color: #333;
        }

        .dropdown-item.active-item {
            background-color: #f5f3ff;
            color: #4338ca;
        }

        .dropdown-item.active-item i {
            color: #4338ca;
        }

        .logout-item {
            color: #f43f5e !important;
        }

        .logout-item i {
            color: #f43f5e !important;
        }

        .dropdown-divider {
            height: 1px;
            background: #f0f0f0;
            margin: 0.5rem 0;
        }

        .cart-badge-new {
            background: var(--accent);
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-left: -5px;
        }

        /* Auth Buttons */
        .auth-group {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .auth-btn {
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: var(--transition);
        }

        .login-btn-nav {
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-btn-nav:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .register-btn-nav {
            background: #ff9800;
            color: white;
            box-shadow: 0 4px 12px rgba(255, 152, 0, 0.15);
        }

        .register-btn-nav:hover {
            transform: translateY(-1px);
            filter: brightness(1.1);
            box-shadow: 0 6px 15px rgba(255, 152, 0, 0.25);
        }


        /* Drawers (Menu & Cart) */
        .drawer {
            position: fixed;
            top: 0;
            height: 100%;
            width: 400px;
            background: white;
            z-index: 1000;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.1);
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 2rem;
            display: flex;
            flex-direction: column;
        }

        .menu-drawer {
            left: -400px;
        }

        .menu-drawer.open {
            left: 0;
        }

        .cart-sidebar {
            right: -400px;
        }

        .cart-sidebar.open {
            right: 0;
        }

        /* Overlay */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(4px);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Breadcrumbs */
        .breadcrumbs {
            padding: 1rem 5%;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: none;
            color: var(--text);
        }

        .breadcrumbs a {
            text-decoration: none;
            color: var(--text-muted);
            transition: var(--transition);
        }

        .breadcrumbs a:hover {
            color: var(--primary);
        }

        .breadcrumbs i {
            width: 14px;
            color: var(--text-muted);
        }

        .breadcrumb-current {
            color: var(--text);
        }

        /* Main Content */
        main {
            padding: 1rem 5% 4rem 5%;
            background: #fcfcfd;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .section-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        /* Product Grid (3 Columns) */
        .product-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--surface);
        }

        .drawer-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .close-drawer {
            cursor: pointer;
            color: var(--text-muted);
            transition: var(--transition);
        }

        .close-drawer:hover {
            color: var(--text);
            transform: rotate(90deg);
        }

        /* Menu Content */
        .menu-list {
            list-style: none;
        }

        .menu-item {
            border-bottom: 1px solid #f0f0f0;
        }

        .menu-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.2rem 0;
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            transition: var(--transition);
            cursor: pointer;
        }

        .menu-link:hover {
            color: var(--primary);
            padding-left: 0.5rem;
        }

        .submenu {
            display: none;
            list-style: none;
            padding-left: 1.5rem;
            padding-bottom: 1rem;
        }

        .submenu.active {
            display: block;
        }

        .submenu-link {
            display: block;
            padding: 0.8rem 0;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 1rem;
            transition: var(--transition);
        }

        .submenu-link:hover {
            color: var(--primary);
        }

        .submenu-link.bold {
            font-weight: 700;
            color: var(--text);
        }

        /* Cart Content */
        .cart-items {
            flex: 1;
            overflow-y: auto;
        }

        .cart-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--surface);
        }

        .cart-item-img {
            width: 80px;
            height: 80px;
            border-radius: var(--radius-sm);
            background: var(--surface);
            overflow: hidden;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-title {
            font-weight: 500;
            font-size: 0.95rem;
            margin-bottom: 0.3rem;
        }

        .cart-item-price {
            font-weight: 700;
            font-size: 0.9rem;
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-top: 0.5rem;
        }

        .qty-btn {
            width: 24px;
            height: 24px;
            border-radius: 4px;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .cart-footer {
            padding-top: 2rem;
            border-top: 1px solid var(--surface);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }

        .checkout-btn {
            width: 100%;
            padding: 1.2rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .checkout-btn:hover {
            background: #7371f5;
            box-shadow: 0 10px 20px rgba(142, 140, 247, 0.3);
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(4px);
            z-index: 999;
            opacity: 0;
            pointer-events: none;
            transition: var(--transition);
        }

        .overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        /* Toast */
        #toast {
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--text);
            color: white;
            padding: 1rem 2rem;
            border-radius: var(--radius-lg);
            font-weight: 500;
            z-index: 2000;
            transition: var(--transition);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        #toast.show {
            transform: translateX(-50%) translateY(0);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade {
            animation: fadeIn 0.6s ease-out forwards;
        }

        /* Footer Styles */
        footer {
            background-color: #0d0d0d;
            color: white;
            padding: 5rem 10% 3rem 10%;
            margin-top: 0;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .footer-logo-col {
            text-align: center;
        }

        .footer-logo-col p {
            margin-top: 1.5rem;
            color: #ffffff;
            font-size: 1.1rem;
            line-height: 1.6;
            font-weight: 500;
        }

        .footer-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: white;
            position: relative;
        }

        .footer-list {
            list-style: none;
        }

        .footer-list li {
            margin-bottom: 1.2rem;
        }

        .footer-link {
            color: #ffffff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .footer-link i {
            width: 20px;
            height: 20px;
        }

        .footer-link:hover {
            color: #ff9800;
        }

        .footer-icon-orange {
            color: #ff9800 !important;
        }

        .footer-bottom {
            border-top: 1px solid #333;
            padding-top: 2rem;
            text-align: center;
        }

        .footer-copyright {
            color: #cccccc;
            margin-bottom: 1.5rem;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }

        .footer-socials {
            display: flex;
            justify-content: center;
            gap: 25px;
        }

        .footer-social-link {
            color: white;
            transition: var(--transition);
        }

        .footer-social-link:hover {
            color: #ff9800;
            transform: translateY(-3px);
        }

        /* Mobile */
        @media (max-width: 992px) {
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 3rem;
            }

            .footer-link {
                justify-content: center;
            }

            .nav-center {
                display: none;
            }

            .menu-toggle {
                display: block;
            }

            .brand-logo {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 768px) {
            .drawer {
                width: 100%;
            }

            .menu-drawer {
                left: -100%;
            }

            .cart-sidebar {
                right: -100%;
            }

            .navbar-main {
                padding: 0.8rem 1rem;
            }

            .auth-group {
                display: none;
            }

            /* Hide auth buttons on very small screens, access via menu drawer */
            .profile-circle {
                width: 36px;
                height: 36px;
            }

            .footer-grid {
                padding: 3rem 5%;
            }
        }

        @media (max-width: 480px) {
            .brand-logo {
                font-size: 1.5rem;
            }

            .footer-title {
                font-size: 1.2rem;
            }
        }
    </style>
    @yield('styles')
</head>

<body>

    <nav class="navbar-main">
        <div class="nav-left">
            <a href="/" class="brand-logo">
                <span class="logo-trans">TRANS</span><span class="logo-19">19</span>
            </a>
        </div>

        <div class="nav-center">
            <a href="/" class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>
            <a href="/unit-rental#rental-list" class="nav-link {{ Request::is('unit-rental') ? 'active' : '' }}">Unit
                Rental</a>
            <a href="/paket-trip#trip-list" class="nav-link {{ Request::is('paket-trip') ? 'active' : '' }}">Paket
                Trip</a>
            <a href="/videos" class="nav-link {{ Request::is('videos') ? 'active' : '' }}">Video</a>

        </div>

        <div class="nav-right">
            @auth
                <!-- Profile Link -->
                <a href="/profile" class="profile-circle" id="profileToggle"
                    style="text-decoration: none; overflow: hidden;">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ asset('images/profiles/' . Auth::user()->profile_picture) }}" alt="Profile"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <span
                            style="font-weight: 800; font-size: 0.85rem; color: #334155;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', Auth::user()->name)[1] ?? '', 0, 1)) }}</span>
                    @endif
                </a>
            @else
                <!-- Guest Buttons -->
                <div class="auth-group">
                    <a href="{{ route('login') }}" class="auth-btn login-btn-nav">Masuk</a>
                    <a href="{{ route('register') }}" class="auth-btn register-btn-nav">Daftar</a>
                </div>
            @endauth

            <div class="menu-toggle" id="menuToggle">
                <i data-lucide="menu" style="width: 28px; height: 28px;"></i>
            </div>
        </div>
    </nav>

    <!-- Menu Drawer -->
    <div class="drawer menu-drawer" id="menuDrawer">
        <div class="drawer-header">
            <h3>Menu</h3>
            <i data-lucide="x" class="close-drawer" id="closeMenu"></i>
        </div>
        <ul class="menu-list">
            <li class="menu-item">
                <a href="/" class="menu-link">Beranda</a>
            </li>
            <li class="menu-item">
                <a href="/admin/dashboard" class="menu-link">Dashboard Admin</a>
            </li>
            <li class="menu-item">
                <div class="menu-link has-submenu" data-target="product-submenu">
                    Produk & Trip
                    <i data-lucide="chevron-down"></i>
                </div>
                <ul class="submenu active" id="product-submenu">
                    <li><a href="/unit-rental#rental-list" class="submenu-link bold">Unit Rental</a></li>
                    <li><a href="/paket-trip#trip-list" class="submenu-link bold">Paket Trip</a></li>
                    <li><a href="/videos" class="submenu-link bold">Video Adventure</a></li>
                </ul>
            </li>
            <li class="menu-item">
                <a href="/history" class="menu-link">Riwayat Booking</a>
            </li>
            <li class="menu-item">
                <a href="/contact" class="menu-link">Kontak</a>
            </li>
            @guest
                <li class="menu-item" style="margin-top: 2rem; border-bottom: none;">
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <a href="{{ route('login') }}" class="auth-btn login-btn-nav"
                            style="text-align: center; background: #333;">Masuk</a>
                        <a href="{{ route('register') }}" class="auth-btn register-btn-nav"
                            style="text-align: center;">Daftar</a>
                    </div>
                </li>
            @endguest
        </ul>
    </div>

    <div class="overlay" id="overlay"></div>


    <div id="toast">Berhasil ditambahkan ke keranjang!</div>

    @if ($errors->any())
        <div class="reveal" style="padding: 1rem 5% 0 5%;">
            <div
                style="background-color: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: 12px; font-weight: 500; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="alert-circle" style="width: 20px;"></i>
                @foreach ($errors->all() as $error)
                    <span>{{ $error }}</span>
                @endforeach
            </div>
        </div>
    @endif

    @yield('content')

    <footer>
        <div class="footer-grid">
            <div class="footer-logo-col">
                <img src="{{ asset('images/logo.png') }}" alt="Trans19 Adventure" style="width: 220px;">
                <p>Rental Motor Trail Malang Batu dan Bromo<br>Paket Jeep Bromo | Trip Wisata</p>
            </div>

            <div class="footer-info-col">
                <h3 class="footer-title">Tentang Kami</h3>
                <ul class="footer-list">
                    <li><a href="/profile" class="footer-link"><i data-lucide="layout-grid"
                                class="footer-icon-orange"></i> Profil</a></li>
                    <li><a href="/contact" class="footer-link"><i data-lucide="layout-grid"
                                class="footer-icon-orange"></i> Kontak</a></li>
                    <li><a href="#" class="footer-link"><i data-lucide="layout-grid" class="footer-icon-orange"></i>
                            Blog</a></li>
                    <li><a href="#" class="footer-link"><i data-lucide="layout-grid" class="footer-icon-orange"></i>
                            Kerja sama</a></li>
                </ul>
            </div>

            <div class="footer-info-col">
                <h3 class="footer-title">Hubungi Kami</h3>
                <ul class="footer-list">
                    <li>
                        <div class="footer-link"><i data-lucide="map-pin" class="footer-icon-orange"></i> Gadang Gg. 19
                            No.7, Gadang, Kec. Sukun, Kota Malang</div>
                    </li>
                    <li>
                        <div class="footer-link"><i data-lucide="phone" class="footer-icon-orange"></i> +62
                            877-8141-4321</div>
                    </li>
                    <li>
                        <div class="footer-link"><i data-lucide="mail" class="footer-icon-orange"></i>
                            trans19trip@gmail.com</div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copyright">Trans19 Adventure 2026 | Kelompok 2</p>
            <div class="footer-socials">
                <a href="#" class="footer-social-link"><i data-lucide="instagram"></i></a>
                <a href="#" class="footer-social-link"><i data-lucide="facebook"></i></a>
                <a href="#" class="footer-social-link"><i data-lucide="youtube"></i></a>
            </div>
        </div>
    </footer>

    <script>
        // Use global products from layout if available, or empty array
        const globalProducts = @json($products ?? []);

        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        function initData() {
            lucide.createIcons();
            updateCartUI();
            setupBaseEventListeners();
        }

        function addToCart(id) {
            // Find product in globalProducts or products list of the page
            const product = (typeof products !== 'undefined' ? products : globalProducts).find(p => p.id === id);
            if (!product) return;

            const existing = cart.find(item => item.id === id);

            if (existing) {
                existing.qty++;
            } else {
                cart.push({ ...product, qty: 1 });
            }

            saveCart();
            updateCartUI();
            showToast();
        }

        function updateCartUI() {
            const itemsContainer = document.getElementById('cartItems');
            const totalElement = document.getElementById('cartTotal');
            const badge = document.getElementById('cartBadge');

            // Re-read cart from localStorage just in case it was changed in another tab
            cart = JSON.parse(localStorage.getItem('cart')) || [];

            if (itemsContainer) {
                itemsContainer.innerHTML = cart.length ? cart.map((item, index) => `
                    <div class="cart-item">
                        <div class="cart-item-img">
                            <img src="${item.image}" alt="${item.name}" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        <div class="cart-item-info">
                            <div class="cart-item-title">${item.name} (${item.size || 'M'})</div>
                            <div class="cart-item-price">Rp${item.price.toLocaleString('id-ID')}</div>
                            <div class="cart-item-qty">
                                <div class="qty-btn" onclick="updateQtyByIndex(${index}, -1)">-</div>
                                <span>${item.qty}</span>
                                <div class="qty-btn" onclick="updateQtyByIndex(${index}, 1)">+</div>
                            </div>
                        </div>
                        <div style="cursor:pointer; color: #ff4d4d; padding: 5px;" onclick="removeItemByIndex(${index})">
                            <i data-lucide="trash-2" style="width:18px;"></i>
                        </div>
                    </div>
                `).join('') : '<p style="text-align:center; color:var(--text-muted); margin-top:2rem;">Keranjang kosong</p>';
            }

            const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            if (totalElement) totalElement.innerText = `Rp${total.toLocaleString('id-ID')}`;

            const count = cart.reduce((sum, item) => sum + item.qty, 0);
            if (badge) {
                badge.innerText = count;
                badge.style.display = count > 0 ? 'flex' : 'none';
            }

            lucide.createIcons();
        }

        window.updateQtyByIndex = (index, change) => {
            if (cart[index]) {
                cart[index].qty += change;
                if (cart[index].qty <= 0) {
                    removeItemByIndex(index);
                } else {
                    saveCart();
                    updateCartUI();
                    if (typeof renderCartPage === 'function') renderCartPage();
                }
            }
        };

        window.removeItemByIndex = (index) => {
            cart.splice(index, 1);
            saveCart();
            updateCartUI();
            if (typeof renderCartPage === 'function') renderCartPage();
        };

        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        function showToast() {
            const toast = document.getElementById('toast');
            if (toast) {
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 2000);
            }
        }

        function setupBaseEventListeners() {
            const menuDrawer = document.getElementById('menuDrawer');
            const cartSidebar = document.getElementById('cartSidebar');
            const overlay = document.getElementById('overlay');
            const menuToggle = document.getElementById('menuToggle');
            const closeMenu = document.getElementById('closeMenu');

            // Menu Toggle
            if (menuToggle && menuDrawer && overlay) {
                menuToggle.onclick = () => {
                    menuDrawer.classList.add('open');
                    overlay.classList.add('active');
                };
            }

            if (closeMenu && menuDrawer && overlay) {
                closeMenu.onclick = () => {
                    menuDrawer.classList.remove('open');
                    overlay.classList.remove('active');
                };
            }

            if (overlay) {
                overlay.onclick = () => {
                    if (menuDrawer) menuDrawer.classList.remove('open');
                    overlay.classList.remove('active');
                };
            }

            // Submenu Toggle
            document.querySelectorAll('.has-submenu').forEach(link => {
                link.onclick = (e) => {
                    const targetId = link.getAttribute('data-target');
                    const submenu = document.getElementById(targetId);
                    if (submenu) {
                        submenu.classList.toggle('active');
                        const icon = link.querySelector('i');
                        if (icon) {
                            if (submenu.classList.contains('active')) {
                                icon.setAttribute('data-lucide', 'chevron-up');
                            } else {
                                icon.setAttribute('data-lucide', 'chevron-down');
                            }
                            lucide.createIcons();
                        }
                    }
                };
            });

            // Search input global handler
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.oninput = (e) => {
                    const query = e.target.value.toLowerCase();
                    if (typeof renderProducts === 'function') {
                        renderProducts(query);
                    } else if (typeof renderCartPage === 'function') {
                        renderCartPage(query);
                    } else if (typeof renderContent === 'function') {
                        // Special handling for new homepage layout
                        const cards = document.querySelectorAll('.product-card, .trip-card');
                        cards.forEach(card => {
                            const name = card.querySelector('h3').innerText.toLowerCase();
                            card.style.display = name.includes(query) ? 'flex' : 'none';
                        });
                    }
                };
            }

            // Profile Dropdown Hover is handled via CSS

        }

        function initScrollReveal() {
            const reveals = document.querySelectorAll('.reveal');

            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: "0px 0px -50px 0px"
            });

            reveals.forEach(reveal => {
                revealObserver.observe(reveal);
            });
        }

        function initLenis() {
            const lenis = new Lenis({
                duration: 1.2,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                direction: 'vertical',
                gestureDirection: 'vertical',
                smoothHover: true,
                smoothWheel: true,
                touchMultiplier: 2,
            });

            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }

            requestAnimationFrame(raf);
        }

        document.addEventListener('DOMContentLoaded', () => {
            initData(); // initData exists in app.blade.php
            initLenis(); // Initialize Ultra Smooth Scrolling
            initScrollReveal();
        });
    </script>
    @yield('scripts')

</body>

</html>