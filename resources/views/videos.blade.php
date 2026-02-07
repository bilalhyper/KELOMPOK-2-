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
                    <div class="video-card-premium reveal" onclick="window.open('{{ $vid->video_url }}', '_blank')">
                        <div class="v-thumb">
                            <img src="{{ $vid->thumbnail_path ? asset('storage/' . $vid->thumbnail_path) : asset('images/highlights/card-1.png') }}" alt="{{ $vid->title }}">
                            <button class="v-play-small"><i data-lucide="play" fill="white"></i></button>
                        </div>
                        <div class="v-info">
                            <h3>{{ $vid->title }}</h3>
                            <p>{{ $vid->description ?: 'Koleksi Petualangan' }}</p>
                        </div>
                    </div>
                @empty
                    @for($i = 1; $i <= 6; $i++)
                    <div class="video-card-premium reveal">
                        <div class="v-thumb">
                            <img src="{{ asset('images/highlights/card-' . ($i > 3 ? 1 : $i) . '.png') }}" alt="Video Thumbnail">
                            <div class="v-duration">03:45</div>
                            <button class="v-play-small"><i data-lucide="play" fill="white"></i></button>
                        </div>
                        <div class="v-info">
                            <h3>{{ ($i % 2 == 0) ? 'Tumpak Sewu Waterfall Jump' : 'Kawah Ijen Blue Fire Hunt' }}</h3>
                            <p>Koleksi Petualangan #{{ $i }}</p>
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
            gap: 3rem;
        }

        .video-card-premium {
            cursor: pointer;
        }

        .v-thumb {
            position: relative;
            height: 250px;
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .v-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s;
        }

        .v-duration {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(5px);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .v-play-small {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.8);
            width: 60px;
            height: 60px;
            background: rgba(255,140,0,0.9);
            border: none;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s;
        }

        .video-card-premium:hover .v-play-small {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        .video-card-premium:hover .v-thumb img {
            transform: scale(1.1);
            filter: brightness(0.6);
        }

        .v-info h3 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .v-info p {
            color: #666;
            font-size: 0.9rem;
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
