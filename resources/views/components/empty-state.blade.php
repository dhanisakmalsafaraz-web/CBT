@props(['judul', 'teks', 'urlAksi' => null, 'labelAksi' => null])

<div class="kosong">
    <h3 class="kosong-judul">{{ $judul }}</h3>
    <p class="kosong-teks">{{ $teks }}</p>
    @if ($urlAksi && $labelAksi)
        <a href="{{ $urlAksi }}" class="tombol tombol-utama tombol-kecil">{{ $labelAksi }}</a>
    @endif
</div>
