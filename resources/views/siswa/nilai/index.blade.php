@extends('layouts.panel')

@section('judul', 'Nilai Akhir PKL')
@section('judul_halaman', 'Nilai Akhir PKL')
@section('deskripsi_halaman', $penempatan->dudi->nama . ' · Pembimbing: ' . ($penempatan->pembimbing?->user?->name ?? '-'))

@section('konten')
    @if (! $penempatan->penilaian)
        <div class="panel">
            <x-empty-state
                judul="Nilai belum diisi"
                teks="Guru pembimbing Anda belum memasukkan nilai akhir PKL. Terus lengkapi kehadiran dan jurnal harian."
            />
        </div>
    @else
        @php $nilai = $penempatan->penilaian; @endphp
        <section class="strip-angka">
            <div class="strip-item">
                <div class="strip-label">Nilai Akhir</div>
                <div class="strip-nilai">{{ number_format((float) $nilai->nilai_akhir, 2) }}</div>
                <div class="strip-catatan">Rata-rata dari empat aspek</div>
            </div>
            <div class="strip-item">
                <div class="strip-label">Predikat</div>
                <div class="strip-nilai">{{ $nilai->predikat }}</div>
                <div class="strip-catatan">Status PKL: {{ strtoupper($penempatan->status) }}</div>
            </div>
        </section>

        <div class="panel" style="max-width: 720px;">
            <h2 class="panel-judul" style="margin-bottom: 16px;">Rincian Aspek Penilaian</h2>
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Aspek</th>
                        <th class="rata-kanan">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Disiplin</td>
                        <td class="rata-kanan mono">{{ $nilai->nilai_disiplin }}</td>
                    </tr>
                    <tr>
                        <td>Kompetensi Keahlian</td>
                        <td class="rata-kanan mono">{{ $nilai->nilai_kompetensi }}</td>
                    </tr>
                    <tr>
                        <td>Komunikasi</td>
                        <td class="rata-kanan mono">{{ $nilai->nilai_komunikasi }}</td>
                    </tr>
                    <tr>
                        <td>Tanggung Jawab</td>
                        <td class="rata-kanan mono">{{ $nilai->nilai_tanggung_jawab }}</td>
                    </tr>
                </tbody>
            </table>

            @if ($nilai->catatan)
                <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--garis);">
                    <div class="mono teks-mikro teks-redup" style="margin-bottom: 4px;">CATATAN PEMBIMBING</div>
                    <p>{{ $nilai->catatan }}</p>
                </div>
            @endif
        </div>
    @endif
@endsection
