@extends('layouts.app')

@section('title', 'Unit Rental - Trans19 Adventure')

@section('content')
    {{-- Hero Section --}}
    <section class="rental-hero-new">
        <div class="container text-center">
            <h1 class="hero-title-new">Unit Rental</h1>
            <p class="hero-subtitle-new">Petualangan Dimulai Dari Sini</p>
            <div class="breadcrumb-new">
                <a href="{{ url('/') }}">Home</a> » <a href="{{ request()->fullUrl() }}">Unit Rental</a>
            </div>
        </div>
    </section>

    <div class="rental-body-new" id="rental-list">
        <div class="container">
            {{-- Attention Banner --}}
            <div class="attention-banner-new reveal">
                <div class="banner-icon-new">
                    <div class="icon-circle">
                        <i class="fas fa-exclamation"></i>
                    </div>
                </div>
                <div class="banner-text-new">
                    <h2 class="banner-title-new">Perhatian:</h2>
                    <p class="banner-desc-new">
                        Setiap pelanggaran hukum & penyalahgunaan kendaraan rental dengan alasan apapun (dipinjamkan, dijaminkan, digadaikan, dijual putus atau gagal bayar) akan kami proses secara HUKUM & akan kami share di sosmed.
                    </p>
                </div>
            </div>

            {{-- Filter Bar --}}
            <div class="filter-bar-new reveal">
                <button class="filter-btn-new active" data-filter="all">Semua Unit</button>
                <button class="filter-btn-new" data-filter="trail">Trail</button>
                <button class="filter-btn-new" data-filter="jeep">Jeep</button>
                {{-- Paket Trip button removed as per initial request --}}
            </div>

            {{-- Unit Grid --}}
            <div class="unit-grid-new">
                {{-- Trail Units --}}
                @foreach($trailUnits ?? [] as $unit)
                <div class="product-new-card reveal filter-item" data-category="trail" onclick="window.location='/product/{{ $unit->id }}'">
                    <div class="product-new-image">
                        <div class="card-badge-top">Trail</div>
                        <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/trail-unit.jpg') }}" alt="{{ $unit->name }}">
                    </div>
                    <div class="product-new-content">
                        <h3 class="product-new-title">{{ $unit->name }}</h3>
                        <p class="product-new-subtitle">Kawasaki KLX 150cc</p>
                        <div class="product-new-footer">
                            <span class="product-new-price">Rp{{ number_format($unit->price, 0, ',', '.') }}</span>
                            <button class="product-new-btn">Booking</button>
                        </div>
                    </div>
                </div>
                @endforeach

                {{-- Jeep Units --}}
                @foreach($jeepUnits ?? [] as $unit)
                <div class="product-new-card reveal filter-item" data-category="jeep" onclick="window.location='/product/{{ $unit->id }}'">
                    <div class="product-new-image">
                        <div class="card-badge-top">Jeep</div>
                        <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/jeep-unit.jpg') }}" alt="{{ $unit->name }}">
                    </div>
                    <div class="product-new-content">
                        <h3 class="product-new-title">{{ $unit->name }}</h3>
                        <p class="product-new-subtitle">Toyota Hardtop 4x4</p>
                        <div class="product-new-footer">
                            <span class="product-new-price">Rp{{ number_format($unit->price, 0, ',', '.') }}</span>
                            <button class="product-new-btn">Booking</button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Support Banner --}}
    <section class="support-banner-new reveal">
        <div class="container">
            <div class="support-flex-new">
                <div class="support-info-new">
                    <h2 class="support-title-new">Perlu Bantuan?</h2>
                    <p class="support-contacts-new">
                        Telephone : <strong>085104711117</strong> &nbsp;&nbsp;&nbsp; 
                        Whatsapp : <strong>085733311117</strong>
                    </p>
                </div>
                <div class="support-img-new">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/customer-support-illustration-download-in-svg-png-gif-file-formats--call-center-service-concept-pack-business-illustrations-4849045.png" alt="Support">
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #0A0A0A !important;
            margin: 0;
            padding: 0;
        }

        .rental-hero-new {
            height: calc(100vh - 80px);
            background: linear-gradient(rgba(10, 10, 10, 0.7), rgba(10, 10, 10, 0.7)), url('{{ asset('images/hero-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            border-bottom: 2px solid var(--booking-orange);
            text-align: center;
        }

        .hero-title-new {
            font-size: 25px !important;
            font-weight: 400 !important;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        .hero-subtitle-new {
            color: var(--booking-orange);
            font-size: 14px;
            margin-bottom: 15px;
            font-weight: 400;
        }

        .breadcrumb-new {
            font-size: 14px;
        }

        .breadcrumb-new a {
            color: var(--booking-orange);
            text-decoration: none;
        }

        .rental-body-new {
            padding: 80px 10%;
            background-color: #0A0A0A;
        }

        /* Attention Banner */
        .attention-banner-new {
            background: rgba(255, 93, 2, 0.1);
            color: #fff;
            padding: 30px 40px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 60px;
            border: 1px solid rgba(255, 93, 2, 0.2);
        }

        .banner-icon-new .icon-circle {
            width: 60px;
            height: 60px;
            background: var(--booking-orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .banner-title-new {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--booking-orange);
        }

        .banner-desc-new {
            font-size: 14px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.8);
        }

        /* Filter Bar */
        .filter-bar-new {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 60px;
        }

        .filter-btn-new {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: none;
            font-size: 14px;
        }

        .filter-btn-new.active {
            background: var(--booking-orange);
            border-color: var(--booking-orange);
            color: white;
            box-shadow: 0 8px 20px rgba(255, 93, 2, 0.3);
        }

        .filter-btn-new:hover:not(.active) {
            border-color: var(--booking-orange);
            color: var(--booking-orange);
        }

        /* Unit Grid */
        .unit-grid-new {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            justify-content: center;
            gap: 2.5rem;
        }

        /* Same Card Style as Welcome */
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
        }

        .product-new-card:hover {
            transform: translateY(-8px);
            background: #252525;
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .product-new-image {
            width: 100%;
            height: 140px;
            overflow: hidden;
            position: relative;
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

        .card-badge-top {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 2;
            background: var(--booking-orange);
            color: white;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 400;
            text-transform: none;
        }

        .product-new-content {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            flex: 1;
        }

        .product-new-title {
            color: white;
            font-size: 20px !important;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .product-new-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 10px;
        }

        .product-new-footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.2rem;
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
            padding: 0.6rem 1.5rem;
            border-radius: 12px;
            font-weight: 400;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
        }

        .product-new-btn:hover {
            filter: brightness(1.1);
            transform: scale(1.05);
        }

        /* Support Banner */
        .support-banner-new {
            background: #FFB302;
            padding: 50px 10%;
            margin-top: 80px;
        }

        .support-flex-new {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin: 0 auto;
        }

        .support-title-new {
            font-size: 25px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 10px;
        }

        .support-contacts-new {
            font-size: 14px;
            color: #1a1a1a;
            font-weight: 400;
        }

        .support-img-new {
            width: 250px;
        }

        .support-img-new img {
            width: 100%;
        }

        /* Reveal */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 1024px) {
            .hero-title-new { font-size: 25px; }
            .rental-body-new { padding: 60px 5%; }
        }

        @media (max-width: 768px) {
            .unit-grid-new { grid-template-columns: 1fr; }
            .attention-banner-new { flex-direction: column; text-align: center; }
            .support-flex-new { flex-direction: column; text-align: center; gap: 2rem; }
            .support-img-new { display: none; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const products = @json($products ?? []);
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) entry.target.classList.add('active');
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

            const buttons = document.querySelectorAll('.filter-btn-new');
            const items = document.querySelectorAll('.filter-item');

            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    buttons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const filter = btn.dataset.filter;

                    items.forEach(item => {
                        if (filter === 'all' || item.dataset.category === filter) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });

            // Handle filter from URL query
            const urlParams = new URLSearchParams(window.location.search);
            const filterParam = urlParams.get('filter');
            if (filterParam) {
                const targetBtn = document.querySelector(`.filter-btn-new[data-filter="${filterParam}"]`);
                if (targetBtn) targetBtn.click();
            }
        });
    </script>
@endsection
