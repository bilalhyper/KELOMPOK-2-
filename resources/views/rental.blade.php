@extends('layouts.app')

@section('title', 'Unit Rental - Trans19 Adventure')

@section('content')
    {{-- Hero Section --}}
    <section class="rental-hero-new">
        <div class="container text-center">
            <h1 class="hero-title-new">UNIT RENTAL</h1>
            <p class="hero-subtitle-new">Petualangan Dimulai Dari Sini</p>
            <div class="breadcrumb-new">
                <a href="{{ url('/') }}">Home</a> » <span>Unit Rental</span>
            </div>
        </div>
    </section>

    <div class="rental-body-new">
        <div class="container">
            {{-- Attention Banner --}}
            <div class="attention-banner-new reveal">
                <div class="banner-icon-new">
                    <div class="icon-circle">
                        <i class="fas fa-exclamation"></i>
                    </div>
                </div>
                <div class="banner-text-new">
                    <h2 class="banner-title-new">PERHATIAN:</h2>
                    <p class="banner-desc-new">
                        Setiap pelanggaran hukum & penyalahgunaan kendaraan rental dengan alasan apapun (dipinjamkan, dijaminkan, digadaikan, dijual putus atau gagal bayar) akan kami proses secara HUKUM & akan kami share di sosmed.
                    </p>
                </div>
            </div>

            {{-- Filter Bar --}}
            <div class="filter-bar-new reveal">
                <button class="filter-btn-new active" data-filter="all">SEMUA UNIT</button>
                <button class="filter-btn-new" data-filter="trail">TRAIL</button>
                <button class="filter-btn-new" data-filter="jeep">JEEP</button>
                {{-- Paket Trip button removed as per initial request --}}
            </div>

            {{-- Unit Grid --}}
            <div class="unit-grid-new">
                {{-- Trail Units --}}
                @foreach($trailUnits as $unit)
                <div class="unit-card-new reveal filter-item" data-category="trail">
                    <div class="card-badges-new">
                        <span class="badge-orange">TRAIL</span>
                        <span class="badge-cyan">{{ $unit->status ?? 'Best Seller' }}</span>
                    </div>
                    <div class="card-img-new">
                        <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/trail-unit.jpg') }}" alt="{{ $unit->name }}">
                    </div>
                    <div class="card-footer-new">
                        <h3 class="unit-name-new">{{ $unit->name }}</h3>
                        <a href="/product/{{ $unit->id }}" class="btn-booking-new">Booking Now</a>
                    </div>
                </div>
                @endforeach

                {{-- Jeep Units --}}
                @foreach($jeepUnits as $unit)
                <div class="unit-card-new reveal filter-item" data-category="jeep">
                    <div class="card-badges-new">
                        <span class="badge-orange" style="background: #FF7E3D;">JEEP</span>
                        <span class="badge-cyan" style="background: #00D1FF;">Popular</span>
                    </div>
                    <div class="card-img-new">
                        <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/jeep-unit.jpg') }}" alt="{{ $unit->name }}">
                    </div>
                    <div class="card-footer-new">
                        <h3 class="unit-name-new">{{ $unit->name }}</h3>
                        <a href="/product/{{ $unit->id }}" class="btn-booking-new">Booking Now</a>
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
            background-color: #0f172a !important; /* Dark theme as in image */
            margin: 0;
            padding: 0;
        }

        .rental-hero-new {
            height: 400px;
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&q=80&w=2070');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            border-bottom: 2px solid #FF7E3D;
            text-align: center;
        }

        .hero-title-new {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        .hero-subtitle-new {
            color: #00D1FF;
            font-size: 1.4rem;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .breadcrumb-new {
            font-size: 0.95rem;
        }

        .breadcrumb-new a {
            color: #FF7E3D;
            text-decoration: none;
        }

        .breadcrumb-new span {
            color: #888;
        }

        .rental-body-new {
            padding: 60px 0;
            background-color: #0f172a;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Attention Banner */
        .attention-banner-new {
            background: #FF7E3D;
            color: #fff;
            padding: 30px 40px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 50px;
            box-shadow: 0 20px 40px rgba(255, 126, 61, 0.2);
        }

        .banner-icon-new .icon-circle {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }

        .banner-title-new {
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .banner-desc-new {
            font-size: 1rem;
            line-height: 1.6;
            font-weight: 400;
        }

        /* Filter Bar */
        .filter-bar-new {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 50px;
        }

        .filter-btn-new {
            background: transparent;
            border: 2px solid #334155;
            color: #fff;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .filter-btn-new.active {
            background: #FF7E3D;
            border-color: #FF7E3D;
            box-shadow: 0 8px 20px rgba(255, 126, 61, 0.3);
        }

        .filter-btn-new:hover:not(.active) {
            border-color: #FF7E3D;
            color: #FF7E3D;
        }

        /* Unit Cards */
        .unit-grid-new {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .unit-card-new {
            background: #fdfdfd;
            border-radius: 25px;
            padding: 20px;
            position: relative;
            transition: all 0.4s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .unit-card-new:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        .card-badges-new {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .badge-orange {
            background: #FF7E3D;
            color: #fff;
            padding: 6px 15px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.75rem;
        }

        .badge-cyan {
            background: #00D1FF;
            color: #fff;
            padding: 6px 15px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.75rem;
        }

        .card-img-new {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .card-img-new img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }

        .card-footer-new {
            text-align: center;
        }

        .unit-name-new {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 20px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-booking-new {
            display: inline-block;
            background: #fff;
            border: 2px solid #eee;
            color: #333;
            padding: 10px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 800;
            transition: all 0.3s;
        }

        .btn-booking-new:hover {
            background: #FF7E3D;
            color: #fff;
            border-color: #FF7E3D;
        }

        /* Support Banner */
        .support-banner-new {
            background: #feca57;
            padding: 40px 0;
            margin-top: 60px;
        }

        .support-flex-new {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .support-title-new {
            font-size: 2.5rem;
            font-weight: 900;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .support-contacts-new {
            font-size: 1.2rem;
            color: #2c3e50;
        }

        .support-img-new {
            width: 180px;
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
            .unit-grid-new { grid-template-columns: repeat(2, 1fr); }
            .hero-title-new { font-size: 2.5rem; }
        }

        @media (max-width: 768px) {
            .unit-grid-new { grid-template-columns: 1fr; }
            .attention-banner-new { flex-direction: column; text-align: center; }
            .support-flex-new { flex-direction: column; text-align: center; }
            .support-img-new { display: none; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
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
