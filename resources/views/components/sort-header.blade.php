@props(['kolom', 'label', 'sortSaatIni' => '', 'arahSaatIni' => 'asc'])

@php
    $sedangAktif = $sortSaatIni === $kolom;
    $arahBerikutnya = $sedangAktif && $arahSaatIni === 'asc' ? 'desc' : 'asc';
    $ikon = $sedangAktif ? ($arahSaatIni === 'asc' ? 'arrow-up' : 'arrow-down') : 'arrow-up-down';
    $url = request()->fullUrlWithQuery(['sort' => $kolom, 'arah' => $arahBerikutnya]);
@endphp

<a href="{{ $url }}" class="tautan-sort {{ $sedangAktif ? 'aktif' : '' }}">
    <span>{{ $label }}</span>
    <i data-lucide="{{ $ikon }}"></i>
</a>
