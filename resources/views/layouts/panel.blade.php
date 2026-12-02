<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Panel') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/base.css', 'resources/css/komponen.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/desain-global.css') }}?v={{ filemtime(public_path('css/desain-global.css')) }}">
</head>
<body>
    @php
        $user = auth()->user();
        $role = $user->role;

        $menuPerRole = [
            'admin' => [
                ['route' => 'admin.dashboard', 'pola' => 'admin.dashboard', 'label' => 'Ringkasan', 'ikon' => 'home'],
                ['route' => 'admin.penempatans.index', 'pola' => 'admin.penempatans.*', 'label' => 'Penempatan', 'ikon' => 'clipboard-check'],
                ['route' => 'admin.dudis.index', 'pola' => 'admin.dudis.*', 'label' => 'Mitra DUDI', 'ikon' => 'building-2'],
                ['route' => 'admin.absensis.index', 'pola' => 'admin.absensis.*', 'label' => 'Absensi', 'ikon' => 'calendar'],
                ['route' => 'admin.jurnals.index', 'pola' => 'admin.jurnals.*', 'label' => 'Jurnal', 'ikon' => 'book-open'],
                ['route' => 'admin.jurusans.index', 'pola' => 'admin.jurusans.*', 'label' => 'Jurusan', 'ikon' => 'graduation-cap'],
                ['route' => 'admin.siswas.index', 'pola' => 'admin.siswas.*', 'label' => 'Siswa', 'ikon' => 'users'],
                ['route' => 'admin.pembimbings.index', 'pola' => 'admin.pembimbings.*', 'label' => 'Pembimbing', 'ikon' => 'user-check'],
                ['route' => 'admin.penilaians.index', 'pola' => 'admin.penilaians.*', 'label' => 'Rekap Nilai', 'ikon' => 'award'],
            ],
            'pembimbing' => [
                ['route' => 'pembimbing.dashboard', 'pola' => 'pembimbing.dashboard', 'label' => 'Ringkasan', 'ikon' => 'home'],
                ['route' => 'pembimbing.siswa.index', 'pola' => 'pembimbing.siswa.*', 'label' => 'Siswa Bimbingan', 'ikon' => 'users'],
                ['route' => 'pembimbing.jurnals.index', 'pola' => 'pembimbing.jurnals.*', 'label' => 'Verifikasi Jurnal', 'ikon' => 'book-open'],
                ['route' => 'pembimbing.kunjungans.index', 'pola' => 'pembimbing.kunjungans.*', 'label' => 'Kunjungan', 'ikon' => 'map-pin'],
            ],
            'siswa' => [
                ['route' => 'siswa.dashboard', 'pola' => 'siswa.dashboard', 'label' => 'Ringkasan', 'ikon' => 'home'],
                ['route' => 'siswa.penempatan.index', 'pola' => 'siswa.penempatan.*', 'label' => 'Penempatan', 'ikon' => 'building-2'],
                ['route' => 'siswa.absen.index', 'pola' => 'siswa.absen.*', 'label' => 'Absen QR', 'ikon' => 'qr-code'],
                ['route' => 'siswa.jurnals.index', 'pola' => 'siswa.jurnals.*', 'label' => 'Jurnal Harian', 'ikon' => 'book-open'],
                ['route' => 'siswa.nilai.index', 'pola' => 'siswa.nilai.*', 'label' => 'Nilai Akhir', 'ikon' => 'award'],
            ],
        ];

        $daftarMenu = $menuPerRole[$role] ?? [];
        $menuUtamaMobile = array_slice($daftarMenu, 0, 4);
        $menuLainnyaMobile = array_slice($daftarMenu, 4);
    @endphp

    <div class="panel-kerja">
        <aside class="sidebar">
            <div>
                <a href="{{ route('home') }}" class="wordmark">{{ config('app.name') }}</a>
                <div class="sidebar-sub">{{ config('app.school_name') }}</div>

                <nav class="menu-sidebar" aria-label="Menu panel">
                    @foreach ($daftarMenu as $item)
                        <a href="{{ route($item['route']) }}"
                           class="item-sidebar {{ request()->routeIs($item['pola']) ? 'aktif' : '' }}">
                            <i data-lucide="{{ $item['ikon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="sidebar-profil">
                <div class="sidebar-nama">{{ $user->name }}</div>
                <div class="sidebar-role">{{ strtoupper($role) }}</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="tombol tombol-sekunder tombol-kecil tombol-penuh">
                        <i data-lucide="log-out"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="konten-panel">
            <div class="wadah-panel">
                <x-flash />

                <header class="kepala-halaman">
                    <div>
                        <h1 class="judul-halaman">@yield('judul_halaman')</h1>
                        @hasSection('deskripsi_halaman')
                            <p class="subjudul-halaman">@yield('deskripsi_halaman')</p>
                        @endif
                    </div>
                    @hasSection('aksi_halaman')
                        <div class="aksi-halaman">
                            @yield('aksi_halaman')
                        </div>
                    @endif
                </header>

                @yield('konten')

                <footer class="tanpa-cetak" style="margin-top: 40px; padding-top: 16px; border-top: 1px solid var(--garis); font-size: 13px; color: var(--tinta-redup); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                    <span>{{ config('app.name') }} · {{ config('app.school_name') }}</span>
                    <span class="mono">{{ date('Y') }}</span>
                </footer>
            </div>
        </main>
    </div>

    <nav class="nav-bawah-mobile" aria-label="Navigasi cepat">
        @foreach ($menuUtamaMobile as $item)
            <a href="{{ route($item['route']) }}"
               class="item-nav-mobile {{ request()->routeIs($item['pola']) ? 'aktif' : '' }}">
                <i data-lucide="{{ $item['ikon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
        <button type="button" id="tombol-lainnya-mobile" class="item-nav-mobile">
            <i data-lucide="more-horizontal"></i>
            <span>Lainnya</span>
        </button>
    </nav>

    <div id="drawer-lainnya" class="drawer-lainnya">
        <div style="display: flex; flex-direction: column; gap: 4px;">
            @foreach ($menuLainnyaMobile as $item)
                <a href="{{ route($item['route']) }}"
                   class="item-sidebar {{ request()->routeIs($item['pola']) ? 'aktif' : '' }}">
                    <i data-lucide="{{ $item['ikon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 8px; padding-top: 8px; border-top: 1px solid var(--garis);">
                @csrf
                <button type="submit" class="tombol tombol-sekunder tombol-kecil tombol-penuh">
                    <i data-lucide="log-out"></i>
                    <span>Keluar ({{ $user->name }})</span>
                </button>
            </form>
        </div>
    </div>

    <x-modal-hapus />
</body>
</html>
