@extends('layouts.app')

@section('title', 'Video Adventure - Trans19 Adventure')

@section('content')
    <div class="breadcrumbs">
        <a href="/">Home</a>
        <i data-lucide="chevron-right"></i>
        <a href="{{ request()->fullUrl() }}" class="breadcrumb-current">Video Adventure</a>
    </div>

    <main class="video-main">
        <div class="section-container">
            <!-- Featured Video -->
            <div class="featured-video-container reveal">
                <div class="video-wrapper-premium">
                    @if($featuredVideo)
                        <img src="{{ $featuredVideo->thumbnail_path ? asset('storage/' . $featuredVideo->thumbnail_path) : asset('images/highlights/large.png') }}" alt="{{ $featuredVideo->title }}" class="video-poster">
                        <button class="play-btn-large" onclick="window.open('{{ $featuredVideo->video_url }}', '_blank')">
                            <i data-lucide="play" fill="white"></i>
                        </button>
                        <div class="video-caption">
                            <span class="v-tag">EXCLUSIVE</span>
                            <h2>{{ $featuredVideo->title }}</h2>
                            <p>{{ $featuredVideo->description }}</p>
                        </div>
                    @else
                        <img src="{{ asset('images/highlights/large.png') }}" alt="Featured Video" class="video-poster">
                        <button class="play-btn-large">
                            <i data-lucide="play" fill="white"></i>
                        </button>
                        <div class="video-caption">
                            <span class="v-tag">EXCLUSIVE</span>
                            <h2>Bromo Midnight Expedition 2024</h2>
                            <p>Penjelajahan ekstrem menembus kabut Bromo di tengah malam.</p>
                        </div>
                    @endif
                </div>
            </div>



            <!-- Video Playlist -->
            <div class="video-grid-premium">
                @forelse($videos as $vid)
                    @php
                        // Derive a simple category from title or keep as 'semua' if none
                        $cat = 'petualangan';
                        if(str_contains(strtolower($vid->title), 'off-road')) $cat = 'off-road';
                        if(str_contains(strtolower($vid->title), 'tutorial')) $cat = 'tutorial';
                        if(str_contains(strtolower($vid->title), 'review')) $cat = 'review motor';
                    @endphp
                    <div class="video-card-premium reveal" data-category="{{ $cat }}" onclick="window.open('{{ $vid->video_url }}', '_blank')">
                        <div class="v-thumb">
                            <img src="{{ $vid->thumbnail_path ? asset('storage/' . $vid->thumbnail_path) : asset('images/highlights/card-1.png') }}" alt="{{ $vid->title }}">
                            <div class="v-overlay-play">
                                <div class="play-circle">
                                    <i data-lucide="play" fill="white"></i>
                                </div>
                            </div>
                            <div class="v-duration">08:24</div>
                        </div>
                        <div class="v-info">
                            <h3>{{ $vid->title }}</h3>
                            <p>{{ $vid->description ?: 'Koleksi Petualangan' }}</p>
                            <div class="v-stats">
                                <span class="v-stat-item">
                                    <i data-lucide="eye" style="width:14px;"></i>
                                    8.5K
                                </span>
                                <span class="v-stat-item">
                                    <i data-lucide="calendar" style="width:14px;"></i>
                                    3 hari lalu
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    @php
                        $sampleCats = ['off-road', 'enduro', 'tutorial', 'review motor', 'petualangan', 'off-road'];
                    @endphp
                    @for($i = 0; $i < 6; $i++)
                    <div class="video-card-premium reveal" data-category="{{ $sampleCats[$i] }}">
                        <div class="v-thumb">
                            <img src="{{ asset('images/highlights/card-' . ($i > 2 ? 1 : $i+1) . '.png') }}" alt="Video Thumbnail">
                            <div class="v-overlay-play">
                                <div class="play-circle">
                                    <i data-lucide="play" fill="white"></i>
                                </div>
                            </div>
                            <div class="v-duration">10:18</div>
                        </div>
                        <div class="v-info">
                            <h3>{{ ($i % 2 == 0) ? 'Tumpak Sewu Waterfall Jump' : 'Kawah Ijen Blue Fire Hunt' }}</h3>
                            <p>Koleksi Petualangan #{{ $i + 1 }}</p>
                            <div class="v-stats">
                                <span class="v-stat-item">
                                    <i data-lucide="eye" style="width:14px;"></i>
                                    12.3K
                                </span>
                                <span class="v-stat-item">
                                    <i data-lucide="calendar" style="width:14px;"></i>
                                    5 hari lalu
                                </span>
                            </div>
                        </div>
                    </div>
                    @endfor
                @endforelse
            </div>
        </div>
    </main>
@endsection

@section('styles')
    <style>
        :root {
            --orange: #ff8c00;
            --dark: #050505;
            --border: rgba(255, 255, 255, 0.08);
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

        .video-main {
            background-color: var(--dark);
            padding: 40px 0;
            color: white;
        }

        .section-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 5%;
        }

        .featured-video-container {
            margin-bottom: 8rem;
        }

        .video-wrapper-premium {
            position: relative;
            height: 600px;
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0,0,0,0.8);
        }

        .video-poster {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .play-btn-large {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120px;
            height: 120px;
            background: var(--orange);
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s;
            box-shadow: 0 0 50px rgba(255, 140, 0, 0.5);
        }

        .play-btn-large i { width: 50px; height: 50px; margin-left: 8px; }

        .play-btn-large:hover {
            transform: translate(-50%, -50%) scale(1.1);
            background: white;
            color: var(--orange);
        }

        .video-caption {
            position: absolute;
            bottom: 60px;
            left: 60px;
            max-width: 600px;
        }

        .v-tag {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 5px 15px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .video-caption h2 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .video-grid-premium {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 5rem;
        }

        .video-card-premium {
            background: #1A1A1A;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .video-card-premium:hover {
            transform: translateY(-5px);
            background: #222;
            border-color: var(--orange);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .v-thumb {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .v-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .v-overlay-play {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.2);
        }

        .play-circle {
            width: 50px;
            height: 50px;
            background: var(--orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 20px rgba(255, 140, 0, 0.4);
            transition: transform 0.3s;
        }

        .video-card-premium:hover .play-circle {
            transform: scale(1.1);
        }

        .v-duration {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: #000;
            color: #fff;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }

        .v-info {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }

        .v-info h3 {
            font-size: 18px !important;
            font-weight: 700;
            color: #fff;
            margin: 0;
            line-height: 1.3;
        }

        .v-info p {
            color: #888;
            font-size: 0.9rem;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
        }

        .v-stats {
            margin-top: auto;
            display: flex;
            gap: 15px;
            padding-top: 10px;
        }

        .v-stat-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #666;
        }

        .v-stat-item i {
            color: #888;
        }


        /* New Section Styles */
        .categories-section {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-heading {
            color: var(--orange);
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .category-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .cat-btn {
            background: transparent;
            border: 1px solid var(--orange);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 500; /* Matching font weight from image likely */
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .cat-btn.active, .cat-btn:hover {
            background: var(--orange);
            color: white;
            box-shadow: 0 0 15px rgba(255, 140, 0, 0.3);
        }

        .latest-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-subheading {
            color: #888;
            font-size: 1rem;
            margin-top: -1.5rem;
        }


        @media (max-width: 1024px) {
            .video-grid-premium { grid-template-columns: repeat(2, 1fr); gap: 2rem; }
            .video-wrapper-premium { height: 450px; }
            .video-caption h2 { font-size: 1.8rem; }
        }

        @media (max-width: 768px) {
            .video-grid-premium { grid-template-columns: 1fr; }
            .video-wrapper-premium { height: 350px; border-radius: 20px; }
            .video-caption { left: 20px; bottom: 20px; right: 20px; }
            .video-caption h2 { font-size: 1.4rem; }
            .video-caption p { font-size: 0.85rem; }
            .play-btn-large { width: 80px; height: 80px; }
            .play-btn-large i { width: 30px; height: 30px; }
            .featured-video-container { margin-bottom: 4rem; }
            .v-info h3 { font-size: 1.1rem; }
        }
    </style>
@endsection

@section('scripts')
@endsection
