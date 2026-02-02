@extends('layouts.app')

@section('title', 'Paket Trip - Trans19 Adventure')

@section('content')
    <section class="trip-hero-section reveal">
        <div class="container">
            <!-- Hero content removed, using image background only -->
        </div>
    </section>

    <main class="trip-main-content">
        <div class="container">
            <div class="trip-filter-bar reveal">
                <button class="filter-btn active" data-filter="all">Semua Destinasi</button>
                <button class="filter-btn" data-filter="bromo">Bromo</button>
                <button class="filter-btn" data-filter="ijen">Ijen</button>
                <button class="filter-btn" data-filter="malang">Malang</button>
            </div>

            <div class="trip-grid" id="trip-grid">
                @foreach($tripPackages as $trip)
                    <div class="kaldera-card reveal trip-card" data-destination="{{ strtolower($trip->destination) }}">
                        <!-- Top Section: Price & Image -->
                        <div class="card-top">
                            <div class="price-side" style="background: var(--kaldera-red);">
                                <div class="price-group">
                                    <span class="label-day">Special Offer</span>
                                    <h2 class="price-val">{{ number_format($trip->price, 0, ',', '.') }}</h2>
                                </div>
                                <p class="price-note">*harga per orang/paket<br>fasilitas VIP lengkap</p>
                            </div>
                            <div class="image-side">
                                <div class="image-wrapper">
                                    <img src="{{ $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg') }}" alt="{{ $trip->name }}" class="product-img">
                                    <div class="product-name-overlay">{{ $trip->name }}</div>
                                    <div class="status-badge available">
                                        {{ $trip->highlight ?? 'Recommended' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Section: Specs & Description -->
                        <div class="card-bottom">
                            <div class="specs-side">
                                <h3 class="specs-title">DETAIL PAKET {{ strtoupper($trip->name) }}</h3>
                                <div class="specs-list">
                                    @if($trip->specifications && is_array($trip->specifications))
                                        @foreach($trip->specifications as $label => $value)
                                            <div class="spec-item">
                                                <span class="spec-label">{{ $label }}</span>
                                                <span class="spec-value">{{ $value }}</span>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="spec-item">
                                            <span class="spec-label">Destinasi</span>
                                            <span class="spec-value">{{ $trip->destination ?? 'Gunung Bromo' }}</span>
                                        </div>
                                        <div class="spec-item">
                                            <span class="spec-label">Durasi</span>
                                            <span class="spec-value">Full Day / Camping</span>
                                        </div>
                                        <div class="spec-item">
                                            <span class="spec-label">Fasilitas</span>
                                            <span class="spec-value">{{ is_array($trip->includes) ? implode(', ', array_slice($trip->includes, 0, 3)) : 'Jeep, Makan, Tiket' }}</span>
                                        </div>
                                        <div class="spec-item">
                                            <span class="spec-label">Titik Kumpul</span>
                                            <span class="spec-value">Malang / Batu</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="desc-side">
                                <div class="desc-content">
                                    <div class="icon-box">
                                        <i data-lucide="map-pin"></i>
                                    </div>
                                    <h2 class="unit-name-title">{{ strtoupper($trip->name) }}</h2>
                                    <p class="unit-desc">
                                        {{ Str::limit($trip->description ?? 'Nikmati petualangan seru bersama Trans19 Adventure dengan paket wisata eksklusif yang dirancang khusus untuk kenyamanan Anda.', 150) }}
                                    </p>
                                    <a href="/product/{{ $trip->id }}?type=trip" class="btn-pesan">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </main>
@endsection

@section('styles')
    <style>
        :root {
            --kaldera-red: #d32f2f;
            --kaldera-dark: #121212;
            --kaldera-orange: #f57c00;
            --text-dim: #b0b0b0;
        }

        .trip-hero-section {
            padding: 0;
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('{{ asset('images/highlights/large.png') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0;
        }

        .trip-main-content {
            background: #000;
            padding-top: 8rem;
            padding-bottom: 10rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 5%;
        }

        .trip-filter-bar {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 5rem;
        }

        .filter-btn {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.1);
            color: #888;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-btn.active, .filter-btn:hover {
            background: var(--kaldera-orange);
            color: white;
            border-color: var(--kaldera-orange);
        }

        .kaldera-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 5rem;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Top Row */
        .card-top {
            display: flex;
            height: 320px;
        }

        .price-side {
            width: 35%;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #fff;
        }

        .price-group {
            margin-bottom: 1.5rem;
        }

        .label-day {
            font-size: 1.1rem;
            font-weight: 700;
            color: #c8e6c9;
            display: block;
            margin-bottom: 2px;
        }

        .price-val {
            font-size: 1.8rem;
            font-weight: 900;
            line-height: 1;
        }

        .price-note {
            font-size: 0.85rem;
            font-style: italic;
            opacity: 0.9;
        }

        .image-side {
            width: 65%;
            background: #fff;
            position: relative;
            overflow: hidden;
        }

        .image-wrapper {
            width: 100%;
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .image-wrapper:hover .product-img {
            transform: scale(1.1) rotate(1deg);
        }

        .product-name-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.8rem;
            font-weight: 900;
            text-transform: uppercase;
            opacity: 0;
            transition: all 0.4s ease;
            z-index: 5;
            letter-spacing: 2px;
            pointer-events: none;
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
            text-align: center;
            padding: 0 20px;
        }

        .image-wrapper:hover .product-name-overlay {
            opacity: 1;
        }

        .status-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 6px 15px;
            border-radius: 4px;
            font-weight: 800;
            font-size: 0.8rem;
            text-transform: uppercase;
            z-index: 10;
        }

        .status-badge.available { background: var(--kaldera-orange); color: #fff; }

        /* Bottom Row */
        .card-bottom {
            display: flex;
            min-height: 250px;
        }

        .specs-side {
            width: 55%;
            background: #111;
            padding: 2.5rem 2rem;
            color: #fff;
        }

        .specs-title {
            color: #ffeb3b; 
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
        }

        .specs-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .spec-item {
            display: flex;
            justify-content: space-between;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .spec-label {
            color: #64b5f6; 
            font-weight: 600;
            font-size: 0.95rem;
        }

        .spec-value {
            font-weight: 700;
            font-size: 0.95rem;
            text-align: right;
        }

        .desc-side {
            width: 45%;
            background: #fff;
            padding: 2.5rem 2rem;
            display: flex;
            align-items: center;
        }

        .desc-content {
            text-align: center;
            width: 100%;
        }

        .icon-box {
            margin-bottom: 1rem;
        }

        .icon-box i {
            width: 35px;
            height: 35px;
            color: #8bc34a; 
        }

        .unit-name-title {
            font-size: 1.6rem;
            font-weight: 900;
            color: var(--kaldera-orange);
            margin-bottom: 0.8rem;
            letter-spacing: -0.5px;
        }

        .unit-desc {
            color: #555;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            max-width: 350px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-pesan {
            display: inline-block;
            background: var(--kaldera-orange);
            color: #fff;
            padding: 0.8rem 2.5rem;
            border-radius: 4px;
            font-weight: 800;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .btn-pesan:hover {
            background: #000;
            transform: translateY(-3px);
        }

        /* Mobile */
        @media (max-width: 1024px) {
            .card-top, .card-bottom {
                flex-direction: column;
                height: auto;
            }
            .price-side, .image-side, .specs-side, .desc-side {
                width: 100%;
            }
            .image-side { height: 300px; }
        }
    </style>
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const tripCards = document.querySelectorAll('.trip-card');

            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Update active class
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    const filterValue = button.getAttribute('data-filter').toLowerCase();

                    tripCards.forEach(card => {
                        const destination = card.getAttribute('data-destination') || '';
                        const destinationLower = destination.toLowerCase();
                        
                        // Check if the destination contains the filter value
                        if (filterValue === 'all' || destinationLower.includes(filterValue)) {
                            card.style.display = 'flex';
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, 10);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(20px)';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });
        });
    </script>
@endsection

@endsection
