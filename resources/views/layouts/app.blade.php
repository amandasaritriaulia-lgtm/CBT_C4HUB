<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'C4 Hub') | Rayon Cibedug 4</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="nav-shell">
            <a class="brand" href="{{ route('home') }}" aria-label="C4 Hub beranda">
                <span class="brand-mark">C4</span>
                <span>C4 <strong>HUB</strong></span>
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" onclick="document.body.classList.toggle('menu-open'); this.setAttribute('aria-expanded', document.body.classList.contains('menu-open'))">
                <span></span><span></span><span></span><span class="sr-only">Buka menu</span>
            </button>
            <nav class="primary-nav" id="primary-nav" aria-label="Navigasi utama">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                <a class="{{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Profil</a>
                <a class="{{ request()->routeIs('announcements.*') ? 'active' : '' }}" href="{{ route('announcements.index') }}">Pengumuman</a>
                <a class="{{ request()->routeIs('schedule') ? 'active' : '' }}" href="{{ route('schedule') }}">Jadwal</a>
                <a class="{{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Galeri</a>
            </nav>
            <div class="nav-actions">
                @auth
                    <a class="avatar-link" href="{{ route('dashboard') }}" aria-label="Dashboard {{ Auth::user()->name }}">
                        <span class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="user-label">{{ Auth::user()->name }}</span>
                    </a>
                    @if (Auth::user()->role === 'admin')
                        <a class="button button-small button-outline" href="{{ route('admin.dashboard') }}">Admin</a>
                        <a class="button button-small button-outline" href="{{ route('admin.schedule.index') }}">Jadwal</a>
                    @else
                        <a class="button button-small button-outline" href="{{ route('dashboard') }}">Dashboard</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="button button-small button-quiet" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="button button-small button-outline" href="{{ route('login') }}">Login</a>
                    <a class="button button-small button-primary" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="flash flash-success" role="status"><span>✓</span>{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="flash flash-error" role="alert"><span>!</span>{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand brand-footer" href="{{ route('home') }}"><span class="brand-mark">C4</span><span>C4 <strong>HUB</strong></span></a>
            <p>Portal informasi dan kegiatan Rayon Cibedug 4 · SMK Wikrama Bogor</p>
            <span>© {{ now()->year }} C4 Hub</span>
        </div>
    </footer>
</body>
</html>
