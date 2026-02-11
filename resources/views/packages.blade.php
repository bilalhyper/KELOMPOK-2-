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
                            {{-- Image --}}
                            <div class="trip-img-wrapper-new">
                                <img src="{{ $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg') }}"
                                    alt="{{ $trip->name }}">
                            </div>

                            {{-- Content --}}
                            <div class="trip-content-new">
                                <h3 class="trip-name-new">{{ $trip->name }}</h3>

                                {{-- Rating (Dynamic) --}}
                                <div class="trip-rating">
                                    <span class="trip-rating-score">{{ number_format($trip->average_rating ?? 0, 1) }}</span>
                                    <i data-lucide="star" style="width:14px; fill:#F1780F; color:#F1780F; border:none;"></i>
                                    <i data-lucide="star" style="width:14px; fill:#F1780F; color:#F1780F; border:none;"></i>
                                    <i data-lucide="star" style="width:14px; fill:#F1780F; color:#F1780F; border:none;"></i>
                                    <i data-lucide="star" style="width:14px; fill:#F1780F; color:#F1780F; border:none;"></i>
                                    <i data-lucide="star-half"
                                        style="width:14px; fill:#F1780F; color:#F1780F; border:none;"></i>
                                </div>

                                {{-- Description --}}
                                <p class="trip-description-new">
                                    {{ Str::limit($trip->description ?? 'Lorem ipsum dolor sit amet, consect elit sed do eiusmod tempor incididunt.', 80) }}
                                </p>

                                {{-- Footer Section matching Rental --}}
                                <div class="trip-footer-new">
                                    <div class="trip-price-block">
                                        <span class="price-label-from">Mulai dari</span>
                                        <span class="trip-price-amount">Rp {{ number_format($trip->price, 0, ',', '.') }}</span>
                                    </div>
                                    <span class="trip-book-btn">BOOKING</span>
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
    {{-- Terms & Conditions Section --}}
    <section class="support-section reveal">
        <div class="container">
            <div class="support-box">
                <div class="support-content">
                    <h2 class="support-title">Syarat & Ketentuan</h2>
                    <ul class="support-list"
                        style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 15px;">
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Pembayaran maksimal H-1 sebelum keberangkatan.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Jika trip dibatalkan penyelenggara (cuaca/force majeure), trip bisa reschedule atau refund
                                sesuai kesepakatan.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Peserta wajib datang tepat waktu sesuai jadwal keberangkatan.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Peserta wajib mematuhi arahan guide/driver selama perjalanan.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Risiko akibat kelalaian pribadi menjadi tanggung jawab masing-masing peserta.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Peserta menjaga barang pribadi; kehilangan bukan tanggung jawab penyelenggara.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Jadwal trip dapat berubah karena cuaca atau kondisi lapangan demi keselamatan.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Dilarang membawa barang terlarang, minuman keras berlebihan, atau melakukan tindakan
                                melanggar hukum.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Peserta yang melanggar dapat dikeluarkan tanpa pengembalian biaya.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Foto/video selama trip dapat digunakan untuk dokumentasi & promosi.</span>
                        </li>
                        <li style="display: flex; gap: 10px; align-items: start; font-size: 1.1rem; color: #fff;">
                            <i data-lucide="check-circle"
                                style="color: #fff; margin-top: 5px; width: 20px; flex-shrink: 0;"></i>
                            <span>Dengan melakukan pembayaran, peserta dianggap setuju dengan semua syarat &
                                ketentuan.</span>
                        </li>
                    </ul>
                </div>
                <div class="support-image">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/checklist-illustration-download-in-svg-png-gif-file-formats--task-list-clipboard-business-miscellaneous-pack-illustrations-4849051.png"
                        alt="Terms and Conditions">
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
            font-family: 'Poppins', sans-serif;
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
            color: var(--booking-orange, #F1780F);
        }

        .breadcrumb-current {
            color: #F1780F !important;
        }

        /* Body & Grid */
        .trip-body-new {
            padding: 40px 0 80px;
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
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 40px;
            align-items: stretch;
            /* Ensure cards stretch to same height */
        }

        /* Card Design - Vertical Layout */
        .trip-card-new {
            background: transparent;
            display: flex;
            flex-direction: column;
            gap: 16px;
            height: 100%;
            /* Fill the grid cell */
        }

        .trip-link-new {
            text-decoration: none;
            display: flex;
            flex-direction: column;
            gap: 16px;
            /* Added gap between image and content */
            /* Make link a flex column to push footer down */
            height: 100%;
            color: inherit;
        }

        /* Image Wrapper */
        .trip-img-wrapper-new {
            width: 100%;
            height: 200px;
            /* Slightly smaller height */
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            flex-shrink: 0;
        }

        .trip-img-wrapper-new img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .trip-card-new:hover .trip-img-wrapper-new img {
            transform: scale(1.05);
        }

        /* Content */
        .trip-content-new {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
            /* Allow content to grow */
        }

        .trip-title-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .trip-name-new {
            font-size: 20px;
            /* Requested 20px */
            font-weight: 700;
            color: #fff;
            margin: 0;
            line-height: 1.3;
        }

        /* Rating */
        .trip-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
            color: #888;
            margin-bottom: 4px;
        }

        .trip-rating i {
            width: 13px;
            height: 13px;
            fill: #F1780F;
            color: #F1780F;
        }

        .trip-rating-score {
            font-weight: 600;
            color: #ccc;
        }

        .trip-description-new {
            color: #aaa;
            font-size: 0.9rem;
            line-height: 1.5;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            /* Show a bit more text */
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 1;
            /* Push price/button down */
        }

        /* Price Section */
        /* Footer Section matching Rental Unit */
        .trip-footer-new {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #222;
            padding-top: 20px;
            margin-top: auto;
        }

        .trip-price-block {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .price-label-from {
            color: #888;
            font-size: 12px;
        }

        .trip-price-amount {
            font-size: 18px;
            font-weight: 800;
            color: #F1780F;
        }

        /* Button matching Rental Unit */
        .trip-book-btn {
            background-color: #F1780F;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .trip-book-btn:hover {
            background-color: #d35400;
            transform: translateY(-2px);
        }

        /* Pagination */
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

        @media (max-width: 992px) {
            .trip-grid-new {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .trip-grid-new {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .trip-img-wrapper-new {
                height: 220px;
                /* Taller image on mobile */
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