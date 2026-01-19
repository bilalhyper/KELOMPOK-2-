@extends('layouts.app')

@section('title', $product['name'])

@section('content')
    @if($product['category'] === 'paket-trip')
        <!-- Special Layout for Paket Trip -->
        <main class="trip-detail-container">
            <!-- Top Banner section -->
            <section class="trip-viewer">
                <button class="banner-nav left"><i data-lucide="chevron-left"></i></button>
                <div class="trip-banner-img">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="zoom-animated-img">
                    <div class="banner-overlay">
                        <h2 class="banner-product-name">{{ $product['name'] }}</h2>
                    </div>
                </div>
                <button class="banner-nav right"><i data-lucide="chevron-right"></i></button>
            </section>

            <!-- Bottom Content: Dual Panels -->
            <section class="trip-panels">
                <!-- Left Panel: Pricing -->
                <div class="trip-card-purple">
                    <div class="price-group active" onclick="selectTripPrice('weekend')">
                        <h4 class="day-type-title">Weekend</h4>
                        <div class="price-pill-trip">
                            Rp{{ number_format($product['price_weekend'], 0, ',', '.') }}
                            <i data-lucide="check-circle-2" class="select-check"></i>
                        </div>
                    </div>
                    <div class="price-group" onclick="selectTripPrice('weekday')">
                        <h4 class="day-type-title">Weekday</h4>
                        <div class="price-pill-trip">
                            Rp{{ number_format($product['price_weekday'] ?? $product['price'], 0, ',', '.') }}
                            <i data-lucide="check-circle-2" class="select-check"></i>
                        </div>
                    </div>
                    <button class="trip-action-booking" onclick="handleTripBooking()">Pesan Sekarang</button>
                </div>

                <!-- Right Panel: Includes -->
                <div class="trip-card-pink">
                    <ul class="includes-list">
                        @foreach($product['includes'] ?? [] as $include)
                        <li>
                            <div class="check-icon-box">
                                <i data-lucide="check"></i>
                            </div>
                            <span>Include {{ $include }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </main>
    @else
        <!-- Original Layout for Trail & Jeep -->
        <main class="detail-wrapper">
            <div class="product-view">
                <button class="img-arrow left"><i data-lucide="chevron-left"></i></button>
                <div class="product-img-box">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                </div>
                <button class="img-arrow right"><i data-lucide="chevron-right"></i></button>
            </div>

            <div class="product-info-panel">
                <h1 class="product-name">{{ $product['name'] }}</h1>
                
                <div class="price-section selectable-price active" id="sec-weekend" onclick="selectBasicPrice('weekend')">
                    <span class="day-label">Weekend</span>
                    <div class="price-row-boxed">
                        <span class="price-value">Rp{{ number_format($product['price_weekend'] ?? 250000, 0, ',', '.') }}</span>
                        <div class="select-indicator">
                            <i data-lucide="check"></i>
                        </div>
                    </div>
                </div>

                <div class="price-section selectable-price" id="sec-weekday" onclick="selectBasicPrice('weekday')">
                    <span class="day-label">Weekday</span>
                    <div class="price-row-boxed">
                        <span class="price-value">Rp{{ number_format($product['price_weekday'] ?? 225000, 0, ',', '.') }}</span>
                        <div class="select-indicator">
                            <i data-lucide="check"></i>
                        </div>
                    </div>
                </div>

                <div class="booking-action">
                    <button class="buy-now-btn" onclick="handleBasicBooking()">Beli Sekarang</button>
                </div>
            </div>
        </main>
    @endif
@endsection

@section('styles')
    <style>
        /* Trip Detail Styles */
        .trip-detail-container {
            padding: 0;
            background: white;
        }

        .trip-viewer {
            position: relative;
            width: 100%;
            height: 450px;
            background-color: #f0f0f0;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .trip-banner-img {
            width: 100%;
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        .zoom-animated-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            animation: zoomInOut 20s infinite alternate linear;
        }

        @keyframes zoomInOut {
            0% { transform: scale(1); }
            100% { transform: scale(1.2); }
        }

        .banner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .banner-product-name {
            color: white;
            font-size: 5rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 5px;
            text-shadow: 0 10px 30px rgba(0,0,0,0.5);
            text-align: center;
            padding: 0 10%;
            animation: fadeInText 2s ease-out;
        }

        @keyframes fadeInText {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .banner-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 54px;
            height: 54px;
            background: rgba(0,0,0,0.5);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
        }

        .banner-nav.left { left: 30px; }
        .banner-nav.right { right: 30px; }

        .trip-panels {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            padding: 2rem 10% 6rem 10%;
        }

        /* Purple Card Left */
        .trip-card-purple {
            background-color: #f3f0ff;
            border-radius: 24px;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
        }

        .price-group {
            width: 100%;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            border-radius: 12px;
            padding: 10px;
        }

        .price-pill-trip {
            background-color: #e0d7ff;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-size: 2rem;
            font-weight: 700;
            color: #5e4bb6;
            width: 100%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .select-check {
            width: 24px;
            height: 24px;
            display: none;
        }

        .price-group.active .price-pill-trip {
            background-color: #5840d4;
            color: white;
            box-shadow: 0 10px 20px rgba(88, 64, 212, 0.2);
        }

        .price-group.active .select-check {
            display: block;
        }

        .trip-action-booking {
            background-color: #5840d4;
            color: white;
            border: none;
            padding: 1rem 3rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: 1rem;
            width: 100%;
            cursor: pointer;
            transition: var(--transition);
        }

        .trip-action-booking:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Pink Card Right */
        .trip-card-pink {
            background-color: #fdf2f8;
            border-radius: 24px;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .includes-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .includes-list li {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            color: #ad1457;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .check-icon-box {
            width: 32px;
            height: 32px;
            background-color: #ad1457;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .check-icon-box i {
            width: 18px;
            height: 18px;
        }


        /* Trail/Jeep Selectable Styles */
        .selectable-price {
            cursor: pointer;
            transition: var(--transition);
        }

        .select-indicator {
            width: 32px;
            height: 32px;
            border: 2px solid #e0d7ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: var(--transition);
        }

        .selectable-price.active .price-row-boxed {
            background-color: #e0d7ff;
            border: 2px solid #5840d4;
        }

        .selectable-price.active .select-indicator {
            background-color: #5840d4;
            border-color: #5840d4;
        }

        .detail-wrapper {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 5rem;
            padding: 4rem 8%;
            background: white;
            align-items: flex-start;
        }

        /* Product View Left */
        .product-view {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-img-box {
            width: 100%;
            aspect-ratio: 4/5;
            background: #e0e0e0;
            border-radius: 20px;
            overflow: hidden;
        }

        .product-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .img-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            background: rgba(0,0,0,0.4);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .img-arrow.left { left: -22px; }
        .img-arrow.right { right: -22px; }

        /* Product Info Right */
        .product-info-panel {
            padding-top: 1rem;
        }

        .product-name {
            font-size: 2.5rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 3rem;
            text-transform: uppercase;
        }

        .price-section {
            margin-bottom: 2rem;
        }

        .day-label {
            display: block;
            font-size: 1.1rem;
            color: #7f8c8d;
            margin-bottom: 0.75rem;
        }

        .price-row-boxed {
            background-color: #f8f7ff;
            padding: 1rem 1.5rem;
            border-radius: 99px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .price-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #8e8cf7;
        }

        .qty-pill {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            background: #fce4ec;
            padding: 0.4rem 1.2rem;
            border-radius: 99px;
            color: #ad1457;
            font-weight: 700;
            font-size: 1rem;
        }

        .qty-pill button {
            background: none;
            border: none;
            color: inherit;
            font-weight: 900;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0 0.5rem;
        }

        .booking-action {
            margin-top: 4rem;
        }

        .buy-now-btn {
            background-color: #fce4ec;
            color: #ad1457;
            border: none;
            padding: 1rem 3rem;
            border-radius: 99px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .buy-now-btn:hover {
            background-color: #f8bbd0;
            transform: translateY(-2px);
        }

        @media (max-width: 992px) {
            .detail-wrapper {
                grid-template-columns: 1fr;
                gap: 3rem;
                padding: 2rem 5%;
            }
            .img-arrow {
                width: 36px;
                height: 36px;
            }
            .img-arrow.left { left: 10px; }
            .img-arrow.right { right: 10px; }
            .product-name { font-size: 2rem; }
        }
    </style>
@endsection

@section('scripts')
    <script>
        let selectedDay = 'weekend'; // Global selection state

        // For Paket Trip
        function selectTripPrice(day) {
            selectedDay = day;
            document.querySelectorAll('.price-group').forEach(el => el.classList.remove('active'));
            event.currentTarget.classList.add('active');
            lucide.createIcons();
        }

        function handleTripBooking() {
            const product = @json($product);
            const price = selectedDay === 'weekend' ? product.price_weekend : product.price_weekday;
            
            alert(`Pemesanan Trip Berhasil!\nPaket: ${product.name}\nKategori: ${selectedDay.toUpperCase()}\nHarga: Rp${price.toLocaleString('id-ID')}`);
            window.location.href = '/cart';
        }

        // For Trail/Jeep
        function selectBasicPrice(day) {
            selectedDay = day;
            document.querySelectorAll('.selectable-price').forEach(el => el.classList.remove('active'));
            document.getElementById(`sec-${day}`).classList.add('active');
            lucide.createIcons();
        }

        function handleBasicBooking() {
            const product = @json($product);
            const price = selectedDay === 'weekend' ? (product.price_weekend ?? product.price) : (product.price_weekday ?? product.price);
            
            alert(`Pemesanan Berhasil!\nKendaraan: ${product.name}\nJadwal: ${selectedDay.toUpperCase()}\nHarga: Rp${price.toLocaleString('id-ID')}`);
            window.location.href = '/cart';
        }

        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
@endsection

