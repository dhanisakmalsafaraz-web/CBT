@extends('layouts.panel')

@section('judul', 'Dashboard Pembimbing')
@section('judul_halaman', 'Ringkasan Bimbingan')
@section('deskripsi_halaman', 'Pantau progres jurnal harian siswa bimbingan, kunjungan lapangan, dan penilaian akhir.')

@section('aksi_halaman')
    <a href="{{ route('pembimbing.jurnals.index', ['status' => 'diajukan']) }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="book-open"></i>
        <span>Verifikasi Jurnal</span>
    </a>
@endsection

@section('konten')
    <section class="strip-angka">
        <div class="strip-item">
            <div class="strip-label">Siswa Bimbingan Aktif</div>
            <div class="strip-nilai" data-hitung="{{ $jumlahSiswa }}">{{ $jumlahSiswa }}</div>
            <div class="strip-catatan">Sedang menjalani PKL</div>
        </div>
        <div class="strip-item">
            <div class="strip-label">Jurnal Menunggu</div>
            <div class="strip-nilai" data-hitung="{{ $jurnalMenunggu }}">{{ $jurnalMenunggu }}</div>
            <div class="strip-catatan">Perlu diperiksa dan disetujui</div>
        </div>
        <div class="strip-item">
            <div class="strip-label">Total Kunjungan DUDI</div>
            <div class="strip-nilai" data-hitung="{{ $totalKunjungan }}">{{ $totalKunjungan }}</div>
            <div class="strip-catatan">Catatan kunjungan tersimpan</div>
        </div>
    </section>

    <section class="grid-2" style="margin-bottom: 24px;">
        <div class="panel">
            <h2 class="panel-judul">Status Jurnal Bimbingan</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">Sebaran seluruh jurnal dari siswa bimbingan Anda.</p>
            <div class="wadah-grafik">
                <canvas data-chart data-chart-jenis="bar" data-chart-isi='@json($chartJurnal)'></canvas>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-judul">Rekap Kehadiran Bimbingan</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">Perbandingan hadir, izin, dan sakit seluruh siswa bimbingan.</p>
            <div class="wadah-grafik">
                <canvas data-chart data-chart-jenis="doughnut" data-chart-isi='@json($chartAbsensi)'></canvas>
            </div>
        </div>
    </section>

    <section class="grid-2">
        <div class="panel">
            <div class="panel-kepala">
                <div>
                    <h2 class="panel-judul">Jurnal Menunggu Verifikasi</h2>
                    <p class="teks-kecil teks-redup">Entri terbaru yang diajukan siswa.</p>
                </div>
                <a href="{{ route('pembimbing.jurnals.index') }}" class="tombol tombol-sekunder tombol-kecil">Lihat Semua</a>
            </div>

            @if ($antreanJurnal->isEmpty())
                <x-empty-state judul="Antrean kosong" teks="Tidak ada jurnal yang menunggu verifikasi saat ini." />
            @else
                <table class="tabel tabel-responsif">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($antreanJurnal as $j)
                            <tr data-baris-tabel>
                                <td data-label="Tanggal" class="mono">{{ $j->tanggal->format('d/m/Y') }}</td>
                                <td data-label="Siswa">
                                    <strong>{{ $j->penempatan->siswa->user->name }}</strong>
                                    <div class="teks-mikro teks-redup">{{ $j->penempatan->dudi->nama }}</div>
                                </td>
                                <td data-label="Kegiatan">{{ \Illuminate\Support\Str::limit($j->kegiatan, 58) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="panel">
            <div class="panel-kepala">
                <div>
                    <h2 class="panel-judul">Kunjungan Terakhir</h2>
                    <p class="teks-kecil teks-redup">Riwayat pendampingan ke tempat DUDI.</p>
                </div>
                <a href="{{ route('pembimbing.kunjungans.create') }}" class="tombol tombol-sekunder tombol-kecil">Catat Kunjungan</a>
            </div>

            @if ($kunjunganTerakhir->isEmpty())
                <x-empty-state
                    judul="Belum ada kunjungan"
                    teks="Catat kunjungan pertama Anda setelah meninjau lokasi PKL."
                    :urlAksi="route('pembimbing.kunjungans.create')"
                    labelAksi="Catat Kunjungan"
                />
            @else
                <table class="tabel tabel-responsif">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa &amp; DUDI</th>
                            <th>Ringkasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kunjunganTerakhir as $k)
                            <tr data-baris-tabel>
                                <td data-label="Tanggal" class="mono">{{ $k->tanggal->format('d/m/Y') }}</td>
                                <td data-label="Siswa">
                                    <strong>{{ $k->penempatan->siswa->user->name }}</strong>
                                    <div class="teks-mikro teks-redup">{{ $k->penempatan->dudi->nama }}</div>
                                </td>
                                <td data-label="Ringkasan">{{ \Illuminate\Support\Str::limit($k->catatan, 60) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>
@endsection
