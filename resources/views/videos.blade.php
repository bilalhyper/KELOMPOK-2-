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
            <!-- Video Playlists by Category -->
            @php
                // Pre-process videos to ensure null/empty categories have a default value
                $processedVideos = $videos->map(function($video) {
                    if (empty($video->category)) {
                        $video->category = 'Video Adventure';
                    }
                    return $video;
                });

                // Group videos by Category from processed list
                $groupedVideos = $processedVideos->groupBy('category');
            @endphp

            <div class="video-categories-container" style="margin-top: 2rem;">
                @forelse($groupedVideos as $category => $categoryVideos)
                    @if(true) <!-- Always show category row if it exists -->
                        <div class="category-row reveal mb-5">
                            <div style="display: flex; align-items: center; justify-content: start; gap: 15px; margin-bottom: 2rem;">
                                <div style="width: 4px; height: 35px; background-color: var(--orange); flex-shrink: 0;"></div>
                                <h3 class="category-title" style="color: #fff; font-size: 1.8rem; font-weight: 700; margin: 0; line-height: 1.2;">{{ $category }}</h3>
                            </div>
                            
                            <div class="video-grid-premium">
                                @foreach($categoryVideos as $vid)
                                    <div class="video-card-premium" onclick="window.open('{{ $vid->video_url }}', '_blank')">
                                        <div class="v-thumb">
                                            @if($vid->category)
                                                <span class="v-category-badge">{{ strtoupper($vid->category) }}</span>
                                            @endif
                                            <img src="{{ isset($vid->thumbnail_path) && $vid->thumbnail_path ? asset('storage/' . $vid->thumbnail_path) : asset('images/highlights/card-2.png') }}"
                                                alt="{{ $vid->title }}">
                                            
                                            <!-- Duration -->
                                            @if($vid->duration)
                                                <div class="v-duration-badge">{{ $vid->duration }}</div>
                                            @endif

                                            <!-- Title Overlay (Bottom) -->
                                            <div class="v-overlay-title">
                                                <h3>{{ $vid->title }}</h3>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="text-center py-5">
                        <p class="text-muted">Belum ada video tersedia saat ini.</p>
                    </div>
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

        .video-main {
            background-color: var(--dark);
            padding: 40px 0;
            color: white;
            min-height: 80vh;
        }

        .section-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 5%;
        }

        .video-grid-premium {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 3rem;
        }

        .video-card-premium {
            background: #000;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            border: none;
            aspect-ratio: 16/9;
        }

        .video-card-premium:hover {
            transform: scale(1.03);
            z-index: 2;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            outline: 2px solid var(--orange);
        }

        .v-thumb {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .v-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.8);
            transition: 0.3s;
        }

        .video-card-premium:hover .v-thumb img {
            filter: brightness(1);
        }

        .v-category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--orange);
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 3;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
        }

        .v-duration-badge {
            position: absolute;
            bottom: 60px; /* Positioned above title */
            left: 15px;
            color: white;
            font-size: 14px;
            font-weight: 600;
            z-index: 3;
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
        }

        .v-overlay-title {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 15px;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0) 100%);
            z-index: 3;
        }

        .v-overlay-title h3 {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            margin: 0;
            line-height: 1.3;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
        }

        @media (max-width: 1024px) {
            .video-grid-premium {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }
        }

        @media (max-width: 768px) {
            .video-grid-premium {
                grid-template-columns: 1fr;
            }
            
            .category-title {
                font-size: 1.5rem !important;
            }
        }
    </style>
@endsection

@section('scripts')
@endsection