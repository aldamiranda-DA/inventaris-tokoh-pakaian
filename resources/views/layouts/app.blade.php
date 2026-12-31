
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Fashion Inventory')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #253653;
            --navy-light: #40516e;
            --pink: #d98eaa;
            --pink-dark: #bd6f91;
            --pink-soft: #f8e9ef;
            --ivory: #fbf8f5;
            --white: #ffffff;
            --text: #34415a;
            --muted: #969baa;
            --border: #f0e5e9;
            --shadow: 0 12px 35px rgba(37, 54, 83, .055);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--ivory);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */

        .sidebar {
            width: 265px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            overflow-y: auto;
            padding: 25px 18px;
            color: white;
            background:
                radial-gradient(circle at top right, rgba(217,142,170,.20), transparent 35%),
                linear-gradient(155deg, #253653, #172741);
            box-shadow: 8px 0 35px rgba(37,54,83,.09);
        }

        .brand {
            text-align: center;
            padding: 12px 5px 30px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            margin-bottom: 27px;
        }

        .brand-bow {
            font-size: 39px;
            margin-bottom: 9px;
            filter: drop-shadow(0 5px 8px rgba(217,142,170,.25));
        }

        .brand h2 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            line-height: 1.35;
            color: white;
            font-weight: 600;
        }

        .brand h2 span {
            color: #e8abc2;
        }

        .brand small {
            display: block;
            margin-top: 10px;
            color: #c6ccda;
            font-size: 9px;
            letter-spacing: 3px;
        }

        .menu-title {
            color: #aebbd0;
            font-size: 9px;
            letter-spacing: 2px;
            padding: 10px 13px;
            margin-bottom: 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 14px;
            margin-bottom: 7px;
            border-radius: 13px;
            color: #e0e6ef;
            font-size: 12px;
            font-weight: 500;
            transition: .3s ease;
        }

        .sidebar a:hover {
            color: white;
            background: rgba(255,255,255,.09);
            transform: translateX(3px);
        }

        .sidebar a.active {
            color: white;
            background: linear-gradient(110deg, #c87598, #e4a4bc);
            box-shadow: 0 7px 20px rgba(217,142,170,.20);
        }

        .menu-icon {
            width: 23px;
            min-width: 23px;
            text-align: center;
            font-size: 19px;
            color: #e8abc2;
        }

        .sidebar a.active .menu-icon {
            color: white;
        }

        .sidebar-note {
            margin-top: 45px;
            padding: 20px 12px;
            text-align: center;
            border: 1px solid rgba(255,255,255,.13);
            background: rgba(255,255,255,.06);
            border-radius: 16px;
        }

        .sidebar-note .bow {
            font-size: 27px;
            color: #e8abc2;
            margin-bottom: 8px;
        }

        .sidebar-note p {
            color: #e0e6ef;
            font-size: 10px;
            line-height: 1.9;
        }

        /* MAIN */

        .main {
            margin-left: 265px;
            min-height: 100vh;
            padding: 28px 32px;
            transition: margin .3s ease;
        }

        /* TOPBAR */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 19px 24px;
            margin-bottom: 25px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 19px;
            box-shadow: var(--shadow);
        }

        .topbar h2 {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            font-size: 24px;
            font-weight: 600;
        }

        .user-info {
            margin-top: 6px;
            color: var(--muted);
            font-size: 11px;
        }

        .user-info strong {
            color: var(--pink-dark);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .fashion-decoration {
            width: 48px;
            height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 15px;
            background: var(--pink-soft);
            font-size: 25px;
        }

        .logout-button {
            padding: 11px 19px;
            background: linear-gradient(110deg, #bd6f91, #df9bb5);
            border: none;
            border-radius: 11px;
            color: white;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
        }

        .logout-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(189,111,145,.25);
        }

        /* CONTENT */

        .content {
            position: relative;
            min-height: 440px;
            padding: 28px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow);
        }

        .content a,
        .content button {
            position: relative;
            z-index: 2;
        }

        /* PAGE ANIMATION */

        .content.page-enter {
            animation: pageEnter .42s ease both;
        }

        @keyframes pageEnter {
            from {
                opacity: 0;
                transform: translateY(13px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* LOADING */

        .page-loader {
            position: fixed;
            inset: 0;
            z-index: 999;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(251,248,245,.78);
            backdrop-filter: blur(5px);
        }

        .page-loader.show {
            display: flex;
        }

        .loader-card {
            text-align: center;
            padding: 27px 35px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 19px;
            box-shadow: var(--shadow);
        }

        .loader-bow {
            font-size: 34px;
            animation: pulse 1s infinite alternate;
        }

        .loader-card p {
            margin-top: 10px;
            color: var(--navy);
            font-size: 12px;
        }

        @keyframes pulse {
            from { transform: scale(.9); }
            to { transform: scale(1.1); }
        }

        /* FOOTER */

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #a1a2ad;
            font-size: 10px;
        }

        .footer span {
            color: var(--pink);
        }

        /* MOBILE */

        .mobile-menu-button {
            display: none;
            border: none;
            background: var(--pink-soft);
            color: var(--navy);
            border-radius: 10px;
            padding: 10px 13px;
            font-size: 19px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        @media(max-width: 950px) {
            .main {
                padding: 20px;
            }

            .sidebar {
                width: 235px;
            }

            .main {
                margin-left: 235px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                width: 265px;
                left: -280px;
                transition: left .3s ease;
            }

            .sidebar.open {
                left: 0;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(23,39,65,.45);
            }

            .main {
                margin-left: 0;
                padding: 13px;
            }

            .mobile-menu-button {
                display: block;
            }

            .topbar {
                padding: 15px;
                align-items: center;
            }

            .topbar h2 {
                font-size: 19px;
            }

            .user-info {
                font-size: 10px;
            }

            .fashion-decoration {
                display: none;
            }

            .content {
                padding: 16px;
                border-radius: 15px;
            }

            .logout-button {
                padding: 10px 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="page-loader" id="pageLoader">
    <div class="loader-card">
        <div class="loader-bow">🎀</div>
        <p>Menyiapkan halaman...</p>
    </div>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-bow">🎀</div>
        <h2>Inventaris Toko<br><span>Pakaian</span></h2>
        <small>FASHION INVENTORY</small>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}"
       data-page-link
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="menu-icon">⌂</span>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('products.index') }}"
       data-page-link
       class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
        <span class="menu-icon">♧</span>
        <span>Data Barang</span>
    </a>

    <a href="{{ route('categories.index') }}"
       data-page-link
       class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
        <span class="menu-icon">◇</span>
        <span>Kategori</span>
    </a>

    <a href="{{ route('locations.index') }}"
       data-page-link
       class="{{ request()->routeIs('locations.*') ? 'active' : '' }}">
        <span class="menu-icon">⌖</span>
        <span>Lokasi Penyimpanan</span>
    </a>

    <a href="{{ route('stock-movements.index') }}"
       data-page-link
       class="{{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
        <span class="menu-icon">⇄</span>
        <span>Barang Masuk & Keluar</span>
    </a>

    <a href="{{ route('reports.index') }}"
       data-page-link
       class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <span class="menu-icon">▤</span>
        <span>Laporan Stok Barang</span>
    </a>

    <div class="sidebar-note">
        <div class="bow">♡</div>
        <p>
            Manage Your Inventory<br>
            With Style & Elegance
        </p>
    </div>

</aside>

<main class="main">

    <header class="topbar">

        <div style="display:flex;align-items:center;gap:13px;">

            <button class="mobile-menu-button"
                    type="button"
                    id="mobileMenuButton"
                    aria-label="Buka menu">
                ☰
            </button>

            <div>
                <h2 id="pageHeading">@yield('heading', 'Dashboard')</h2>

                <div class="user-info">
                    Selamat datang di Sistem Informasi Inventaris Toko Pakaian
                    · <strong>{{ ucfirst(Auth::user()->role ?? 'Pengguna') }}</strong>
                </div>
            </div>

        </div>

        <div class="topbar-right">

            <div class="fashion-decoration">♧</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>

        </div>

    </header>

    <section class="content page-enter" id="pageContent">
        @yield('content')
    </section>

    <footer class="footer">
        © 2026 Sistem Informasi Inventaris Barang
        <span>♡</span> Toko Pakaian
    </footer>

</main>

<script>
    const pageContent = document.getElementById('pageContent');
    const pageLoader = document.getElementById('pageLoader');
    const pageHeading = document.getElementById('pageHeading');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mobileMenuButton = document.getElementById('mobileMenuButton');

    function showLoader(show) {
        pageLoader.classList.toggle('show', show);
    }

    function closeMobileMenu() {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    }

    mobileMenuButton.addEventListener('click', function () {
        sidebar.classList.toggle('open');
        sidebarOverlay.classList.toggle('show');
    });

    sidebarOverlay.addEventListener('click', closeMobileMenu);

    function updateActiveMenu(url) {
        const currentUrl = new URL(url, window.location.origin);

        document.querySelectorAll('[data-page-link]').forEach(function(link) {
            const linkUrl = new URL(link.href, window.location.origin);

            const active =
                linkUrl.pathname === currentUrl.pathname ||
                (linkUrl.pathname === '/products' &&
                 currentUrl.pathname.startsWith('/products/'));

            link.classList.toggle('active', active);
        });
    }

    function runInsertedScripts(container) {
        container.querySelectorAll('script').forEach(function(oldScript) {
            const newScript = document.createElement('script');

            Array.from(oldScript.attributes).forEach(function(attribute) {
                newScript.setAttribute(attribute.name, attribute.value);
            });

            newScript.textContent = oldScript.textContent;

            oldScript.replaceWith(newScript);
        });
    }

    async function loadPage(url, addHistory = true) {
        showLoader(true);
        closeMobileMenu();

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                window.location.href = url;
                return;
            }

            const html = await response.text();
            const parser = new DOMParser();
            const documentPage = parser.parseFromString(html, 'text/html');

            const newContent = documentPage.querySelector('#pageContent');
            const newHeading = documentPage.querySelector('#pageHeading');

            if (!newContent) {
                window.location.href = url;
                return;
            }

            pageContent.innerHTML = newContent.innerHTML;

            if (newHeading) {
                pageHeading.textContent = newHeading.textContent;
            }

            if (documentPage.title) {
                document.title = documentPage.title;
            }

            if (addHistory) {
                window.history.pushState({ url: url }, '', url);
            }

            updateActiveMenu(url);

            pageContent.classList.remove('page-enter');
            void pageContent.offsetWidth;
            pageContent.classList.add('page-enter');

            runInsertedScripts(pageContent);

        } catch (error) {
            console.error('Gagal memuat halaman:', error);
            window.location.href = url;
        } finally {
            showLoader(false);
        }
    }

    document.addEventListener('click', function(event) {
        const link = event.target.closest('a[data-page-link]');

        if (!link) return;

        if (
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey ||
            link.target === '_blank' ||
            link.hasAttribute('download')
        ) {
            return;
        }

        const url = new URL(link.href, window.location.origin);

        if (url.origin !== window.location.origin) return;

        event.preventDefault();
        loadPage(url.href);
    });

    window.addEventListener('popstate', function() {
        loadPage(window.location.href, false);
    });
</script>

@stack('scripts')

</body>
</html>
