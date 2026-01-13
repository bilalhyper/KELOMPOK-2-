@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero">
        <div class="hero-banner animate-fade">
            <div class="hero-shape shape-1"></div>
            <div class="hero-shape shape-2"></div>
            <div class="hero-content">
                <h1>Minimalist Collection</h1>
                <p>Temukan gaya terbaikmu dengan koleksi pilihan kami.</p>
            </div>
        </div>
    </section>

    <main id="homepage-main">
        <!-- Rows will be injected here by JS -->
    </main>
@endsection

@section('styles')
    <style>
        /* Hero */
        .hero {
            padding: 0;
            margin-bottom: 4rem;
        }

        .hero-banner {
            width: 100%;
            height: 500px; /* Increased height */
            background: linear-gradient(135deg, #f3f2ff 0%, #e6e6fa 100%);
            border-radius: 0; /* Full screen edge-to-edge */
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            text-align: center;
            z-index: 1;
        }

        .hero-content h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-shape {
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(142, 140, 247, 0.1);
            border-radius: 50%;
            filter: blur(60px);
        }

        .shape-1 { top: -100px; right: -50px; }
        .shape-2 { bottom: -150px; left: -50px; }

        /* Main Content */
        main {
            padding: 2rem 5%;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .section-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        /* Product Grid */
        .product-container {
            position: relative;
            margin-bottom: 4rem;
        }

        .product-grid {
            display: flex; /* Change to flex for independent row sliding */
            gap: 2rem;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 1rem 0 2rem 0;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .product-container {
            position: relative;
            margin-bottom: 2rem;
        }

        .row-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-grid::-webkit-scrollbar {
            display: none;
        }


        .product-card {
            background: white;
            border-radius: var(--radius-md);
            padding: 1rem;
            transition: var(--transition);
            cursor: pointer;
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .product-image {
            width: 100%;
            aspect-ratio: 1;
            background: var(--surface);
            border-radius: var(--radius-sm);
            margin-bottom: 1rem;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .product-card:hover .product-image img {
            scale: 1.1;
        }

        .product-info h3 {
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text);
        }

        .product-price {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .product-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .sold-count {
            display: flex;
            align-items: center;
            gap: 0.2rem;
        }

        .nav-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            cursor: pointer;
            z-index: 10;
            transition: var(--transition);
            border: none;
        }

        .nav-arrow:hover {
            background: var(--primary);
            color: white;
        }

        .nav-arrow.left { left: -22px; }
        .nav-arrow.right { right: -22px; }
    </style>
@endsection

@section('scripts')
    <script>
        const products = @json($products);

        function renderRows() {
            const main = document.getElementById('homepage-main');
            const rowsCount = 5;
            let html = '';

            for (let i = 1; i <= rowsCount; i++) {
                html += `
                    <div class="product-container" id="row-container-${i}">
                        <button class="nav-arrow left" onclick="sideScroll('grid-${i}', 'left')"><i data-lucide="chevron-left"></i></button>
                        <button class="nav-arrow right" onclick="sideScroll('grid-${i}', 'right')"><i data-lucide="chevron-right"></i></button>
                        
                        <div class="product-grid" id="grid-${i}">
                            ${products.map(product => `
                                <div class="product-card animate-fade" style="min-width: 280px;" onclick="window.location='/product/${product.id}'">
                                    <div class="product-image">
                                        <img src="${product.image}" alt="${product.name}">
                                    </div>
                                    <div class="product-info">
                                        <h3>${product.name}</h3>
                                        <div class="product-price">Rp${product.price.toLocaleString('id-ID')}</div>
                                        <div class="product-meta">
                                            <div class="sold-count">
                                                <i data-lucide="check-circle" style="width:14px; color:#22c55e"></i>
                                                <span>Terjual ${product.sold}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;
            }
            main.innerHTML = html;
            lucide.createIcons();
        }

        window.sideScroll = (elementId, direction) => {
            const grid = document.getElementById(elementId);
            const scrollAmount = 350;
            if (direction === 'left') {
                grid.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                grid.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        };

        // Initialize page specific
        document.addEventListener('DOMContentLoaded', () => {
            renderRows();
        });
    </script>
@endsection
