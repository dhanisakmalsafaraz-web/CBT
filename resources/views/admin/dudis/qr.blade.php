@extends('layouts.panel')

@section('judul', 'QR Absensi DUDI')
@section('judul_halaman', 'QR Absensi Harian')
@section('deskripsi_halaman', $dudi->nama . ' · Berlaku khusus hari ini (' . $qr->tanggal->translatedFormat('d F Y') . ')')

@section('aksi_halaman')
    <button type="button" onclick="window.print()" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="printer"></i>
        <span>Cetak QR</span>
    </button>
    <a href="{{ route('admin.dudis.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 560px; text-align: center; margin: 0 auto;">
        <p class="mono teks-mikro teks-redup" style="margin-bottom: 6px;">{{ config('app.school_name') }}</p>
        <h2 style="font-size: 26px; margin-bottom: 4px;">{{ $dudi->nama }}</h2>
        <p class="teks-kecil teks-redup" style="margin-bottom: 24px;">
            {{ $dudi->alamat }}, {{ $dudi->kota }}
        </p>

        <div class="kotak-qr" style="margin-bottom: 20px;">
            {!! $svgQr !!}
        </div>

        <div style="border-top: 1px solid var(--garis); padding-top: 16px;">
            <div class="mono teks-mikro teks-redup" style="margin-bottom: 4px;">TOKEN HARIAN ({{ $qr->tanggal->format('Y-m-d') }})</div>
            <div class="mono teks-kecil" style="word-break: break-all;">{{ $qr->token }}</div>
            <p class="teks-mikro teks-redup" style="margin-top: 8px;">
                Berlaku sampai {{ $qr->berlaku_sampai->format('d/m/Y H:i') }} WIB. Siswa memindai kode ini dari menu Absen QR.
            </p>
        </div>
    </div>
@endsection
