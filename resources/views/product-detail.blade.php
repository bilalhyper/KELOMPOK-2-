@extends('layouts.app')

@section('title', $product['name'])

@section('content')
    <div class="product-page-dark">
        <!-- Breadcrumb section -->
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
            <a href="{{ request()->fullUrl() }}" class="breadcrumb-current">{{ $product['name'] }}</a>
        </div>

        <!-- Main Product Detail -->
        <main class="product-detail-layout">
            <!-- Left Banner -->
            <div class="product-gallery">
                <div class="image-main-wrapper">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="product-main-img">
                </div>
            </div>

            <!-- Right Info -->
            <div class="product-selection">
                <h1 class="product-title-big">{{ $product['name'] }}</h1>
                {{-- Dynamic Rating --}}
                <div class="product-rating-detail" style="display: flex; align-items: center; gap: 8px; margin-bottom: 2rem;">
                    <span style="font-size: 1.2rem; font-weight: 700; color: #fff;">{{ number_format($product['average_rating'] ?? 0, 1) }}</span>
                    <i data-lucide="star" style="width: 18px; fill: #F1780F; color: #F1780F;"></i>
                    <i data-lucide="star" style="width: 18px; fill: #F1780F; color: #F1780F;"></i>
                    <i data-lucide="star" style="width: 18px; fill: #F1780F; color: #F1780F;"></i>
                    <i data-lucide="star" style="width: 18px; fill: #F1780F; color: #F1780F;"></i>
                    <i data-lucide="star-half" style="width: 18px; fill: #F1780F; color: #F1780F;"></i>
                    <span style="color: #666; font-size: 0.9rem; margin-left: 8px;">Dilihat oleh 1k+ orang</span>
                </div>
                <p class="product-short-desc">
                    {{ $product['short_description'] ?? \Illuminate\Support\Str::limit($product['description'] ?? 'Jelajahi jalur adrenalin Malang & Bromo dengan moto trail Anda.', 150) }}
                </p>

                <div class="booking-options">
                    <div class="price-box active" onclick="selectBookingType('weekend', this)">
                        <div class="price-row">
                            <div class="price-info">
                                <label>Weekend</label>
                                <span
                                    class="price-text">Rp{{ number_format($product['price_weekend'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="price-box" onclick="selectBookingType('weekday', this)">
                        <div class="price-row">
                            <div class="price-info">
                                <label>Weekday</label>
                                <span
                                    class="price-text">Rp{{ number_format($product['price_weekday'] ?? $product['price'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <button class="btn-buy-now" onclick="handleBooking()">Pesan Sekarang</button>
                </div>
            </div>
        </main>

        <!-- Login Required Modal -->
        <div id="loginModal" class="modal-overlay">
            <div class="modal-content">
                <div class="modal-header">
                    <i data-lucide="lock" class="lock-icon"></i>
                </div>
                <div class="modal-body">
                    <h2>Anda harus login dulu</h2>
                    <p>Silakan masuk ke akun Anda untuk melanjutkan pemesanan unit trail atau trip.</p>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('login') }}" class="btn-primary login-link-modal">Masuk Sekarang</a>
                    <a href="{{ route('register') }}" class="btn-secondary register-link-modal"
                        style="text-decoration: none; text-align: center;">Daftar Akun</a>
                    <button class="btn-text" onclick="closeModal()"
                        style="background: none; border: none; color: #777; cursor: pointer; margin-top: 0.5rem;">Nanti
                        Saja</button>
                </div>
            </div>
        </div>

        <!-- Info Section with Tabs -->
        <section class="info-tabs-section">
            <div class="tabs-header">
                <button class="tab-btn active" onclick="openTab(event, 'info-unit')">
                    {{ $product['category'] === 'paket-trip' ? 'Info Trip' : 'Info Unit' }}
                </button>
                <button class="tab-btn" onclick="openTab(event, 'deskripsi')">Deskripsi</button>
                <button class="tab-btn" onclick="openTab(event, 'rute')">Rute Guide</button>
            </div>
            <div class="tabs-content">
                <div id="info-unit" class="tab-pane active">
                    <h3 class="tab-title">{{ $product['category'] === 'paket-trip' ? 'Info Trip' : 'Info Unit' }}</h3>
                    <ul class="features-list">
                        @foreach($product['features'] ?? [] as $feature)
                            <li>
                                <i data-lucide="check" class="check-icon"></i>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div id="deskripsi" class="tab-pane">
                    <h3 class="tab-title">Deskripsi</h3>
                    <div class="description-text">
                        @foreach(explode("\n\n", $product['description']) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
                <div id="rute" class="tab-pane">
                    <h3 class="tab-title">Rute Guide</h3>
                    <p class="guide-intro">Kami menyediakan berbagai pilihan rute Guide yang menarik:</p>
                    <ul class="features-list">
                        @foreach($product['routes'] ?? [] as $route)
                            <li>
                                <i data-lucide="check" class="check-icon"></i>
                                <span>{{ $route }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        <!-- Related Products -->
        <section class="related-section">
            <div class="related-header">
                <h2>Unit <span class="highlight">Lainnya</span></h2>
                <p>Pilihan motor trail lainnya untuk petualangan Anda</p>
            </div>

            <div class="related-slider">
                <button class="slider-arrow prev" onclick="sideScrollRelated('prev')"><i
                        data-lucide="chevron-left"></i></button>
                <div class="related-grid" id="relatedGrid">
                    @foreach($otherProducts ?? [] as $other)
                        <div class="related-card">
                            <div class="card-img">
                                <img src="{{ $other['image'] }}" alt="{{ $other['name'] }}">
                            </div>
                            <div class="card-body">
                                <h3>{{ $other['name'] }}</h3>
                                <p class="card-price">Rp{{ number_format($other['price'], 0, ',', '.') }}</p>
                                <a href="/product/{{ $other['id'] }}{{ $product['category'] === 'paket-trip' ? '?type=trip' : '' }}"
                                    class="btn-detail">Unit Detail</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="slider-arrow next" onclick="sideScrollRelated('next')"><i
                        data-lucide="chevron-right"></i></button>
            </div>
        </section>
    </div>
@endsection

@section('styles')
    <style>
        /* Base Overrides for Dark Mode Page */
        :root {
            --dark-bg: #0a0a0c;
            --card-bg: #141416;
            --accent-orange: #f57c00;
            --text-gray: #a0a0a0;
        }

        /* Override main padding/bg from app.blade.php */
        main {
            background: transparent !important;
            padding: 0 !important;
        }

        .product-page-dark {
            background-color: var(--dark-bg);
            color: white;
            min-height: 100vh;
            padding: 4rem 5% 4rem 5%;
        }



        /* Breadcrumb */
        .breadcrumbs {
            padding: 1rem 5% 2rem 1%;
            ;
            background: #0A0A0A;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            position: relative;
            z-index: 10;
            background: transparent !important;
        }

        .breadcrumbs a {
            color: #888;
            text-decoration: none;
            transition: 0.3s;
        }

        .breadcrumbs a:hover {
            color: var(--accent-orange);
        }

        .breadcrumbs i {
            width: 14px;
            height: 14px;
            color: #828282;
        }

        .breadcrumb-current {
            color: #F1780F !important;
        }

        /* Layout */
        .product-detail-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .product-gallery .image-main-wrapper {
            width: 100%;
            border-radius: 20px;
            overflow: hidden;
            aspect-ratio: 1/1;
        }

        .product-main-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-title-big {
            font-size: 25px;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            text-transform: none;
            color: white;
        }

        .product-short-desc {
            color: var(--text-gray);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 3rem;
        }

        /* Booking Boxes */
        .booking-options {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            background: #111113;
            padding: 2.5rem;
            border-radius: 24px;
            max-width: 500px;
        }

        .price-box {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1.2rem 2rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2.5px solid rgba(255, 255, 255, 0.05);
            color: white;
            position: relative;
        }

        .price-box.active {
            border-color: var(--accent-orange);
            background: rgba(245, 124, 0, 0.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .price-info {
            display: flex;
            flex-direction: column;
        }

        .price-box label {
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 4px;
            display: block;
            color: rgba(255, 255, 255, 0.6);
            text-transform: capitalize;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
        }

        .price-text {
            font-size: 14px;
            font-weight: 400;
            color: #fcfcfc;
            letter-spacing: -1px;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(255, 255, 255, 0.08);
            padding: 0.6rem 1.4rem;
            border-radius: 100px;
            color: white;
            font-weight: 700;
            min-width: 130px;
            justify-content: space-between;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .qty-control button {
            background: none;
            border: none;
            font-size: 1.2rem;
            font-weight: 400;
            cursor: pointer;
            color: white;
            padding: 0 5px;
            transition: 0.2s;
        }

        .qty-control button:hover {
            color: var(--accent-orange);
        }

        .btn-buy-now {
            background: linear-gradient(to right, #f57c00, #ff9800);
            color: white;
            border: none;
            padding: 1.2rem;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 400;
            cursor: pointer;
            margin-top: 1rem;
            transition: 0.3s;
        }

        .btn-buy-now:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(245, 124, 0, 0.3);
        }

        /* Tabs Section */
        .info-tabs-section {
            background: #111113;
            border-radius: 20px;
            padding: 4rem;
            margin-bottom: 6rem;
        }

        .tabs-header {
            display: flex;
            gap: 2.5rem;
            border-bottom: 1px solid #333;
            margin-bottom: 3.5rem;
        }

        .tab-btn {
            background: none;
            border: none;
            color: var(--text-gray);
            font-size: 1.1rem;
            font-weight: 600;
            padding: 0.8rem 0;
            cursor: pointer;
            position: relative;
            transition: 0.3s;
        }

        .tab-btn.active {
            color: var(--accent-orange);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--accent-orange);
        }

        .tab-pane {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .tab-pane.active {
            display: block;
        }

        .tab-title {
            font-size: 25px;
            font-weight: 700;
            color: var(--accent-orange);
            margin-bottom: 2.5rem;
        }

        .features-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            font-size: 1.15rem;
            color: #efefef;
        }

        .check-icon {
            width: 18px;
            height: 18px;
            color: white;
            stroke-width: 2.5;
        }

        .description-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #efefef;
            margin-bottom: 2rem;
        }

        .guide-intro {
            font-size: 1.15rem;
            margin-bottom: 2rem;
            color: #efefef;
        }

        /* Related Section */
        .related-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .related-header h2 {
            font-size: 25px;
            font-weight: 700;
        }

        .related-header .highlight {
            color: var(--accent-orange);
        }

        .related-slider {
            position: relative;
            display: flex;
            align-items: center;
        }

        .related-grid {
            display: flex;
            gap: 2rem;
            width: 100%;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 1rem 0 2rem 0;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .related-grid::-webkit-scrollbar {
            display: none;
        }

        .related-card {
            background: #18181b;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
            flex: 0 0 350px;
            /* Fixed width for slider consistency */
            min-width: 350px;
        }

        .related-card:hover {
            transform: translateY(-10px);
        }

        .related-card .card-img {
            height: 250px;
        }

        .related-card .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .related-card .card-body {
            padding: 1.5rem;
        }

        .related-card h3 {
            font-size: 25px;
            margin-bottom: 0.5rem;
        }

        .card-price {
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 1rem;
        }

        .btn-detail {
            display: block;
            background: var(--accent-orange);
            color: white;
            text-align: center;
            padding: 0.8rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
        }

        .slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: 0.3s;
        }

        .slider-arrow:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .slider-arrow.prev {
            left: -70px;
        }

        .slider-arrow.next {
            right: -70px;
        }

        /* Mobile Responsive */
        @media (max-width: 992px) {
            .product-page-dark {
                padding: 40px 5%;
            }

            .product-detail-layout {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .product-title-big {
                font-size: 22px;
            }

            .info-tabs-section {
                padding: 2rem;
                margin-bottom: 3rem;
            }

            .tabs-header {
                gap: 1.5rem;
                margin-bottom: 2rem;
            }

            .slider-arrow {
                display: none;
            }

            .related-card {
                flex: 0 0 280px;
                min-width: 280px;
            }
        }

        @media (max-width: 600px) {
            .tab-btn {
                font-size: 14px;
            }

            .tab-title {
                font-size: 20px;
            }

            .features-list li {
                font-size: 14px;
            }

            .description-text p {
                font-size: 14px;
            }

            .booking-options {
                padding: 1.5rem;
            }
        }

        /* Login Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: #141416;
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 90%;
            max-width: 420px;
            border-radius: 30px;
            padding: 3rem;
            text-align: center;
            transform: scale(0.9);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .modal-overlay.active .modal-content {
            transform: scale(1);
        }

        .lock-icon {
            width: 64px;
            height: 64px;
            color: var(--accent-orange);
            margin-bottom: 2rem;
            background: rgba(245, 124, 0, 0.1);
            padding: 15px;
            border-radius: 20px;
        }

        .modal-body h2 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }

        .modal-body p {
            color: var(--text-gray);
            line-height: 1.6;
            margin-bottom: 2.5rem;
        }

        .modal-footer {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .btn-primary {
            background: var(--accent-orange);
            color: white;
            padding: 1rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-secondary {
            background: transparent;
            color: #777;
            border: 1px solid #333;
            padding: 1rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(245, 124, 0, 0.2);
        }

        .btn-secondary:hover {
            color: white;
            border-color: #666;
        }
    </style>
@endsection

@section('scripts')
    <script>
        let selectedType = 'weekend';

        function selectBookingType(type, element) {
            selectedType = type;
            document.querySelectorAll('.price-box').forEach(el => el.classList.remove('active'));
            if (element) {
                element.classList.add('active');
            } else {
                // Fallback for direct calls if any
                const target = type === 'weekend' ? 0 : 1;
                document.querySelectorAll('.price-box')[target].classList.add('active');
            }
        }

        function openTab(evt, tabName) {
            const tabPanes = document.getElementsByClassName("tab-pane");
            for (let i = 0; i < tabPanes.length; i++) {
                tabPanes[i].classList.remove("active");
            }
            const tabBtns = document.getElementsByClassName("tab-btn");
            for (let i = 0; i < tabBtns.length; i++) {
                tabBtns[i].classList.remove("active");
            }
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }

        function handleBooking() {
            const product = @json($product ?? []);
            
            // Check Availability for Units (Not for Trips usually, but can be added if needed)
            const isAvailable = ['tersedia', 'ready', 'available', 'aktif'].includes(product.status?.toLowerCase());
            
            if (!isAvailable && product.category !== 'paket-trip') {
                 alert('Unit masih di sewa');
                 return;
            }

            @auth
                let url = `/checkout/${product.id}?day_type=${selectedType}&qty=1`;
                if (product.category === 'paket-trip') {
                    url += '&type=trip';
                }
                window.location.href = url;
            @else
                openModal();
            @endauth
        }

        function openModal() {
            const modal = document.getElementById('loginModal');
            const loginBtn = modal.querySelector('.login-link-modal');
            const registerBtn = modal.querySelector('.register-link-modal');
            const product = @json($product ?? []);
            
            // Check status in modal too just in case
            const isAvailable = ['tersedia', 'ready', 'available', 'aktif'].includes(product.status?.toLowerCase());
             if (!isAvailable && product.category !== 'paket-trip') {
                 alert('Unit masih di sewa');
                 closeModal();
                 return;
            }

            let url = `/checkout/${product.id}?day_type=${selectedType}&qty=1`;
            if (product.category === 'paket-trip') {
                url += '&type=trip';
            }
            const checkoutUrl = url;

            loginBtn.href = checkoutUrl;
            registerBtn.href = checkoutUrl;

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('loginModal');
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        function sideScrollRelated(direction) {
            const grid = document.getElementById('relatedGrid');
            const scrollAmount = 350 + 32; // card width + gap
            if (direction === 'prev') {
                grid.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                grid.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
@endsection