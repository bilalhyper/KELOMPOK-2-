@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <div class="breadcrumbs">
        <a href="/">HOME</a>
        <i data-lucide="chevron-right"></i>
        <span class="breadcrumb-current">KERANJANG</span>
    </div>

    <main>
        <div class="product-grid-3" id="cartGridPage">
            <!-- Cart items will be injected here -->
        </div>

        <div class="cart-summary-footer">
            <span class="cart-total-price" id="cartTotalPage">Rp0</span>
            <button class="cart-checkout-btn" id="cartCheckoutBtn">Checkout (0)</button>
        </div>
    </main>
@endsection

@section('styles')
    <style>
        .product-card {
            background: white;
            border-radius: var(--radius-sm);
            padding: 1.5rem;
            transition: var(--transition);
            cursor: pointer;
            border: 1px solid rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .product-card.active {
            border: 2px solid #3b82f6; /* Blue border from image */
        }

        .product-image {
            width: 100%;
            aspect-ratio: 3/4;
            background: #e5e5e5;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image::after {
            content: '';
            width: 40px;
            height: 1px;
            background: #999;
        }

        .product-info h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text);
        }

        .product-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 0.5rem;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .cart-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .qty-badge {
            background: #f3f2ff;
            color: #8e8cf7;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: 600;
        }

        .delete-item-btn {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            padding: 5px;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .delete-item-btn:hover {
            transform: scale(1.2);
        }

        .delete-item-btn svg {
            width: 18px;
            height: 18px;
        }

        .product-price {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text);
        }

        .cart-summary-footer {
            margin-top: 4rem;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 2rem;
            padding: 2rem 0;
        }

        .cart-total-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #be185d; /* Pink/Purple color from image total */
        }

        .cart-checkout-btn {
            padding: 0.8rem 2rem;
            background: #fdf2f8; /* Light pink background */
            color: #be185d; /* Pink text */
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .cart-checkout-btn:hover {
            background: #fbcfe8;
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
        function renderCartPage() {
            const grid = document.getElementById('cartGridPage');
            const totalEl = document.getElementById('cartTotalPage');
            const checkoutBtn = document.getElementById('cartCheckoutBtn');
            const cartItems = JSON.parse(localStorage.getItem('cart')) || [];
            
                grid.innerHTML = cartItems.length ? cartItems.map((item, index) => `
                    <div class="product-card">
                        <div class="product-image">
                            <img src="${item.image}" alt="${item.name}" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        <div class="product-info">
                            <h3>${item.name} (${item.size || 'M'})</h3>
                            <div class="product-meta">
                                <span class="product-price">Rp${item.price.toLocaleString('id-ID')}</span>
                                <div class="cart-actions">
                                    <span class="qty-badge">x${item.qty}</span>
                                    <button class="delete-item-btn" onclick="deleteCartItem(${index})">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('') : '<p style="grid-column: 1/-1; text-align:center; padding: 4rem; color: var(--text-muted);">Keranjang Anda masih kosong.</p>';

            const total = cartItems.reduce((sum, item) => sum + (item.price * item.qty), 0);
            if (totalEl) totalEl.innerText = `Rp${total.toLocaleString('id-ID')}`;
            
            const count = cartItems.reduce((sum, item) => sum + item.qty, 0);
            if (checkoutBtn) checkoutBtn.innerText = `Checkout (${count})`;
            
            lucide.createIcons();
        }

        function deleteCartItem(index) {
            let cartItems = JSON.parse(localStorage.getItem('cart')) || [];
            cartItems.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cartItems));
            renderCartPage();
            // Also update layout badge
            if (typeof updateCartUI === 'function') updateCartUI();
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderCartPage();
        });
    </script>
@endsection
