@extends('layouts.panel')

@section('judul', 'Detail Jurnal')
@section('judul_halaman', 'Detail Jurnal Harian')
@section('deskripsi_halaman', $penempatan->dudi->nama . ' · ' . $jurnal->tanggal->translatedFormat('l, d F Y'))

@section('aksi_halaman')
    @if (in_array($jurnal->status, ['draft', 'revisi'], true))
        <a href="{{ route('siswa.jurnals.edit', $jurnal) }}" class="tombol tombol-utama tombol-kecil">Ubah Jurnal</a>
    @endif
    <a href="{{ route('siswa.jurnals.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 760px;">
        <div style="margin-bottom: 16px;">
            <x-status :nilai="$jurnal->status" />
        </div>

        <div style="margin-bottom: 18px;">
            <div class="mono teks-mikro teks-redup" style="margin-bottom: 6px;">KEGIATAN</div>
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
