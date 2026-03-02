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
                {{-- Combined Units Loop --}}
                @forelse($units as $unit)
                    @php
                        $isJeep = strtolower($unit->category) === 'jeep';
                        $categoryLabel = $isJeep ? 'JEEP' : 'TRAIL'; // Removed PREMIUM
                        $categoryClass = $isJeep ? 'text-blue' : 'text-orange';
                        $defaultImage = $isJeep ? 'jeep-unit.jpg' : 'trail-unit.jpg';

                        // Dynamic Subtitle: Use explicit subtitle if available, else derive from attributes
                        if ($isJeep) {
                            $subtitle = 'Toyota Hardtop 4x4'; // Or $unit->model if available
                        } else {
                            $subtitle = $unit->cc ? "{$unit->cc}cc" : '150cc';
                        }
                        
                        $isAvailable = in_array(strtolower($unit->status), ['tersedia', 'ready', 'available']);
                        $action = $isAvailable ? "window.location='/product/{$unit->id}'" : "alert('Unit masih di sewa')";
                    @endphp
                    <div class="product-new-card reveal filter-item" data-category="{{ $isJeep ? 'jeep' : 'trail' }}"
                        onclick="{{ $action }}" style="{{ !$isAvailable ? 'opacity: 0.8; cursor: not-allowed;' : '' }}">

                        {{-- Image Section (Nike Style - Floating Rounded) --}}
                        <div class="product-image-container">
                            <div class="product-new-image">
                                <img src="{{ $unit->image_path ? asset('storage/' . str_replace('public/', '', $unit->image_path)) : asset('images/' . $defaultImage) }}"
                                    alt="{{ $unit->name }}" style="{{ !$isAvailable ? 'filter: grayscale(100%);' : '' }}">
                            </div>
                        </div>

                        {{-- Content Section --}}
                        <div class="product-new-content">
                            {{-- Category Label --}}
                            <div class="card-category {{ $categoryClass }}">{{ $categoryLabel }}</div>

                            {{-- Title --}}
                            <h3 class="product-new-title">{{ $unit->name }}</h3>

                            {{-- Subtitle --}}
                            <p class="product-new-subtitle">{{ $subtitle }}</p>

                            {{-- Rating (Added to match Trip) --}}
                            <div class="unit-rating-new">
                                <span class="rating-score-new">{{ number_format($unit->average_rating ?? 0, 1) }}</span>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half-stroke"></i>
                            </div>

                            {{-- Specs Grid Box --}}
                            <div class="specs-grid-new">
                                {{-- Item 1: CC / Capacity --}}
                                <div class="spec-item-new">
                                    <div class="spec-icon-box red-icon">
                                        <i class="fa-solid {{ $isJeep ? 'fa-users' : 'fa-gauge' }}"></i>
                                    </div>
                                    <span
                                        class="spec-text">{{ $isJeep ? ($unit->passenger_capacity ?? '-') : ($unit->cc ? $unit->cc . 'cc' : '-') }}</span>
                                </div>

                                {{-- Item 2: Fuel --}}
                                <div class="spec-item-new">
                                    <div class="spec-icon-box red-icon">
                                        <i class="fa-solid fa-gas-pump"></i>
                                    </div>
                                    <span class="spec-text">{{ $unit->fuel_type ?? 'Bensin' }}</span>
                                </div>

                                {{-- Item 3: Transmission --}}
                                <div class="spec-item-new">
                                    <div class="spec-icon-box orange-icon">
                                        <i class="fa-solid fa-gears"></i>
                                    </div>
                                    <span class="spec-text">{{ $unit->transmission ?? 'Manual' }}</span>
                                </div>

                                {{-- Item 4: Status --}}
                                <div class="spec-item-new">
                                    <div class="spec-icon-box white-icon">
                                        <i
                                            class="fa-solid {{ $isAvailable ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                                    </div>
                                    <span class="spec-text">
                                        {{ $isAvailable ? 'Tersedia' : $unit->status }}
                                    </span>
                                </div>
                            </div>

                            {{-- Spacer --}}
                            <div class="spacer" style="flex-grow: 1;"></div>

                            {{-- Footer Section --}}
                            <div class="product-new-footer">
                                <div class="price-container">
                                    <span class="price-label">Mulai dari</span>
                                    <span class="product-new-price">Rp {{ number_format($unit->price, 0, ',', '.') }}</span>
                                </div>
                                <span class="product-new-btn" style="{{ !$isAvailable ? 'background: #555;' : '' }}">
                                    {{ $isAvailable ? 'BOOKING' : 'DISEWA' }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-white">
                        <p>Belum ada unit tersedia.</p>
                    </div>
                @endforelse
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
    {{-- Terms & Conditions Section --}}
    <section class="support-section reveal">
        <div class="container">
            <div class="support-box">
                <div class="support-content">
                    <h2 class="support-title">Syarat & Ketentuan</h2>
                    <ul class="support-list"
                        style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 15px;">
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle" style="color: #fff; margin-top: 5px;"></i>
                            <span>Penyewa wajib meninggalkan jaminan berupa KTP, STNK, dan 1 unit motor yang masih berlaku.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle" style="color: #fff; margin-top: 5px;"></i>
                            <span>Pembayaran lunas di awal (Full Payment).</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle" style="color: #fff; margin-top: 5px;"></i>
                            <span>Kerusakan yang terjadi dalam jarak maksimal 5 km dari garasi menjadi tanggung jawab penyewa.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle" style="color: #fff; margin-top: 5px;"></i>
                            <span>Kerusakan kampas kopling dikenakan biaya penggantian sebesar Rp100.000.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle" style="color: #fff; margin-top: 5px;"></i>
                            <span>Keterlambatan pengembalian dikenakan denda sesuai ketentuan.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle" style="color: #fff; margin-top: 5px;"></i>
                            <span>Penyewa dilarang melanggar peraturan lalu lintas.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle" style="color: #fff; margin-top: 5px;"></i>
                            <span>Penyewa tidak diperbolehkan meminjamkan atau mengalihkan motor kepada pihak lain tanpa izin pemilik rental.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle" style="color: #fff; margin-top: 5px;"></i>
                            <span>Motor hanya digunakan untuk keperluan pribadi yang wajar, bukan untuk balapan, tindak kriminal, atau dll.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle" style="color: #fff; margin-top: 5px;"></i>
                            <span>Jika motor hilang, penyewa wajib mengganti sesuai harga unit atau kesepakatan yang berlaku.</span>
                        </li>
                    </ul>
                </div>
                <div class="support-image">
                    {{-- Using a different illustration for T&C or keeping generic --}}
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/checklist-illustration-download-in-svg-png-gif-file-formats--task-list-clipboard-business-miscellaneous-pack-illustrations-4849051.png"
                        alt="Terms and Conditions">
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            /* Center the container */
            padding: 0 20px;
            /* Add horizontal padding */
        }

        /* Fix for Font Awesome icons conflict with global font-weight */
        .fas,
        .fa-solid {
            font-weight: 900 !important;
            font-family: "Font Awesome 6 Free" !important;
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
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 40px;
            align-items: stretch;
            /* Ensure equal height */
        }

        /* --- NEW CARD STYLES --- */
        .product-new-card {
            background: #111;
            /* Darker black */
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.08);
            /* Subtle border */
            position: relative;
            height: 100%;
            /* Ensure full height */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .product-new-card:hover {
            transform: translateY(-5px);
            border-color: #FF5D02;
            /* Orange border on hover */
            box-shadow: 0 10px 30px rgba(255, 93, 2, 0.15);
        }

        .product-new-image {
            width: 100%;
            height: 200px;
            /* Fixed height image */
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-bottom: 1px solid #222;
            overflow: hidden;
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

        .product-new-content {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            /* Pushes footer down */
            background: #111;
        }

        /* Category Label */
        .card-category {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .text-blue {
            color: #3b82f6;
        }

        .text-orange {
            color: #FF5D02;
        }

        /* Title & Subtitle */
        .product-new-title {
            color: #FFF;
            font-size: 22px !important;
            font-weight: 900;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.1;
            /* Fix height for alignment */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 50px;
            /* Force 2 lines height */
        }

        .product-new-subtitle {
            color: #888;
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 25px;
            /* Force single line */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Specs Grid Box */
        .specs-box {
            background: #1A1A1A;
            /* Slightly lighter box */
            border-radius: 12px;
            padding: 15px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            /* Spacing between items */
            margin-bottom: 25px;
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #DDD;
            font-weight: 500;
        }

        .spec-item i {
            width: 16px;
            text-align: center;
        }

        .status-box-icon {
            width: 20px;
            height: 20px;
            background: #2ECC71;
            /* Green check bg */
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 11px;
        }

        /* Footer */
        .product-new-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #222;
            padding-top: 20px;
            margin-top: auto;
            /* Ensure it sticks to bottom if flex-grow used */
        }

        .price-container {
            display: flex;
            flex-direction: column;
        }

        .price-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 2px;
        }

        .product-new-price {
            color: #FF7E3D;
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .product-new-btn {
            background: #FF5D02;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            /* Slightly rounded rect, not pill */
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .product-new-btn:hover {
            background: #ff7426;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 93, 2, 0.3);
            color: white;
        }

        /* Support Section */
        .support-section {
            padding: 60px 0;
            background: transparent;
        }

        .support-box {
            background: #F1780F;
            /* Orange */
            border-radius: 20px;
            padding: 40px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(241, 120, 15, 0.3);
        }

        .support-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            pointer-events: none;
        }

        .support-content {
            z-index: 1;
            color: #fff;
        }

        .support-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            color: #fff;
        }

        .support-contacts {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .contact-item {
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .contact-value {
            font-weight: 800;
        }

        .support-image {
            z-index: 1;
            width: 250px;
            display: flex;
            justify-content: center;
        }

        .support-image img {
            width: 100%;
            height: auto;
            max-width: 200px;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.1));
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
            .rental-body-new {
                padding: 60px 5%;
            }
        }

        @media (max-width: 768px) {
            .unit-grid-new {
                grid-template-columns: 1fr;
            }

            .attention-banner-new {
                flex-direction: column;
                text-align: center;
            }

            .support-box {
                flex-direction: column;
                text-align: center;
                padding: 40px 20px;
            }

            .support-contacts {
                justify-content: center;
                flex-direction: column;
                gap: 10px;
            }

            .support-image {
                margin-top: 30px;
                width: 150px;
            }
        }

        /* --- NEW CARD STYLES UPDATES --- */

        .product-image-container {
            padding: 15px;
            padding-bottom: 0;
        }

        .product-new-image {
            width: 100%;
            height: 200px;
            border-radius: 20px;
            /* Rounded corners for Nike style */
            overflow: hidden;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #222;
        }

        .specs-grid-new {
            display: grid;
            grid-template-columns: 1fr 1fr;
            /* 2 columns */
            gap: 15px 10px;
            margin-bottom: 25px;
            background: transparent;
            /* Clean background */
        }

        .spec-item-new {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .spec-icon-box {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-size: 14px;
            background: transparent;
        }

        .red-icon {
            border: 1.5px solid #FF3D71;
            color: #FF3D71;
        }

        .orange-icon {
            border: 1.5px solid #F1780F;
            color: #F1780F;
        }

        .white-icon {
            border: 1.5px solid #FFFFFF;
            color: #FFFFFF;
            border-radius: 50%;
            /* Circle for status */
        }

        .spec-text {
            color: #FFF;
            /* White text */
            font-size: 14px;
            font-weight: 500;
        }

        /* Unit Rating Styles */
        .unit-rating-new {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }

        .rating-score-new {
            font-weight: 700;
            color: #ccc;
            margin-right: 3px;
        }

        .unit-rating-new i {
            font-size: 12px;
            color: #F1780F;
        }

        /* Pagination matching Trip Page */
        .pagination-new {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .page-link-new {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #222;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
            font-size: 14px;
        }

        .page-link-new.active,
        .page-link-new:hover {
            background: #F1780F;
            color: #fff;
        }

        .page-link-new.disabled {
            opacity: 0.5;
            cursor: default;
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
                            item.style.display = 'flex';
                        }

                        else {
                            item.style.display = 'none';
                        }
                    });
                })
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