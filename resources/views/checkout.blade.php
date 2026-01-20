@extends('layouts.app')

@section('title', 'Konfirmasi Pemesanan')

@section('content')
    <div class="breadcrumbs">
        <a href="/">HOME</a>
        <i data-lucide="chevron-right"></i>
        <span class="breadcrumb-current">KONFIRMASI PEMESANAN</span>
    </div>

    <main class="checkout-wrapper">
        <div class="checkout-grid">
            <!-- Left side: Order Summary Card -->
            <div class="order-summary-card">
                <h2 class="card-title">Ringkasan Pesanan</h2>
                <div class="product-preview">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="preview-img">
                    <div class="preview-info">
                        <h3>{{ $product['name'] }}</h3>
                        <span class="category-badge">{{ strtoupper($product['category']) }}</span>
                    </div>
                </div>

                <div class="billing-details">
                    <div class="billing-row">
                        <span>Tipe Jadwal</span>
                        <span class="value">{{ ucfirst($type) }}</span>
                    </div>
                    <div class="billing-row">
                        <span>Harga Sewa</span>
                        <span class="value">Rp{{ number_format($price, 0, ',', '.') }}</span>
                    </div>
                    <div class="billing-row">
                        <span>Biaya Layanan</span>
                        <span class="value">Rp0</span>
                    </div>
                    <div class="divider"></div>
                    <div class="billing-row total">
                        <span>Total Bayar</span>
                        <span class="total-value">Rp{{ number_format($price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Right side: Customer Data Form -->
            <div class="form-card">
                <h2 class="card-title">Data Diri Pemesan</h2>
                <p class="card-subtitle">Silakan isi data diri Anda untuk melanjutkan proses pemesanan.</p>

                <form action="/history" method="GET" class="checkout-form">
                    <div class="form-group">
                        <div class="input-wrapper">
                            <i data-lucide="user"></i>
                            <input type="text" id="name" name="name" placeholder="Masukkan nama sesuai KTP" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Nomor HP/WhatsApp</label>
                        <div class="input-wrapper">
                            <i data-lucide="phone"></i>
                            <input type="tel" id="phone" name="phone" placeholder="Contoh: 081234567890" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Alamat Lengkap</label>
                        <div class="input-wrapper textarea-wrapper">
                            <i data-lucide="map-pin"></i>
                            <textarea id="address" name="address" placeholder="Masukkan alamat lengkap pengiriman/jemput" rows="4" required></textarea>
                        </div>
                    </div>

                    <div class="form-footer">
                        <p class="privacy-note">
                            <i data-lucide="shield-check"></i>
                            Data Anda aman dan tidak akan disebarluaskan.
                        </p>
                        <button type="submit" class="submit-booking-btn">
                            KONFIRMASI PEMESANAN
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection

@section('styles')
    <style>
        .checkout-wrapper {
            padding: 2rem 0 6rem 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            align-items: flex-start;
            border-left: none;
            position: relative;
        }

        .checkout-grid::after {
            content: '';
            position: absolute;
            left: 50%;
            top: 2rem;
            bottom: 2rem;
            width: 2px;
            background-color: #d1d1d1;
        }

        /* Order Summary Card */
        .order-summary-card {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            position: sticky;
            top: 100px;
        }

        .card-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 2rem;
            letter-spacing: -0.5px;
        }

        .product-preview {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .preview-img {
            width: 100px;
            height: 100px;
            border-radius: 16px;
            object-fit: cover;
            background: #f5f5f5;
        }

        .preview-info h3 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #000;
            text-transform: uppercase;
        }

        .category-badge {
            display: inline-block;
            background: #d1d1d1;
            color: #333;
            padding: 4px 16px;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .billing-details {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .billing-row {
            display: flex;
            justify-content: space-between;
            color: #666;
            font-size: 0.95rem;
        }

        .billing-row .value {
            color: #1a1a1a;
            font-weight: 600;
        }

        .divider {
            height: 1px;
            background: #eee;
            margin: 1rem 0;
        }

        .billing-row.total {
            margin-top: 1rem;
            color: #000;
            font-weight: 800;
            font-size: 2rem;
        }

        .total-value {
            color: #000;
            font-size: 2.2rem;
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .card-subtitle {
            font-size: 0.9rem;
            color: #999;
            margin-top: -1.5rem;
            margin-bottom: 4rem;
        }

        .checkout-form {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .form-group label {
            font-weight: 700;
            font-size: 1.1rem;
            color: #0A424D;
            margin-bottom: 0.5rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: -3rem;
            width: 28px;
            height: 28px;
            color: #000;
        }

        .input-wrapper input, 
        .input-wrapper textarea {
            width: 100%;
            padding: 1.2rem 2rem;
            background: #E8EDEF;
            border: none;
            border-radius: 20px;
            font-family: inherit;
            font-size: 1rem;
            outline: none;
            color: #666;
        }

        .input-wrapper textarea {
            padding-top: 1.5rem;
            border-radius: 25px;
            height: 120px;
            resize: none;
        }

        .textarea-wrapper i {
            top: 1.2rem;
        }

        .input-wrapper input:focus,
        .input-wrapper textarea:focus {
            background: white;
            border-color: #5840d4;
            box-shadow: 0 0 15px rgba(88, 64, 212, 0.1);
        }

        .input-wrapper input:focus + i,
        .input-wrapper textarea:focus + i {
            color: #5840d4;
        }

        .form-footer {
            margin-top: 2rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .privacy-note {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #7f8c8d;
        }

        .privacy-note i {
            width: 16px;
            color: #27ae60;
        }

        .submit-booking-btn {
            background: #0A424D;
            color: white;
            border: none;
            padding: 1.5rem;
            border-radius: 16px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: 0.3s ease;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-booking-btn:hover {
            filter: brightness(1.2);
            transform: translateY(-2px);
        }

        .submit-booking-btn i {
            display: none;
        }

        @media (max-width: 992px) {
            .checkout-grid::after { display: none; }
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            .order-summary-card { padding: 1.5rem; }
            .form-card { padding: 1.5rem; }
            .input-wrapper i { display: none; }
        }
    </style>
@endsection
