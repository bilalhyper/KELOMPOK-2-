<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MinimalShop') - Toko Online Terpercaya</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            --primary: #8e8cf7;
            --primary-light: #f3f2ff;
            --accent: #ff7eb3;
            --bg: #ffffff;
            --text: #1a1a1a;
            --text-muted: #717171;
            --surface: #f9f9fb;
            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --shadow: 0 4px 20px rgba(0,0,0,0.05);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.5;
            overflow-x: hidden;
        }

        /* Navbar */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            padding: 1rem 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .nav-left, .nav-right {
            flex: 1;
            display: flex;
            align-items: center;
        }

        .nav-right {
            justify-content: flex-end;
        }

        .nav-center {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex: 2;
            justify-content: center;
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            cursor: pointer;
        }

        .logo {
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            cursor: pointer;
            letter-spacing: 2px;
        }

        .menu-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem;
            background: var(--primary-light);
            border-radius: var(--radius-md);
            color: var(--text);
            cursor: pointer;
            transition: var(--transition);
        }

        .menu-btn:hover {
            background: var(--primary);
            color: white;
        }

        .search-container {
            position: relative;
            width: 300px;
        }

        .search-container input {
            width: 100%;
            padding: 0.6rem 1rem 0.6rem 2.5rem;
            border-radius: 99px;
            border: none;
            background: var(--primary-light);
            font-size: 0.85rem;
            outline: none;
            transition: var(--transition);
        }

        .search-container input:focus {
            box-shadow: 0 0 0 2px var(--primary);
            background: #fff;
        }

        .search-icon {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            width: 16px;
        }

        .cart-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            background: var(--primary-light);
            border-radius: 99px;
            color: var(--text);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            white-space: nowrap;
        }

        .cart-btn:hover {
            background: var(--primary);
            color: white;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent);
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .profile-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--surface);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid transparent;
            transition: var(--transition);
            color: var(--text);
        }

        .profile-btn:hover {
            border-color: var(--primary);
        }

        /* Drawers (Menu & Cart) */
        .drawer {
            position: fixed;
            top: 0;
            height: 100%;
            width: 400px;
            background: white;
            z-index: 1000;
            box-shadow: 0 0 40px rgba(0,0,0,0.1);
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 2rem;
            display: flex;
            flex-direction: column;
        }

        .menu-drawer {
            left: -400px;
        }

        .menu-drawer.open {
            left: 0;
        }

        .cart-sidebar {
            right: -400px;
        }

        .cart-sidebar.open {
            right: 0;
        }

        /* Breadcrumbs */
        .breadcrumbs {
            padding: 1rem 5%;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text);
        }

        .breadcrumbs a {
            text-decoration: none;
            color: var(--text-muted);
            transition: var(--transition);
        }

        .breadcrumbs a:hover {
            color: var(--primary);
        }

        .breadcrumbs i {
            width: 14px;
            color: var(--text-muted);
        }

        .breadcrumb-current {
            color: var(--text);
        }

        /* Main Content */
        main {
            padding: 1rem 5% 4rem 5%;
            background: #fcfcfd;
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

        /* Product Grid (3 Columns) */
        .product-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--surface);
        }

        .drawer-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .close-drawer {
            cursor: pointer;
            color: var(--text-muted);
            transition: var(--transition);
        }

        .close-drawer:hover {
            color: var(--text);
            transform: rotate(90deg);
        }

        /* Menu Content */
        .menu-list {
            list-style: none;
        }

        .menu-item {
            border-bottom: 1px solid #f0f0f0;
        }

        .menu-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.2rem 0;
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            transition: var(--transition);
            cursor: pointer;
        }

        .menu-link:hover {
            color: var(--primary);
            padding-left: 0.5rem;
        }

        .submenu {
            display: none;
            list-style: none;
            padding-left: 1.5rem;
            padding-bottom: 1rem;
        }

        .submenu.active {
            display: block;
        }

        .submenu-link {
            display: block;
            padding: 0.8rem 0;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 1rem;
            transition: var(--transition);
        }

        .submenu-link:hover {
            color: var(--primary);
        }

        .submenu-link.bold {
            font-weight: 700;
            color: var(--text);
        }

        /* Cart Content */
        .cart-items {
            flex: 1;
            overflow-y: auto;
        }

        .cart-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--surface);
        }

        .cart-item-img {
            width: 80px;
            height: 80px;
            border-radius: var(--radius-sm);
            background: var(--surface);
            overflow: hidden;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-title {
            font-weight: 500;
            font-size: 0.95rem;
            margin-bottom: 0.3rem;
        }

        .cart-item-price {
            font-weight: 700;
            font-size: 0.9rem;
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-top: 0.5rem;
        }

        .qty-btn {
            width: 24px;
            height: 24px;
            border-radius: 4px;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .cart-footer {
            padding-top: 2rem;
            border-top: 1px solid var(--surface);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }

        .checkout-btn {
            width: 100%;
            padding: 1.2rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .checkout-btn:hover {
            background: #7371f5;
            box-shadow: 0 10px 20px rgba(142, 140, 247, 0.3);
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.3);
            backdrop-filter: blur(4px);
            z-index: 999;
            opacity: 0;
            pointer-events: none;
            transition: var(--transition);
        }

        .overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        /* Toast */
        #toast {
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--text);
            color: white;
            padding: 1rem 2rem;
            border-radius: var(--radius-lg);
            font-weight: 500;
            z-index: 2000;
            transition: var(--transition);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        #toast.show {
            transform: translateX(-50%) translateY(0);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade {
            animation: fadeIn 0.6s ease-out forwards;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .drawer { width: 100%; }
            .menu-drawer { left: -100%; }
            .cart-sidebar { right: -100%; }
            .nav-center .search-container { display: none; } /* Hide search on small mobile if needed */
        }
    </style>
    @yield('styles')
</head>
<body>

    <nav>
        <div class="nav-left">
            <a href="/" class="logo">
                <span>HNY STUDIO</span>
            </a>
        </div>
        
        <div class="nav-center">
            <div class="menu-btn" id="menuToggle">
                <i data-lucide="layout-grid"></i>
            </div>
            
            <a href="/cart" class="cart-btn" id="cartToggleOpen">
                <span>Keranjang</span>
                <i data-lucide="shopping-cart"></i>
                <div class="cart-badge" id="cartBadge">0</div>
            </a>

            <div class="search-container">
                <i data-lucide="search" class="search-icon"></i>
                <input type="text" placeholder="Cari..." id="searchInput">
            </div>
        </div>

        <div class="nav-right">
            <a href="/profile" class="profile-btn">
                <i data-lucide="user"></i>
            </a>
        </div>
    </nav>

    <!-- Menu Drawer -->
    <div class="drawer menu-drawer" id="menuDrawer">
        <div class="drawer-header">
            <h3>Menu</h3>
            <i data-lucide="x" class="close-drawer" id="closeMenu"></i>
        </div>
        <ul class="menu-list">
            <li class="menu-item">
                <a href="/" class="menu-link">HOME</a>
            </li>
            <li class="menu-item">
                <div class="menu-link has-submenu" data-target="product-submenu">
                    PRODUCT
                    <i data-lucide="chevron-down"></i>
                </div>
                <ul class="submenu active" id="product-submenu">
                    <li><a href="/category/pria" class="submenu-link bold">Pria</a></li>
                    <li><a href="/category/wanita" class="submenu-link bold">Wanita</a></li>
                    <li><a href="/category/anak" class="submenu-link bold">Anak</a></li>
                </ul>
            </li>
            <li class="menu-item">
                <a href="/contact" class="menu-link">CONTACT</a>
            </li>
        </ul>
    </div>

    <!-- Cart Sidebar -->
    <div class="overlay" id="overlay"></div>
    <div class="drawer cart-sidebar" id="cartSidebar">
        <div class="drawer-header">
            <h3>Keranjang</h3>
            <i data-lucide="x" class="close-drawer" id="closeCart"></i>
        </div>
        <div class="cart-items" id="cartItems">
            <!-- Cart items will be injected here -->
        </div>
        <div class="cart-footer">
            <div class="total-row">
                <span>Total</span>
                <span id="cartTotal">Rp0</span>
            </div>
            <button class="checkout-btn">Checkout Sekarang</button>
        </div>
    </div>

    <div id="toast">Berhasil ditambahkan ke keranjang!</div>

    @yield('content')

    <script>
        // Use global products from layout if available, or empty array
        const globalProducts = @json($products ?? []);

        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        function initData() {
            lucide.createIcons();
            updateCartUI();
            setupBaseEventListeners();
        }

        function addToCart(id) {
            // Find product in globalProducts or products list of the page
            const product = (typeof products !== 'undefined' ? products : globalProducts).find(p => p.id === id);
            if (!product) return;
            
            const existing = cart.find(item => item.id === id);
            
            if (existing) {
                existing.qty++;
            } else {
                cart.push({ ...product, qty: 1 });
            }
            
            saveCart();
            updateCartUI();
            showToast();
        }

        function updateCartUI() {
            const itemsContainer = document.getElementById('cartItems');
            const totalElement = document.getElementById('cartTotal');
            const badge = document.getElementById('cartBadge');
            
            // Re-read cart from localStorage just in case it was changed in another tab
            cart = JSON.parse(localStorage.getItem('cart')) || [];

            if (itemsContainer) {
                itemsContainer.innerHTML = cart.length ? cart.map((item, index) => `
                    <div class="cart-item">
                        <div class="cart-item-img">
                            <img src="${item.image}" alt="${item.name}" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        <div class="cart-item-info">
                            <div class="cart-item-title">${item.name} (${item.size || 'M'})</div>
                            <div class="cart-item-price">Rp${item.price.toLocaleString('id-ID')}</div>
                            <div class="cart-item-qty">
                                <div class="qty-btn" onclick="updateQtyByIndex(${index}, -1)">-</div>
                                <span>${item.qty}</span>
                                <div class="qty-btn" onclick="updateQtyByIndex(${index}, 1)">+</div>
                            </div>
                        </div>
                        <div style="cursor:pointer; color: #ff4d4d; padding: 5px;" onclick="removeItemByIndex(${index})">
                            <i data-lucide="trash-2" style="width:18px;"></i>
                        </div>
                    </div>
                `).join('') : '<p style="text-align:center; color:var(--text-muted); margin-top:2rem;">Keranjang kosong</p>';
            }

            const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            if (totalElement) totalElement.innerText = `Rp${total.toLocaleString('id-ID')}`;
            
            const count = cart.reduce((sum, item) => sum + item.qty, 0);
            if (badge) {
                badge.innerText = count;
                badge.style.display = count > 0 ? 'flex' : 'none';
            }
            
            lucide.createIcons();
        }

        window.updateQtyByIndex = (index, change) => {
            if (cart[index]) {
                cart[index].qty += change;
                if (cart[index].qty <= 0) {
                    removeItemByIndex(index);
                } else {
                    saveCart();
                    updateCartUI();
                    if (typeof renderCartPage === 'function') renderCartPage();
                }
            }
        };

        window.removeItemByIndex = (index) => {
            cart.splice(index, 1);
            saveCart();
            updateCartUI();
            if (typeof renderCartPage === 'function') renderCartPage();
        };

        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        function showToast() {
            const toast = document.getElementById('toast');
            if (toast) {
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 2000);
            }
        }

        function setupBaseEventListeners() {
            const menuDrawer = document.getElementById('menuDrawer');
            const cartSidebar = document.getElementById('cartSidebar');
            const overlay = document.getElementById('overlay');
            
            // Menu Toggle
            document.getElementById('menuToggle').onclick = () => {
                menuDrawer.classList.add('open');
                overlay.classList.add('active');
            };

            document.getElementById('closeMenu').onclick = () => {
                menuDrawer.classList.remove('open');
                overlay.classList.remove('active');
            };

            // Cart Toggle
            const cartBtn = document.getElementById('cartToggleOpen');
            if (cartBtn) {
                cartBtn.onclick = (e) => {
                    window.location.href = '/cart';
                };
            }

            document.getElementById('closeCart').onclick = () => {
                cartSidebar.classList.remove('open');
                overlay.classList.remove('active');
            };

            overlay.onclick = () => {
                menuDrawer.classList.remove('open');
                cartSidebar.classList.remove('open');
                overlay.classList.remove('active');
            };

            // Submenu Toggle
            document.querySelectorAll('.has-submenu').forEach(link => {
                link.onclick = (e) => {
                    const targetId = link.getAttribute('data-target');
                    const submenu = document.getElementById(targetId);
                    submenu.classList.toggle('active');
                    const icon = link.querySelector('i');
                    if (submenu.classList.contains('active')) {
                        icon.setAttribute('data-lucide', 'chevron-up');
                    } else {
                        icon.setAttribute('data-lucide', 'chevron-down');
                    }
                    lucide.createIcons();
                };
            });

            // Search input global handler
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.oninput = (e) => {
                    const query = e.target.value.toLowerCase();
                    if (typeof renderProducts === 'function') {
                        renderProducts(query);
                    } else if (typeof renderCartPage === 'function') {
                        renderCartPage(query);
                    } else if (typeof renderRows === 'function') {
                        // Special handling for homepage rows
                        const cards = document.querySelectorAll('.product-card');
                        cards.forEach(card => {
                            const name = card.querySelector('h3').innerText.toLowerCase();
                            card.style.display = name.includes(query) ? 'block' : 'none';
                        });
                    }
                };
            }
        }

        document.addEventListener('DOMContentLoaded', initData);
    </script>
    @yield('scripts')

</body>
</html>
