@extends('layouts.panel')

@section('judul', 'Dashboard Admin')
@section('judul_halaman', 'Ringkasan Prakerin')
@section('deskripsi_halaman', 'Pantau data siswa, mitra DUDI, pengajuan penempatan, dan jurnal harian seluruh jurusan.')

@section('aksi_halaman')
    <a href="{{ route('admin.penempatans.index', ['status' => 'diajukan']) }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="clipboard-check"></i>
        <span>Tinjau Pengajuan</span>
    </a>
@endsection

@section('konten')
    <section class="strip-angka">
        <div class="strip-item">
            <div class="strip-label">Total Siswa</div>
            <div class="strip-nilai" data-hitung="{{ $totalSiswa }}">{{ $totalSiswa }}</div>
            <div class="strip-catatan">Terdaftar di tujuh jurusan</div>
        </div>
        <div class="strip-item">
            <div class="strip-label">DUDI Aktif</div>
            <div class="strip-nilai" data-hitung="{{ $totalDudi }}">{{ $totalDudi }}</div>
            <div class="strip-catatan">Mitra penerima PKL</div>
        </div>
        <div class="strip-item">
            <div class="strip-label">Penempatan Berjalan</div>
            <div class="strip-nilai" data-hitung="{{ $penempatanBerjalan }}">{{ $penempatanBerjalan }}</div>
            <div class="strip-catatan">Status disetujui saat ini</div>
        </div>
        <div class="strip-item">
            <div class="strip-label">Jurnal Menunggu</div>
            <div class="strip-nilai" data-hitung="{{ $jurnalMenunggu }}">{{ $jurnalMenunggu }}</div>
            <div class="strip-catatan">Menunggu verifikasi pembimbing</div>
        </div>
    </section>

    <section class="grid-2" style="margin-bottom: 24px;">
        <div class="panel">
            <h2 class="panel-judul">Kehadiran 14 Hari Terakhir</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">Jumlah catatan hadir harian seluruh siswa aktif.</p>
            <div class="wadah-grafik">
                <canvas data-chart data-chart-jenis="line" data-chart-isi='@json($chartKehadiran)'></canvas>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-judul">Siswa Aktif per DUDI</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">Delapan mitra DUDI dengan penempatan terbanyak.</p>
            <div class="wadah-grafik">
                <canvas data-chart data-chart-jenis="bar" data-chart-isi='@json($chartDudi)'></canvas>
            </div>
        </div>
    </section>

    <section class="grid-2">
        <div class="panel">
            <h2 class="panel-judul">Penempatan per Jurusan</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">Sebaran penempatan aktif dan selesai tiap program keahlian.</p>
            <div class="wadah-grafik">
                <canvas data-chart data-chart-jenis="doughnut" data-chart-isi='@json($chartJurusan)'></canvas>
            </div>
        </div>

        <div class="panel">
            <div class="panel-kepala">
                <div>
                    <h2 class="panel-judul">Pengajuan Menunggu</h2>
                    <p class="teks-kecil teks-redup">Pengajuan penempatan terbaru yang perlu diproses.</p>
                </div>
                <a href="{{ route('admin.penempatans.index') }}" class="tombol tombol-sekunder tombol-kecil">Lihat Semua</a>
            </div>

            @if ($pengajuanTerbaru->isEmpty())
                <x-empty-state judul="Belum ada antrean" teks="Semua pengajuan penempatan sudah ditindaklanjuti." />
            @else
                <table class="tabel tabel-responsif">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>DUDI Tujuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengajuanTerbaru as $item)
                            <tr data-baris-tabel>
                                <td data-label="Siswa">
                                    <strong>{{ $item->siswa->user->name }}</strong>
                                    <div class="mono teks-mikro teks-redup">{{ $item->siswa->jurusan->kode }} &middot; {{ $item->siswa->kelas }}</div>
                                </td>
                                <td data-label="DUDI Tujuan">{{ $item->dudi->nama }}</td>
                                <td data-label="Status"><x-status :nilai="$item->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>
@endsection
