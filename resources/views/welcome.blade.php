@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero">
        <div class="hero-box">
            <div class="hero-content-overlay">
                <div class="hero-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Trans19 Adventure Logo">
                </div>
                <p class="hero-description">
                    Jelajahi keindahan alam dengan pengalaman berkendara yang tak terlupakan. <br>
                    Sewa motor trail dan jeep untuk petualangan Anda di Bromo dan destinasi lainnya.
                </p>
                <div class="hero-actions">
                    <a href="#products-section" class="btn-mulai">Mulai Petualangan</a>
                </div>
            </div>
        </div>
    </section>
    <section class="welcome-section reveal">
        <div class="welcome-container">
            <div class="welcome-content reveal reveal-delay-1">
                <h2 class="welcome-title">Selamat Datang!</h2>
                <p class="welcome-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur sit amet eros nec sapien malesuada fermentum. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; Morbi non lorem vitae turpis facilisis pulvinar. Donec vehicula, justo at efficitur fermentum, erat sapien gravida nisl, nec bibendum odio elit non urna. Integer ac turpis a erat hendrerit consequat. Vivamus vel urna at elit facilisis tincidunt.
                </p>
                <a href="/products" class="welcome-booking-btn">BOOKING SEKARANG</a>
            </div>
            <div class="welcome-image-box reveal reveal-delay-2">
                <div class="image-placeholder-inner" style="background-image: url('{{ asset('images/about-image.png') }}'); background-size: cover; background-position: center;"></div>
            </div>
        </div>
    </section>

    <!-- New Why Choose Us Section -->
    <section class="features-section reveal">
        <div class="features-container">
            <h2 class="features-title">Kenapa pilih <span style="color: var(--booking-orange)">Trans19</span>?</h2>
            <div class="features-grid">
                <div class="feature-card reveal reveal-delay-1">
                    <div class="feature-image">
                        <img src="{{ asset('images/trail-unit.jpg') }}" alt="Rental Trail & Jeep">
                    </div>
                    <div class="feature-content">
                        <h3>Rental Trail <br>& Jeep</h3>
                    </div>
                </div>
                <div class="feature-card reveal reveal-delay-2">
                    <div class="feature-image">
                        <img src="{{ asset('images/jeep-unit.jpg') }}" alt="Guide Trail & Driver Jeep">
                    </div>
                    <div class="feature-content">
                        <h3>Guide Trail <br>& Driver Jeep</h3>
                    </div>
                </div>
                <div class="feature-card reveal reveal-delay-3">
                    <div class="feature-image">
                        <img src="{{ asset('images/highlights/large.png') }}" alt="4 X 4 Offroad">
                    </div>
                    <div class="feature-content">
                        <h3>4 X 4 <br>Offroad</h3>
                    </div>
                </div>
                <div class="feature-card reveal reveal-delay-4">
                    <div class="feature-image">
                        <img src="{{ asset('images/paket-trip.jpg') }}" alt="Paket Trip">
                    </div>
                    <div class="feature-content">
                        <h3>Paket <br>Trip</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Highlight Section -->
    <section class="highlight-section reveal">
        <div class="highlight-container">
            <h2 class="highlight-title" style="text-align: center;">Video Highlight</h2>
            <div class="highlight-grid">
                <div class="highlight-item large reveal reveal-delay-1">
                    <img src="{{ asset('images/highlights/large.png') }}" alt="Highlight Large">
                    <div class="highlight-overlay">
                        <h3>Paket Trip ke coban Talon</h3>
                        <div class="highlight-underline"></div>
                    </div>
                </div>
                <div class="highlight-side-grid">
                    <div class="highlight-item small reveal reveal-delay-2">
                        <img src="{{ asset('images/highlights/small1.png') }}" alt="Highlight Small 1">
                        <div class="highlight-overlay small">
                            <h3 class="small-title">Paket Trip ke coban Talon</h3>
                            <div class="highlight-underline"></div>
                        </div>
                    </div>
                    <div class="highlight-item small reveal reveal-delay-3">
                        <img src="{{ asset('images/highlights/small2.png') }}" alt="Highlight Small 2">
                        <div class="highlight-overlay small">
                            <h3 class="small-title">Paket Trip ke coban Talon</h3>
                            <div class="highlight-underline"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main id="homepage-main">
        <!-- Trail Section -->
        <div class="section-container reveal" id="products-section">
            <h2 class="section-title">TRAIL</h2>
            <div class="product-container" id="trail-container">
                <button class="nav-arrow left" onclick="sideScroll('trail-grid', 'left')"><i data-lucide="chevron-left"></i></button>
                <button class="nav-arrow right" onclick="sideScroll('trail-grid', 'right')"><i data-lucide="chevron-right"></i></button>
                <div class="product-grid" id="trail-grid">
                    @foreach($trailUnits as $unit)
                        <div class="product-card animate-fade" onclick="window.location='/product/{{ $unit->id }}'">
                            <div class="product-image">
                                <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : 'https://images.unsplash.com/photo-1525160354320-d8e92641c563?q=80&w=1000&auto=format&fit=crop' }}" alt="{{ $unit->name }}">
                            </div>
                            <div class="product-info">
                                <h3 class="product-name">{{ $unit->name }}</h3>
                                <div class="price-row">
                                    <div class="product-price">Rp{{ number_format($unit->price, 0, ',', '.') }}</div>
                                    <div class="product-badge">{{ $unit->status === 'Tersedia' ? '0' : $unit->status }} Terjual</div>
                                </div>
                            </div>
                        </div>
                    @endforeach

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
                    @foreach($jeepUnits as $unit)
                        <div class="product-card animate-fade" onclick="window.location='/product/{{ $unit->id }}'">
                            <div class="product-image">
                                <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?q=80&w=1000&auto=format&fit=crop' }}" alt="{{ $unit->name }}">
                            </div>
                            <div class="product-info">
                                <h3 class="product-name">{{ $unit->name }}</h3>
                                <div class="price-row">
                                    <div class="product-price">Rp{{ number_format($unit->price, 0, ',', '.') }}</div>
                                    <div class="product-badge">{{ $unit->status === 'Tersedia' ? '0' : $unit->status }} Terjual</div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

        <!-- Paket Trip Section -->
        <div class="section-container reveal" id="paket-trip-section">
            <h2 class="section-title centered">Pilihan Paket Trip <span style="color: var(--booking-orange)">Wisata</span></h2>
            <div class="product-container">
                <button class="nav-arrow left" onclick="sideScroll('trip-grid', 'left')"><i data-lucide="chevron-left"></i></button>
                <button class="nav-arrow right" onclick="sideScroll('trip-grid', 'right')"><i data-lucide="chevron-right"></i></button>
                <div class="product-grid" id="trip-grid">
                    @foreach($tripPackages as $trip)
                        <div class="trip-new-card animate-fade" onclick="window.location='/product/{{ $trip->id }}?type=trip'">
                            <div class="trip-new-image">
                                <img src="{{ $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg') }}" alt="{{ $trip->name }}">
                            </div>
                            <div class="trip-new-content">
                                <h3 class="trip-new-title">{{ $trip->name }}</h3>
                                <p class="trip-new-subtitle">{{ $trip->highlight ?? 'Highlight Trip Wisata' }}</p>
                                <div class="trip-new-location">
                                    <i data-lucide="map-pin"></i>
                                    <span>{{ $trip->destination ?? 'Malang, Jawa Timur' }}</span>
                                </div>
                                <p class="trip-new-desc">{{ Str::limit($trip->description ?? 'Nikmati keindahan alam dengan paket trip eksklusif kami.', 80) }}</p>
                                <div class="trip-new-footer">
                                    <div class="trip-new-price">Rp{{ number_format($trip->price, 0, ',', '.') }}</div>
                                    <button class="trip-new-btn">Pesan</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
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
            height: calc(100vh - 80px); /* Subtracting navbar height if necessary, or just 100vh */
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('images/hero-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin: 0 !important;
        }

        .hero-content-overlay {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-top-text {
            text-align: center;
            line-height: 1;
        }

        .econique {
            font-size: 1.5rem;
            font-weight: 300;
            opacity: 0.6;
            letter-spacing: 2px;
            display: block;
        }

        .coban-talun {
            font-size: 2.8rem;
            font-weight: 900;
            letter-spacing: 6px;
            margin: -5px 0 0 0;
            opacity: 0.8;
        }

        .hero-logo {
            width: 200px;
            margin: 0.5rem 0;
        }

        .hero-logo img {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));
        }

        .hero-description {
            font-size: 1.1rem;
            line-height: 1.6;
            font-weight: 500;
            max-width: 700px;
            margin: 0 auto;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .hero-actions {
            margin-top: 1rem;
        }

        .btn-mulai {
            display: inline-block;
            background-color: var(--booking-orange);
            color: white;
            text-decoration: none;
            padding: 1rem 3rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(245, 130, 32, 0.4);
        }

        .btn-mulai:hover {
            transform: translateY(-3px);
            filter: brightness(1.1);
            box-shadow: 0 8px 25px rgba(245, 130, 32, 0.5);
        }

        @media (max-width: 768px) {
            .econique { font-size: 1.8rem; }
            .coban-talun { font-size: 2.2rem; letter-spacing: 4px; }
            .hero-logo { width: 200px; }
            .hero-description { font-size: 0.95rem; }
            .btn-mulai { padding: 0.8rem 2rem; }
        }

        /* Welcome Section */
        .welcome-section {
            background-color: #141414;
            padding: 5rem 10% 2rem 10%;
            color: white;
            margin: 0 !important;
        }

        /* Features Section */
        .features-section {
            background-color: #141414;
            padding: 2rem 10% 5rem 10%;
            color: white;
            text-align: center;
        }

        .features-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .features-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 4rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        .feature-card {
            background: #1a1a1a;
            border-radius: 20px;
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid rgba(255,255,255,0.05);
            display: flex;
            flex-direction: column;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            background: #222;
            border-color: var(--booking-orange);
        }

        .feature-image {
            width: 100%;
            aspect-ratio: 16/10;
            overflow: hidden;
        }

        .feature-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .feature-card:hover .feature-image img {
            transform: scale(1.1);
        }

        .feature-content {
            padding: 2.5rem 1.5rem;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature-content h3 {
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0;
            color: white;
            line-height: 1.3;
        }

        @media (max-width: 1200px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .features-grid {
                grid-template-columns: 1fr;
            }
            .features-title {
                font-size: 2.5rem;
            }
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
        main#homepage-main {
            padding: 0 !important;
            background-color: #141414 !important;
        }

        .section-container {
            padding: 2rem 5%;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #ffffff;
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
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 300px;
            min-width: 300px;
            max-width: 300px;
            flex-shrink: 0;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border-radius: 16px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            position: relative;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .product-image {
            width: 100%;
            aspect-ratio: 1/1;
            background: #1a1a1a;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-info {
            text-align: left;
            padding: 0.5rem;
        }

        .product-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #ffffff;
            text-transform: none;
            line-height: 1.2;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.5rem;
        }

        .product-price {
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--booking-orange);
        }

        .product-badge {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 500;
            background: rgba(255, 255, 255, 0.1);
            padding: 4px 10px;
            border-radius: 100px;
            border: 1px solid rgba(255, 255, 255, 0.05);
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

        /* New Trip Card Styles */
        .trip-new-card {
            background: #1e1e1e;
            width: 380px;
            min-width: 380px;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 1rem;
        }

        .trip-new-card:hover {
            transform: translateY(-8px);
            background: #252525;
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .trip-new-image {
            width: 100%;
            aspect-ratio: 16/10;
            overflow: hidden;
        }

        .trip-new-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .trip-new-card:hover .trip-new-image img {
            transform: scale(1.05);
        }

        .trip-new-content {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            flex: 1;
        }

        .trip-new-title {
            color: white;
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .trip-new-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            font-weight: 600;
            margin: 0;
        }

        .trip-new-location {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
            margin-top: 0.4rem;
        }

        .trip-new-location i {
            width: 14px;
            height: 14px;
            margin-top: 2px;
            color: white;
            flex-shrink: 0;
        }

        .trip-new-desc {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.8rem;
            line-height: 1.5;
            margin-top: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .trip-new-footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.5rem;
        }

        .trip-new-price {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .trip-new-btn {
            background: var(--booking-orange);
            color: white;
            border: none;
            padding: 0.5rem 1.8rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .trip-new-btn:hover {
            filter: brightness(1.1);
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .trip-new-card {
                width: 300px;
                min-width: 300px;
            }
            .trip-new-title {
                font-size: 1.3rem;
            }
        }

        /* Highlight Section */
        .highlight-section {
            background-color: #0e0e0e;
            padding: 5rem 10%;
            color: white;
        }

        .highlight-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .highlight-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
            color: #ffffff;
            letter-spacing: -1px;
        }

        .highlight-grid {
            display: grid;
            grid-template-columns: 2.15fr 1fr;
            gap: 2rem;
            height: 650px;
        }

        .highlight-side-grid {
            display: grid;
            grid-template-rows: 1fr 1fr;
            gap: 2rem;
        }

        .highlight-item {
            position: relative;
            border-radius: 4px;
            overflow: hidden;
            background-color: #1a1a1a;
            cursor: pointer;
        }

        .highlight-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
            filter: brightness(0.8);
        }

        .highlight-item:hover img {
            transform: scale(1.05);
            filter: brightness(0.9);
        }

        .highlight-overlay {
            position: absolute;
            bottom: 40px;
            left: 40px;
            right: 40px;
            z-index: 2;
        }

        .highlight-overlay h3 {
            font-size: 2.8rem;
            font-weight: 800;
            color: white;
            margin: 0;
            line-height: 1;
            letter-spacing: -0.5px;
        }

        .highlight-overlay.small {
            bottom: 25px;
            left: 25px;
            right: 25px;
        }

        .highlight-overlay h3.small-title {
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0;
        }

        .highlight-underline {
            height: 3px;
            background-color: white;
            width: 100%;
            max-width: fit-content;
            margin-top: 10px;
            opacity: 1;
        }

        @media (max-width: 992px) {
            .highlight-grid {
                grid-template-columns: 1fr;
                height: auto;
            }
            .highlight-item.large {
                height: 400px;
            }
            .highlight-side-grid {
                height: 400px;
            }
            .highlight-title {
                font-size: 2.5rem;
            }
            .highlight-overlay h3 {
                font-size: 1.8rem;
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
            const tripGrid = document.getElementById('trip-grid');

            if (trailGrid) {
                trailGrid.innerHTML = trailUnits.map(unit => renderUnitCard(unit)).join('');
            }

            if (jeepGrid) {
                jeepGrid.innerHTML = jeepUnits.map(unit => renderUnitCard(unit)).join('');
            }

            if (tripGrid) {
                const tripProducts = products.filter(p => p.category === 'paket-trip');
                tripGrid.innerHTML = tripProducts.map(product => renderTripCard(product)).join('');
            }

            lucide.createIcons();
        }

        function renderUnitCard(unit) {
            const imageUrl = unit.image_path 
                ? `{{ asset('storage') }}/${unit.image_path}` 
                : `{{ asset('images/trail-unit.jpg') }}`;
            
            return `
                <div class="product-card animate-fade" onclick="window.location='/product/${unit.id}'">
                    <div class="product-image">
                        <img src="${imageUrl}" alt="${unit.name}">
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">${unit.name}</h3>
                        <div class="price-row">
                            <div class="product-price">Rp${parseInt(unit.price).toLocaleString('id-ID')}</div>
                            <div class="product-badge">${unit.status === 'Tersedia' ? '0' : unit.status} Terjual</div>
                        </div>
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
                        <h3 class="product-name">${product.name}</h3>
                        <div class="price-row">
                            <div class="product-price">Rp${product.price ? product.price.toLocaleString('id-ID') : '0'}</div>
                            <div class="product-badge">${product.sold || '0'} Terjual</div>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderTripCard(product) {
            return `
                <div class="trip-new-card animate-fade" onclick="window.location='/product/${product.id}?type=trip'">
                    <div class="trip-new-image">
                        <img src="${product.image}" alt="${product.name}">
                    </div>
                    <div class="trip-new-content">
                        <h3 class="trip-new-title">${product.name}</h3>
                        <p class="trip-new-subtitle">Highlight Trip Wisata</p>
                        <div class="trip-new-location">
                            <i data-lucide="map-pin"></i>
                            <span>Malang, Jawa Timur</span>
                        </div>
                        <p class="trip-new-desc">Nikmati keindahan alam dengan paket trip eksklusif kami.</p>
                        <div class="trip-new-footer">
                            <div class="trip-new-price">Rp${product.price ? product.price.toLocaleString('id-ID') : '0'}</div>
                            <button class="trip-new-btn">Pesan</button>
                        </div>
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
            lucide.createIcons();
        });
    </script>
@endsection
