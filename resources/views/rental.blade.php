@extends('layouts.app')

@section('title', 'Unit Rental - Trans19 Adventure')

@section('content')
    {{-- Hero Section --}}
    <div class="breadcrumbs">
        <a href="/">Home</a>
        <i data-lucide="chevron-right"></i>
        <a href="{{ request()->fullUrl() }}" class="breadcrumb-current">Rental Unit</a>
    </div>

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
                        Setiap pelanggaran hukum & penyalahgunaan kendaraan rental dengan alasan apapun (dipinjamkan,
                        dijaminkan, digadaikan, dijual putus atau gagal bayar) akan kami proses secara HUKUM & akan kami
                        share di sosmed.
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
                        <div class="card-badge-top">Rental Unit</div>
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

            {{-- Functional Pagination --}}
            @if(isset($units) && $units->hasPages())
                <div class="pagination-new reveal">
                    {{-- Previous Page Link --}}
                    @if ($units->onFirstPage())
                        {{-- Hide or Disabled --}}
                    @else
                        <a href="{{ $units->previousPageUrl() }}" class="page-link-new">&lt;</a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($units->links()->elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span class="page-link-new disabled">{{ $element }}</span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $units->currentPage())
                                    <span class="page-link-new active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="page-link-new">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($units->hasMorePages())
                        <a href="{{ $units->nextPageUrl() }}" class="page-link-new">&gt;</a>
                    @else
                        {{-- Hide or Disabled --}}
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Support Banner --}}
    {{-- Support Banner Card --}}
    <section class="support-section-wrapper reveal">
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
            color: var(--booking-orange);
        }

        .breadcrumbs i {
            width: 14px;
            height: 14px;
            color: #828282;
        }

        .breadcrumb-current {
            color: #F1780F !important;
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
            grid-template-columns: repeat(3, 1fr);
            justify-content: center;
            gap: 2rem;
        }

        /* Pagination - Centered */
        .pagination-new {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 60px;
            /* More space */
            border-top: 1px solid #222;
            padding-top: 30px;
        }

        .page-link-new {
            color: #888;
            font-size: 14px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .page-link-new.active,
        .page-link-new:hover {
            color: #FF7E3D;
            font-weight: 700;
        }

        /* Card Style - Matches Image */
        .product-new-card {
            background: #111; /* Dark background */
            border-radius: 24px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
        }

        .product-new-card:hover {
            transform: translateY(-8px);
            background: #252525;
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .product-new-image {
            width: 100%;
            height: 220px; /* Taller image area */
            overflow: hidden;
            position: relative;
            background: radial-gradient(circle at center, rgba(255,255,255,0.05) 0%, transparent 70%); /* Subtle spotlight effect */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .product-new-image img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* Contain image to show full vehicle like pixel art in reference */
            transition: transform 0.5s ease;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.5));
        }

        .product-new-card:hover .product-new-image img {
            transform: scale(1.1);
        }

        .card-badge-top {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 2;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
            text-transform: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .badge-orange {
            background: var(--booking-orange);
            color: white; /* Or black if prefer high contrast */
        }

        .badge-blue {
            background: #2563eb; /* Blue for Jeep */
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .product-new-content {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex: 1;
            background: linear-gradient(to top, rgba(0,0,0,0.2), transparent);
        }

        .product-new-title {
            color: white;
            font-size: 1.5rem !important; /* Larger title */
            font-weight: 800; /* Extra bold */
            margin: 0;
            text-transform: uppercase; /* Uppercase title */
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .product-new-subtitle {
            color: rgba(255, 255, 255, 0.5); /* Muted grey */
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 25px; /* Spacing before footer */
        }

        .product-new-footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .product-new-price {
            color: var(--booking-orange); /* Orange price */
            font-size: 1.4rem;
            font-weight: 800; /* Bold price */
            text-transform: uppercase;
        }

        .product-new-btn {
            background: var(--booking-orange);
            color: #000; /* Black text on orange button usually looks premium/actionable */
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px; /* Pill button */
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(255, 126, 26, 0.4);
        }

        .product-new-btn:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 126, 26, 0.5);
            color: #000;
        }

        /* Support Banner Redesign */
        .support-section-wrapper {
            padding: 80px 5%;
            background: transparent;
        }

        .support-card-orange {
            background: #FF9F1C; /* Rich Orange */
            border-radius: 20px;
            padding: 50px 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(255, 159, 28, 0.2);
        }

        /* Subtle background decoration */
        .support-card-orange::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            pointer-events: none;
        }

        .support-content-left {
            z-index: 2;
        }

        .support-title-large {
            font-size: 3rem;
            font-weight: 900;
            color: #000;
            margin: 0 0 20px 0;
            text-transform: uppercase;
            letter-spacing: -1px;
            line-height: 1;
        }

        .support-contacts-row {
            display: flex;
            gap: 40px;
            font-size: 1.1rem;
            color: #000;
            font-weight: 500;
        }

        .support-contacts-row strong {
            font-weight: 800;
        }

        .support-icon-right {
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .headphones-icon-large {
            width: 120px;
            height: 120px;
            color: rgba(255,255,255,0.8);
            fill: rgba(255,255,255,0.8);
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.1));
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
            .rental-body-new { padding: 60px 5%; }
        }

        @media (max-width: 768px) {
            .unit-grid-new { grid-template-columns: 1fr; }
            .attention-banner-new { flex-direction: column; text-align: center; }
            .support-flex-new { flex-direction: column; text-align: center; gap: 2rem; }
            .support-img-new { display: none; }
        }
    </style>

    <script>document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            const products =
                @json($products ?? [])
                ;

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) entry.target.classList.add('active');
                });
            }

                , {
                    threshold: 0.1
                });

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
                        }

                        else {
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
</script>@endsection