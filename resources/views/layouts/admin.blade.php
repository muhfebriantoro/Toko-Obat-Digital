<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Toko Obat Digital</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="logo-box"><img src="{{ asset('assets/Logobat1.png') }}" alt=""></div>
            <span>Tobatdig</span>
        </div>
        <ul class="sidebar-menu">
            <li class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}"><a href="{{ route('kategori.index') }}">Kategori Obat <span>&gt;</span></a></li>
            <li class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}"><a href="{{ route('transaksi.index') }}">Transaksi <span>&gt;</span></a></li>
        </ul>
    </aside>

    <div class="main-content">
        <header class="top-navbar">
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
            <ul class="nav-links">
                <li><a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">Kategori</a></li>
                <li><a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">Transaksi</a></li>
            </ul>
        </header>
        <div class="container">
            @yield('content')
        </div>
    </div>

    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>