@extends('layouts.app')

@section('title', 'Riwayat Pesanan - Trans19 Adventure')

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
                <a href="/profile/edit" class="menu-item-new {{ Request::is('profile/edit') ? 'active' : '' }}">
                    <span class="menu-icon">👤</span>
                    <span class="menu-text">Profil Saya</span>
                </a>
                <a href="/history" class="menu-item-new {{ Request::is('history') ? 'active' : '' }}">
                    <span class="menu-icon">📦</span>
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
            <h2 class="dashboard-title">Riwayat Pesanan</h2>
            <p class="dashboard-subtitle">Lihat dan kelola semua pemesanan Anda</p>

            @if(session('success'))
                <div class="alert-success-new">
                    <i data-lucide="check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Filter Tabs --}}
            <div class="history-filter-tabs">
                <button class="filter-tab active" data-filter="semua">
                    Semua <span class="pill-count">{{ $counts['all'] }}</span>
                </button>
                <button class="filter-tab" data-filter="diproses">
                    Diproses <span class="pill-count">{{ $counts['processing'] }}</span>
                </button>
                <button class="filter-tab" data-filter="selesai">
                    Selesai <span class="pill-count">{{ $counts['completed'] }}</span>
                </button>
                <button class="filter-tab" data-filter="dibatalkan">
                    Dibatalkan <span class="pill-count">{{ $counts['cancelled'] }}</span>
                </button>
            </div>

            <div class="order-list-grid">
                @forelse($orders as $order)
                <div class="order-premium-card" data-status="{{ strtolower($order->status) }}">
                    <div class="order-card-main">
                        <div class="order-visual-box">
                            <div class="visual-placeholder">
                                <span>CRF 150L</span>
                            </div>
                        </div>
                        <div class="order-info-col">
                            <h3 class="order-unit-name">{{ $order->unit_name }}</h3>
                            <p class="order-date-range">
                                {{ \Carbon\Carbon::parse($order->start_date)->translatedFormat('d M Y') }} - 
                                {{ $order->end_date ? \Carbon\Carbon::parse($order->end_date)->translatedFormat('d M Y') : 'Selesai' }}
                                @if($order->end_date)
                                ({{ \Carbon\Carbon::parse($order->start_date)->diffInDays($order->end_date) }} Hari)
                                @endif
                            </p>
                            
                            <div class="order-meta-grid">
                                <div class="meta-item-box">
                                    <i data-lucide="hash" class="icon-purple"></i>
                                    <span>{{ $order->order_id }}</span>
                                </div>
                                <div class="meta-item-box">
                                    <i data-lucide="calendar" class="icon-blue"></i>
                                    <span>{{ $order->created_at->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                                <div class="meta-item-box">
                                    <i data-lucide="wallet" class="icon-gray"></i>
                                    <span>{{ $order->payment_method ?? 'Transfer Bank BCA' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="order-status-col">
                            @php
                                $statusSlug = strtolower($order->status);
                                $statusClass = $statusSlug == 'diproses' ? 'status-diproses' : ($statusSlug == 'selesai' ? 'status-selesai' : 'status-batal');
                                $statusIcon = $statusSlug == 'diproses' ? 'hourglass' : ($statusSlug == 'selesai' ? 'check-circle' : 'x-circle');
                            @endphp
                            <div class="status-badge-premium {{ $statusClass }}">
                                <i data-lucide="{{ $statusIcon }}"></i>
                                <span>{{ $order->status }}</span>
                            </div>
                            <div class="order-price-bold">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    
                    <div class="order-actions-row">
                        @if($statusSlug == 'diproses')
                            <button class="btn-action orange-fill">
                                <i data-lucide="upload-cloud"></i> Upload Bukti
                            </button>
                            <button class="btn-action dark-outline">
                                <i data-lucide="eye"></i> Detail
                            </button>
                            <button class="btn-action red-outline">
                                <i data-lucide="x"></i> Batalkan
                            </button>
                        @elseif($statusSlug == 'selesai')
                            <button class="btn-action orange-fill">
                                <i data-lucide="refresh-cw"></i> Pesan Lagi
                            </button>
                            <button class="btn-action dark-outline">
                                <i data-lucide="file-text"></i> Invoice
                            </button>
                            <button class="btn-action dark-outline">
                                <i data-lucide="eye"></i> Detail
                            </button>
                            <button class="btn-action dark-outline star-btn">
                                <i data-lucide="star" class="icon-yellow"></i> Review
                            </button>
                        @else
                            <button class="btn-action dark-outline">
                                <i data-lucide="eye"></i> Detail
                            </button>
                        @endif
                    </div>
                </div>
                @empty
                <div class="empty-orders-view">
                    <p>Belum ada riwayat pesanan.</p>
                </div>
                @endforelse
            </div>
        </main>
    </div>
</div>

<style>
    /* Force Body Background */
    body {
        background-color: #0A0A0A !important;
    }

    /* Hide Global Elements - RESTORED */
    /* .navbar-main, footer {
        display: none !important;
    } */

    .profile-dashboard-new {
        background-color: #0A0A0A;
        min-height: 100vh;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        padding-top: 0; /* Space to navbar removed */
        padding-bottom: 80px;
    }

    .alert-success-new {
        background: rgba(52, 211, 153, 0.1);
        border: 1px solid rgba(52, 211, 153, 0.2);
        color: #34d399;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        animation: slideDown 0.4s ease;
    }

    .alert-success-new i { width: 20px; height: 20px; }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Hero Section matching Profile */
    .profile-hero-section {
        background: linear-gradient(rgba(31, 22, 19, 0.85), rgba(31, 22, 19, 0.85)), url('{{ asset('images/hero-bg.jpg') }}');
        background-size: cover;
        background-position: center;
        height: 60vh;
        display: flex;
        align-items: center;
        margin-bottom: 40px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }

    .profile-hero-section .container-custom {
        margin-left: 0;
        margin-right: auto;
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

    .container-custom {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 4%;
    }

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
        position: sticky;
        top: 50px;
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

    /* Main Content */
    .dashboard-main-content {
        background-color: #0A0A0A;
    }

    .dashboard-title {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .dashboard-subtitle {
        color: #777;
        margin-bottom: 35px;
        font-size: 1.1rem;
    }

    /* Filter Tabs */
    .history-filter-tabs {
        display: flex;
        gap: 15px;
        margin-bottom: 35px;
    }

    .filter-tab {
        background: #111;
        border: 1px solid rgba(255,255,255,0.05);
        color: #fff;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: 0.3s;
    }

    .filter-tab.active {
        background: #FF7E3D;
        border-color: #FF7E3D;
    }

    .pill-count {
        background: rgba(255,255,255,0.1);
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
    }

    .filter-tab.active .pill-count {
        background: rgba(255,255,255,0.2);
    }

    /* Order Cards - MATCHING IMAGE */
    .order-list-grid {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .order-premium-card {
        background: #111;
        border-radius: 24px;
        border: 1px solid rgba(255,255,255,0.05);
        overflow: hidden;
        transition: 0.3s;
    }

    .order-card-main {
        padding: 30px;
        display: flex;
        gap: 25px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }

    .order-visual-box {
        width: 120px;
        height: 120px;
        background: #181818;
        border-radius: 16px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .visual-placeholder span {
        font-size: 0.8rem;
        font-weight: 700;
        color: #444;
        text-transform: uppercase;
    }

    .order-info-col {
        flex: 1;
    }

    .order-unit-name {
        font-size: 1.4rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .order-date-range {
        color: #777;
        font-size: 1rem;
        margin-bottom: 25px;
    }

    .order-meta-grid {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
    }

    .meta-item-box {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
        color: #aaa;
    }

    .meta-item-box i {
        width: 18px;
        height: 18px;
    }

    .icon-purple { color: #a78bfa; }
    .icon-blue { color: #60a5fa; }
    .icon-gray { color: #94a3b8; }
    .icon-yellow { color: #fbbf24; }

    .order-status-col {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: space-between;
    }

    .status-badge-premium {
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        text-transform: capitalize;
    }

    .status-diproses { border: 1.5px solid #d97706; color: #fbbf24; }
    .status-selesai { border: 1.5px solid #059669; color: #34d399; }
    .status-batal { border: 1.5px solid #dc2626; color: #ef4444; }

    .status-badge-premium i { width: 16px; height: 16px; }

    .order-price-bold {
        font-size: 1.8rem;
        font-weight: 800;
        color: #FF7E3D;
        letter-spacing: -0.5px;
    }

    .order-actions-row {
        background: rgba(255,255,255,0.01);
        padding: 20px 30px;
        display: flex;
        gap: 15px;
    }

    .btn-action {
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
        transition: 0.3s;
        cursor: pointer;
    }

    .btn-action i { width: 18px; height: 18px; }

    .orange-fill { background: #FF7E3D; color: #fff; border: none; }
    .dark-outline { background: #1f1f21; border: 1px solid #333; color: #fff; }
    .red-outline { background: transparent; border: 1px solid #ef4444; color: #ef4444; }

    .btn-action:hover {
        transform: translateY(-3px);
        filter: brightness(1.1);
    }

    .empty-orders-view {
        background: #111;
        padding: 60px;
        border-radius: 24px;
        text-align: center;
        color: #666;
        border: 1px dashed rgba(255,255,255,0.05);
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();

        const tabs = document.querySelectorAll('.filter-tab');
        const cards = document.querySelectorAll('.order-premium-card');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const filter = tab.dataset.filter;
                
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                cards.forEach(card => {
                    const status = card.dataset.status;
                    if (filter === 'semua' || status === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection
