<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Masuk') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/base.css', 'resources/css/komponen.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/desain-global.css') }}?v={{ filemtime(public_path('css/desain-global.css')) }}">
</head>
<body>
    <div class="auth-grid">
        <aside class="auth-kiri">
            <div>
                <a href="{{ route('home') }}" class="wordmark">{{ config('app.name') }}</a>
                <p class="mono teks-mikro" style="color: #C7C2B6; margin-top: 6px;">{{ config('app.school_name') }}</p>
            </div>

            <div style="margin: 40px 0;">
                <p class="auth-kutipan">Presensi dan jurnal dicatat oleh siswa, lalu ditinjau bersama pembimbing.</p>
                <p style="color: #C7C2B6; font-size: 15px;">Hubin dapat memantau penempatan dan kegiatan Prakerin dari panel sekolah.</p>
            </div>

            <div class="mono teks-mikro" style="color: #C7C2B6;">
                {{ config('app.school_name') }} · Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}
            </div>
        </aside>

        <main class="auth-kanan">
            <div class="auth-form-wadah">
                <x-flash />
                @yield('konten')
            </div>
        </main>
    </div>
</body>
</html>
