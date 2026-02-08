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
                                <img src="{{ $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg') }}"
                                    alt="{{ $trip->name }}">
                            </div>
                            <div class="trip-content-new">
                                <h3 class="trip-name-new">{{ $trip->name }}</h3>

                                {{-- Rating removed as per request --}}

                                <p class="trip-description-new">
                                    {{ Str::limit($trip->description ?? 'Lorem ipsum dolor sit amet, consect elit sed do eiusmod tempor incididunt.', 60) }}
                                </p>

                                <div class="trip-footer-new">
                                    <div class="trip-price-block">
                                        <span class="price-label">Mulai dari</span>
                                        <span class="trip-price-new">Rp {{ number_format($trip->price, 0, ',', '.') }}</span>
                                    </div>
                                    <button class="trip-book-btn">
                                        BOOKING
                                    </button>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- Functional Pagination --}}
            @if(isset($tripPackages) && $tripPackages->hasPages())
                <div class="pagination-new reveal">
                    {{-- Previous Page Link --}}
                    @if ($tripPackages->onFirstPage())
                        {{-- Hide or Disabled --}}
                    @else
                        <a href="{{ $tripPackages->previousPageUrl() }}" class="page-link-new">&lt;</a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($tripPackages->links()->elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span class="page-link-new disabled">{{ $element }}</span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $tripPackages->currentPage())
                                    <span class="page-link-new active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="page-link-new">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($tripPackages->hasMorePages())
                        <a href="{{ $tripPackages->nextPageUrl() }}" class="page-link-new">&gt;</a>
                    @else
                        {{-- Hide or Disabled --}}
                    @endif
                </div>
            @endif
        </div>
    </main>

    {{-- Support Banner matching image --}}
    {{-- Support Banner Card --}}
    <section class="support-section-wrapper reveal">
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
            gap: 2rem; /* Adjusted gap */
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
            position: absolute;
            top: 0;
            left: 0;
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
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            filter: brightness(0.9);
        }

        .trip-card-new:hover .trip-img-wrapper-new img {
            transform: scale(1.1);
            filter: brightness(1);
        }

        .trip-content-new {
            display: flex;
            flex-direction: column;
            gap: 10px;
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
            justify-content: center;
            /* Centered */
            gap: 15px;
            margin-top: 20px;
            border-top: 1px solid #222;
            padding-top: 20px;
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