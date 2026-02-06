@extends('layouts.app')

@section('title', 'Semua Produk')

@section('content')
    <div class="breadcrumbs">
        <a href="/">Home</a>
        <i data-lucide="chevron-right"></i>
        <a href="{{ request()->fullUrl() }}" class="breadcrumb-current">Semua Produk</a>
    </div>

    <main id="product-list">
        <div class="product-grid-3">
            <!-- Products will be injected here -->
        </div>
    </main>
@endsection

@section('styles')
    <style>
        main {
            padding: 3rem 10% !important;
            background-color: #0A0A0A !important;
            min-height: 80vh;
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

        .product-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            justify-content: center;
            gap: 2rem;
            width: 100%;
        }

        /* Universal Modern Card Styles from Homepage */
        .product-new-card {
            background: #1e1e1e;
            width: 260px;
            min-width: 260px;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .product-new-card:hover {
            transform: translateY(-8px);
            background: #252525;
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .product-new-image {
            width: 100%;
            height: 140px;
            overflow: hidden;
        }

        .product-new-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-new-card:hover .product-new-image img {
            transform: scale(1.05);
        }

        .product-new-content {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            flex: 1;
        }

        .product-new-title {
            color: white;
            font-size: 20px !important;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .product-new-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            font-weight: 600;
            margin: 0;
        }

        .product-new-desc {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            line-height: 1.4;
            margin: 0.5rem 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-new-footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .product-new-price {
            color: white;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .product-new-btn {
            background: var(--booking-orange);
            color: white;
            border: none;
            padding: 0.5rem 1.2rem;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
        }

        .product-new-btn:hover {
            filter: brightness(1.1);
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .product-grid-3 {
                grid-template-columns: 1fr;
            }
            main { padding: 2rem 5% !important; }
            .breadcrumbs { padding: 1.5rem 5% 0.5rem 5%; }
        }
    </style>
@endsection

@section('scripts')
    <script>
        const products = @json($products ?? []);

        function renderProducts(filter = "") {
            const grid = document.getElementById('product-list');
            if (!grid) return;
            
            const filteredProducts = products.filter(p => p.name.toLowerCase().includes(filter.toLowerCase()));
            
            grid.innerHTML = filteredProducts.map(product => `
                <div class="product-new-card" onclick="window.location='/product/${product.id}'">
                    <div class="product-new-image">
                        <img src="${product.image}" alt="${product.name}">
                    </div>
                    <div class="product-new-content">
                        <h3 class="product-new-title">${product.name}</h3>
                        <p class="product-new-subtitle">${product.category === 'trail' ? 'Unit Trail' : (product.category === 'jeep' ? 'Unit Jeep' : 'Paket Trip')}</p>
                        <p class="product-new-desc">${product.description || 'Jelajahi petualangan seru bersama Trans19 Adventure dengan unit terbaik.'}</p>
                        <div class="product-new-footer">
                            <span class="product-new-price">Rp${product.price.toLocaleString('id-ID')}</span>
                            <button class="product-new-btn">Detail</button>
                        </div>
                    </div>
                </div>
            `).join('');
            
            lucide.createIcons();
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderProducts();
        });
    </script>
@endsection
