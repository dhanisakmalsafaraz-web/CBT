@extends('layouts.panel')

@section('judul', 'Rekap Nilai PKL')
@section('judul_halaman', 'Rekap Nilai Akhir PKL')
@section('deskripsi_halaman', 'Nilai akhir siswa yang sudah dinilai oleh guru pembimbing.')

@section('konten')
    <div class="panel">
        @if ($penilaians->isEmpty())
            <x-empty-state judul="Belum ada penilaian" teks="Penilaian akhir akan muncul setelah pembimbing mengisi nilai siswa." />
        @else
            <table class="tabel tabel-responsif" data-datatable>
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>DUDI</th>
                        <th>Pembimbing</th>
                        <th class="rata-kanan">Disiplin</th>
                        <th class="rata-kanan">Kompetensi</th>
                        <th class="rata-kanan">Komunikasi</th>
                        <th class="rata-kanan">T. Jawab</th>
                        <th class="rata-kanan">Nilai Akhir</th>
                        <th>Predikat</th>
                        <th class="rata-kanan">Laporan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penilaians as $nilai)
                        <tr data-baris-tabel>
                            <td data-label="Siswa">
                                <strong>{{ $nilai->penempatan->siswa->user->name }}</strong>
                                <div class="mono teks-mikro teks-redup">{{ $nilai->penempatan->siswa->nis }} &middot; {{ $nilai->penempatan->siswa->jurusan->kode }}</div>
                            </td>
                            <td data-label="DUDI">{{ $nilai->penempatan->dudi->nama }}</td>
                            <td data-label="Pembimbing">{{ $nilai->pembimbing->user->name }}</td>
                            <td data-label="Disiplin" class="rata-kanan mono">{{ $nilai->nilai_disiplin }}</td>
                            <td data-label="Kompetensi" class="rata-kanan mono">{{ $nilai->nilai_kompetensi }}</td>
                            <td data-label="Komunikasi" class="rata-kanan mono">{{ $nilai->nilai_komunikasi }}</td>
                            <td data-label="T. Jawab" class="rata-kanan mono">{{ $nilai->nilai_tanggung_jawab }}</td>
                            <td data-label="Nilai Akhir" class="rata-kanan mono"><strong>{{ number_format((float) $nilai->nilai_akhir, 2) }}</strong></td>
                            <td data-label="Predikat" class="mono"><strong>{{ $nilai->predikat }}</strong></td>
                            <td data-label="Laporan" class="rata-kanan">
                                <a href="{{ route('admin.export.jurnal', $nilai->penempatan->siswa) }}" class="tombol tombol-sekunder tombol-kecil">
                                    <i data-lucide="file-text"></i>
                                    <span>PDF</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
