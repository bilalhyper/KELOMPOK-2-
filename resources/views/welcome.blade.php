@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero">
        <div class="hero-box">
            <div class="hero-content-overlay">
                <h1>ADVENTURE AWAITS</h1>
                <p>Sewa Kendaraan Terbaik untuk Petualangan Anda</p>
            </div>
        </div>
    </section>    <section class="welcome-section reveal">
        <div class="welcome-container">
            <div class="welcome-content reveal reveal-delay-1">
                <h2 class="welcome-title">Selamat Datang!</h2>
                <p class="welcome-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur sit amet eros nec sapien malesuada fermentum. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; Morbi non lorem vitae turpis facilisis pulvinar. Donec vehicula, justo at efficitur fermentum, erat sapien gravida nisl, nec bibendum odio elit non urna. Integer ac turpis a erat hendrerit consequat. Vivamus vel urna at elit facilisis tincidunt.
                </p>
                <a href="/products" class="welcome-booking-btn">BOOKING SEKARANG</a>
            </div>
            <div class="welcome-image-box reveal reveal-delay-2">
                <div class="image-placeholder-inner"></div>
            </div>
        </div>
    </section><main id="homepage-main">
        <!-- Trail Section -->
        <div class="section-container reveal" id="products-section">
            <h2 class="section-title">TRAIL</h2>
            <div class="product-container" id="trail-container">
                <button class="nav-arrow left" onclick="sideScroll('trail-grid', 'left')"><i data-lucide="chevron-left"></i></button>
                <button class="nav-arrow right" onclick="sideScroll('trail-grid', 'right')"><i data-lucide="chevron-right"></i></button>
                <div class="product-grid" id="trail-grid">
                    <!-- Injected by JS -->
                </div>
            </div>
        </div>

        <!-- Jeep Section -->
        <div class="section-container reveal" id="jeep-container">
            <h2 class="section-title">JEEP</h2>
            <div class="product-container" id="jeep-container">
                <button class="nav-arrow left" onclick="sideScroll('jeep-grid', 'left')"><i data-lucide="chevron-left"></i></button>
                <button class="nav-arrow right" onclick="sideScroll('jeep-grid', 'right')"><i data-lucide="chevron-right"></i></button>
                <div class="product-grid" id="jeep-grid">
                    <!-- Injected by JS -->
                </div>
            </div>
        </div>

        <!-- Paket Trip Section -->
        <div class="trip-section reveal" id="paket-trip-section">
            <div class="section-container">
                <h2 class="section-title">PAKET TRIP</h2>
                <div class="trip-list" id="trip-list">
                    <!-- Injected by JS -->
                </div>
            </div>
        </div>
    </main>
@endsection

@section('styles')
    <style>
        /* Typography & Colors */
        :root {
            --section-title-color: #2c3e50;
            --trip-pink: #0A424D;
            --trip-blue: #9DADCC;
            --trip-btn: #F58220;
            --dark-teal: #063d41;
            --booking-orange: #ff8c00;
        }

        /* Hero */
        .hero {
            padding: 0 !important;
            margin: 0 !important;
        }

        .hero-box {
            width: 100%;
            height: 400px;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1533560205cf0-0e786b402927?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin: 0 !important;
        }

        .hero-content-overlay h1 {
            font-size: 4rem;
            font-weight: 900;
            letter-spacing: 15px;
            margin: 0 0 1rem 0;
            text-shadow: 0 5px 15px rgba(0,0,0,0.5);
        }

        .hero-content-overlay p {
            font-size: 1.2rem;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 0;
        }

        /* Welcome Section */
        .welcome-section {
            background-color: var(--dark-teal);
            padding: 5rem 10%;
            color: white;
            margin: 0 !important;
        }

        .welcome-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .welcome-content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .welcome-title {
            text-align: center;
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 2rem;
            width: 100%;
        }

        .welcome-desc {
            text-align: left; /* Rata kiri sesuai permintaan */
            font-size: 1.1rem;
            line-height: 1.8;
            opacity: 0.9;
            margin-bottom: 3rem;
            max-width: 600px;
        }

        .welcome-booking-btn {
            display: inline-block;
            background-color: var(--booking-orange);
            color: white;
            text-decoration: none;
            padding: 1.2rem 2.5rem;
            border-radius: 4px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .welcome-booking-btn:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }

        .welcome-image-box {
            width: 100%;
            aspect-ratio: 16/10;
            background-color: #d1d1d1;
            border-radius: 4px;
            overflow: hidden;
        }

        .image-placeholder-inner {
            width: 100%;
            height: 100%;
        }

        @media (max-width: 992px) {
            .welcome-container {
                grid-template-columns: 1fr;
                gap: 3rem;
                text-align: center;
            }
            .welcome-title {
                font-size: 2.5rem;
            }
        }

        /* Main Content */
        main {
            padding: 0 !important;
        }

        .section-container {
            padding: 2rem 5%;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--section-title-color);
            margin-bottom: 2rem;
            letter-spacing: 1px;
        }

        .section-title.centered {
            text-align: center;
            margin-bottom: 3rem;
        }

        /* Product Grid Slider */
        .product-container {
            position: relative;
            margin-bottom: 2rem;
        }

        .product-grid {
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 0.5rem 0 1.5rem 0;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .product-grid::-webkit-scrollbar {
            display: none;
        }

        .product-card {
            background: white;
            width: 280px;
            min-width: 280px;
            max-width: 280px;
            flex-shrink: 0;
            cursor: pointer;
            transition: var(--transition);
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            height: 320px;
            background: #e0e0e0; /* Gray placeholder background */
            border-radius: 4px;
            margin-bottom: 1rem;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .product-info h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--text);
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text);
        }

        .product-badge {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .nav-arrow {
            position: absolute;
            top: 40%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: rgba(0,0,0,0.5);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            border: none;
            transition: var(--transition);
        }

        .nav-arrow:hover {
            background: rgba(0,0,0,0.8);
        }

        .nav-arrow.left { left: 10px; }
        .nav-arrow.right { right: 10px; }

        /* Trip Section */
        .trip-section {
            background-color: #ffffff;
            padding: 4rem 0;
            margin-top: 2rem;
        }

        .trip-list {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 5%;
        }

        .trip-card {
            display: flex;
            height: 380px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            cursor: pointer;
        }

        .trip-card:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .trip-info {
            flex: 1.2;
            background-color: var(--trip-pink);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
            padding: 3rem;
            position: relative;
        }

        .trip-info h3 {
            font-size: 4rem;
            font-weight: 950;
            color: white;
            margin: 0;
            line-height: 0.85;
            letter-spacing: -2px;
            text-transform: uppercase;
            word-break: break-word;
        }

        .trip-btn {
            background-color: var(--trip-btn);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: none;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .trip-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .trip-image {
            flex: 1.8;
            background-color: var(--trip-blue);
            position: relative;
            overflow: hidden;
        }

        .trip-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (max-width: 768px) {
            .trip-card {
                height: auto;
                flex-direction: column;
            }
            .trip-info {
                padding: 2rem;
            }
            .trip-info h3 {
                font-size: 2.5rem;
                margin-bottom: 1.5rem;
            }
            .trip-image {
                height: 250px;
            }
            .section-title {
                font-size: 2rem;
            }
        }
    </style>
@endsection

@section('scripts')
    <script>
        const products = @json($products);
        const trailUnits = @json($trailUnits ?? []);
        const jeepUnits = @json($jeepUnits ?? []);

        function renderContent() {
            const trailGrid = document.getElementById('trail-grid');
            const jeepGrid = document.getElementById('jeep-grid');
            const tripList = document.getElementById('trip-list');

            if (trailGrid) {
                trailGrid.innerHTML = trailUnits.map(unit => renderUnitCard(unit)).join('');
            }

            if (jeepGrid) {
                jeepGrid.innerHTML = jeepUnits.map(unit => renderUnitCard(unit)).join('');
            }

            if (tripList) {
                const tripProducts = products.filter(p => p.category === 'paket-trip');
                tripList.innerHTML = tripProducts.map(product => renderTripCard(product)).join('');
            }

            lucide.createIcons();
        }

        function renderUnitCard(unit) {
            const imageUrl = unit.image_path 
                ? `/storage/${unit.image_path}` 
                : 'https://images.unsplash.com/photo-1525160354320-d8e92641c563?q=80&w=1000&auto=format&fit=crop';
            
            return `
                <div class="product-card animate-fade" onclick="window.location='/product/${unit.id}'">
                    <div class="product-image">
                        <img src="${imageUrl}" alt="${unit.name}">
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">${unit.name}</h3>
                        <div class="product-price">Rp${parseInt(unit.price).toLocaleString('id-ID')}</div>
                        <div class="product-badge">${unit.status}</div>
                    </div>
                </div>
            `;
        }

        function renderProductCard(product) {
            return `
                <div class="product-card animate-fade" onclick="window.location='/product/${product.id}'">
                    <div class="product-image">
                        <img src="${product.image}" alt="${product.name}">
                    </div>
                    <div class="product-info">
                        <h3>${product.name}</h3>
                        <div class="price-row">
                            <div class="product-price">Rp${product.price.toLocaleString('id-ID')}</div>
                            <div class="product-badge">${product.sold}</div>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderTripCard(product) {
            return `
                <div class="trip-card animate-fade" onclick="window.location='/product/${product.id}'">
                    <div class="trip-info">
                        <h3>${product.name}</h3>
                        <button class="trip-btn">Pesan Sekarang</button>
                    </div>
                    <div class="trip-image">
                        <img src="${product.image}" alt="${product.name}">
                    </div>
                </div>
            `;
        }

        window.sideScroll = (elementId, direction) => {
            const grid = document.getElementById(elementId);
            const scrollAmount = 300;
            if (direction === 'left') {
                grid.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                grid.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            renderContent();
        });
    </script>
@endsection
