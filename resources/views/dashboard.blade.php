@extends('layouts.app')

@section('title', 'Dashboard Inventaris')
@section('heading', 'Dashboard')

@section('content')

<style>
    .dash-welcome {
        position: relative;
        overflow: hidden;
        padding: 35px;
        border-radius: 22px;
        color: white;
        background: linear-gradient(120deg, #172b4d, #405a7c);
        margin-bottom: 25px;
        animation: fadeIn .5s ease;
    }

    .dash-welcome h2 {
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        margin-bottom: 10px;
        color: white;
    }

    .dash-welcome p {
        color: #f8dce8;
        max-width: 580px;
        line-height: 1.8;
        font-size: 14px;
    }

    .welcome-decoration {
        position: absolute;
        right: 35px;
        top: 10px;
        font-size: 100px;
        opacity: .15;
    }

    .dash-label {
        color: #172b4d;
        font-size: 17px;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 28px;
    }

    .dashboard-card {
        background: white;
        padding: 22px;
        border: 1px solid #f3e3eb;
        border-radius: 17px;
        transition: .3s;
        box-shadow: 0 4px 15px rgba(23,43,77,.04);
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(23,43,77,.10);
    }

    .card-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0f6;
        color: #d66d98;
        border-radius: 13px;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .card-title {
        color: #89909d;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .card-number {
        font-size: 29px;
        color: #172b4d;
        font-weight: 700;
    }

    .card-note {
        font-size: 11px;
        color: #d17a9e;
        margin-top: 5px;
    }

    .quick-menu {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 28px;
    }

    .quick-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 19px;
        border-radius: 16px;
        background: white;
        border: 1px solid #f3e3eb;
        text-decoration: none;
        transition: .25s;
    }

    .quick-item:hover {
        transform: translateY(-4px);
        background: #fff0f6;
        border-color: #e985ad;
    }

    .quick-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0f6;
        font-size: 21px;
    }

    .quick-item h4 {
        color: #172b4d;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .quick-item p {
        color: #89909d;
        font-size: 11px;
    }

    .info-card {
        background: white;
        padding: 25px;
        border-radius: 18px;
        border: 1px solid #f3e3eb;
        box-shadow: 0 4px 15px rgba(23,43,77,.04);
        margin-bottom: 18px;
    }

    .info-card h3 {
        color: #172b4d;
        font-size: 17px;
        margin-bottom: 12px;
    }

    .info-card p {
        color: #777f8e;
        font-size: 13px;
        line-height: 1.9;
    }

    .info-highlight {
        color: #d16f98;
        font-weight: 600;
    }

    .dashboard-section {
        animation: fadeIn .35s ease;
    }

    .dashboard-section[hidden] {
        display: none;
    }

    .section-tabs {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .section-tab {
        border: 1px solid #f0dce6;
        background: white;
        color: #172b4d;
        padding: 11px 17px;
        border-radius: 12px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .section-tab.active,
    .section-tab:hover {
        background: #172b4d;
        color: white;
        border-color: #172b4d;
    }

    .section-action {
        display: inline-block;
        padding: 11px 18px;
        border-radius: 10px;
        background: #e985ad;
        color: white;
        text-decoration: none;
        font-size: 12px;
        margin-top: 12px;
    }

    .section-action:hover {
        background: #d66d98;
        color: white;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media(max-width: 950px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 650px) {
        .dashboard-cards,
        .quick-menu {
            grid-template-columns: 1fr;
        }

        .dash-welcome {
            padding: 24px;
        }

        .dash-welcome h2 {
            font-size: 23px;
        }

        .welcome-decoration {
            font-size: 60px;
            right: 12px;
        }
    }
</style>

<div class="dash-welcome">
    <div class="welcome-decoration">🎀</div>

    <h2>Selamat Datang di Dashboard!</h2>

    <p>
        Sistem Informasi Inventaris Barang pada Toko Pakaian.
        Kelola persediaan, pantau aktivitas barang, dan lihat
        informasi inventaris melalui satu halaman.
    </p>
</div>

<h3 class="dash-label">Ringkasan Inventaris</h3>

<div class="dashboard-cards">

    <div class="dashboard-card">
        <div class="card-icon">♧</div>
        <div class="card-title">Total Barang</div>
        <div class="card-number">
            {{ \App\Models\Product::count() }}
        </div>
        <div class="card-note">Data inventaris</div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon">♡</div>
        <div class="card-title">Total Kategori</div>
        <div class="card-number">
            {{ \App\Models\Category::count() }}
        </div>
        <div class="card-note">Jenis barang</div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon">⌂</div>
        <div class="card-title">Total Lokasi</div>
        <div class="card-number">
            {{ \App\Models\Location::count() }}
        </div>
        <div class="card-note">Lokasi penyimpanan</div>
    </div>

    <div class="dashboard-card">
        <div class="card-icon">↗</div>
        <div class="card-title">Total Transaksi</div>
        <div class="card-number">
            {{ \App\Models\StockMovement::count() }}
        </div>
        <div class="card-note">Aktivitas stok</div>
    </div>

</div>

<h3 class="dash-label">Menu Pintasan</h3>

<div class="quick-menu">

    <a href="{{ route('products.index') }}" class="quick-item">
        <div class="quick-icon">👗</div>
        <div>
            <h4>Data Barang</h4>
            <p>Kelola inventaris pakaian</p>
        </div>
    </a>

    <a href="{{ route('categories.index') }}" class="quick-item">
        <div class="quick-icon">♡</div>
        <div>
            <h4>Kategori</h4>
            <p>Kelola kategori barang</p>
        </div>
    </a>

    <a href="{{ route('locations.index') }}" class="quick-item">
        <div class="quick-icon">⌂</div>
        <div>
            <h4>Lokasi Penyimpanan</h4>
            <p>Kelola lokasi barang</p>
        </div>
    </a>

    <a href="{{ route('stock-movements.index') }}" class="quick-item">
        <div class="quick-icon">↗</div>
        <div>
            <h4>Barang Masuk & Keluar</h4>
            <p>Catat aktivitas stok</p>
        </div>
    </a>

    <a href="{{ route('reports.index') }}" class="quick-item">
        <div class="quick-icon">▤</div>
        <div>
            <h4>Laporan Stok</h4>
            <p>Lihat laporan inventaris</p>
        </div>
    </a>

    <a href="#informasi-dashboard" class="quick-item"
       onclick="showDashboardSection('informasi-dashboard'); return false;">
        <div class="quick-icon">✧</div>
        <div>
            <h4>Informasi Sistem</h4>
            <p>Lihat informasi aplikasi</p>
        </div>
    </a>

</div>

<h3 class="dash-label">Informasi Dashboard</h3>

<div class="section-tabs">
    <button type="button" class="section-tab active"
        onclick="showDashboardSection('informasi-dashboard', this)">
        Informasi Sistem
    </button>

    <button type="button" class="section-tab"
        onclick="showDashboardSection('stok-dashboard', this)">
        Informasi Stok
    </button>

    <button type="button" class="section-tab"
        onclick="showDashboardSection('panduan-dashboard', this)">
        Panduan Penggunaan
    </button>
</div>

<div id="informasi-dashboard" class="dashboard-section">
    <div class="info-card">
        <h3>♡ Informasi Sistem</h3>
        <p>
            Sistem Informasi Inventaris Barang pada Toko Pakaian
            Berbasis Web merupakan aplikasi untuk membantu pengelolaan
            <span class="info-highlight">
                data barang, kategori, lokasi penyimpanan,
                barang masuk, barang keluar, dan laporan stok barang.
            </span>
            Seluruh data dikelola secara terstruktur agar mudah dipantau.
        </p>
    </div>
</div>

<div id="stok-dashboard" class="dashboard-section" hidden>
    <div class="info-card">
        <h3>♧ Informasi Stok</h3>
        <p>
            Stok barang akan bertambah melalui pencatatan
            <span class="info-highlight">barang masuk</span>
            dan berkurang melalui pencatatan
            <span class="info-highlight">barang keluar.</span>
            Pastikan setiap transaksi dicatat agar jumlah persediaan
            sesuai dengan data sistem.
        </p>
        <a href="{{ route('stock-movements.index') }}" class="section-action">
            Lihat Transaksi Stok
        </a>
    </div>
</div>

<div id="panduan-dashboard" class="dashboard-section" hidden>
    <div class="info-card">
        <h3>✧ Panduan Penggunaan</h3>
        <p>
            1. Buka menu Data Barang untuk melihat inventaris.<br>
            2. Gunakan menu Kategori untuk mengelompokkan pakaian.<br>
            3. Gunakan menu Lokasi untuk mengatur tempat penyimpanan.<br>
            4. Catat barang masuk dan keluar melalui menu transaksi.<br>
            5. Periksa hasil pencatatan melalui menu Laporan Stok.
        </p>
    </div>
</div>

<script>
    function showDashboardSection(sectionId, button = null) {
        const sections = document.querySelectorAll('.dashboard-section');

        sections.forEach(function(section) {
            section.hidden = section.id !== sectionId;
        });

        const tabs = document.querySelectorAll('.section-tab');

        tabs.forEach(function(tab) {
            tab.classList.remove('active');
        });

        if (button) {
            button.classList.add('active');
        } else {
            tabs.forEach(function(tab) {
                if (tab.getAttribute('onclick') &&
                    tab.getAttribute('onclick').includes(sectionId)) {
                    tab.classList.add('active');
                }
            });
        }
    }
</script>

@endsection
