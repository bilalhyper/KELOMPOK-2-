@extends('layouts.app')

@section('title', 'Trip Wisata - Trans19 Adventure')

@section('content')
    {{-- Hero Section matching the image --}}
    <section class="trip-hero-new">
        <div class="container text-center">
            <h1 class="hero-title-new">Trip Wisata</h1>
            <div class="breadcrumb-new">
                <a href="{{ url('/') }}">Home</a> » <a href="{{ request()->fullUrl() }}">Trip Wisata</a>
            </div>
        </div>
    </section>

    <main class="trip-body-new" id="trip-list">
        <div class="container">
            {{-- Trip Grid in 3 columns --}}
            <div class="trip-grid-new">
                @foreach($tripPackages ?? [] as $trip)
                <div class="trip-card-new reveal">
                    <a href="/product/{{ $trip->id }}?type=trip" class="trip-link-new">
                        <div class="trip-img-wrapper-new">
                            <img src="{{ $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg') }}" alt="{{ $trip->name }}">
                        </div>
                        <h3 class="trip-name-new">{{ $trip->name }}</h3>
                    </a>
                </div>
                @endforeach
            </div>

            {{-- Simple Pagination matching image --}}
            <div class="pagination-new reveal">
                <span class="page-link-new active">1</span>
                <span class="page-link-new">2</span>
                <span class="page-link-new">></span>
            </div>
        </div>
    </main>

    {{-- Support Banner matching image --}}
    <section class="support-banner-new reveal">
        <div class="container">
            <div class="support-content-new">
                <div class="support-text-new">
                    <h2 class="support-heading-new">Perlu Bantuan?</h2>
                    <p class="support-detail-new">
                        Telephone : <strong>085104711117</strong> &nbsp;&nbsp;&nbsp; 
                        Whatsapp : <strong>085733311117</strong>
                    </p>
                </div>
                <div class="support-avatar-new">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/customer-support-illustration-download-in-svg-png-gif-file-formats--call-center-service-concept-pack-business-illustrations-4849045.png" alt="Support Person">
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        body {
            background-color: #f8f9fa !important;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* Hero Section */
        .trip-hero-new {
            height: calc(100vh - 80px);
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('images/hero-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-align: center;
        }

        .hero-title-new {
        font-size: 25px !important;
        font-weight: 400 !important;
        margin-bottom: 10px;
    }

        .breadcrumb-new {
            font-size: 14px;
            opacity: 0.9;
        }

        .breadcrumb-new a {
            color: #fff;
            text-decoration: none;
        }

        .breadcrumb-new span {
            font-weight: 600;
        }

        /* Body & Grid */
        .trip-body-new {
            padding: 60px 0;
            background-color: #0A0A0A;
            color: #fff;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .trip-grid-new {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
        }

        .trip-card-new {
            background: transparent;
            width: 260px;
            min-width: 260px;
            transition: transform 0.3s;
        }

        .trip-link-new {
            text-decoration: none;
            display: block;
        }

        .trip-img-wrapper-new {
            width: 100%;
            height: 140px;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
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

        .trip-name-new {
            font-size: 20px !important;
            color: #fff;
            font-weight: 700;
            line-height: 1.2;
            padding: 0 5px;
            letter-spacing: -0.5px;
        }

        /* Pagination */
        .pagination-new {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .page-link-new {
            color: #888;
            font-size: 14px;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .page-link-new.active, .page-link-new:hover {
            color: #FF7E3D;
            font-weight: 700;
        }

        /* Support Banner */
        .support-banner-new {
            background-color: #feca57; /* Yellow from image */
            padding: 0;
            overflow: hidden;
        }

        .support-content-new {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 180px;
        }

        .support-heading-new {
            font-size: 25px;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .support-detail-new {
            font-size: 1.1rem;
            color: #2c3e50;
        }

        .support-avatar-new {
            width: 220px;
            margin-bottom: -20px;
        }

        .support-avatar-new img {
            width: 100%;
            display: block;
        }

        /* Animations */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 992px) {
            .trip-grid-new { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .trip-grid-new { grid-template-columns: 1fr; }
            .support-avatar-new { display: none; }
            .support-content-new { text-align: center; justify-content: center; padding: 40px 0; }
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) entry.target.classList.add('active');
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });
    </script>
@endsection
