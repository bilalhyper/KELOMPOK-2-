@extends('layouts.app')

@section('title', 'Profil Saya - Trans19 Adventure')

@section('content')
    <div class="profile-dashboard-new">

        {{-- Hero Section matching Image --}}
        <section class="profile-hero-new">
            <div class="container-custom">
                <div class="hero-content-flex">
                    <div class="hero-avatar-area">
                        <div class="huge-avatar-circle">
                            @if($user->profile_picture)
                                <img src="{{ asset('images/profiles/' . $user->profile_picture) }}" alt="Profile"
                                    class="profile-img-full"
                                    style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                                <i data-lucide="user"></i>
                            @endif
                        </div>
                        <button class="btn-pilih-gambar" onclick="document.getElementById('profile-upload').click()">Pilih
                            Gambar</button>
                        <form id="profile-upload-form" action="{{ route('profile.picture.update') }}" method="POST"
                            enctype="multipart/form-data" style="display: none;">
                            @csrf
                            <input type="file" id="profile-upload" name="profile_picture" accept="image/*"
                                onchange="uploadProfilePicture(this)">
                        </form>
                    </div>
                    <div class="hero-info-area">
                        <h1 class="user-name-hero">{{ $user->name }}</h1>
                        <p class="user-email-hero">{{ $user->email }}</p>

                        <div class="hero-stats-row">
                            <div class="hero-stat-item">
                                <span class="stat-number">{{ $totalOrders }}</span>
                                <span class="stat-label">Total Pesanan</span>
                            </div>
                            <div class="hero-stat-item">
                                <span class="stat-number">{{ $completedOrders }}</span>
                                <span class="stat-label">Selesai</span>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section>

        {{-- Dashboard Body --}}
        <div class="container-custom dashboard-layout-grid">
            {{-- Sidebar Card --}}
            <aside class="sidebar-dashboard-card">
                <nav class="sidebar-menu-new">
                    <a href="/profile" class="menu-item-new {{ Request::is('profile') ? 'active' : '' }}">
                        <span class="menu-icon">📊</span>
                        <span class="menu-text">Dashboard</span>
                    </a>
                    <a href="/profile/edit" class="menu-item-new {{ Request::is('profile/edit') ? 'active' : '' }}">
                        <span class="menu-icon">👤</span>
                        <span class="menu-text">Profil Saya</span>
                    </a>
                    <a href="/history" class="menu-item-new {{ Request::is('history') ? 'active' : '' }}">
                        <span class="menu-icon">�</span>
                        <span class="menu-text">Riwayat Pesanan</span>
                    </a>
                </nav>

                <form action="{{ route('logout') }}" method="POST" class="logout-form-sidebar">
                    @csrf
                    <button type="submit" class="logout-btn-card">
                        <span class="logout-square">■</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </aside>

            {{-- Main Content --}}
            <main class="dashboard-main-content">
                <h2 class="dashboard-title">Dashboard</h2>
                <p class="dashboard-subtitle">Selamat datang kembali, {{ explode(' ', Auth::user()->name ?? 'John')[0] }}!
                </p>

                <div class="dashboard-stats-grid">
                    <div class="dash-stat-box">
                        <span class="dash-emoji">📦</span>
                        <h3 class="dash-stat-val">{{ $totalOrders }}</h3>
                        <span class="dash-stat-lbl">Total Pesanan</span>
                    </div>
                    <div class="dash-stat-box">
                        <span class="dash-emoji">⌛</span>
                        <h3 class="dash-stat-val">{{ $processingOrders }}</h3>
                        <span class="dash-stat-lbl">Sedang Berjalan</span>
                    </div>
                    <div class="dash-stat-box">
                        <span class="dash-emoji">✅</span>
                        <h3 class="dash-stat-val">{{ $completedOrders }}</h3>
                        <span class="dash-stat-lbl">Selesai</span>
                    </div>
                    <div class="dash-stat-box">
                        <span class="dash-emoji">💰</span>
                        <h3 class="dash-stat-val">
                            @if($totalTransaction >= 1000000)
                                Rp{{ number_format($totalTransaction / 1000000, 1) }}Jt
                            @else
                                Rp{{ number_format($totalTransaction / 1000, 0, ',', '.') }}Rb
                            @endif
                        </h3>
                        <span class="dash-stat-lbl">Total Transaksi</span>
                    </div>
                </div>

                {{-- Pesanan Terbaru Section --}}
                <div class="recent-orders-card">
                    <h3 class="card-title-with-emoji">📋 Pesanan Terbaru</h3>

                    @forelse($recentOrders as $order)
                        <div class="order-item-card-full">
                            <div class="order-item-left">
                                <div class="order-unit-title">{{ $order->unit_name }}</div>
                                <p class="order-meta-text">
                                    {{ \Carbon\Carbon::parse($order->start_date)->translatedFormat('d M Y') }} -
                                    {{ $order->end_date ? \Carbon\Carbon::parse($order->end_date)->translatedFormat('d M Y') : 'Selesai' }}
                                    • ID: {{ $order->order_id }}
                                </p>
                                <span class="order-price-display">Rp
                                    {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="order-item-right">
                                <div
                                    class="status-badge-outline-{{ $order->status == 'Diproses' ? 'orange' : ($order->status == 'Selesai' ? 'green' : 'red') }}">
                                    {{ $order->status }}
                                </div>
                                <a href="/history"
                                    class="btn-lihat-detail {{ $loop->first ? 'orange-fill' : 'dark-outline' }}">Lihat
                                    Detail</a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-orders-view">
                            <p>Belum ada pesanan terbaru.</p>
                        </div>
                    @endforelse
                </div>


            </main>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        /* Force Body Background */
        body {
            background-color: #0A0A0A !important;
        }

        /* Hide Global Elements for Dashboard Look - RESTORED */
        /* .navbar-main, footer {
                            display: none !important;
                        } */

        /* Profile Page Theme */
        .profile-dashboard-new {
            background-color: #0A0A0A;
            min-height: 100vh;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            padding-bottom: 80px;
        }

        .breadcrumbs {
            padding: 2rem 5% 1rem 3%;
            background: #0A0A0A;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .breadcrumbs a {
            color: #888;
            text-decoration: none;
            transition: 0.3s;
        }

        .breadcrumbs a:hover {
            color: var(--booking-orange);
        }

        .breadcrumbs i {
            width: 14px;
            height: 14px;
            color: #828282;
        }

        .breadcrumb-current {
            color: #F1780F !important;
        }

        /* New Hero Styles matching Image */
        .profile-hero-new {
            background-color: #120f0e;
            /* Dark brown/black as per image */
            padding: 60px 0;
            margin-bottom: 50px;
        }

        .hero-content-flex {
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .hero-avatar-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .huge-avatar-circle {
            width: 170px;
            height: 170px;
            background: #e2e8f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1a202c;
        }

        .huge-avatar-circle i {
            width: 70px;
            height: 70px;
        }

        .btn-pilih-gambar {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #FF7E3D;
            padding: 6px 18px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-pilih-gambar:hover {
            background: #FF7E3D;
            color: #fff;
            border-color: #FF7E3D;
        }

        .hero-info-area {
            display: flex;
            flex-direction: column;
        }

        .user-name-hero {
            font-size: 3rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 5px;
            letter-spacing: -1px;
        }

        .user-email-hero {
            color: #888;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        svg.lucide.lucide-user {
            width: 56px;
            height: 56px;
        }

        .hero-stats-row {
            display: flex;
            gap: 50px;
        }

        .hero-stat-item {
            display: flex;
            flex-direction: column;
        }

        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: #FF7E3D;
            line-height: 1;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            font-weight: 700;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 4%;
        }

        .profile-hero-section .container-custom {
            margin-left: 0;
            margin-right: auto;
        }

        /* Ensure cards match sidebar color */
        .sidebar-dashboard-card,
        .dash-stat-box,
        .recent-orders-card,
        .quick-actions-card {
            background: #111 !important;
            border-color: rgba(255, 255, 255, 0.05) !important;
        }

        .order-item-card-full {
            background: #181818;
        }

        .hero-flex {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .avatar-wrapper {
            position: relative;
            flex-shrink: 0;
        }

        .avatar-main-orange {
            width: 150px;
            height: 150px;
            background-color: #FF7E3D;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            font-weight: 800;
            color: #fff;
            box-shadow: 0 0 30px rgba(255, 126, 61, 0.4);
        }

        .avatar-camera {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #FF7E3D;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #111;
            color: #fff;
        }

        .avatar-camera i {
            width: 18px;
            height: 18px;
        }

        .hero-text-box .user-display-name {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }

        .hero-text-box .user-display-email {
            color: #888;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .premium-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1.5px solid #10b981;
            color: #10b981;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .premium-badge-pill i {
            width: 16px;
            height: 16px;
            fill: #fbbf24;
            color: #fbbf24;
        }

        .hero-stats-row {
            display: flex;
            gap: 40px;
        }

        .hero-stat-item {
            display: flex;
            flex-direction: column;
        }

        .stat-value-big {
            font-size: 2rem;
            font-weight: 800;
            color: #FF7E3D;
            line-height: 1;
            margin-bottom: 5px;
        }

        .stat-label-small {
            color: #888;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .rating-flex-hero {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .star-yellow-fill {
            color: #fbbf24;
            fill: #fbbf24;
            width: 28px;
            height: 28px;
        }

        /* Dashboard Layout matching Image 2 */
        .dashboard-layout-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 40px;
            align-items: start;
        }

        /* Sidebar Card */
        .sidebar-dashboard-card {
            background: #111;
            border-radius: 20px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-menu-new {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 30px;
        }

        .menu-item-new {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            border-radius: 14px;
            text-decoration: none;
            color: #999;
            font-weight: 700;
            transition: 0.3s;
        }

        .menu-item-new:hover {
            background: rgba(255, 255, 255, 0.03);
            color: #fff;
        }

        .menu-item-new.active {
            background: #FF7E3D;
            color: #fff;
        }

        .menu-icon {
            font-size: 1.3rem;
        }

        .logout-form-sidebar {
            margin-top: auto;
        }

        .logout-btn-card {
            width: 100%;
            background: transparent;
            border: 1px solid #ef4444;
            color: #ef4444;
            padding: 12px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .logout-btn-card:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        .logout-square {
            font-size: 1.1rem;
        }

        /* Main Content */
        .dashboard-main-content {
            background-color: #0A0A0A;
        }

        .dashboard-title {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .dashboard-subtitle {
            color: #777;
            margin-bottom: 35px;
            font-size: 1.1rem;
        }

        .dashboard-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .dash-stat-box {
            background: #111;
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            /* Centering like image */
            text-align: center;
            transition: 0.3s;
        }

        .dash-stat-box:hover {
            transform: translateY(-5px);
            background: #181818;
        }

        .dash-emoji {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .dash-stat-val {
            font-size: 2rem;
            font-weight: 800;
            color: #FF7E3D;
            margin-bottom: 5px;
        }

        .dash-stat-lbl {
            color: #777;
            font-size: 0.9rem;
            font-weight: 700;
        }

        /* Recent Orders Refined */
        .recent-orders-card {
            background: #111;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 30px;
        }

        .card-title-with-emoji {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .order-item-card-full {
            background: #181818;
            border-radius: 20px;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.03);
            margin-bottom: 20px;
        }

        .order-unit-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .order-meta-text {
            color: #777;
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .order-price-display {
            display: block;
            font-size: 1.4rem;
            font-weight: 800;
            color: #FF7E3D;
        }

        .order-item-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 15px;
        }

        .status-badge-outline-orange {
            border: 1.5px solid #FF7E3D;
            color: #FF7E3D;
            padding: 6px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .status-badge-outline-green {
            border: 1.5px solid #10B981;
            color: #10B981;
            padding: 6px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .btn-lihat-detail {
            padding: 10px 25px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            font-size: 0.95rem;
            transition: 0.3s;
            text-align: center;
            min-width: 140px;
        }

        .btn-lihat-detail.orange-fill {
            background: #FF7E3D;
            color: #fff;
        }

        .btn-lihat-detail.dark-outline {
            background: #1f1f21;
            border: 1px solid #333;
            color: #fff;
        }



        @media (max-width: 1024px) {
            .dashboard-layout-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .sidebar-dashboard-card {
                position: static;
            }

            .dashboard-stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
        }

        @media (max-width: 768px) {
            .hero-flex {
                flex-direction: column;
                text-align: center;
                align-items: center;
                gap: 20px;
            }

            .hero-stats-row {
                justify-content: center;
                gap: 20px;
            }

            .order-item-card-full {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .order-item-right {
                align-items: center;
                width: 100%;
            }

            .btn-lihat-detail {
                width: 100%;
            }

            .dashboard-title {
                font-size: 20px;
            }

            .dashboard-subtitle {
                font-size: 1rem;
                margin-bottom: 25px;
            }

            .dash-emoji {
                font-size: 2rem;
            }

            .dash-stat-val {
                font-size: 1.5rem;
            }

            .container-custom {
                padding: 0 5%;
            }
        }

        @media (max-width: 480px) {
            .dashboard-stats-grid {
                grid-template-columns: 1fr;
            }

        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });

        function uploadProfilePicture(input) {
            if (input.files && input.files[0]) {
                const formData = new FormData();
                formData.append('profile_picture', input.files[0]);
                formData.append('_token', '{{ csrf_token() }}');

                // Show loading state if desired
                const btn = document.querySelector('.btn-pilih-gambar');
                const originalText = btn.innerText;
                btn.innerText = 'Uploading...';
                btn.disabled = true;

                fetch('{{ route('profile.picture.update') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update image source
                            const avatarCircle = document.querySelector('.huge-avatar-circle');
                            avatarCircle.innerHTML = `<img src="${data.image_url}" alt="Profile" class="profile-img-full" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;

                            // Show success message (optional)
                            // alert('Foto profil berhasil diperbarui!');
                        } else {
                            alert(data.message || 'Gagal upload foto.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat upload.');
                    })
                    .finally(() => {
                        btn.innerText = originalText;
                        btn.disabled = false;
                        // Reset input
                        input.value = '';
                    });
            }
        }
    </script>
@endsection