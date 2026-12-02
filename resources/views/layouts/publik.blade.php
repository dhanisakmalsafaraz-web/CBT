<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', config('app.name')) — {{ config('app.school_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/base.css', 'resources/css/komponen.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/desain-global.css') }}?v={{ filemtime(public_path('css/desain-global.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
</head>
<body class="halaman-publik">
    <a href="#konten-utama" class="skip-tautan">Lewati ke konten</a>

    <header class="nav-publik">
        <div class="wadah-publik nav-publik-isi">
            <a href="{{ route('home') }}" class="wordmark">{{ config('app.name') }}</a>
            <nav class="nav-publik-tautan" aria-label="Navigasi utama">
                <a href="{{ route('home') }}#fitur" class="tautan-nav sembunyi-mobile">Fitur</a>
                <a href="{{ route('home') }}#cara-kerja" class="tautan-nav sembunyi-mobile">Cara Kerja</a>
                <a href="{{ route('home') }}#mitra-dudi" class="tautan-nav sembunyi-mobile">Mitra</a>
                @auth
                    <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="tombol tombol-utama tombol-kecil">Panel Saya</a>
                @else
                    <a href="{{ route('login') }}" class="tautan-nav">Masuk</a>
                    <a href="{{ route('register') }}" class="tombol tombol-utama tombol-kecil">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="konten-utama">
        <div class="wadah-publik" style="padding-top: 16px;">
            <x-flash />
        </div>
        @yield('konten')
    </main>

    <footer class="footer-gelap">
        <div class="wadah-publik footer-isi">
            <div>
                <div class="footer-wordmark">{{ config('app.name') }}</div>
                <p class="footer-teks">{{ config('app.school_name') }} · Sistem Pemantauan Praktik Kerja Lapangan</p>
            </div>
            <div class="footer-teks mono">
                &copy; {{ date('Y') }} {{ config('app.school_name') }}
            </div>
        </div>
    </footer>
</body>
</html>
