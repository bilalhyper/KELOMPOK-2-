@extends('layouts.app')

@section('title', 'Riwayat Pemesanan')

@section('content')
    <div class="breadcrumbs">
        <a href="/">HOME</a>
        <i data-lucide="chevron-right"></i>
        <span class="breadcrumb-current">RIWAYAT PEMESANAN</span>
    </div>

    <main class="history-main">
        <div class="booking-header-bar">
            <div class="header-content-inner">
                <div class="header-title-area">
                    <i data-lucide="shopping-bag" class="header-icon"></i>
                    <h1>Booking Saya</h1>
                </div>
            </div>
        </div>

        <div class="search-container">
            <i data-lucide="search" style="width: 18px; color: #999;"></i>
            <input type="text" placeholder="Kamu bisa cari berdasarkan Nama Unit atau ID Pesanan">
        </div>

        <div class="order-list" id="orderList">
            <!-- Order 1: Selesai (Trail) -->
            <div class="order-card" data-status="selesai">
                <div class="order-card-header">
                    <div class="store-info">
                        <span class="store-badge">TRAIL</span>
                        <span class="store-name">Trans 19 Adventure</span>
                        <button class="btn-chat"><i data-lucide="message-circle"></i> Chat</button>
                    </div>
                    <div class="order-status-container">
                        <span class="order-status-text">Selesai</span>
                    </div>
                </div>
                <div class="order-card-body">
                    <img src="https://images.unsplash.com/photo-1599819811279-d5ad9cccf838?q=80&w=200&auto=format&fit=crop" class="product-img" alt="Product">
                    <div class="product-details">
                        <div class="product-name">Trail Honda CRF 150 - Sewa 1 Hari</div>
                        <div class="product-variant">Varian: Tanpa Driver | Tanggal: 09/09/2026</div>
                        <div class="product-qty">x1</div>
                        <div class="return-policy">Bebas Pengembalian 7 Hari</div>
                    </div>
                    <div class="product-price-info">
                        <div class="item-price">Rp250.000</div>
                    </div>
                </div>
                <div class="order-card-footer">
                    <div class="total-section">
                        <div class="total-row-main">
                            <span class="total-label"><i data-lucide="shield-check" style="width: 14px; color: #ee4d2d;"></i> Total Pesanan:</span>
                            <span class="total-amount">Rp250.000</span>
                        </div>
                    </div>
                    <div class="action-buttons">
                        <div class="status-note">Pesanan telah dinilai</div>
                        <button class="btn-primary-shopee">Beli Lagi</button>
                        <button class="btn-outline">Tampilkan Rincian Penilaian</button>
                    </div>
                </div>
            </div>

            <!-- Order 2: Sedang Proses (Jeep) -->
            <div class="order-card" data-status="sedang-proses">
                <div class="order-card-header">
                    <div class="store-info">
                        <span class="store-badge">JEEP</span>
                        <span class="store-name">Trans 19 Adventure</span>
                        <button class="btn-chat"><i data-lucide="message-circle"></i> Chat</button>
                    </div>
                    <div class="order-status-container">
                        <span class="order-status-text">Sedang Diproses</span>
                    </div>
                </div>
                <div class="order-card-body">
                    <img src="https://images.unsplash.com/photo-1533560205cf0-0e786b402927?q=80&w=200&auto=format&fit=crop" class="product-img" alt="Product">
                    <div class="product-details">
                        <div class="product-name">Paket Jeep Bromo Sunrise - All-In Private</div>
                        <div class="product-variant">Varian: 1 Unit Jeep | Tanggal: 10/09/2026</div>
                        <div class="product-qty">x1</div>
                    </div>
                    <div class="product-price-info">
                        <div class="item-price">Rp850.000</div>
                    </div>
                </div>
                <div class="order-card-footer">
                    <div class="total-section">
                        <div class="total-row-main">
                            <span class="total-label">Total Pesanan:</span>
                            <span class="total-amount">Rp850.000</span>
                        </div>
                    </div>
                    <div class="action-buttons">
                        <button class="btn-primary-shopee">Hubungi Admin</button>
                        <button class="btn-outline">Lihat Rincian Pesanan</button>
                    </div>
                </div>
            </div>

            <!-- Order 3: Belum Bayar (Trip) -->
            <div class="order-card" data-status="belum-bayar">
                <div class="order-card-header">
                    <div class="store-info">
                        <span class="store-badge">TRIP</span>
                        <span class="store-name">Trans 19 Adventure</span>
                        <button class="btn-chat"><i data-lucide="message-circle"></i> Chat</button>
                    </div>
                    <div class="order-status-container">
                        <span class="order-status-text">Belum Bayar</span>
                    </div>
                </div>
                <div class="order-card-body">
                    <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=200&auto=format&fit=crop" class="product-img" alt="Product">
                    <div class="product-details">
                        <div class="product-name">Trip Eksklusif Kawah Ijen - 2 Hari 1 Malam</div>
                        <div class="product-variant">Varian: Paket Gold (Hotel Incl) | Peserta: 2 Orang</div>
                        <div class="product-qty">x1</div>
                    </div>
                    <div class="product-price-info">
                        <div class="item-price">Rp2.400.000</div>
                    </div>
                </div>
                <div class="order-card-footer">
                    <div class="total-section">
                        <div class="total-row-main">
                            <span class="total-label">Total Pesanan:</span>
                            <span class="total-amount">Rp2.400.000</span>
                        </div>
                    </div>
                    <div class="action-buttons">
                        <button class="btn-primary-shopee" style="background-color: #ee4d2d;">Bayar Sekarang</button>
                        <button class="btn-outline">Ubah Metode Pembayaran</button>
                        <button class="btn-outline">Batalkan Pesanan</button>
                    </div>
                </div>
            </div>

            <!-- Order 4: Dibatalkan (Trail) -->
            <div class="order-card" data-status="dibatalkan">
                <div class="order-card-header">
                    <div class="store-info">
                        <span class="store-badge" style="background-color: #999;">TRAIL</span>
                        <span class="store-name">Trans 19 Adventure</span>
                    </div>
                    <div class="order-status-container">
                        <span class="order-status-text" style="color: #999;">Dibatalkan</span>
                    </div>
                </div>
                <div class="order-card-body" style="opacity: 0.7;">
                    <img src="https://images.unsplash.com/photo-1444491741275-3747c53c99b4?q=80&w=200&auto=format&fit=crop" class="product-img" alt="Product">
                    <div class="product-details">
                        <div class="product-name">Trail Yamaha WR155 - Sewa 2 Hari</div>
                        <div class="product-variant">Varian: Plus Helm & Goggle | Tanggal: 05/09/2026</div>
                        <div class="product-qty">x1</div>
                    </div>
                    <div class="product-price-info">
                        <div class="item-price" style="color: #999;">Rp600.000</div>
                    </div>
                </div>
                <div class="order-card-footer">
                    <div class="total-section">
                        <div class="total-row-main">
                            <span class="total-label">Total Pesanan:</span>
                            <span class="total-amount" style="color: #999;">Rp600.000</span>
                        </div>
                    </div>
                    <div class="action-buttons">
                        <button class="btn-primary-shopee">Beli Lagi</button>
                        <button class="btn-outline">Rincian Pembatalan</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div id="emptyState" style="display: none; text-align: center; padding: 8rem 0; background: white;">
            <img src="https://deo.shopeemobile.com/shopee/shopee-pcmall-live-sg/assets/5fafbb92339316b51437.png" alt="Empty" style="width: 100px; margin-bottom: 1rem;">
            <p style="color: rgba(0,0,0,.8); font-size: 1.1rem;">Belum ada pesanan</p>
        </div>

    </main>
@endsection

@section('styles')
    <style>
        .history-main {
            max-width: 1200px;
            margin: 0 auto;
            padding-bottom: 5rem;
        }

        /* Booking Header Bar */
        .booking-header-bar {
            background: white;
            margin-bottom: 2rem;
            position: sticky;
            top: 70px;
            z-index: 40;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        .header-content-inner {
            display: flex;
            flex-direction: column;
        }

        .header-title-area {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 1.5rem 2rem;
            background: #fbfbfb;
            border-bottom: 1px solid #f0f0f0;
        }

        .header-title-area h1 {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1a1a1a;
            margin: 0;
        }

        .header-icon {
            width: 24px;
            height: 24px;
            color: #ee4d2d;
        }

        /* Search Bar */
        .search-container {
            background: #eaeaea;
            padding: 0.7rem 1rem;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .search-container input {
            border: none;
            background: transparent;
            flex: 1;
            outline: none;
            font-size: 0.95rem;
            color: #333;
        }

        /* Order List */
        .order-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .order-card {
            background: white;
            border-radius: 2px;
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.05);
            overflow: hidden;
        }

        .order-card-header {
            padding: 0.8rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(0,0,0,.09);
        }

        .store-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            color: #1a1a1a;
        }

        .store-badge {
            background: #ee4d2d;
            color: white;
            font-size: 0.7rem;
            padding: 1px 4px;
            border-radius: 2px;
        }

        .order-status-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .order-status-text {
            color: #ee4d2d;
            font-size: 0.9rem;
            text-transform: uppercase;
            font-weight: 500;
        }

        .btn-chat {
            display: flex;
            align-items: center;
            gap: 5px;
            background: #ee4d2d;
            color: white;
            border: none;
            padding: 4px 10px;
            border-radius: 2px;
            font-size: 0.75rem;
            cursor: pointer;
            margin-left: 10px;
        }

        .btn-chat i {
            width: 14px;
            height: 14px;
        }

        .order-card-body {
            padding: 1rem 1.5rem;
            display: flex;
            gap: 12px;
            border-bottom: 1px solid rgba(0,0,0,.05);
            cursor: pointer;
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border: 1px solid #efefef;
        }

        .product-details {
            flex: 1;
        }

        .product-name {
            font-size: 1rem;
            color: rgba(0,0,0,.87);
            margin-bottom: 0.3rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-variant {
            color: rgba(0,0,0,.54);
            font-size: 0.85rem;
            margin-bottom: 0.3rem;
        }

        .return-policy {
            display: inline-block;
            border: 1px solid #ee4d2d;
            color: #ee4d2d;
            padding: 1px 4px;
            font-size: 0.7rem;
            border-radius: 2px;
            margin-top: 5px;
        }

        .product-qty {
            color: rgba(0,0,0,.87);
            font-size: 0.85rem;
        }

        .product-price-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-end;
        }

        .item-price {
            color: #ee4d2d;
            font-weight: 400;
        }

        .order-card-footer {
            padding: 1.5rem;
            background: #fffefb;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .total-label {
            font-size: 0.9rem;
            color: rgba(0,0,0,.8);
        }

        .total-amount {
            color: #ee4d2d;
            font-size: 1.5rem;
            font-weight: 500;
        }

        .status-note {
            font-size: 0.85rem;
            color: rgba(0,0,0,.54);
            margin-right: auto;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-primary-shopee {
            background-color: #ee4d2d;
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 2px;
            cursor: pointer;
            min-width: 150px;
            font-size: 0.9rem;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid rgba(0,0,0,.09);
            color: #555;
            padding: 0.6rem 1.5rem;
            border-radius: 2px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-outline:hover {
            background-color: rgba(0,0,0,.02);
        }

        @media (max-width: 768px) {
            .order-tabs-container { top: 60px; }
            .tab-item { min-width: 100px; padding: 1rem 0; font-size: 0.9rem; }
            .order-card-body { flex-direction: column; }
            .product-img { width: 100%; height: 200px; }
            .product-price-info { align-items: flex-start; margin-top: 10px; }
            .action-buttons { flex-direction: column; }
            .btn-primary-shopee, .btn-outline { width: 100%; }
        }
    </style>
@endsection

@section('scripts')
    <script>
        // Tab filtering removed as requested
    </script>
@endsection
