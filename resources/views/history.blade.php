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
                        {{-- Common Actions --}}
                        <button class="btn-action dark-outline" onclick='openDetailModal(@json($order))'>
                            <i data-lucide="eye"></i> Detail
                        </button>

                        {{-- Upload Proof - Always available for active/non-cancelled orders --}}
                        @if($order->status !== 'Dibatalkan')
                        <button class="btn-action orange-fill" onclick="openUploadModal({{ $order->id }})">
                            <i data-lucide="upload-cloud"></i> Upload Bukti
                        </button>
                        @endif

                        {{-- Status Specific Actions --}}
                        @if($statusSlug == 'selesai')
                            <a href="{{ route('order.invoice', $order->id) }}" class="btn-action dark-outline">
                                <i data-lucide="file-text"></i> Invoice
                            </a>
                            <button class="btn-action dark-outline star-btn" onclick="openReviewModal({{ $order->id }})">
                                <i data-lucide="star" class="icon-yellow"></i> Review
                            </button>
                        @endif

                        {{-- Cancellation - Always available for all non-cancelled statuses --}}
                        @if($order->status !== 'Dibatalkan')
                        <button class="btn-action red-outline" onclick="openCancelModal({{ $order->id }})">
                            <i data-lucide="x" style="width: 14px;"></i> Batalkan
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
    {{-- Detail Modal --}}
    <div id="orderDetailModal" class="detail-modal">
        <div class="modal-content-premium">
            <div class="modal-header-premium">
                <div>
                    <span class="detail-label">ID Pesanan</span>
                    <h3 id="modalOrderId">#ORD-XXXXXX</h3>
                </div>
                <button type="button" class="close-modal-btn" onclick="closeDetailModal()">
                    <i data-lucide="x"></i>
                </button>
            </div>
            
            <div class="modal-body-premium">
                <div class="detail-section">
                    <h4 class="section-title">Informasi Unit</h4>
                    <div class="detail-item">
                        <span class="label">Unit/Trip</span>
                        <span class="value" id="modalUnitName">-</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Kategori</span>
                        <span class="value text-orange" id="modalCategory">-</span>
                    </div>
                </div>

                <div class="detail-section">
                    <h4 class="section-title">Waktu & Pembayaran</h4>
                    <div class="detail-item">
                        <span class="label">Periode Sewa</span>
                        <span class="value" id="modalPeriod">-</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Metode Bayar</span>
                        <span class="value" id="modalPayment">-</span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Total Harga</span>
                        <span class="value fw-bold text-white" id="modalTotalPrice">-</span>
                    </div>
                </div>

                <div class="detail-section">
                    <h4 class="section-title">Status Pesanan</h4>
                    <div class="detail-status-box" id="modalStatusBox">
                        <i data-lucide="info" id="modalStatusIcon"></i>
                        <span id="modalStatusText">-</span>
                    </div>
                    <div id="modalCancelReasonBox" style="display: none; margin-top: 12px; padding: 12px; background: rgba(239, 68, 68, 0.1); border-radius: 10px; border: 1px solid rgba(239, 68, 68, 0.2);">
                        <span class="label" style="display: block; font-size: 0.7rem; color: #ef4444; margin-bottom: 4px; text-transform: uppercase;">Alasan Pembatalan:</span>
                        <p id="modalCancelReasonText" style="font-size: 0.85rem; color: #fff; margin-bottom: 0;"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Upload Proof Modal --}}
    <div id="uploadProofModal" class="cancel-modal">
        <div class="modal-content-small">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 style="margin: 0;">Upload Bukti Bayar</h3>
                <button type="button" class="close-modal-btn" onclick="closeUploadModal()" style="width: 30px; height: 30px;">
                    <i data-lucide="x"></i>
                </button>
            </div>
            <p>Silakan upload foto bukti transfer (JPG/PNG, max 2MB).</p>
            <form id="uploadProofForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="upload-area" id="uploadArea">
                    <input type="file" name="payment_proof" id="proofInput" hidden accept="image/*" required>
                    <div class="upload-placeholder" onclick="document.getElementById('proofInput').click()">
                        <i data-lucide="image" style="width: 32px; height: 32px; margin-bottom: 10px; color: #666;"></i>
                        <span id="uploadFileName">Klik untuk pilih gambar</span>
                    </div>
                </div>
                <div class="modal-actions" style="margin-top: 20px;">
                    <button type="button" class="btn-cancel-modal" onclick="closeUploadModal()">Batal</button>
                    <button type="submit" class="btn-confirm-modal" style="background: #FF7E3D;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Cancellation Modal --}}
    <div id="cancelOrderModal" class="cancel-modal">
        <div class="modal-content-small">
            <h3>Batalkan Pesanan</h3>
            <p>Berikan alasan Anda membatalkan pesanan ini:</p>
            <form id="cancelOrderForm" method="POST">
                @csrf
                <textarea name="reason" placeholder="Contoh: Perubahan rencana, salah pilih unit, dll..." required></textarea>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel-modal" onclick="closeCancelModal()">Kembali</button>
                    <button type="submit" class="btn-confirm-modal">Konfirmasi Batal</button>
                </div>
            </form>
        </div>
    {{-- Review Modal --}}
    <div id="reviewModal" class="cancel-modal">
        <div class="modal-content-small">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 style="margin: 0;">Berikan Ulasan</h3>
                <button type="button" class="close-modal-btn" onclick="closeReviewModal()" style="width: 30px; height: 30px;">
                    <i data-lucide="x"></i>
                </button>
            </div>
            <form id="reviewForm" method="POST">
                @csrf
                <div class="rating-input-wrapper" style="text-align: center; margin-bottom: 20px;">
                    <p style="font-size: 0.85rem; color: #888; margin-bottom: 10px;">Bagaimana pengalaman Anda?</p>
                    <div class="star-rating">
                        @for($i = 5; $i >= 1; $i--)
                            <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" required>
                            <label for="star{{ $i }}"><i data-lucide="star"></i></label>
                        @endfor
                    </div>
                </div>
                <textarea name="comment" placeholder="Tuliskan ulasan Anda mengenai unit dan layanan kami..." style="width: 100%; height: 100px; background: #000; border: 1px solid #333; border-radius: 10px; padding: 12px; color: #fff; font-size: 0.85rem; resize: none; margin-bottom: 20px; outline: none;"></textarea>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel-modal" onclick="closeReviewModal()">Batal</button>
                    <button type="submit" class="btn-confirm-modal" style="background: #fbbf24; color: #000;">Kirim Ulasan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Detail Modal Premium Styling */
    .detail-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.85);
        backdrop-filter: blur(8px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .modal-content-premium {
        background: #111;
        width: 100%;
        max-width: 450px;
        border-radius: 24px;
        border: 1px solid rgba(255,255,255,0.08);
        overflow: hidden;
        animation: modalFadeIn 0.3s ease-out;
    }

    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .modal-header-premium {
        background: rgba(255,255,255,0.03);
        padding: 24px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .detail-label {
        font-size: 0.7rem;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: block;
        margin-bottom: 4px;
    }

    .modal-header-premium h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 800;
        color: #fff;
    }

    .close-modal-btn {
        background: rgba(255,255,255,0.05);
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        color: #888;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .close-modal-btn:hover {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .modal-body-premium {
        padding: 24px;
    }

    .detail-section {
        margin-bottom: 24px;
    }

    .detail-section:last-child {
        margin-bottom: 0;
    }

    .section-title {
        font-size: 0.8rem;
        font-weight: 700;
        color: #555;
        text-transform: uppercase;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .detail-item .label {
        font-size: 0.85rem;
        color: #888;
    }

    .detail-item .value {
        font-size: 0.85rem;
        color: #ddd;
        font-weight: 500;
    }

    .detail-status-box {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .status-box-diproses { background: rgba(255, 126, 61, 0.1); color: #FF7E3D; border: 1px solid rgba(255, 126, 61, 0.2); }
    .status-box-selesai { background: rgba(16, 185, 129, 0.1); color: #10B981; border: 1px solid rgba(16, 185, 129, 0.2); }
    .status-box-dibatalkan { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }
    .status-box-menunggu { background: rgba(59, 130, 246, 0.1); color: #3B82F6; border: 1px solid rgba(59, 130, 246, 0.2); }

    /* Cancellation Modal Styling */
    .cancel-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.8);
        backdrop-filter: blur(4px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .modal-content-small {
        background: #1A1A1A;
        padding: 24px;
        border-radius: 16px;
        width: 100%;
        max-width: 360px;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    }

    .modal-content-small h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 8px;
    }

    .modal-content-small p {
        font-size: 0.85rem;
        color: #888;
        margin-bottom: 20px;
    }

    .modal-content-small textarea {
        width: 100%;
        height: 100px;
        background: #000;
        border: 1px solid #333;
        border-radius: 10px;
        padding: 12px;
        color: #fff;
        font-size: 0.85rem;
        resize: none;
        margin-bottom: 20px;
        outline: none;
    }

    .modal-content-small textarea:focus {
        border-color: #FF7E3D;
    }

    .modal-actions {
        display: flex;
        gap: 12px;
    }

    .btn-cancel-modal {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        background: transparent;
        border: 1px solid #333;
        color: #fff;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
    }

    /* Star Rating Styling */
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        gap: 5px;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        cursor: pointer;
        color: #333;
        transition: 0.2s;
    }

    .star-rating label i {
        width: 32px;
        height: 32px;
    }

    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #fbbf24;
    }

    .star-rating label i {
        fill: currentColor;
    }

    .btn-confirm-modal {
        flex: 2;
        padding: 10px;
        border-radius: 8px;
        background: #ef4444;
        border: none;
        color: #fff;
        font-size: 0.85rem;
        font-weight: 700;
        cursor: pointer;
    }

    /* Upload Area Styling */
    .upload-area {
        background: #000;
        border: 2px dashed #333;
        border-radius: 12px;
        padding: 30px 20px;
        text-align: center;
        cursor: pointer;
        transition: 0.3s;
    }

    .upload-area:hover {
        border-color: #FF7E3D;
        background: rgba(255, 126, 61, 0.05);
    }

    .upload-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        color: #888;
        font-size: 0.85rem;
    }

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

    function openDetailModal(order) {
        const detailModal = document.getElementById('orderDetailModal');
        if (!detailModal) return;

        document.getElementById('modalOrderId').textContent = '#' + order.order_id;
        document.getElementById('modalUnitName').textContent = order.unit_name;
        document.getElementById('modalCategory').textContent = order.category;
        
        let period = order.start_date;
        if (order.end_date) period += ' s/d ' + order.end_date;
        document.getElementById('modalPeriod').textContent = period;
        
        document.getElementById('modalPayment').textContent = order.payment_method || 'Cash';
        document.getElementById('modalTotalPrice').textContent = 'Rp ' + parseInt(order.total_price).toLocaleString('id-ID');
        
        const statusText = document.getElementById('modalStatusText');
        const statusBox = document.getElementById('modalStatusBox');
        const statusIcon = document.getElementById('modalStatusIcon');
        const reasonBox = document.getElementById('modalCancelReasonBox');
        
        statusText.textContent = order.status;
        statusBox.className = 'detail-status-box';
        
        reasonBox.style.display = 'none';

        if (order.status.toLowerCase() === 'diproses') {
            statusBox.classList.add('status-box-diproses');
            statusIcon.setAttribute('data-lucide', 'hourglass');
        } else if (order.status.toLowerCase() === 'selesai') {
            statusBox.classList.add('status-box-selesai');
            statusIcon.setAttribute('data-lucide', 'check-circle');
        } else if (order.status.toLowerCase() === 'dibatalkan') {
            statusBox.classList.add('status-box-dibatalkan');
            statusIcon.setAttribute('data-lucide', 'x-circle');
            if (order.cancellation_reason) {
                reasonBox.style.display = 'block';
                document.getElementById('modalCancelReasonText').textContent = order.cancellation_reason;
            }
        } else {
            statusBox.classList.add('status-box-menunggu');
            statusIcon.setAttribute('data-lucide', 'info');
        }
        
        if (typeof lucide !== 'undefined') lucide.createIcons();
        detailModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeDetailModal() {
        const detailModal = document.getElementById('orderDetailModal');
        if (detailModal) {
            detailModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    function openCancelModal(orderId) {
        const cancelModal = document.getElementById('cancelOrderModal');
        const cancelForm = document.getElementById('cancelOrderForm');
        if (!cancelModal || !cancelForm) return;

        cancelForm.action = `/order/cancel/${orderId}`;
        cancelModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeCancelModal() {
        const cancelModal = document.getElementById('cancelOrderModal');
        if (cancelModal) {
            cancelModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    function openUploadModal(orderId) {
        const uploadModal = document.getElementById('uploadProofModal');
        const uploadForm = document.getElementById('uploadProofForm');
        if (!uploadModal || !uploadForm) return;

        uploadForm.action = `/order/upload-proof/${orderId}`;
        uploadModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeUploadModal() {
        const uploadModal = document.getElementById('uploadProofModal');
        if (uploadModal) {
            uploadModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            document.getElementById('uploadFileName').textContent = 'Klik untuk pilih gambar';
            document.getElementById('uploadProofForm').reset();
        }
    }

    // Handle file input change
    document.getElementById('proofInput')?.addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Klik untuk pilih gambar';
        document.getElementById('uploadFileName').textContent = fileName;
    });

    function openReviewModal(orderId) {
        const reviewModal = document.getElementById('reviewModal');
        const reviewForm = document.getElementById('reviewForm');
        if (!reviewModal || !reviewForm) return;

        reviewForm.action = `/order/review/${orderId}`;
        reviewModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeReviewModal() {
        const reviewModal = document.getElementById('reviewModal');
        if (reviewModal) {
            reviewModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            document.getElementById('reviewForm').reset();
        }
    }

    // Close on outside click
    window.onclick = function(event) {
        const cancelModal = document.getElementById('cancelOrderModal');
        const detailModal = document.getElementById('orderDetailModal');
        const uploadModal = document.getElementById('uploadProofModal');
        const reviewModal = document.getElementById('reviewModal');

        if (event.target == cancelModal) closeCancelModal();
        if (event.target == detailModal) closeDetailModal();
        if (event.target == uploadModal) closeUploadModal();
        if (event.target == reviewModal) closeReviewModal();
    }
</script>
@endsection
