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
                        <img src="{{ $featuredVideo->thumbnail_path ? asset('storage/' . $featuredVideo->thumbnail_path) : asset('images/highlights/large.png') }}"
                            alt="{{ $featuredVideo->title }}" class="video-poster">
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



            <!-- Video Playlists by Category -->
            @php
                $groupedVideos = [
                    'Off-road' => [],
                    'Tutorial' => [],
                    'Review Motor' => [],
                    'Petualangan' => []
                ];

                if($videos->count() > 0) {
                    foreach($videos as $vid) {
                        $title = strtolower($vid->title);
                        if (str_contains($title, 'off-road')) {
                            $groupedVideos['Off-road'][] = $vid;
                        } elseif (str_contains($title, 'tutorial')) {
                            $groupedVideos['Tutorial'][] = $vid;
                        } elseif (str_contains($title, 'review')) {
                            $groupedVideos['Review Motor'][] = $vid;
                        } else {
                            $groupedVideos['Petualangan'][] = $vid;
                        }
                    }
                } else {
                    // Dummy Data Generation if DB is empty
                    // We'll just create some dummy entries for each category for visualization
                    $dummyImages = ['card-1.png', 'card-2.png', 'card-3.png', 'card-1.png'];
                    for($i=0; $i<4; $i++) $groupedVideos['Off-road'][] = (object)['title' => 'Extreme Offroad #' . ($i+1), 'description' => 'Aksi menantang...', 'thumbnail_path' => null, 'video_url' => '#'];
                    for($i=0; $i<3; $i++) $groupedVideos['Tutorial'][] = (object)['title' => 'Tutorial Trail #' . ($i+1), 'description' => 'Belajar basics...', 'thumbnail_path' => null, 'video_url' => '#'];
                    for($i=0; $i<2; $i++) $groupedVideos['Petualangan'][] = (object)['title' => 'Petualangan Seru #' . ($i+1), 'description' => 'Jelajah alam...', 'thumbnail_path' => null, 'video_url' => '#'];
                }
                
                // Filter out empty
                $groupedVideos = array_filter($groupedVideos, fn($v) => count($v) > 0);
            @endphp

            <div class="video-categories-container">
                @foreach($groupedVideos as $category => $categoryVideos)
                    <div class="category-row reveal mb-5">
                        <h3 class="category-title" style="color: #fff; font-size: 1.5rem; font-weight: 700; margin-bottom: 20px; border-left: 4px solid var(--orange); padding-left: 15px;">{{ $category }}</h3>
                        
                        <div class="video-grid-premium">
                            @foreach($categoryVideos as $vid)
                                <div class="video-card-premium" onclick="window.open('{{ $vid->video_url }}', '_blank')">
                                    <div class="v-thumb">
                                        <span class="v-category-badge">{{ strtoupper($category) }}</span>
                                        <img src="{{ isset($vid->thumbnail_path) && $vid->thumbnail_path ? asset('storage/' . $vid->thumbnail_path) : asset('images/highlights/card-2.png') }}"
                                            alt="{{ $vid->title }}">
                                        <div class="v-overlay-play">
                                            <div class="play-circle">
                                                <i data-lucide="play" fill="white"></i>
                                            </div>
                                        </div>
                                        <div class="v-duration">08:24</div>
                                    </div>
                                    <div class="v-info">
                                        <h3>{{ $vid->title }}</h3>
                                        <p>{{ $vid->description ?: 'Koleksi Video Trans19' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </main>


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
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8);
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

        .play-btn-large i {
            width: 50px;
            height: 50px;
            margin-left: 8px;
        }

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
            background: rgba(255, 255, 255, 0.1);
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
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            /* Tighter gap for Netflix feel */
            margin-bottom: 5rem;
        }

        .video-card-premium {
            background: #000;
            border-radius: 4px;
            /* Smaller radius */
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            border: none;
            aspect-ratio: 16/9;
            /* Enforce 16:9 ratio */
        }

        .video-card-premium:hover {
            transform: scale(1.05);
            /* Slight grow */
            z-index: 2;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.8);
            border: 2px solid #fff;
            /* White border on hover like Netflix/TV apps */
        }

        .v-thumb {
            width: 100%;
            height: 100%;
        }

        .v-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .v-overlay-play {
            /* Only show on hover */
            opacity: 0;
            transition: 0.3s;
            background: rgba(0, 0, 0, 0.4);
        }

        .video-card-premium:hover .v-overlay-play {
            opacity: 1;
        }

        .v-duration {
            /* Keep duration visible */
            z-index: 3;
        }

        .v-info {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 20px 15px 10px;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.6) 60%, transparent 100%);
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            opacity: 1;
            /* Always show title? */
            transition: opacity 0.3s;
        }

        .v-info h3 {
            font-size: 15px !important;
            font-weight: 700;
            color: #fff;
            margin-bottom: 5px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
        }

        .v-info p {
            display: none;
            /* Hide description to be cleaner */
        }

        .v-stats {
            display: none;
            /* Hide stats for cleaner look */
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
            font-weight: 500;
            /* Matching font weight from image likely */
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .cat-btn.active,
        .cat-btn:hover {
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


        .v-category-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(241, 120, 15, 0.9);
            /* Orange background */
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 3;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
        }

        @media (max-width: 1024px) {
            .video-grid-premium {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }

            .video-wrapper-premium {
                height: 450px;
            }

            .video-caption h2 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 768px) {
            .video-grid-premium {
                grid-template-columns: 1fr;
            }

            .video-wrapper-premium {
                height: 350px;
                border-radius: 20px;
            }

            .video-caption {
                left: 20px;
                bottom: 20px;
                right: 20px;
            }

            .video-caption h2 {
                font-size: 1.4rem;
            }

            .video-caption p {
                font-size: 0.85rem;
            }

            .play-btn-large {
                width: 80px;
                height: 80px;
            }

            .play-btn-large i {
                width: 30px;
                height: 30px;
            }

            .featured-video-container {
                margin-bottom: 4rem;
            }

            .v-info h3 {
                font-size: 1.1rem;
            }

            .support-box {
                flex-direction: column;
                text-align: center;
                padding: 40px 20px;
            }

            .support-image {
                margin-top: 30px;
                width: 150px;
            }
        }
    </style>
@endsection

@section('scripts')
@endsection