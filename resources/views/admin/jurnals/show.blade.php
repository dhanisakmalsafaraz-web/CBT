@extends('layouts.panel')

@section('judul', 'Detail Jurnal')
@section('judul_halaman', 'Detail Jurnal Siswa')
@section('deskripsi_halaman', $jurnal->penempatan->siswa->user->name . ' · ' . $jurnal->tanggal->translatedFormat('d F Y'))

@section('aksi_halaman')
    <a href="{{ route('admin.export.jurnal', $jurnal->penempatan->siswa) }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="file-text"></i>
        <span>Unduh Laporan PDF</span>
    </a>
    <a href="{{ route('admin.jurnals.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 780px;">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 12px; padding-bottom: 16px; border-bottom: 1px solid var(--garis); margin-bottom: 20px;">
            <div>
                <div class="mono teks-mikro teks-redup">MITRA DUDI &amp; PEMBIMBING</div>
                <div style="font-weight: 600;">{{ $jurnal->penempatan->dudi->nama }}</div>
                <div class="teks-kecil teks-redup">Pembimbing: {{ $jurnal->penempatan->pembimbing?->user?->name ?? '-' }}</div>
            </div>
            <div>
                <x-status :nilai="$jurnal->status" />
            </div>
        </div>

        <div style="margin-bottom: 18px;">
            <div class="mono teks-mikro teks-redup" style="margin-bottom: 6px;">URAIAN KEGIATAN</div>
            <p>{{ $jurnal->kegiatan }}</p>
        </div>

        <div style="margin-bottom: 18px;">
            <div class="mono teks-mikro teks-redup" style="margin-bottom: 6px;">KENDALA</div>
            <p class="teks-redup">{{ $jurnal->kendala ?: 'Tidak ada kendala yang dicatat.' }}</p>
        </div>

        @if ($jurnal->catatan_pembimbing)
            <div style="padding-top: 16px; border-top: 1px solid var(--garis);">
                <div class="mono teks-mikro teks-redup" style="margin-bottom: 6px;">CATATAN PEMBIMBING</div>
                <p>{{ $jurnal->catatan_pembimbing }}</p>
            </div>
        @endif
    </div>
@endsection
