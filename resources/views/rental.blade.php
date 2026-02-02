@extends('layouts.app')

@section('title', 'Price Rental Trail - Trans19 Adventure')

@section('content')
    <section class="rental-header reveal">
        <div class="container">
            <!-- Hero content removed as requested, using image background only via CSS -->
        </div>
    </section>

    <main class="rental-content">
        <div class="container">
            <!-- Trail Units Loop -->
            @foreach($trailUnits as $unit)
            <div class="kaldera-card reveal">
                <!-- Top Section: Price & Image -->
                <div class="card-top">
                    <div class="price-side">
                        <div class="price-group">
                            <span class="label-day">Weekday</span>
                            <h2 class="price-val">{{ number_format($unit->price_weekday ?? $unit->price, 0, ',', '.') }}</h2>
                        </div>
                        <div class="price-group">
                            <span class="label-day">Week End</span>
                            <h2 class="price-val">{{ number_format($unit->price_weekend ?? $unit->price * 1.2, 0, ',', '.') }}</h2>
                        </div>
                        <p class="price-note">*harga sewa 12 jam<br>sewa 24 jam +Rp 25.000,-</p>
                    </div>
                    <div class="image-side">
                        <div class="image-wrapper">
                            <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/trail-unit.jpg') }}" alt="{{ $unit->name }}" class="product-img">
                            <div class="product-name-overlay">{{ $unit->name }}</div>
                            <div class="status-badge {{ $unit->status === 'Tersedia' ? 'available' : 'booked' }}">
                                {{ $unit->status }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Section: Specs & Description -->
                <div class="card-bottom">
                    <div class="specs-side">
                        <h3 class="specs-title">SPESIFIKASI {{ strtoupper($unit->name) }}</h3>
                        <div class="specs-list">
                            @if($unit->specifications && is_array($unit->specifications))
                                @foreach($unit->specifications as $label => $value)
                                    <div class="spec-item">
                                        <span class="spec-label">{{ $label }}</span>
                                        <span class="spec-value">{{ $value }}</span>
                                    </div>
                                @endforeach
                            @else
                                <div class="spec-item">
                                    <span class="spec-label">Ukuran Ban</span>
                                    <span class="spec-value">18" - 21"</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Volume Silinder</span>
                                    <span class="spec-value">150cc</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Suspensi Depan</span>
                                    <span class="spec-value">Upside Down</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Suspensi Belakang</span>
                                    <span class="spec-value">Unitrack</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Panjang x Lebar x Tinggi</span>
                                    <span class="spec-value">2005 x 765 x 1080</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="desc-side">
                        <div class="desc-content">
                            <div class="icon-box">
                                <i data-lucide="wrench"></i>
                            </div>
                            <h2 class="unit-name-title">{{ strtoupper($unit->name) }}</h2>
                            <p class="unit-desc">
                                {{ $unit->description ?? 'Motor trail premium kelas 150cc terbukti tangguh di medan offroad tanpa mengorbankan kenyamanan berkendara dengan shock depan performa tinggi.' }}
                            </p>
                            <a href="/product/{{ $unit->id }}" class="btn-pesan">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Section Title for Jeep -->
            <div class="section-divider">
                <span>ARMADA JEEP 4X4</span>
            </div>

            <!-- Jeep Units Loop -->
            @foreach($jeepUnits as $unit)
            <div class="kaldera-card reveal">
                <div class="card-top">
                    <div class="price-side" style="background: #e67e22;">
                        <div class="price-group">
                            <span class="label-day">Weekday</span>
                            <h2 class="price-val">{{ number_format($unit->price_weekday ?? $unit->price, 0, ',', '.') }}</h2>
                        </div>
                        <div class="price-group">
                            <span class="label-day">Week End</span>
                            <h2 class="price-val">{{ number_format($unit->price_weekend ?? $unit->price * 1.2, 0, ',', '.') }}</h2>
                        </div>
                        <p class="price-note">*harga per paket<br>include bbm & driver</p>
                    </div>
                    <div class="image-side">
                        <div class="image-wrapper">
                            <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/jeep-unit.jpg') }}" alt="{{ $unit->name }}" class="product-img">
                            <div class="product-name-overlay">{{ $unit->name }}</div>
                            <div class="status-badge {{ $unit->status === 'Tersedia' ? 'available' : 'booked' }}">
                                {{ $unit->status }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-bottom">
                    <div class="specs-side">
                        <h3 class="specs-title">SPESIFIKASI {{ strtoupper($unit->name) }}</h3>
                        <div class="specs-list">
                            @if($unit->specifications && is_array($unit->specifications))
                                @foreach($unit->specifications as $label => $value)
                                    <div class="spec-item">
                                        <span class="spec-label">{{ $label }}</span>
                                        <span class="spec-value">{{ $value }}</span>
                                    </div>
                                @endforeach
                            @else
                                <div class="spec-item">
                                    <span class="spec-label">Kapasitas Mesin</span>
                                    <span class="spec-value">4.0L / 2.5L</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Sistem Penggerak</span>
                                    <span class="spec-value">4x4 High/Low Range</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Kapasitas Penumpang</span>
                                    <span class="spec-value">4 - 6 Orang</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Ground Clearance</span>
                                    <span class="spec-value">Tinggi (Ready Offroad)</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="desc-side">
                        <div class="desc-content">
                            <div class="icon-box">
                                <i data-lucide="shield-check"></i>
                            </div>
                            <h2 class="unit-name-title">{{ strtoupper($unit->name) }}</h2>
                            <p class="unit-desc">
                                {{ $unit->description ?? 'Kendaraan 4x4 tangguh yang dirancang khusus untuk menaklukkan lautan pasir Bromo dan rute pegunungan terjal dengan keamanan maksimal.' }}
                            </p>
                            <a href="/product/{{ $unit->id }}" class="btn-pesan">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </main>
@endsection

@section('styles')
    <style>
        :root {
            --kaldera-red: #d32f2f;
            --kaldera-dark: #121212;
            --kaldera-gray: #1a1a1a;
            --kaldera-orange: #f57c00;
            --text-light: #ffffff;
            --text-dim: #b0b0b0;
        }

        .rental-header {
            padding: 0;
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&q=80&w=2070');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0;
        }

        .main-title {
            display: none;
        }

        .text-orange { color: var(--kaldera-orange); }

        .title-underline {
            width: 120px;
            height: 6px;
            background: var(--kaldera-orange);
            margin: 15px auto 0;
            border-radius: 10px;
        }

        .rental-content {
            background: #000;
            padding-top: 8rem;
            padding-bottom: 10rem;
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 5%;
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
            background: var(--kaldera-red);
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
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        /* HOVER ANIMATION: Only trigger when hovering the image wrapper */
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
            font-size: 2rem;
            font-weight: 900;
            text-transform: uppercase;
            opacity: 0;
            transition: all 0.4s ease;
            z-index: 5;
            letter-spacing: 2px;
            pointer-events: none;
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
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
        .status-badge.booked { background: #333; color: #fff; }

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
            color: #ffeb3b; /* Yellow title from image */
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
            color: #64b5f6; /* Soft blue for labels */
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
            color: #8bc34a; /* Green tool icon */
        }

        .unit-name-title {
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--kaldera-orange);
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }

        .unit-desc {
            color: #555;
            font-size: 0.95rem;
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
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        /* Divider */
        .section-divider {
            margin: 8rem 0;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .section-divider span {
            background: #000;
            padding: 0 40px;
            position: relative;
            top: -12px;
            color: #666;
            font-weight: 900;
            letter-spacing: 6px;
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
            .image-side { height: 400px; }
            .price-val { font-size: 3.5rem; }
            .main-title { font-size: 3.5rem; }
        }

        @media (max-width: 768px) {
            .rental-header { padding-top: 7rem; }
            .main-title { font-size: 2.5rem; }
        }
    </style>
@endsection
