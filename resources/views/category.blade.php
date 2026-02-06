@extends('layouts.app')

@section('title', $categoryName)

@section('content')
    <div class="breadcrumbs">
        <a href="/">Home</a>
        <i data-lucide="chevron-right"></i>
        <a href="{{ request()->fullUrl() }}" class="breadcrumb-current">{{ strtolower($categoryName) == 'trail' ? 'Rental Unit' : ucwords($categoryName) }}</a>
    </div>

    <main style="background-color: #0A0A0A; min-height: 80vh;">
        <div class="product-grid-3" id="productGrid">
            <!-- Products will be injected here -->
        </div>
    </main>
@endsection

@section('styles')
    <style>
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

        body {
            background-color: #0A0A0A !important;
        }
        .product-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            justify-content: center;
            gap: 2rem;
            width: 100%;
        }

        .product-card {
            background: #1e1e1e;
            width: 260px;
            min-width: 260px;
            border-radius: 16px;
            overflow: hidden;
            padding: 1.5rem;
            transition: var(--transition);
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .product-image {
            width: 100%;
            aspect-ratio: 3/4;
            background: #e5e5e5;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info h3 {
            font-size: 20px !important;
            font-weight: 400;
            margin-bottom: 0.5rem;
            color: white;
            letter-spacing: -0.5px;
        }

        .product-price {
            font-weight: 400;
            font-size: 14px;
            color: var(--text);
        }

        .product-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 0.5rem;
            font-size: 14px;
            color: var(--text-muted);
        }

        @media (max-width: 768px) {
            .product-grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
@endsection

@section('scripts')
    <script>
        const products = @json($products ?? []);

        function renderProducts(filter = "") {
            const grid = document.getElementById('productGrid');
            if (!grid) return;
            
            const filteredProducts = products.filter(p => p.name.toLowerCase().includes(filter.toLowerCase()));
            
            grid.innerHTML = filteredProducts.length ? filteredProducts.map(product => `
                <div class="product-card" onclick="window.location='/product/${product.id}'">
                    <div class="product-image">
                        <img src="${product.image}" alt="${product.name}">
                    </div>
                    <div class="product-info">
                        <h3>${product.name}</h3>
                        <div class="product-meta">
                            <span class="product-price">Rp${product.price.toLocaleString('id-ID')}</span>
                            <span>0 Terjual</span>
                        </div>
                    </div>
                </div>
            `).join('') : '<p style="grid-column: 1/-1; text-align:center; padding: 3rem; color: var(--text-muted);">Tidak ada produk ditemukan di kategori ini.</p>';
            
            lucide.createIcons();
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderProducts();
        });
    </script>
@endsection
