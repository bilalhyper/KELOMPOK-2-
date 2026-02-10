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
                    Rasakan petualangan tak terlupakan bersama Trans19.
                    Sewa motor trail, jeep offroad, hingga paket trip lengkap dengan guide profesional. <br>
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
                    Trans19 Adventure adalah penyedia layanan rental kendaraan offroad terpercaya untuk petualangan Anda.
                    Kami menawarkan berbagai pilihan motor trail dan jeep yang terawat dengan baik untuk menemani perjalanan
                    Anda menjelajahi keindahan alam Indonesia.
                    Dengan pengalaman bertahun-tahun, kami berkomitmen memberikan layanan terbaik dan kendaraan berkualitas
                    untuk membuat petualangan Anda lebih berkesan dan aman.
                </p>
                <a href="{{ route('unit-rental') }}" class="welcome-booking-btn">Booking Sekarang</a>
            </div>
            <div class="welcome-image-box reveal reveal-delay-2" style="position: relative; overflow: hidden;">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15565.828770964523!2d112.61418381160127!3d-8.015054442084717!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd62797661a6bb7%3A0x30712624c5f15763!2sTRIPTRANS19!5e1!3m2!1sen!2sid!4v1770654724245!5m2!1sen!2sid"
                    width="100%" height="100%" style="border:0; position: absolute; top: 0; left: 0;" allowfullscreen=""
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <!-- New Why Choose Us Section -->
    <section class="features-section reveal">
        <div class="features-container">
            <h2 class="features-title">Kenapa pilih <span style="color: var(--booking-orange)">Trans19</span> ?</h2>
            <div class="features-grid">
                <div class="feature-card reveal reveal-delay-1">
                    <div class="feature-icon-circle">
                        <i data-lucide="bike" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Rental Trail & Jeep</h3>
                        <p>Motor trail & Jeep berkualitas dengan kondisi terbaik untuk petualangan Anda</p>
                        <a href="{{ route('unit-rental') }}" class="feature-learn-more">
                            Lihat selengkapnya <i data-lucide="chevron-right" style="width: 14px;"></i>
                        </a>
                    </div>
                </div>
                <div class="feature-card reveal reveal-delay-2">
                    <div class="feature-icon-circle">
                        <i data-lucide="user-check" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Guide & Driver</h3>
                        <p>Dipandu oleh guide lokal dan driver jeep berpengalaman</p>
                        <a href="#" class="feature-learn-more">
                            Lihat selengkapnya <i data-lucide="chevron-right" style="width: 14px;"></i>
                        </a>
                    </div>
                </div>
                <div class="feature-card reveal reveal-delay-3">
                    <div class="feature-icon-circle">
                        <i data-lucide="car" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div class="feature-content">
                        <h3>4x4 Offroad</h3>
                        <p>Jelajahi medan ekstrem dengan panduan profesional</p>
                        <a href="#" class="feature-learn-more">
                            Lihat selengkapnya <i data-lucide="chevron-right" style="width: 14px;"></i>
                        </a>
                    </div>
                </div>
                <div class="feature-card reveal reveal-delay-4">
                    <div class="feature-icon-circle">
                        <i data-lucide="map" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Paket Trip</h3>
                        <p>Nikmati keindahan alam dengan paket trip yang aman dan nyaman</p>
                        <a href="{{ url('/paket-trip') }}" class="feature-learn-more">
                            Lihat selengkapnya <i data-lucide="chevron-right" style="width: 14px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Highlight Section -->
    <section class="highlight-section reveal">
        <div class="highlight-container">
            <h2 class="section-title centered">Video Highlight</h2>
            <p class="section-desc centered">
                Saksikan keseruan petualangan kami yang telah diabadikan. Rasakan sensasi offroad dan keindahan alam melalui
                lensa kami.
            </p>
            <div class="highlight-grid-bento">
                @php
                    $videos = $highlightVideos->take(3);
                @endphp

                @foreach($videos as $index => $video)
                    <div
                        class="video-card-bento {{ $index == 0 ? 'large-frame' : 'small-frame' }} reveal reveal-delay-{{ $index + 1 }}">
                        <div class="video-thumbnail">
                            <img src="{{ (isset($video->thumbnail_path) && str_contains($video->thumbnail_path, '/')) ? asset('storage/' . $video->thumbnail_path) : asset('images/highlights/large.png') }}"
                                alt="{{ $video->title }}">
                            <div class="play-button" onclick="window.open('{{ $video->video_url }}', '_blank')">
                                <i data-lucide="play" fill="currentColor"></i>
                            </div>
                            <div class="video-overlay-info">
                                <h3>{{ $video->title }}</h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="highlight-actions reveal reveal-delay-4"
                style="margin-top: 3rem; text-align: right; max-width: 1400px; margin-left: auto; margin-right: auto;">
                <a href="/videos" class="btn-lihat-semua">
                    Lihat Selengkapnya
                    <i data-lucide="arrow-right" style="width: 18px; margin-left: 8px;"></i>
                </a>
            </div>
        </div>
    </section>

    <main id="homepage-main">
        <!-- Rental unit Section -->
        <div class="section-container reveal" id="products-section">
            <h2 class="section-title centered">Pilihan Unit Rental</h2>
            <p class="section-desc centered">
                Temukan unit kendaraan terbaik untuk petualangan Anda. Dari motor trail yang tangguh hingga jeep yang
                nyaman, kami siap menemani perjalanan tak terlupakan Anda.
            </p>
            <div class="product-container" id="rental-container">
                <div class="product-grid" id="rental-grid">
                    @foreach(($rentalUnits ?? collect())->take(3) as $unit)
                        <div class="glass-card animate-fade" onclick="window.location='/product/{{ $unit->id }}'">
                            <div class="glass-card-image-wrapper">
                                <img src="{{ $unit->image_path ? asset('storage/' . str_replace('public/', '', $unit->image_path)) : (isset($unit->category) && strtolower($unit->category) == 'jeep' ? asset('images/jeep-unit.jpg') : asset('images/trail-unit.jpg')) }}"
                                    alt="{{ $unit->name }}">
                            </div>
                            <div class="glass-card-content">
                                <div class="glass-card-header">
                                    <h3 class="glass-card-title">
                                        {{ $unit->name }}
                                    </h3>
                                    <p class="glass-card-subtitle">
                                        {{ strtolower($unit->category) == 'jeep' ? 'Offroad Vehicle' : 'Adventure Trail' }}
                                    </p>
                                </div>

                                <div class="glass-card-stats">
                                    <div class="stat-item">
                                        <i data-lucide="{{ strtolower($unit->category) == 'jeep' ? 'users' : 'gauge' }}"></i>
                                        <span>{{ strtolower($unit->category) == 'jeep' ? '6 Pax' : '150cc' }}</span>
                                    </div>
                                    <div class="stat-item">
                                        @if(in_array(strtolower($unit->status), ['tersedia', 'ready']))
                                            <i data-lucide="check-circle" style="color: #22c55e;"></i>
                                            <span style="color: #22c55e;">{{ $unit->status }}</span>
                                        @else
                                            <i data-lucide="x-circle" style="color: #ef4444;"></i>
                                            <span style="color: #ef4444;">{{ $unit->status }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="glass-card-footer">
                                    <div class="glass-price">
                                        <span>Mulai</span>
                                        <strong>Rp{{ number_format($unit->price, 0, ',', '.') }}</strong>
                                    </div>
                                    <span class="btn-pill">
                                        Sewa <i data-lucide="plus" style="width: 14px;"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rental-actions reveal reveal-delay-4"
                style="margin-top: 3rem; text-align: right; max-width: 1100px; margin-left: auto; margin-right: auto;">
                <a href="/unit-rental#rental-list" class="btn-lihat-semua">
                    Lihat Selengkapnya
                    <i data-lucide="arrow-right" style="width: 18px; margin-left: 8px;"></i>
                </a>
            </div>
        </div>

        <!-- Paket Trip Section -->
        <div class="section-container reveal" id="paket-trip-section">
            <h2 class="section-title centered trip-title-gradient">Pilihan Paket Trip Wisata</h2>
            <p class="section-desc centered">
                Pilih paket perjalanan yang dirancang khusus untuk Anda. Nikmati keindahan alam yang menakjubkan dan
                pengalaman petualangan tak terlupakan bersama guide profesional kami.
            </p>
            <div class="product-container">
                <button class="nav-arrow left" onclick="sideScroll('trip-grid', 'left')"><i
                        data-lucide="chevron-left"></i></button>
                <button class="nav-arrow right" onclick="sideScroll('trip-grid', 'right')"><i
                        data-lucide="chevron-right"></i></button>
                <div class="product-grid" id="trip-grid">
                    @foreach($tripPackages ?? [] as $trip)
                        <div class="trip-card-new animate-fade" onclick="window.location='/product/{{ $trip->id }}?type=trip'">
                            <div class="trip-img-wrapper-new">
                                <img src="{{ $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg') }}"
                                    alt="{{ $trip->name }}">
                            </div>
                            <div class="trip-content-new">
                                <h3 class="trip-name-new">{{ $trip->name }}</h3>

                                <p class="trip-description-new">
                                    {{ Str::limit($trip->description ?? 'Lorem ipsum dolor sit amet, consect elit sed do eiusmod tempor incididunt.', 60) }}
                                </p>

                                <div class="trip-footer-new">
                                    <div class="trip-price-block">
                                        <span class="price-label">Mulai dari</span>
                                        <span class="trip-price-new">Rp {{ number_format($trip->price, 0, ',', '.') }}</span>
                                    </div>
                                    <span class="trip-book-btn">
                                        BOOKING
                                    </span>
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
        /* Shared Styles from Packages */
        .trip-card-new {
            background: #1e1e1e;
            /* Match existing dark theme cards */
            width: 320px;
            /* Fixed width for slider */
            min-width: 320px;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.05);
            /* Reset specific package page styles if any conflict */
        }

        .trip-card-new:hover {
            transform: translateY(-8px);
            background: #252525;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .trip-img-wrapper-new {
            width: 100%;
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .trip-img-wrapper-new img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .trip-card-new:hover .trip-img-wrapper-new img {
            transform: scale(1.05);
        }

        .trip-content-new {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-grow: 1;
        }

        .trip-name-new {
            font-size: 20px !important;
            color: #fff;
            font-weight: 700;
            line-height: 1.2;
            margin: 0;
            white-space: normal;
            /* Ensure text wraps */
        }

        .trip-description-new {
            font-size: 14px;
            color: #888;
            line-height: 1.6;
            margin: 0;
            min-height: 46px;
            /* 2 lines */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .trip-footer-new {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: auto;
            /* Push to bottom */
            padding-top: 15px;
            border-top: 1px solid #333;
        }

        .trip-price-block {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .price-label {
            font-weight: 400;
            color: #888;
            font-size: 12px;
        }

        .trip-price-new {
            font-size: 20px;
            /* Slightly smaller for homepage card if needed, or same 22px */
            font-weight: 700;
            color: #F1780F;
        }

        .trip-book-btn {
            background-color: #F1780F;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: background-color 0.3s;
        }

        .trip-book-btn:hover {
            background-color: #d36405;
        }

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
            height: calc(100vh - 80px);
            /* Subtracting navbar height if necessary, or just 100vh */
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.9)), url('{{ asset('images/hero-bg.jpg') }}');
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
            font-size: 14px;
            font-weight: 400;
            letter-spacing: 2px;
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
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.3));
        }

        .hero-description {
            font-size: 14px;
            line-height: 1.6;
            font-weight: 400;
            max-width: 700px;
            margin: 0 auto;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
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
            font-weight: 400;
            font-size: 14px;
            transition: var(--transition);
        }

        .btn-mulai:hover {
            transform: translateY(-3px);
            filter: brightness(1.1);
            box-shadow: 0 8px 25px rgba(245, 130, 32, 0.5);
        }

        @media (max-width: 992px) {
            .hero-box {
                height: 70vh;
            }

            .hero-logo {
                width: 180px;
            }

            .hero-description {
                font-size: 1rem;
            }
        }

        @media (max-width: 768px) {
            .econique {
                font-size: 1.8rem;
            }

            .coban-talun {
                font-size: 2.2rem;
                letter-spacing: 4px;
            }

            .hero-logo {
                width: 200px;
            }

            .hero-description {
                font-size: 0.95rem;
            }

            .btn-mulai {
                padding: 0.8rem 2rem;
            }
        }

        /* Welcome Section */
        .welcome-section {
            background-color: #141414;
            padding: 80px 10%;
            color: white;
            margin: 0 !important;
        }

        /* Features Section */
        .features-section {
            background-color: #141414;
            padding: 80px 10%;
            color: white;
            text-align: center;
        }

        .features-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .features-title {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 2.5rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .feature-card {
            background: linear-gradient(180deg, #111111 0%, #1a1a1a 60%, #3a2212 100%);
            /* Simulating the glow at bottom */
            border-radius: 20px;
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            position: relative;
            height: 100%;
            min-height: 320px;
            /* Taller card */
            justify-content: flex-start;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 126, 61, 0.3);
            box-shadow: 0 15px 40px rgba(255, 126, 61, 0.15);
            /* Orange glow on hover */
        }

        .feature-icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            /* Glassy circle */
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            color: #FF8C00;
            /* Orange icon */
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.5);
        }

        /* Inner glow for icon */
        .feature-icon-circle i {
            filter: drop-shadow(0 0 5px rgba(255, 140, 0, 0.5));
        }

        .feature-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            text-align: left;
            padding: 0;
            /* Removing previous padding */
        }

        .feature-content h3 {
            font-size: 1.5rem !important;
            font-weight: 700 !important;
            margin: 0;
            color: white;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .feature-content p {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.6;
            margin: 0;
            margin-bottom: auto;
            /* Push link to bottom */
        }

        .feature-learn-more {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .feature-learn-more:hover {
            color: #FF8C00;
            gap: 8px;
            /* Animate arrow */
        }

        @media (max-width: 1200px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .features-section {
                padding: 50px 5%;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .features-title {
                font-size: 24px;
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
            align-items: flex-start;
            /* Ubah ke flex-start agar semua konten di dalamnya rata kiri */
            text-align: left;
        }

        .welcome-title {
            text-align: left;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 2rem;
            width: 100%;
        }

        .welcome-desc {
            text-align: left;
            font-size: 14px;
            line-height: 1.8;
            opacity: 0.9;
            margin-bottom: 3rem;
            max-width: 650px;
            /* Sedikit diperlebar agar seimbang dengan rata kiri */
        }

        .welcome-booking-btn {
            display: inline-block;
            background-color: var(--booking-orange);
            color: white;
            text-decoration: none;
            padding: 0.8rem 1.8rem;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.95rem;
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
            .welcome-section {
                padding: 60px 5%;
            }

            .welcome-container {
                grid-template-columns: 1fr;
                gap: 2.5rem;
                text-align: center;
            }

            .welcome-content {
                align-items: center;
                text-align: center;
            }

            .welcome-title {
                text-align: center;
                font-size: 24px;
            }

            .welcome-desc {
                text-align: center;
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 480px) {
            .welcome-title {
                font-size: 22px;
            }

            .welcome-booking-btn {
                width: 100%;
                text-align: center;
            }
        }

        /* Main Content */
        main#homepage-main {
            padding: 0 !important;
            background-color: #141414 !important;
        }

        .section-container {
            padding: 80px 10%;
        }

        .section-title {
            font-size: 30px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 2rem;
            letter-spacing: 1px;
        }

        .section-title.centered {
            text-align: center;
            margin-bottom: 1.5rem;
            /* Reduced from 3rem to accommodate description */
        }

        .section-desc {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 3rem;
            line-height: 1.6;
        }

        .section-desc.centered {
            text-align: center;
            margin-left: auto;
            margin-right: auto;
            max-width: 700px;
        }

        .trip-title-gradient {
            font-family: 'Poppins', sans-serif !important;
            background: linear-gradient(to right, #F0E7FD, #F1780F);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            font-weight: 800;
        }

        /* Product Grid Slider */
        .product-container {
            position: relative;
            margin: 0 auto 2rem auto;
            width: 100%;
            max-width: 1200px;
            /* Lebar section agar tombol di pojok */
        }

        .product-grid {
            display: flex;
            justify-content: flex-start;
            gap: 1.5rem;
            padding: 1rem 0;
            margin: 0 auto;
            width: fit-content;
            max-width: 828px;
            /* Tampilkan maks 3 card */
            overflow-x: auto;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .product-grid::-webkit-scrollbar {
            display: none;
        }

        /* Specific Grid for Rental Units (3 in 1 row) */
        #rental-grid {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 2.5rem !important;
            max-width: 1100px !important;
            margin: 0 auto !important;
            width: fit-content !important;
            overflow: visible !important;
            padding: 2rem 0 !important;
        }

        #rental-grid .product-new-card {
            width: 320px;
            min-width: 320px;
        }

        #rental-grid .product-new-image {
            height: 200px;
        }

        @media (max-width: 1100px) {
            #rental-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 2rem !important;
            }
        }

        @media (max-width: 768px) {
            .section-container {
                padding: 50px 5%;
            }

            .section-title {
                font-size: 24px;
            }

            #rental-grid {
                grid-template-columns: 1fr !important;
                gap: 1.5rem !important;
            }

            #rental-grid .product-new-card {
                width: 100%;
                min-width: 0;
            }
        }

        .product-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 260px;
            min-width: 260px;
            max-width: 260px;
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
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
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
            font-size: 20px !important;
            font-weight: 400;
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
            font-weight: 400;
            font-size: 14px;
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
            top: 45%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            background: rgba(80, 80, 80, 0.8);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 50;
            border: 2px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .nav-arrow:hover {
            background: rgba(120, 120, 120, 1);
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        }

        .nav-arrow.left {
            left: 0;
        }

        .nav-arrow.right {
            right: 0;
        }

        /* Universal Modern Card Styles */
        .product-new-card {
            background: #1e1e1e;
            width: 260px;
            min-width: 260px;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 1rem;
            scroll-snap-align: start;
            flex-shrink: 0;
        }

        /* Large card sizing for Paket Trip */
        #paket-trip-section .product-new-card {
            width: 320px;
            min-width: 320px;
        }

        #paket-trip-section .product-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        #paket-trip-section .product-grid {
            gap: 2rem;
            margin: 0 auto;
            width: fit-content;
            max-width: 1024px;
            /* Tampilkan maks 3 large card */
            scroll-snap-type: x mandatory;
            justify-content: flex-start;
            overflow-x: auto;
            /* Ensure scroll is allowed */
            scrollbar-width: none;
        }

        .product-new-card:hover {
            transform: translateY(-8px);
            background: #252525;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .product-new-image {
            width: 100%;
            height: 140px;
            /* Diperkecil dari 180px */
            overflow: hidden;
            position: relative;
        }

        .badge-include-driver {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 140, 0, 0.9);
            /* Booking Orange with opacity */
            backdrop-filter: blur(4px);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            z-index: 10;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        #paket-trip-section .product-new-image {
            height: 260px;
        }

        .product-new-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-new-card:hover .product-new-image img {
            transform: scale(1.05);
        }

        /* Glass Card Design (Replaces Product New Card for Rental) */
        .glass-card {
            background: rgba(30, 30, 30, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 12px;
            width: 300px;
            /* Slightly wider */
            min-width: 300px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            backdrop-filter: blur(12px);
            cursor: pointer;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        .glass-card:hover {
            transform: translateY(-10px) scale(1.02);
            background: rgba(40, 40, 40, 0.8);
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.6);
        }

        .glass-card-image-wrapper {
            width: 100%;
            height: 220px;
            /* Taller image */
            border-radius: 18px;
            overflow: hidden;
            position: relative;
        }

        .glass-card-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .glass-card:hover .glass-card-image-wrapper img {
            transform: scale(1.1);
        }

        .badge-glass {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            color: white;
            padding: 6px 12px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 600;
            z-index: 5;
            display: flex;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .glass-card-content {
            padding: 4px 8px 8px 8px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .glass-card-header {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }

        .glass-card-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1.2;
        }

        .verified-icon {
            width: 18px;
            height: 18px;
            color: #22c55e;
            /* Green check color */
            fill: rgba(34, 197, 94, 0.1);
        }

        .glass-card-subtitle {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            margin: 0;
            font-weight: 400;
        }

        .glass-card-stats {
            display: flex;
            gap: 16px;
            padding: 10px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .stat-item i {
            width: 16px;
            height: 16px;
            color: var(--booking-orange);
        }

        .glass-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 4px;
        }

        .glass-price {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            line-height: 1.1;
        }

        .glass-price span {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 2px;
        }

        .glass-price strong {
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
        }

        .btn-pill {
            background: var(--booking-orange);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 100px;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.3s ease;

        }

        .btn-pill:hover {
            filter: brightness(1.1);
            transform: scale(1.05);
        }

        #rental-grid .glass-card {
            width: 100%;
            max-width: 340px;
        }

        /* Adjust trip cards if needed, or leave them */

        #paket-trip-section .product-new-content {
            padding: 2.5rem 1.8rem;
            gap: 0.8rem;
        }

        #paket-trip-section .product-new-title {
            font-size: 20px !important;
            margin-bottom: 0.5rem;
        }

        #paket-trip-section .product-new-price {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .product-new-title {
            color: white;
            font-size: 20px !important;
            font-weight: 400;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .product-new-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            font-weight: 600;
            margin: 0;
        }

        .product-new-features {
            list-style: none;
            padding: 0;
            margin: 0.1rem 0 0.3rem 0;
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
        }

        .product-new-features li {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #ffffff;
            font-size: 14px;
        }

        .product-new-desc {
            color: #ffffff;
            font-size: 14px;
            line-height: 1.3;
            margin: 0;
        }

        .product-new-features li i {
            width: 14px;
            height: 14px;
            color: white;
            flex-shrink: 0;
        }

        .product-new-footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.3rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .product-new-price {
            color: white;
            font-size: 14px;
            font-weight: 400;
        }

        .product-new-btn {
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

        .product-new-btn:hover {
            filter: brightness(1.1);
            transform: scale(1.05);
        }

        @media (max-width: 992px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .welcome-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        @media (max-width: 768px) {
            .product-new-card {
                width: 240px;
                min-width: 240px;
            }

            #paket-trip-section .product-new-card {
                width: 280px;
                min-width: 280px;
            }

            .product-new-title {
                font-size: 18px !important;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 22px !important;
            }
        }

        /* Highlight Section Redesign */
        .highlight-section {
            background-color: #0A0A0A;
            padding: 80px 10% 120px 10%;
            color: white;
        }

        .highlight-grid-bento {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            grid-template-rows: repeat(2, 220px);
            gap: 1.5rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .video-card-bento {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
        }

        .video-card-bento.large-frame {
            grid-row: span 2;
        }

        .video-card-bento:hover {
            transform: scale(1.02);
            border-color: var(--booking-orange);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .video-card-bento .video-thumbnail {
            width: 100%;
            height: 100%;
            aspect-ratio: unset;
        }

        .video-card-bento img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-overlay-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2rem;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
            z-index: 3;
        }

        .video-overlay-info h3 {
            margin: 0;
            color: white;
            font-size: 1.4rem;
            font-weight: 700;
        }

        .large-frame .video-overlay-info h3 {
            font-size: 2rem;
        }

        @media (max-width: 992px) {
            .highlight-grid-bento {
                grid-template-columns: 1fr;
                grid-template-rows: auto;
            }

            .video-card-bento.large-frame {
                grid-row: span 1;
                height: 400px;
            }

            .video-card-bento.small-frame {
                height: 250px;
            }
        }

        .btn-lihat-semua {
            display: inline-flex;
            align-items: center;
            background-color: var(--booking-orange);
            color: white;
            text-decoration: none;
            padding: 1rem 3rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            transition: var(--transition);
        }

        .btn-lihat-semua:hover {
            background-color: var(--booking-orange);
            color: white;
            transform: translateY(-3px);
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
                : (unit.category === 'Jeep' ? `{{ asset('images/jeep-unit.jpg') }}` : `{{ asset('images/trail-unit.jpg') }}`);

            const features = unit.category === 'Jeep'
                ? `<li><i data-lucide="check"></i><span>Kapasitas 6 Orang</span></li>
                                                               <li><i data-lucide="check"></i><span>Include Driver</span></li>
                                                               <li><i data-lucide="check"></i><span>Jemput Malkot</span></li>`
                : `<li><i data-lucide="check"></i><span>Kondisi Unit Sehat</span></li>
                                                               <li><i data-lucide="check"></i><span>Gear Lengkap (Helm/Glove)</span></li>
                                                               <li><i data-lucide="check"></i><span>Free BBM & Guide Jalur</span></li>`;

            return `
                                                            <div class="product-new-card animate-fade" onclick="window.location='/product/${unit.id}'">
                                                                <div class="product-new-image">
                                                                    <img src="${imageUrl}" alt="${unit.name}">
                                                                </div>
                                                                <div class="product-new-content">
                                                                    <h3 class="product-new-title">${unit.name}</h3>
                                                                    <ul class="product-new-features">
                                                                        ${features}
                                                                    </ul>
                                                                    <div class="product-new-footer">
                                                                        <div class="product-new-price">Rp${parseInt(unit.price).toLocaleString('id-ID')}</div>
                                                                        <button class="product-new-btn">Pesan</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        `;
        }

        function renderProductCard(product) {
            return `
                                                            <div class="product-new-card animate-fade" onclick="window.location='/product/${product.id}'">
                                                                <div class="product-new-image">
                                                                    <img src="${product.image}" alt="${product.name}">
                                                                </div>
                                                                <div class="product-new-content">
                                                                    <h3 class="product-new-title">${product.name}</h3>
                                                                    <ul class="product-new-features">
                                                                        <li><i data-lucide="check"></i><span>Premium Quality Service</span></li>
                                                                        <li><i data-lucide="check"></i><span>Best Experience Guaranteed</span></li>
                                                                        <li><i data-lucide="check"></i><span>Verified Adventure Unit</span></li>
                                                                    </ul>
                                                                    <div class="product-new-footer">
                                                                        <div class="product-new-price">Rp${product.price ? product.price.toLocaleString('id-ID') : '0'}</div>
                                                                        <button class="product-new-btn">Pesan</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        `;
        }

        function renderTripCard(product) {
            return `
                                                            <div class="product-new-card animate-fade" onclick="window.location='/product/${product.id}?type=trip'">
                                                                <div class="product-new-image">
                                                                    <img src="${product.image}" alt="${product.name}">
                                                                </div>
                                                                <div class="product-new-content">
                                                                    <h3 class="product-new-title">${product.name}</h3>
                                                                    <p class="product-new-subtitle" style="color: #ffffff; font-weight: 600; margin-bottom: 0.8rem;">${product.highlight || 'Highlight Trip Wisata'}</p>
                                                                    <div style="display: flex; gap: 10px; margin-bottom: 1rem; align-items: flex-start;">
                                                                        <i data-lucide="map-pin" style="width: 18px; height: 18px; color: white; flex-shrink: 0; margin-top: 2px;"></i>
                                                                        <span style="font-size: 0.8rem; color: #ffffff; line-height: 1.4;">${product.destination || 'Malang, Jawa Timur'}</span>
                                                                    </div>
                                                                    <p style="color: #ffffff; font-size: 0.8rem; line-height: 1.5; opacity: 0.8; margin-bottom: 1rem;">
                                                                        ${product.description ? (product.description.length > 120 ? product.description.substring(0, 120) + '...' : product.description) : 'Nikmati keindahan alam dengan paket trip eksklusif kami.'}
                                                                    </p>
                                                                    <div class="product-new-footer">
                                                                        <div class="product-new-price">Rp${product.price ? product.price.toLocaleString('id-ID') : '0'}</div>
                                                                        <button class="product-new-btn">Pesan</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        `;
        }



        window.sideScroll = (elementId, direction) => {
            const grid = document.getElementById(elementId);
            const card = grid.querySelector('.product-new-card');
            if (!card) return;

            // Calculate scroll amount: card width + gap
            const style = window.getComputedStyle(grid);
            const gap = parseInt(style.gap) || 0;
            const scrollAmount = card.offsetWidth + gap;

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