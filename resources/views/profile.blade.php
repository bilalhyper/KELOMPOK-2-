@extends('layouts.app')

@section('title', 'Profil Saya - Trans19 Adventure')

@section('content')
<div class="profile-dashboard-new">
    {{-- Hero Section --}}
    <section class="profile-hero-section">
        <div class="container-custom">
            <div class="hero-flex">
                <div class="avatar-wrapper">
                    <div class="avatar-main-orange">
                        @auth
                            <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', Auth::user()->name)[1] ?? '', 0, 1)) }}</span>
                        @else
                            <span>JD</span>
                        @endauth
                    </div>
                    <div class="avatar-camera">
                        <i data-lucide="camera"></i>
                    </div>
                </div>
                <div class="hero-text-box">
                    <h1 class="user-display-name">{{ Auth::user()->name ?? 'John Doe' }}</h1>
                    <p class="user-display-email">{{ Auth::user()->email ?? 'john.doe@email.com' }}</p>
                    
                    <div class="premium-badge-pill">
                        <i data-lucide="star" class="star-icon-small"></i>
                        <span>Member Premium</span>
                    </div>

                    <div class="hero-stats-row">
                        <div class="hero-stat-item">
                            <span class="stat-value-big">{{ $totalOrders }}</span>
                            <span class="stat-label-small">Total Pesanan</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="stat-value-big">{{ $completedOrders }}</span>
                            <span class="stat-label-small">Selesai</span>
                        </div>
                        <div class="hero-stat-item">
                            <div class="rating-flex-hero">
                                <i data-lucide="star" class="star-yellow-fill"></i>
                                <span class="stat-value-big">4.9</span>
                            </div>
                            <span class="stat-label-small">Rating</span>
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
                <a href="/profile" class="menu-item-new active">
                    <span class="menu-icon">📊</span>
                    <span class="menu-text">Dashboard</span>
                </a>
                <a href="/history" class="menu-item-new">
                    <span class="menu-icon">📦</span>
                    <span class="menu-text">Riwayat Pesanan</span>
                </a>
                <a href="/profile/edit" class="menu-item-new">
                    <span class="menu-icon">👤</span>
                    <span class="menu-text">Profil Saya</span>
                </a>
                <a href="#" class="menu-item-new">
                    <span class="menu-icon">⚙️</span>
                    <span class="menu-text">Pengaturan</span>
                </a>
                <a href="#" class="menu-item-new">
                    <span class="menu-icon">🔒</span>
                    <span class="menu-text">Keamanan</span>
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
            <p class="dashboard-subtitle">Selamat datang kembali, {{ explode(' ', Auth::user()->name ?? 'John')[0] }}!</p>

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
                    <h3 class="dash-stat-val">Rp{{ number_format($totalTransaction / 1000000, 1) }}Jt</h3>
                    <span class="dash-stat-lbl">Total Transaksi</span>
                </div>
            </div>

            {{-- Pesanan Terbaru Section --}}
            <div class="recent-orders-card">
                <h3 class="card-title-with-emoji">📋 Pesanan Terbaru</h3>
                
                @forelse($recentOrders as $order)
                <div class="order-item-card-full">
                    <div class="order-item-left">
                        <h4 class="order-unit-title">{{ $order->unit_name }}</h4>
                        <p class="order-meta-text">
                            {{ \Carbon\Carbon::parse($order->start_date)->translatedFormat('d M Y') }} - 
                            {{ $order->end_date ? \Carbon\Carbon::parse($order->end_date)->translatedFormat('d M Y') : 'Selesai' }} 
                            • ID: {{ $order->order_id }}
                        </p>
                        <span class="order-price-display">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="order-item-right">
                        <div class="status-badge-outline-{{ $order->status == 'Diproses' ? 'orange' : ($order->status == 'Selesai' ? 'green' : 'red') }}">
                            {{ $order->status }}
                        </div>
                        <a href="/history" class="btn-lihat-detail {{ $loop->first ? 'orange-fill' : 'dark-outline' }}">Lihat Detail</a>
                    </div>
                </div>
                @empty
                <div class="empty-orders-view">
                    <p>Belum ada pesanan terbaru.</p>
                </div>
                @endforelse
            </div>

            {{-- Quick Actions Section --}}
            <div class="quick-actions-card">
                <h3 class="card-title-with-emoji">🎯 Quick Actions</h3>
                <div class="quick-actions-flex">
                    <a href="/unit-rental?filter=trail" class="qa-btn orange-fill">
                        <span>🏍️</span> Rental Trail
                    </a>
                    <a href="/unit-rental?filter=jeep" class="qa-btn orange-fill">
                        <span>🚙</span> Rental Jeep
                    </a>
                    <a href="/paket-trip" class="qa-btn dark-outline">
                        <span>🎒</span> Paket Wisata
                    </a>
                    <a href="/history" class="qa-btn dark-outline">
                        <span>📦</span> Lihat Semua Pesanan
                    </a>
                </div>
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
        padding-top: 100px; /* Added spacing for navbar */
        padding-bottom: 80px;
    }

    .dashboard-layout-grid {
        background-color: #0A0A0A;
    }

    .container-custom {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 4%;
    }

    /* Hero Section matching Image 1 */
    .profile-hero-section {
        background: #1F1613;
        padding: 50px 0;
        margin-bottom: 40px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }
    
    /* Ensure cards match sidebar color */
    .sidebar-dashboard-card,
    .dash-stat-box,
    .recent-orders-card,
    .quick-actions-card {
        background: #111 !important;
        border-color: rgba(255,255,255,0.05) !important;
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
        font-size: 2.5rem;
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
        border: 1px solid rgba(255,255,255,0.05);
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
        background: rgba(255,255,255,0.03);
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
        font-size: 2rem;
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
        border: 1px solid rgba(255,255,255,0.05);
        display: flex;
        flex-direction: column;
        align-items: center; /* Centering like image */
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
        border: 1px solid rgba(255,255,255,0.05);
        margin-bottom: 30px;
    }

    .card-title-with-emoji {
        font-size: 1.4rem;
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
        border: 1px solid rgba(255,255,255,0.03);
        margin-bottom: 20px;
    }

    .order-unit-title {
        font-size: 1.2rem;
        font-weight: 800;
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

    /* Quick Actions Refined */
    .quick-actions-card {
        background: #111;
        border-radius: 20px;
        padding: 30px;
        border: 1px solid rgba(255,255,255,0.05);
    }

    .quick-actions-flex {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .qa-btn {
        padding: 14px 25px;
        border-radius: 14px;
        text-decoration: none;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
        transition: 0.3s;
    }

    .qa-btn.orange-fill {
        background: #FF7E3D;
        color: #fff;
    }

    .qa-btn.dark-outline {
        background: #111;
        border: 1px solid #333;
        color: #fff;
    }

    .qa-btn:hover {
        transform: translateY(-3px);
        filter: brightness(1.1);
    }

    @media (max-width: 1024px) {
        .dashboard-layout-grid {
            grid-template-columns: 1fr;
        }
        .dashboard-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .hero-flex {
            flex-direction: column;
            text-align: center;
            gap: 30px;
        }
        .hero-stats-row {
            justify-content: center;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
</script>
@endsection
