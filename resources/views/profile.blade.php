@extends('layouts.app')

@section('title', 'Profil Saya - Trans19 Adventure')

@section('content')
<div class="profile-page-wrapper">
    {{-- Header Section - Exact match to image --}}
    <header class="profile-header-new">
        <div class="container">
            <div class="header-content-new">
                <div class="avatar-cell">
                    <div class="avatar-ring">
                        <div class="avatar-main">
                            @auth
                                <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', Auth::user()->name)[1] ?? '', 0, 1)) }}</span>
                            @else
                                <span>JD</span>
                            @endauth
                        </div>
                        <div class="avatar-sub-icon">
                            <i data-lucide="camera"></i>
                        </div>
                    </div>
                </div>
                <div class="info-cell">
                    <h1 class="user-title-new">{{ Auth::user()->name ?? 'John Doe' }}</h1>
                    <p class="user-email-new">{{ Auth::user()->email ?? 'john.doe@email.com' }}</p>
                    
                    <div class="premium-badge-new">
                        <i data-lucide="star" class="star-fill"></i>
                        <span>Member Premium</span>
                    </div>

                    <div class="stats-row-new">
                        <div class="stat-item-new">
                            <span class="stat-num">15</span>
                            <span class="stat-desc">Total Pesanan</span>
                        </div>
                        <div class="stat-item-new">
                            <span class="stat-num">12</span>
                            <span class="stat-desc">Selesai</span>
                        </div>
                        <div class="stat-item-new">
                            <div class="rating-flex">
                                <i data-lucide="star" class="star-rating"></i>
                                <span class="stat-num">4.9</span>
                            </div>
                            <span class="stat-desc">Rating</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Dashboard Main Area --}}
    <main class="dashboard-area-new">
        <div class="container">
            <div class="dashboard-layout-new">
                {{-- Sidebar --}}
                <aside class="sidebar-new">
                    <div class="sidebar-menu-wrapper">
                        <a href="#" class="sidebar-box active">
                            <span>Dashboard</span>
                        </a>
                        <a href="/history" class="sidebar-box">
                            <span>Riwayat Pesanan</span>
                        </a>
                        <a href="#" class="sidebar-box">
                            <span>Profil Saya</span>
                        </a>
                        
                        <form action="{{ route('logout') }}" method="POST" class="logout-form-new">
                            @csrf
                            <button type="submit" class="sidebar-box logout-box">
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </aside>

                {{-- Content --}}
                <div class="content-panel-new">
                    <h2 class="section-heading-new">Dashboard</h2>
                    <p class="section-welcome-new">Selamat datang kembali, {{ explode(' ', Auth::user()->name ?? 'John')[0] }}!</p>

                    <div class="cards-grid-new">
                        <div class="dash-item-new">
                            <div class="icon-wrap-new orange">
                                📦
                            </div>
                            <div class="text-wrap-new">
                                <span class="label-new">Pesanan Aktif</span>
                                <span class="val-new">3</span>
                            </div>
                        </div>
                        <div class="dash-item-new">
                            <div class="icon-wrap-new blue">
                                ⏳
                            </div>
                            <div class="text-wrap-new">
                                <span class="label-new">Menunggu</span>
                                <span class="val-new">1</span>
                            </div>
                        </div>
                        <div class="dash-item-new">
                            <div class="icon-wrap-new green">
                                ✅
                            </div>
                            <div class="text-wrap-new">
                                <span class="label-new">Berhasil</span>
                                <span class="val-new">12</span>
                            </div>
                        </div>
                        <div class="dash-item-new">
                            <div class="icon-wrap-new yellow">
                                💰
                            </div>
                            <div class="text-wrap-new">
                                <span class="label-new">Total Saldo</span>
                                <span class="val-new">Rp 1.250k</span>
                            </div>
                        </div>
                    </div>

                    {{-- Pesanan Terbaru Section --}}
                    <div class="recent-orders-section">
                        <h3 class="section-subheading-new">
                            📋 Pesanan Terbaru
                        </h3>
                        
                        <div class="order-card-new active-order">
                            <div class="order-info-new">
                                <h4 class="order-unit-name">CRF 150L</h4>
                                <p class="order-meta">2 Mei 2024 - 5 Mei 2024 • ID: TRN1900419</p>
                                <span class="order-price-new">Rp 1.450.000</span>
                            </div>
                            <div class="order-actions-new">
                                <span class="status-tag processing">Diproses</span>
                                <a href="#" class="btn-detail-order detail-orange">Lihat Detail</a>
                            </div>
                        </div>

                        <div class="order-card-new">
                            <div class="order-info-new">
                                <h4 class="order-unit-name">CRF 150L</h4>
                                <p class="order-meta">15 Apr 2024 - 17 Apr 2024 • ID: TRN1900008</p>
                                <span class="order-price-new">Rp 750.000</span>
                            </div>
                            <div class="order-actions-new">
                                <span class="status-tag completed">Selesai</span>
                                <a href="#" class="btn-detail-order detail-gray">Lihat Detail</a>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Actions Section --}}
                    <div class="quick-actions-section">
                        <h3 class="section-subheading-new">
                            🎯 Quick Actions
                        </h3>
                        <div class="actions-grid-new">
                            <a href="/unit-rental?filter=trail" class="action-btn-new orange">
                                🏍️ Rental Trail
                            </a>
                            <a href="/unit-rental?filter=jeep" class="action-btn-new orange">
                                🚙 Rental Jeep
                            </a>
                            <a href="/paket-trip" class="action-btn-new gray">
                                🎒 Paket Wisata
                            </a>
                            <a href="/history" class="action-btn-new gray">
                                📦 Lihat Semua Pesanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

@section('styles')
<style>
    /* Reset & Base */
    .profile-page-wrapper {
        background-color: #0A0A0A;
        min-height: 100vh;
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Header Styling */
    .profile-header-new {
        background-color: #111;
        padding: 80px 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .header-content-new {
        display: flex;
        align-items: center;
        gap: 60px;
    }

    .avatar-ring {
        position: relative;
        width: 200px;
        height: 200px;
    }

    .avatar-main {
        width: 100%;
        height: 100%;
        background: #FF7E3D;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 5rem;
        font-weight: 800;
        color: #fff;
        box-shadow: 0 15px 50px rgba(255, 126, 61, 0.4);
    }

    .avatar-sub-icon {
        position: absolute;
        bottom: 10px;
        right: 15px;
        background: #111;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #333;
        color: #888;
    }

    .user-title-new {
        font-size: 3.5rem;
        font-weight: 900;
        margin-bottom: 5px;
        letter-spacing: -1px;
    }

    .user-email-new {
        color: #888;
        font-size: 1.2rem;
        margin-bottom: 25px;
    }

    .premium-badge-new {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        padding: 8px 20px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        border: 1px solid rgba(16, 185, 129, 0.2);
        margin-bottom: 35px;
    }

    .star-fill {
        fill: #10b981;
        width: 18px;
        height: 18px;
    }

    .stats-row-new {
        display: flex;
        gap: 60px;
    }

    .stat-item-new {
        text-align: center;
    }

    .stat-num {
        display: block;
        font-size: 2.2rem;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 8px;
    }

    .stat-desc {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
    }

    .rating-flex {
        display: flex;
        align-items: center;
        gap: 10px;
        justify-content: center;
    }

    .star-rating {
        color: #fbbf24;
        fill: #fbbf24;
        width: 28px;
        height: 28px;
    }

    /* Dashboard Layout */
    .dashboard-area-new {
        padding: 60px 0;
        background: #0A0A0A;
    }

    .dashboard-layout-new {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 40px;
    }

    .sidebar-menu-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .sidebar-box {
        background: #1a1a1b;
        border: 1px solid #333;
        border-radius: 12px;
        padding: 25px 30px;
        color: #fff;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.4rem;
        transition: 0.3s;
        display: block;
        width: 100%;
        text-align: left;
    }
    
    .sidebar-box:hover {
        background: #252526;
        border-color: #444;
    }
    
    .sidebar-box.active {
        background: #1a1a1b;
        border-color: #444;
    }
    
    .logout-form-new {
        margin-top: 10px;
    }
    
    .logout-box {
        background: #1a1a1b;
        border-color: #FF7E3D;
        color: #FF7E3D;
        cursor: pointer;
    }
    
    .logout-box:hover {
        background: rgba(255, 126, 61, 0.05);
        border-color: #FF8E4D;
    }

    /* Content Area */
    .section-heading-new {
        font-size: 2.8rem;
        font-weight: 900;
        margin-bottom: 5px;
    }

    .section-welcome-new {
        color: #666;
        font-size: 1.2rem;
        margin-bottom: 40px;
    }

    .cards-grid-new {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }

    .dash-item-new {
        background: #1a1a1b;
        padding: 30px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 25px;
        border: 1px solid #333;
        transition: 0.3s;
    }

    .dash-item-new:hover {
        transform: translateY(-8px);
        background: #111;
        border-color: rgba(255,255,255,0.1);
    }

    .icon-wrap-new {
        width: 70px;
        height: 70px;
        background: #000;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        box-shadow: inset 0 0 20px rgba(255,255,255,0.03);
    }

    .label-new {
        display: block;
        color: #666;
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .val-new {
        font-size: 2rem;
        font-weight: 900;
    }

    /* Dashboard Content Additions */
    .section-subheading-new {
        font-size: 1.8rem;
        font-weight: 800;
        margin: 40px 0 20px 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .order-card-new {
        background: #1a1a1b;
        border: 1px solid #333;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.3s;
    }

    .order-card-new.active-order {
        border-color: #FF7E3D;
        box-shadow: 0 0 20px rgba(255, 126, 61, 0.05);
    }

    .order-unit-name {
        font-size: 1.6rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .order-meta {
        color: #888;
        font-size: 1rem;
        margin-bottom: 15px;
    }

    .order-price-new {
        font-size: 1.6rem;
        font-weight: 800;
        color: #FF7E3D;
    }

    .order-actions-new {
        text-align: right;
        display: flex;
        flex-direction: column;
        gap: 20px;
        align-items: flex-end;
    }

    .status-tag {
        padding: 8px 25px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .status-tag.processing {
        background: rgba(251, 191, 36, 0.1);
        color: #FBBF24;
        border: 1px solid #FBBF24;
    }

    .status-tag.completed {
        background: rgba(16, 185, 129, 0.1);
        color: #10B981;
        border: 1px solid #10B981;
    }

    .btn-detail-order {
        padding: 12px 35px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1rem;
        transition: 0.3s;
    }

    .btn-detail-order.detail-orange {
        background: #FF7E3D;
        color: #fff;
    }

    .btn-detail-order.detail-gray {
        background: #252526;
        color: #fff;
        border: 1px solid #333;
    }

    /* Quick Actions */
    .quick-actions-section {
        background: #0a0a0b;
        border-radius: 20px;
        padding: 40px;
        margin-top: 40px;
        border: 1px solid rgba(255,255,255,0.03);
    }

    .actions-grid-new {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .action-btn-new {
        flex: 1;
        min-width: 200px;
        padding: 20px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        text-align: center;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        font-size: 1.1rem;
    }

    .action-btn-new.orange {
        background: #FF7E3D;
        color: #fff;
    }

    .action-btn-new.gray {
        background: #1a1a1b;
        color: #fff;
        border: 1px solid #333;
    }

    .action-btn-new:hover {
        transform: translateY(-5px);
        filter: brightness(1.1);
    }

    @media (max-width: 1024px) {
        .dashboard-layout-new { grid-template-columns: 1fr; }
        .header-content-new { flex-direction: column; text-align: center; gap: 40px; }
        .stats-row-new { justify-content: center; }
        .order-card-new { flex-direction: column; text-align: center; }
        .order-actions-new { align-items: center; margin-top: 20px; }
        .actions-grid-new { flex-direction: column; }
    }

    @media (max-width: 768px) {
        .cards-grid-new { grid-template-columns: 1fr; }
        .user-title-new { font-size: 2.5rem; }
    }
</style>
@endsection
