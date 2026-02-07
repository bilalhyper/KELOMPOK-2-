@extends('layouts.app')

@section('title', 'Trip Wisata - Trans19 Adventure')

@section('content')
    {{-- Hero Section matching the image --}}
    <div class="breadcrumbs">
        <a href="/">Home</a>
        <i data-lucide="chevron-right"></i>
        <a href="{{ request()->fullUrl() }}" class="breadcrumb-current">Trip Wisata</a>
    </div>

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
    {{-- Support Banner Card --}}
    <section class="support-section-wrapper reveal">
        <div class="container">
            <div class="support-card-orange">
                <div class="support-content-left">
                    <h2 class="support-title-large">PERLU BANTUAN?</h2>
                    <div class="support-contacts-row">
                        <span>Telephone : <strong>085104711117</strong></span>
                        <span>Whatsapp : <strong>085733311117</strong></span>
                    </div>
                </div>
                <div class="support-icon-right">
                    <i data-lucide="headphones" class="headphones-icon-large"></i>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        body {
            background-color: #0A0A0A !important;
            margin: 0;
            padding: 0;
            color: #fff;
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

        .breadcrumbs a { color: #888; text-decoration: none; transition: 0.3s; }
        .breadcrumbs a:hover { color: var(--booking-orange); }
        .breadcrumbs i { width: 14px; height: 14px; color: #828282; }
        .breadcrumb-current { color: #F1780F !important; }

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
            grid-template-columns: repeat(3, 1fr);
            justify-content: center;
            gap: 2rem; /* Adjusted gap */
            margin-bottom: 40px;
        }

        .trip-card-new {
            background: #111; /* Dark background matching image */
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            height: 280px; /* Fixed height for consistent look */
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.05);
            /* Subtle diagonal stripe pattern simulation if needed, or just dark */
            background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, 0.03) 50%, rgba(255, 255, 255, 0.03) 75%, transparent 75%, transparent);
            background-size: 20px 20px;
        }

        .trip-card-new:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .trip-link-new {
            text-decoration: none;
            display: flex;
            flex-direction: column;
            height: 100%;
            position: relative;
            padding: 30px;
        }

        .trip-img-wrapper-new {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            border-radius: 0;
            overflow: hidden;
            margin-bottom: 0;
        }

        .trip-img-wrapper-new::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.8) 100%);
            z-index: 1;
        }

        .trip-img-wrapper-new img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            filter: brightness(0.9);
        }

        .trip-card-new:hover .trip-img-wrapper-new img {
            transform: scale(1.1);
            filter: brightness(1);
        }

        .trip-name-new {
            font-size: 1.6rem !important;
            color: #fff;
            font-weight: 800; /* Extra bold */
            text-transform: uppercase;
            line-height: 1.1;
            margin-top: auto; /* Push to bottom */
            letter-spacing: 0.5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
            position: relative;
            z-index: 2;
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

        @media (max-width: 992px) {
            .trip-grid-new { grid-template-columns: repeat(2, 1fr); }
            .support-section-wrapper { padding: 40px 5%; }
            .support-title-large { font-size: 2.5rem; }
            .headphones-icon-large { width: 100px; height: 100px; }
        }

        @media (max-width: 768px) {
            .trip-grid-new { grid-template-columns: 1fr; }
            
            .support-card-orange {
                flex-direction: column;
                padding: 40px 30px;
                text-align: center;
                gap: 30px;
            }
            .support-contacts-row {
                flex-direction: column;
                gap: 10px;
            }
            .headphones-icon-large {
                width: 80px;
                height: 80px;
            }
            .support-title-large {
                font-size: 2rem;
            }
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) entry.target.classList.add('active');
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });
    </script>
@endsection
