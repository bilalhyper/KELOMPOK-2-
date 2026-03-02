@extends('layouts.app')

@section('title', 'Pemesanan - Trans19 Adventure')

@section('content')
    <main class="booking-page">
        <div class="container">
            {{-- Breadcrumbs - Moved outside main layout for left alignment and 'unboxed' look --}}
            <div class="breadcrumbs">
                <a href="/">Home</a>
                <i data-lucide="chevron-right"></i>
                <a href="{{ 
                $product['category'] === 'paket-trip' ? '/#paket-trip-section' :
        ($product['category'] === 'trail' ? '/#products-section' :
            ($product['category'] === 'jeep' ? '/#jeep-container' : '/#products-section'))
            }}">
                    @if($product['category'] === 'paket-trip')
                        Paket Trip
                    @elseif($product['category'] === 'trail')
                        Rental Unit
                    @elseif($product['category'] === 'jeep')
                        Jeep
                    @else
                        Rental Unit
                    @endif
                </a>
                <i data-lucide="chevron-right"></i>
                <a
                    href="/product/{{ $product['id'] }}{{ $product['category'] === 'paket-trip' ? '?type=trip' : '' }}">{{ $product['name'] ?? 'CRF 150L' }}</a>
                <i data-lucide="chevron-right"></i>
                <a href="{{ request()->fullUrl() }}" class="breadcrumb-current">Pemesanan</a>
            </div>

            {{-- Page Header --}}
            <header class="booking-header">
                <h1 class="page-title">Pemesanan</h1>
                <p class="page-subtitle">Lengkapi data pemesanan Anda untuk melanjutkan</p>
            </header>

            <form action="{{ route('order.store') }}" method="POST" id="mainBookingForm">
                @csrf
                {{-- Hidden Product Info --}}
                <input type="hidden" name="unit_id" value="{{ $product['category'] !== 'paket-trip' ? $product['id'] : '' }}">
                <input type="hidden" name="trip_id" value="{{ $product['category'] === 'paket-trip' ? $product['id'] : '' }}">
                <input type="hidden" name="unit_name" value="{{ $product['name'] }}">
                <input type="hidden" name="category" value="{{ $product['category'] }}">
                <input type="hidden" name="total_price" id="hidden_total_price" value="{{ $price }}">
                <input type="hidden" name="payment_method" id="hidden_payment_method" value="">

                <div class="booking-layout-grid">
                    {{-- TOP ROW: Item Pesanan (Left) | Data Pemesanan (Right) --}}
                    <div class="col-left">
                        <section class="booking-box">
                            <h2 class="box-title">Item Pesanan</h2>
                            <div class="order-items-list">
                                <div class="order-item-card">
                                    <div class="item-img-box">
                                        <img src="{{ $product['image'] ?? asset('images/crf-150.jpg') }}"
                                            alt="{{ $product['name'] }}">
                                    </div>
                                    <div class="item-details">
                                        <h3 class="item-name">{{ $product['name'] ?? 'CRF 150L' }}</h3>
                                        <ul class="item-specs">
                                            <li><i data-lucide="check" class="check-icon"></i>
                                                {{ $product['category'] === 'paket-trip' ? 'Paket Petualangan' : 'Unit Sehat 100%' }}
                                            </li>
                                            <li><i data-lucide="check" class="check-icon"></i>
                                                {{ $product['category'] === 'paket-trip' ? 'Include Guide & Makan' : 'Include Helm & Glove' }}
                                            </li>
                                            <li><i data-lucide="check" class="check-icon"></i>
                                                {{ $product['category'] === 'paket-trip' ? 'Durasi Itinerary' : 'Durasi 24 Jam' }}
                                            </li>
                                        </ul>
                                        <div class="item-price-row">
                                            <span
                                                class="price-val">Rp{{ number_format($price ?? 150000, 0, ',', '.') }}</span>
                                            <a href="#" class="btn-remove">Hapus</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-right">
                        <section class="booking-box">
                            <h2 class="box-title">Lengkapi Data Pemesanan</h2>
                            <div class="booking-form-static">
                                <div class="form-row">
                                    <label>Masukkan Nama Lengkap</label>
                                    <div class="input-icon-group">
                                        <i data-lucide="user"></i>
                                        <input type="text" name="name" placeholder="Masukkan Nama Sesuai KTP"
                                            value="{{ Auth::user()->name ?? '' }}" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <label>Nomor Identitas (KTP/SIM)</label>
                                    <div class="input-icon-group">
                                        <i data-lucide="credit-card"></i>
                                        <input type="text" name="id_number" placeholder="Masukkan Nomor KTP/SIM"
                                            value="{{ Auth::user()->id_number ?? '' }}" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <label>Nomor HP / WhatsApp</label>
                                    <div class="input-icon-group">
                                        <i data-lucide="phone"></i>
                                        <input type="tel" name="phone" placeholder="Contoh: 081234567890"
                                            value="{{ Auth::user()->phone ?? '' }}" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <label>Email</label>
                                    <div class="input-icon-group">
                                        <i data-lucide="mail"></i>
                                        <input type="email" name="email" placeholder="Email@example.com"
                                            value="{{ Auth::user()->email ?? '' }}" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <label>Alamat Lengkap</label>
                                    <div class="input-icon-group">
                                        <i data-lucide="map-pin"></i>
                                        <input type="text" name="address"
                                            placeholder="Masukkan Alamat Lengkap Pengiriman/Jemput"
                                            value="{{ Auth::user()->address ?? '' }}" required>
                                    </div>
                                </div>

                                <div class="form-row-grid">
                                    <div class="form-row">
                                        <label>Tanggal Sewa</label>
                                        <div class="input-icon-group">
                                            <i data-lucide="calendar"></i>
                                            <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <label>Tanggal Selesai Sewa</label>
                                        <div class="input-icon-group">
                                            <i data-lucide="calendar"></i>
                                            <input type="date" name="end_date"
                                                value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                        </div>
                                    </div>
                                </div>

                                @if($product['category'] !== 'paket-trip')
                                    <div class="form-row">
                                        <label>Metode Pengambilan</label>
                                        <div class="radio-group-new">
                                            <label class="radio-box-new active">
                                                <input type="radio" name="pickup" value="garasi" checked>
                                                <div class="radio-content">
                                                    <span class="dot"></span>
                                                    <div class="txt">
                                                        <strong>Ambil di Garasi</strong>
                                                    </div>
                                                </div>
                                            </label>
                                            <label class="radio-box-new">
                                                <input type="radio" name="pickup" value="lokasi">
                                                <div class="radio-content">
                                                    <span class="dot"></span>
                                                    <div class="txt">
                                                        <strong>Diantar ke Lokasi</strong>
                                                        <small>+ Biaya antar</small>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-row">
                                    <label>Catatan Tambahan</label>
                                    <textarea name="notes" rows="5" placeholder=""></textarea>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- BOTTOM ROW: Metode Pembayaran (Left) | Ringkasan Harga (Right) --}}
                    <div class="col-left">
                        <section class="booking-box">
                            <h2 class="box-title">Metode Pembayaran</h2>
                            <div class="payment-accordion">
                                {{-- Transfer Bank --}}
                                <div class="accordion-item">
                                    <div class="acc-header" data-method="Transfer Bank">
                                        <div class="acc-title">
                                            <i data-lucide="landmark"></i>
                                            <span>Transfer Bank</span>
                                        </div>
                                        <div class="acc-radio">
                                            <span class="radio-inner empty"></span>
                                            <i data-lucide="chevron-down"></i>
                                        </div>
                                    </div>
                                    <div class="acc-content">
                                        <div class="sub-option" data-sub="Mandiri">
                                            <span>Bank Mandiri</span>
                                        </div>
                                        <div class="sub-option" data-sub="BRI">
                                            <span>Bank BRI</span>
                                        </div>
                                        <div class="sub-option" data-sub="BCA">
                                            <span>Bank BCA</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- E-Wallet --}}
                                <div class="accordion-item">
                                    <div class="acc-header" data-method="E-Wallet">
                                        <div class="acc-title">
                                            <i data-lucide="wallet"></i>
                                            <span>E-Wallet</span>
                                        </div>
                                        <div class="acc-radio">
                                            <span class="radio-inner empty"></span>
                                            <i data-lucide="chevron-down"></i>
                                        </div>
                                    </div>
                                    <div class="acc-content">
                                        <div class="sub-option" data-sub="OVO">OVO</div>
                                        <div class="sub-option" data-sub="GoPay">GoPay</div>
                                        <div class="sub-option" data-sub="Dana">Dana</div>
                                    </div>
                                </div>

                                {{-- Cash --}}
                                <div class="accordion-item">
                                    <div class="acc-header no-chevron" data-method="Bayar di Tempat (Cash)">
                                        <div class="acc-title">
                                            <i data-lucide="banknote"></i>
                                            <div class="acc-text-info">
                                                <span>Bayar di Tempat</span>
                                                <small>Cash saat pengambilan unit</small>
                                            </div>
                                        </div>
                                        <div class="acc-radio">
                                            <span class="radio-inner empty"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-right">
                        <section class="booking-box">
                            <h2 class="box-title">Ringkasan Harga</h2>
                            <div class="price-summary-box">
                                <div class="summary-row">
                                    <span id="summary-unit-label">Harga Sewa (1 unit)</span>
                                    <span id="summary-unit-price">{{ number_format($price, 0, ',', '.') }}</span>
                                </div>
                                <div class="summary-row">
                                    <span>Biaya Tambahan</span>
                                    <span id="summary-addon-price">0</span>
                                </div>
                                <div class="summary-total-row">
                                    <div class="total-label">
                                        <h3>Total Harga</h3>
                                        <p class="secure-txt">
                                            <i data-lucide="shield-check"></i>
                                            Data Anda aman dan tidak akan disebarluaskan
                                        </p>
                                    </div>
                                    <div class="total-val">
                                        <span id="display-total-price">Rp{{ number_format($price, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <button type="button" class="btn-pay-now" id="submitBookingBtn">Lanjut Pembayaran</button>
                            </div>
                        </section>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script src="{{ config('services.midtrans.snap_url') }}"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@endsection

@section('styles')
    <style>
        .booking-page {
            background-color: #0A0A0A;
            color: #fff;
            padding-bottom: 80px;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Breadcrumbs - Left Aligned and Unboxed */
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
            color: #FF7E3D;
        }

        .breadcrumbs i {
            width: 14px;
            height: 14px;
            color: #828282;
        }

        .breadcrumb-current {
            color: #F1780F !important;
        }

        /* Header */
        .booking-header {
            margin-bottom: 40px;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: #888;
            font-size: 1.1rem;
        }

        /* Layout */
        .booking-layout-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 25px;
        }

        .col-left,
        .col-right {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        /* Box Container */
        .booking-box {
            background: #111;
            border: 1px solid #222;
            border-radius: 20px;
            padding: 30px;
        }

        .box-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 25px;
        }

        /* Item Card */
        .order-item-card {
            background: #1a1a1b;
            border: 1px solid #333;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }

        .item-img-box {
            width: 130px;
            height: 110px;
            border-radius: 12px;
            overflow: hidden;
        }

        .item-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .item-specs {
            list-style: none;
            padding: 0;
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .item-specs li {
            font-size: 0.85rem;
            color: #aaa;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .check-icon {
            width: 14px;
            height: 14px;
            color: #FF7E3D;
        }

        .item-price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price-val {
            font-size: 1.6rem;
            font-weight: 800;
        }

        .btn-remove {
            color: #FF7E3D;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            border-bottom: 1px solid #FF7E3D;
        }

        /* Form Styles */
        .booking-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-row {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-row label {
            font-size: 0.85rem;
            color: #888;
            font-weight: 500;
        }

        .input-icon-group {
            display: flex;
            align-items: center;
            gap: 20px;
            /* Jarak antara icon di luar dan kotak input */
            transition: 0.3s;
        }

        .input-icon-group i {
            width: 24px;
            height: 24px;
            color: #fff;
            flex-shrink: 0;
            opacity: 0.9;
        }

        .input-icon-group input {
            flex: 1;
            background: #1a1a1b;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 15px 20px;
            color: #fff;
            font-family: inherit;
            outline: none;
            font-size: 1rem;
            transition: 0.3s;
        }

        .input-icon-group input:focus {
            border-color: #FF7E3D;
            background: rgba(255, 126, 61, 0.05);
            box-shadow: 0 0 0 4px rgba(255, 126, 61, 0.1);
        }

        .form-row-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .radio-group-new {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .radio-box-new {
            background: #1a1a1b;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .radio-box-new.active {
            border-color: #FF7E3D;
            background: rgba(255, 126, 61, 0.05);
        }

        .radio-box-new input {
            display: none;
        }

        .radio-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dot {
            width: 20px;
            height: 20px;
            border: 2px solid #555;
            border-radius: 50%;
            position: relative;
        }

        .radio-box-new.active .dot {
            border-color: #FF7E3D;
        }

        .radio-box-new.active .dot::after {
            content: '';
            position: absolute;
            inset: 4px;
            background: #FF7E3D;
            border-radius: 50%;
        }

        .txt strong {
            display: block;
            font-size: 0.95rem;
        }

        .txt small {
            display: block;
            font-size: 0.75rem;
            color: #666;
        }

        textarea {
            background: #1a1a1b;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 15px;
            color: #fff;
            font-family: inherit;
            outline: none;
            resize: none;
        }

        /* Payment Accordion */
        .payment-accordion {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .accordion-item {
            border: 1px solid #333;
            border-radius: 12px;
            overflow: hidden;
        }

        .acc-header {
            background: #1a1a1b;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .acc-title {
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 700;
            font-size: 1rem;
        }

        .acc-title i {
            width: 22px;
            height: 22px;
            color: #888;
        }

        .acc-radio {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .radio-inner {
            width: 18px;
            height: 18px;
            border: 2px solid #FF7E3D;
            border-radius: 50%;
            position: relative;
        }

        .radio-inner::after {
            content: '';
            position: absolute;
            inset: 3px;
            background: #FF7E3D;
            border-radius: 50%;
        }

        .radio-inner.empty {
            border-color: #555;
        }

        .radio-inner.empty::after {
            display: none;
        }

        .acc-content {
            display: none;
            padding: 10px 20px 20px 20px;
            background: #1a1a1b;
        }

        .acc-content.show {
            display: block;
        }

        .sub-option {
            padding: 15px 0;
            border-top: 1px solid #222;
            color: #888;
            font-size: 0.95rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .sub-option:hover {
            color: #fff;
        }

        .sub-option.selected {
            color: #fff;
            font-weight: 600;
        }

        .check-ok {
            width: 18px;
            height: 18px;
            color: #fff;
        }

        .acc-text-info {
            display: flex;
            flex-direction: column;
        }

        .acc-text-info small {
            font-size: 0.8rem;
            font-weight: 400;
            color: #666;
        }

        /* Price Summary */
        .price-summary-box {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            color: #888;
            font-size: 1rem;
        }

        .summary-total-row {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #222;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .total-label h3 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .secure-txt {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.75rem;
            color: #666;
        }

        .secure-txt i {
            width: 14px;
            height: 14px;
            color: #10B981;
        }

        .total-val {
            font-size: 2.2rem;
            font-weight: 900;
        }

        .btn-pay-now {
            margin-top: 30px;
            background: #004D54;
            /* Dark Teal from image */
            color: #fff;
            border: none;
            padding: 20px;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-pay-now:hover {
            background: #006D76;
        }

        @media (max-width: 1024px) {
            .booking-layout-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .page-title {
                font-size: 2.2rem;
            }

            .booking-page {
                padding-top: 20px;
            }
        }

        @media (max-width: 768px) {
            .booking-box {
                padding: 20px;
            }

            .form-row-grid,
            .radio-group-new {
                grid-template-columns: 1fr;
            }

            .summary-total-row {
                flex-direction: column;
                gap: 15px;
                text-align: center;
                align-items: center;
            }

            .total-val {
                font-size: 1.8rem;
            }

            .order-item-card {
                flex-direction: column;
                text-align: center;
                align-items: center;
            }

            .item-img-box {
                width: 100%;
                height: 180px;
            }

            .item-name {
                font-size: 1.2rem;
            }

            .price-val {
                font-size: 1.4rem;
            }

            .page-title {
                font-size: 1.8rem;
            }

            .btn-pay-now {
                width: 100%;
                font-size: 1rem;
                padding: 15px;
            }
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // --- Pickup Method Selection ---
            const pickupOptions = document.querySelectorAll('.radio-box-new');
            pickupOptions.forEach(opt => {
                opt.addEventListener('click', function () {
                    pickupOptions.forEach(o => o.classList.remove('active'));
                    this.classList.add('active');
                    const radio = this.querySelector('input[type="radio"]');
                    if (radio) radio.checked = true;

                    updateTotal();
                });
            });

            // --- Payment Accordion Toggle ---
            const accordionHeaders = document.querySelectorAll('.acc-header');
            accordionHeaders.forEach(header => {
                header.addEventListener('click', function () {
                    const item = this.parentElement;

                    if (this.classList.contains('no-chevron')) {
                        document.querySelectorAll('.accordion-item').forEach(i => i.classList.remove('active'));
                        item.classList.add('active');
                        updatePaymentIcons(item);
                        return;
                    }

                    const isActive = item.classList.contains('active');

                    document.querySelectorAll('.accordion-item').forEach(i => {
                        i.classList.remove('active');
                        const content = i.querySelector('.acc-content');
                        if (content) content.classList.remove('show');
                    });

                    if (!isActive) {
                        item.classList.add('active');
                        const content = item.querySelector('.acc-content');
                        if (content) content.classList.add('show');
                    }
                });
            });

            // --- Sub-payment Option Selection ---
            const subOptions = document.querySelectorAll('.sub-option');
            subOptions.forEach(opt => {
                opt.addEventListener('click', function (e) {
                    e.stopPropagation();

                    const parent = this.closest('.acc-content');
                    parent.querySelectorAll('.sub-option').forEach(o => {
                        o.classList.remove('selected');
                        const check = o.querySelector('.check-ok');
                        if (check) check.remove();
                    });

                    this.classList.add('selected');
                    const checkIcon = document.createElement('i');
                    checkIcon.setAttribute('data-lucide', 'check');
                    checkIcon.classList.add('check-ok');
                    this.appendChild(checkIcon);
                    lucide.createIcons();

                    const accItem = this.closest('.accordion-item');
                    document.querySelectorAll('.accordion-item').forEach(i => i.classList.remove('active'));
                    accItem.classList.add('active');
                    updatePaymentIcons(accItem);
                });
            });

            function updatePaymentIcons(activeItem) {
                document.querySelectorAll('.accordion-item').forEach(item => {
                    const radio = item.querySelector('.radio-inner');
                    if (radio) {
                        if (item === activeItem) {
                            radio.classList.remove('empty');
                        } else {
                            radio.classList.add('empty');
                        }
                    }
                });
                // Update the actual hidden form input
                updatePaymentHidden(activeItem);
            }

            // --- Remove Item Logic ---
            const removeButtons = document.querySelectorAll('.btn-remove');
            removeButtons.forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const card = this.closest('.order-item-card');
                    if (confirm('Apakah Anda yakin ingin menghapus item ini dari pesanan?')) {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            card.remove();
                            updateTotal();
                            checkEmptyCart();
                        }, 300);
                    }
                });
            });

            function updateTotal() {
                const items = document.querySelectorAll('.order-item-card');
                const unitPrice = {{ $price }};
                const subtotal = items.length * unitPrice;

                const isDeliverySelected = document.querySelector('input[name="pickup"]:checked')?.value === 'lokasi';
                const deliveryFee = isDeliverySelected ? 50000 : 0;

                const total = subtotal + deliveryFee;

                const priceLabel = document.querySelector('#summary-unit-label');
                if (priceLabel) priceLabel.textContent = `Harga Sewa (${items.length} unit)`;

                const priceVal = document.querySelector('#summary-unit-price');
                if (priceVal) priceVal.textContent = subtotal.toLocaleString('id-ID');

                const deliveryVal = document.querySelector('#summary-addon-price');
                if (deliveryVal) deliveryVal.textContent = deliveryFee.toLocaleString('id-ID');

                const totalVal = document.querySelector('#display-total-price');
                if (totalVal) totalVal.textContent = 'Rp' + total.toLocaleString('id-ID');

                // Update hidden input for form submission
                const hiddenTotal = document.getElementById('hidden_total_price');
                if (hiddenTotal) hiddenTotal.value = total;
            }

            function checkEmptyCart() {
                const items = document.querySelectorAll('.order-item-card');
                if (items.length === 0) {
                    const list = document.querySelector('.order-items-list');
                    list.innerHTML = '<div style="padding: 40px; text-align: center; color: #666;">Pesanan kosong. Kembali ke <a href="/unit-rental" style="color: #FF7E3D; text-decoration: none; font-weight: 600;">Unit Rental</a></div>';
                }
            }

            // --- Form Submission ---
            const submitBtn = document.getElementById('submitBookingBtn');
            const mainForm = document.getElementById('mainBookingForm');

            if (submitBtn && mainForm) {
                submitBtn.addEventListener('click', () => {
                    // Validation
                    const nameInput = mainForm.querySelector('input[name="name"]');
                    const phoneInput = mainForm.querySelector('input[name="phone"]');
                    const paymentHidden = document.getElementById('hidden_payment_method');

                    if (!nameInput.value || !phoneInput.value) {
                        alert('Mohon lengkapi Data Pemesanan terlebih dahulu.');
                        return;
                    }

                    if (!paymentHidden.value) {
                        alert('Silakan pilih Metode Pembayaran terlebih dahulu.');
                        return;
                    }

                    submitBtn.innerHTML = '<i class="loading-spin"></i> Memproses...';
                    submitBtn.style.opacity = '0.7';
                    submitBtn.disabled = true;

                    // Use AJAX for Midtrans
                    const formData = new FormData(mainForm);
                    fetch('{{ route("order.store") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                if (data.snap_token) {
                                    // Midtrans Payment
                                    window.snap.pay(data.snap_token, {
                                        onSuccess: function (result) {
                                            window.location.href = '{{ route("history") }}?success=1';
                                        },
                                        onPending: function (result) {
                                            window.location.href = '{{ route("history") }}';
                                        },
                                        onError: function (result) {
                                            alert("Pembayaran gagal!");
                                            submitBtn.innerHTML = 'Lanjut Pembayaran';
                                            submitBtn.disabled = false;
                                            submitBtn.style.opacity = '1';
                                        },
                                        onClose: function () {
                                            alert('Anda menutup popup tanpa menyelesaikan pembayaran.');
                                            submitBtn.innerHTML = 'Lanjut Pembayaran';
                                            submitBtn.disabled = false;
                                            submitBtn.style.opacity = '1';
                                        }
                                    });
                                } else {
                                    // Direct Success (COD / Bayar di Tempat)
                                    // alert(data.message || 'Pesanan berhasil dibuat!');
                                    window.location.href = '{{ route("history") }}?success=1';
                                }
                            } else {
                                alert('Terjadi kesalahan: ' + (data.message || 'Gagal membuat pesanan'));
                                submitBtn.innerHTML = 'Lanjut Pembayaran';
                                submitBtn.disabled = false;
                                submitBtn.style.opacity = '1';
                            }
                        })

                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan sistem.');
                            submitBtn.innerHTML = 'Lanjut Pembayaran';
                            submitBtn.disabled = false;
                            submitBtn.style.opacity = '1';
                        });
                });
            }

            // --- Helper: Update Payment Method Hidden Input ---
            function updatePaymentHidden(item) {
                const header = item.querySelector('.acc-header');
                const method = header.dataset.method;
                const subSelected = item.querySelector('.sub-option.selected');

                const hiddenInput = document.getElementById('hidden_payment_method');
                if (hiddenInput) {
                    if (subSelected) {
                        hiddenInput.value = method + ' (' + subSelected.dataset.sub + ')';
                    } else {
                        hiddenInput.value = method;
                    }
                }
            }
        });
    </script>

    <style>
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .loading-spin {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s linear infinite;
            vertical-align: middle;
            margin-right: 10px;
        }
    </style>
@endsection