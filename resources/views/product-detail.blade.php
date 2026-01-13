@extends('layouts.app')

@section('title', $product['name'])

@section('content')
    <div class="breadcrumbs">
        <a href="/">HOME</a>
        <i data-lucide="chevron-right"></i>
        <a href="/products">PRODUCT</a>
        <i data-lucide="chevron-right"></i>
        <a href="/category/{{ strtolower($product['category']) }}">{{ strtoupper($product['category']) }}</a>
        <i data-lucide="chevron-right"></i>
        <span class="breadcrumb-current">{{ strtoupper($product['name']) }}</span>
    </div>

    <main class="detail-container">
        <div class="product-viewer">
            <div class="main-image-wrapper">
                <button class="img-nav left"><i data-lucide="chevron-left"></i></button>
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="main-product-img">
                <button class="img-nav right"><i data-lucide="chevron-right"></i></button>
            </div>
        </div>

        <div class="product-details">
            <h1 class="product-title">{{ strtoupper($product['name']) }}</h1>
            
            <div class="badge-row">
                <span class="badge badge-purple">{{ strtoupper($product['category']) }}</span>
                <span class="badge badge-pink">BEST SELLER</span>
            </div>

            <div class="price-qty-row">
                <div class="detail-price">Rp{{ number_format($product['price'], 0, ',', '.') }}</div>
                <div class="qty-selector">
                    <button class="qty-node" onclick="changeQty(-1)"><i data-lucide="minus"></i></button>
                    <span id="quantity">1</span>
                    <button class="qty-node" onclick="changeQty(1)"><i data-lucide="plus"></i></button>
                </div>
            </div>

            <div class="variant-section">
                <p class="variant-label">Pilih Varian</p>
                <div class="variant-options">
                    <div class="variant-circle active"></div>
                </div>
            </div>

            <div class="variant-section">
                <p class="variant-label">Pilih Varian</p>
                <div class="size-options" id="sizeOptions">
                    <div class="size-node" onclick="selectSize('XS')">XS</div>
                    <div class="size-node" onclick="selectSize('S')">S</div>
                    <div class="size-node" onclick="selectSize('M')">M</div>
                    <div class="size-node" onclick="selectSize('L')">L</div>
                    <div class="size-node" onclick="selectSize('XL')">XL</div>
                    <div class="size-node" onclick="selectSize('XXL')">XXL</div>
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn-secondary" onclick="handleAddToCart()">Tambah Keranjang</button>
                <button class="btn-primary">Beli Sekarang</button>
            </div>
        </div>
    </main>
@endsection

@section('styles')
    <style>
        .detail-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            padding: 4rem 10% !important;
            background: white !important;
            min-height: 80vh;
        }

        .product-viewer {
            position: relative;
        }

        .main-image-wrapper {
            width: 100%;
            aspect-ratio: 1;
            background: #e5e5e5;
            border-radius: 30px;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .img-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            background: rgba(0,0,0,0.4);
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
            transition: var(--transition);
        }

        .img-nav:hover { background: rgba(0,0,0,0.6); }
        .img-nav.left { left: 1rem; }
        .img-nav.right { right: 1rem; }

        .product-details {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .product-title {
            font-size: 3rem;
            font-weight: 800;
            color: #2d3748;
        }

        .badge-row {
            display: flex;
            gap: 1rem;
        }

        .badge {
            padding: 0.5rem 1.5rem;
            border-radius: 99px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .badge-purple { background: #f3f2ff; color: #8e8cf7; }
        .badge-pink { background: #fdf2f8; color: #be185d; }

        .price-qty-row {
            display: flex;
            align-items: center;
            gap: 2rem;
            background: #f8fafc;
            padding: 1rem 2rem;
            border-radius: 20px;
            width: fit-content;
        }

        .detail-price {
            font-size: 2.2rem;
            font-weight: 700;
            color: #8e8cf7;
        }

        .qty-selector {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            font-size: 1.2rem;
            font-weight: 700;
            color: #8e8cf7;
        }

        .qty-node {
            background: none;
            border: none;
            color: #8e8cf7;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .variant-label {
            font-weight: 600;
            color: #8e8cf7;
            margin-bottom: 0.8rem;
        }

        .variant-options {
            display: flex;
            gap: 1rem;
        }

        .variant-circle {
            width: 60px;
            height: 40px;
            border: 1.5px solid #8e8cf7;
            border-radius: 12px;
            cursor: pointer;
        }

        .variant-circle.active {
            background: white;
        }

        .size-options {
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .size-node {
            width: 50px;
            height: 50px;
            border: 1.5px solid #8e8cf7;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8e8cf7;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .size-node.active, .size-node:hover {
            background: #8e8cf7;
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .action-buttons button {
            flex: 1;
            padding: 1.2rem;
            border: none;
            border-radius: 99px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-secondary { background: #f3f2ff; color: #8e8cf7; }
        .btn-primary { background: #fdf2f8; color: #be185d; }

        .btn-secondary:hover { background: #e0e7ff; }
        .btn-primary:hover { background: #fbcfe8; }

        @media (max-width: 992px) {
            .detail-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }
    </style>
@endsection

@section('scripts')
    <script>
        let currentQty = 1;
        let selectedSize = '';

        function changeQty(delta) {
            currentQty = Math.max(1, currentQty + delta);
            document.getElementById('quantity').innerText = currentQty;
        }

        function selectSize(size) {
            selectedSize = size;
            const nodes = document.querySelectorAll('.size-node');
            nodes.forEach(node => {
                if (node.innerText === size) {
                    node.classList.add('active');
                } else {
                    node.classList.remove('active');
                }
            });
        }

        function handleAddToCart() {
            if (!selectedSize) {
                alert('Silakan pilih ukuran terlebih dahulu!');
                return;
            }
            
            const product = @json($product);
            const cartItem = {
                ...product,
                qty: currentQty,
                size: selectedSize,
                cartId: Date.now() // Unique ID for each entry in cart (diff sizes of same product)
            };

            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart.push(cartItem);
            localStorage.setItem('cart', JSON.stringify(cart));
            
            // Trigger global cart update UI if we had one, 
            // but since we redirect let's just show toast or redirect
            if (typeof updateCartUI === 'function') updateCartUI();
            
            const toast = document.getElementById('toast');
            if (toast) {
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 2000);
            }
        }
    </script>
@endsection
