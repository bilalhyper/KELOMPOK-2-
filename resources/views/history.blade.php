@extends('layouts.app')

@section('title', 'Riwayat Pemesanan')

@section('content')
    <div class="breadcrumbs">
        <a href="/">HOME</a>
        <i data-lucide="chevron-right"></i>
        <span class="breadcrumb-current">BOOKING HISTORY</span>
    </div>

    <main class="history-main">
        <div class="history-header">
            <div class="header-glass">
                <div class="header-left">
                    <h1 class="header-title">Riwayat Booking</h1>
                    <p class="header-subtitle">Pantau dan kelola jadwal petualanganmu di satu tempat.</p>
                </div>
                <div class="search-box-premium">
                    <i data-lucide="search"></i>
                    <input type="text" placeholder="Cari ID Pesanan atau Nama Unit..." id="historySearch">
                </div>
            </div>
        </div>

        <div class="order-list-container">
            <!-- Order Card 1 (Active/Processing) -->
            <div class="order-glass-card" data-status="processing">
                <div class="card-glow"></div>
                <div class="card-header">
                    <div class="header-main-info">
                        <div class="category-tag trail">TRAIL RENTAL</div>
                        <span class="order-id">ID: #TR19-092501</span>
                    </div>
                    <div class="status-badge processing">
                        <span class="dot pulse"></span>
                        Sedang Diproses
                    </div>
                </div>
                <div class="card-content">
                    <div class="item-visual">
                        <img src="https://images.unsplash.com/photo-1599819811279-d5ad9cccf838?q=80&w=300&auto=format&fit=crop" alt="Honda CRF 150">
                    </div>
                    <div class="item-text">
                        <h3 class="unit-name">Trail Honda CRF 150 - Adventure Pack</h3>
                        <div class="meta-info">
                            <span class="meta-item"><i data-lucide="calendar"></i> 09 Sep 2026</span>
                            <span class="meta-item"><i data-lucide="clock"></i> 1 Hari Sewa</span>
                            <span class="meta-item"><i data-lucide="user"></i> Tanpa Driver</span>
                        </div>
                    </div>
                    <div class="item-pricing">
                        <span class="price-label">Total Pembayaran</span>
                        <span class="price-value">Rp250.000</span>
                    </div>
                </div>
                <div class="card-actions">
                    <p class="footnote">Pesanan Anda sedang dalam verifikasi admin.</p>
                    <div class="button-group">
                        <button class="btn-secondary-glass"><i data-lucide="file-text"></i> Rincian</button>
                        <button class="btn-primary-gradient">Hubungi Admin</button>
                    </div>
                </div>
            </div>

            <!-- Order Card 2 (Completed) -->
            <div class="order-glass-card" data-status="completed">
                <div class="card-header">
                    <div class="header-main-info">
                        <div class="category-tag jeep">JEEP BROMO</div>
                        <span class="order-id">ID: #TR19-083042</span>
                    </div>
                    <div class="status-badge completed">
                        <span class="dot"></span>
                        Selesai
                    </div>
                </div>
                <div class="card-content">
                    <div class="item-visual">
                        <img src="https://images.unsplash.com/photo-1533560205cf0-0e786b402927?q=80&w=300&auto=format&fit=crop" alt="Jeep Bromo">
                    </div>
                    <div class="item-text">
                        <h3 class="unit-name">Paket Jeep Bromo Sunrise - Private Tour</h3>
                        <div class="meta-info">
                            <span class="meta-item"><i data-lucide="calendar"></i> 30 Agt 2026</span>
                            <span class="meta-item"><i data-lucide="map-pin"></i> Penjemputan Malkot</span>
                        </div>
                    </div>
                    <div class="item-pricing">
                        <span class="price-label">Telah Dibayar</span>
                        <span class="price-value">Rp850.000</span>
                    </div>
                </div>
                <div class="card-actions">
                    <p class="footnote">Terima kasih telah berpetualang bersama kami!</p>
                    <div class="button-group">
                        <button class="btn-secondary-glass">Beri Penilaian</button>
                        <button class="btn-outline-white">Booking Lagi</button>
                    </div>
                </div>
            </div>

            <!-- Order Card 3 (Unpaid) -->
            <div class="order-glass-card" data-status="unpaid">
                <div class="card-header">
                    <div class="header-main-info">
                        <div class="category-tag trip">PAKET TRIP</div>
                        <span class="order-id">ID: #TR19-091588</span>
                    </div>
                    <div class="status-badge unpaid">
                        <span class="dot pulse-red"></span>
                        Menunggu Pembayaran
                    </div>
                </div>
                <div class="card-content">
                    <div class="item-visual">
                        <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=300&auto=format&fit=crop" alt="Kawah Ijen">
                    </div>
                    <div class="item-text">
                        <h3 class="unit-name">Eksplorasi Kawah Ijen - 2D1N Experience</h3>
                        <div class="meta-info">
                            <span class="meta-item"><i data-lucide="calendar"></i> 15 Sep 2026</span>
                            <span class="meta-item"><i data-lucide="users"></i> 2 Peserta</span>
                        </div>
                    </div>
                    <div class="item-pricing">
                        <span class="price-label">Sisa Tagihan</span>
                        <span class="price-value underline">Rp2.400.000</span>
                    </div>
                </div>
                <div class="card-actions warning">
                    <p class="footnote warning-text"><i data-lucide="alert-circle" style="width:14px"></i> Selesaikan pembayaran sebelum hari H untuk mengamankan slot.</p>
                    <div class="button-group">
                        <button class="btn-danger-glass">Batalkan</button>
                        <button class="btn-primary-gradient">Bayar Sekarang</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State (Hidden) -->
        <div class="empty-state-modern" style="display: none;">
            <div class="empty-icon-box">
                <i data-lucide="package-search"></i>
            </div>
            <h2>Belum ada riwayat booking</h2>
            <p>Jelajahi unit kami dan mulai petualanganmu hari ini!</p>
            <a href="/#products-section" class="btn-primary-gradient">Mulai Cari Unit</a>
        </div>
    </main>
@endsection

@section('styles')
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.4);
            --primary-gradient: linear-gradient(135deg, #FF8C00 0%, #F15A24 100%);
            --dark-surface: #0e0e11;
            --text-primary: #1a1a1a;
            --text-secondary: #666;
            --processing-color: #f1c40f;
            --completed-color: #2ecc71;
            --unpaid-color: #e74c3c;
        }

        .history-main {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 5% 6rem 5%;
        }

        /* Header Styles */
        .history-header {
            margin-bottom: 3rem;
        }

        .header-glass {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .header-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .header-subtitle {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .search-box-premium {
            background: white;
            border: 1px solid #eee;
            border-radius: 16px;
            display: flex;
            align-items: center;
            padding: 0 1.2rem;
            width: 350px;
            height: 54px;
            transition: all 0.3s ease;
        }

        .search-box-premium:focus-within {
            border-color: #FF8BA7;
            box-shadow: 0 0 0 4px rgba(255, 139, 167, 0.1);
        }

        .search-box-premium i {
            color: #999;
            width: 20px;
            margin-right: 12px;
        }

        .search-box-premium input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 0.95rem;
            color: var(--text-primary);
        }

        /* Order Cards */
        .order-list-container {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .order-glass-card {
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .order-glass-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            border-color: #e0e0e0;
        }

        .card-header {
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f5f5f5;
        }

        .header-main-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .category-tag {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.5px;
        }

        .category-tag.trail { background: #E3F2FD; color: #1976D2; }
        .category-tag.jeep { background: #FFF3E0; color: #F57C00; }
        .category-tag.trip { background: #E0F2F1; color: #00796B; }

        .order-id {
            font-family: 'Outfit', sans-serif;
            font-size: 0.85rem;
            color: #999;
            font-weight: 600;
        }

        .status-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 50px;
        }

        .status-badge.processing { background: #FEF9E7; color: #D4AC0D; }
        .status-badge.completed { background: #EBFAF2; color: #27AE60; }
        .status-badge.unpaid { background: #FDEDEC; color: #C0392B; }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
        }

        .pulse { animation: pulseAnim 2s infinite; }
        .pulse-red { animation: pulseRedAnim 2s infinite; }

        @keyframes pulseAnim {
            0% { box-shadow: 0 0 0 0 rgba(212, 172, 13, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(212, 172, 13, 0); }
            100% { box-shadow: 0 0 0 0 rgba(212, 172, 13, 0); }
        }

        @keyframes pulseRedAnim {
            0% { box-shadow: 0 0 0 0 rgba(192, 57, 43, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(192, 57, 43, 0); }
            100% { box-shadow: 0 0 0 0 rgba(192, 57, 43, 0); }
        }

        .card-content {
            padding: 2rem;
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .item-visual {
            width: 140px;
            height: 100px;
            border-radius: 16px;
            overflow: hidden;
            flex-shrink: 0;
            background: #fcfcfd;
        }

        .item-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-text {
            flex: 1;
        }

        .unit-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.8rem;
        }

        .meta-info {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .meta-item i {
            width: 16px;
            height: 16px;
            color: #999;
        }

        .item-pricing {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            min-width: 180px;
        }

        .price-label {
            font-size: 0.8rem;
            color: #999;
            margin-bottom: 4px;
        }

        .price-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-primary);
        }

        .price-value.underline {
            color: #C0392B;
        }

        .card-actions {
            padding: 1.2rem 2rem;
            background: #fbfbfb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f0f0f0;
        }

        .footnote {
            font-size: 0.85rem;
            color: #888;
        }

        .warning-text {
            color: #C0392B;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .button-group {
            display: flex;
            gap: 12px;
        }

        /* Buttons */
        .btn-primary-gradient {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 15px rgba(241, 90, 36, 0.3);
        }

        .btn-primary-gradient:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 25px rgba(241, 90, 36, 0.4);
        }

        .btn-secondary-glass {
            background: rgba(0,0,0,0.04);
            color: #333;
            border: 1px solid rgba(0,0,0,0.05);
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-secondary-glass:hover {
            background: rgba(0,0,0,0.08);
        }

        .btn-outline-white {
            background: transparent;
            color: #333;
            border: 1px solid #ddd;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-outline-white:hover {
            border-color: #333;
            background: rgba(0,0,0,0.02);
        }

        .btn-danger-glass {
            background: transparent;
            color: #C0392B;
            border: 1px solid #FFEBEE;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-danger-glass:hover {
            background: #FFF5F5;
            border-color: #C0392B;
        }

        /* Mobile Adjustments */
        @media (max-width: 850px) {
            .header-glass {
                flex-direction: column;
                text-align: center;
                gap: 1.5rem;
            }
            .search-box-premium {
                width: 100%;
            }
            .card-content {
                flex-direction: column;
                text-align: center;
            }
            .item-pricing {
                align-items: center;
            }
            .card-actions {
                flex-direction: column;
                gap: 1rem;
            }
            .footnote {
                text-align: center;
            }
            .button-group {
                width: 100%;
            }
            .button-group button {
                flex: 1;
            }
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            
            // Basic search functionality
            const searchInput = document.getElementById('historySearch');
            const cards = document.querySelectorAll('.order-glass-card');
            
            searchInput.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase();
                cards.forEach(card => {
                    const text = card.textContent.toLowerCase();
                    if (text.includes(term)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endsection
