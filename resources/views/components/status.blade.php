@props(['nilai'])

@php
    $peta = [
        'hadir' => ['hijau', 'Hadir'],
        'disetujui' => ['hijau', 'Disetujui'],
        'aktif' => ['hijau', 'Aktif'],
        'diajukan' => ['emas', 'Menunggu'],
        'draft' => ['redup', 'Draf'],
        'selesai' => ['redup', 'Selesai'],
        'nonaktif' => ['redup', 'Nonaktif'],
        'ditolak' => ['sinyal', 'Ditolak'],
        'revisi' => ['sinyal', 'Perlu Revisi'],
        'izin' => ['emas', 'Izin'],
        'sakit' => ['sinyal', 'Sakit'],
    ];
    [$warna, $label] = $peta[$nilai] ?? ['redup', ucfirst((string) $nilai)];
@endphp

<span class="status status-{{ $warna }}">
    <span class="status-titik" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</span>
