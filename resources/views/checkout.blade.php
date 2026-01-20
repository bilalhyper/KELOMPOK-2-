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
                        <label for="name">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <i data-lucide="user"></i>
                            <input type="text" id="name" name="name" placeholder="Masukkan nama sesuai KTP" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Nomor HP / WhatsApp</label>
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
                            <i data-lucide="arrow-right"></i>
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
            grid-template-columns: 1fr 1.5fr;
            gap: 3rem;
            align-items: flex-start;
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
            font-size: 1.5rem;
            font-weight: 800;
            color: #1a1a1a;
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
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .category-badge {
            display: inline-block;
            background: #f3f0ff;
            color: #5840d4;
            padding: 4px 12px;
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
            margin-top: 0.5rem;
            color: #1a1a1a;
            font-weight: 800;
            font-size: 1.1rem;
        }

        .total-value {
            color: #ee4d2d;
            font-size: 1.5rem;
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .card-subtitle {
            color: #666;
            margin-top: -1.5rem;
            margin-bottom: 3rem;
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
            font-size: 0.95rem;
            color: #333;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 1.2rem;
            width: 20px;
            height: 20px;
            color: #999;
            transition: 0.3s;
        }

        .input-wrapper input, 
        .input-wrapper textarea {
            width: 100%;
            padding: 1.2rem 1.2rem 1.2rem 3.2rem;
            background: #f9f9fb;
            border: 2px solid transparent;
            border-radius: 16px;
            font-family: inherit;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
        }

        .input-wrapper textarea {
            padding-top: 1.2rem;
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
            background: #5840d4;
            color: white;
            border: none;
            padding: 1.5rem ;
            border-radius: 16px;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            width: 100%;
        }

        .submit-booking-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(88, 64, 212, 0.3);
            background: #4a34b8;
        }

        .submit-booking-btn i {
            transition: 0.3s;
        }

        .submit-booking-btn:hover i {
            transform: translateX(5px);
        }

        @media (max-width: 992px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            .order-summary-card {
                position: static;
                order: 2;
            }
            .form-card {
                order: 1;
            }
        }
    </style>
@endsection
