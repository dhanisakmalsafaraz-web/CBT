@extends('layouts.panel')

@section('judul', 'Dashboard Siswa')
@section('judul_halaman', 'Ringkasan PKL Saya')
@section('deskripsi_halaman', $siswa->nis . ' · ' . $siswa->kelas . ' · ' . $siswa->jurusan->nama)

@section('aksi_halaman')
    @if ($penempatan && $penempatan->status === 'disetujui')
        <a href="{{ route('siswa.absen.index') }}" class="tombol tombol-utama tombol-kecil">
            <i data-lucide="qr-code"></i>
            <span>Scan QR Sekarang</span>
        </a>
        <a href="{{ route('siswa.jurnals.create') }}" class="tombol tombol-sekunder tombol-kecil">
            <i data-lucide="plus"></i>
            <span>Tulis Jurnal</span>
        </a>
    @else
        <a href="{{ route('siswa.penempatan.index') }}" class="tombol tombol-utama tombol-kecil">
            <i data-lucide="building-2"></i>
            <span>Ajukan Tempat PKL</span>
        </a>
    @endif
@endsection

@section('konten')
    @if ($penempatan && in_array($penempatan->status, ['disetujui', 'selesai'], true))
        <section class="strip-angka">
            <div class="strip-item">
                <div class="strip-label">Progres Hari PKL</div>
                <div class="strip-nilai" data-hitung="{{ $persenProgres }}" data-akhiran="%">{{ $persenProgres }}%</div>
                <div class="strip-catatan">{{ $hariBerjalan }} dari {{ $totalHari }} hari periode</div>
            </div>
            <div class="strip-item">
                <div class="strip-label">Hadir Bulan Ini</div>
                <div class="strip-nilai" data-hitung="{{ $hadirBulanIni }}">{{ $hadirBulanIni }}</div>
                <div class="strip-catatan">Izin {{ $izinBulanIni }} &middot; Sakit {{ $sakitBulanIni }}</div>
            </div>
            <div class="strip-item">
                <div class="strip-label">Mitra DUDI</div>
                <div style="font-family: var(--font-judul); font-size: 22px; line-height: 1.25; margin-bottom: 6px;">{{ $penempatan->dudi->nama }}</div>
                <div class="strip-catatan">Pembimbing: {{ $penempatan->pembimbing?->user?->name ?? '-' }}</div>
            </div>
        </section>

        <div class="panel">
            <div class="panel-kepala">
                <div>
                    <h2 class="panel-judul">Status Jurnal Terbaru</h2>
                    <p class="teks-kecil teks-redup">Lima catatan kerja harian terakhir Anda.</p>
                </div>
                <a href="{{ route('siswa.jurnals.index') }}" class="tombol tombol-sekunder tombol-kecil">Semua Jurnal</a>
            </div>

            @if ($jurnalTerbaru->isEmpty())
                <x-empty-state
                    judul="Belum ada jurnal"
                    teks="Mulai tulis jurnal harian pertama Anda setelah selesai bekerja hari ini."
                    :urlAksi="route('siswa.jurnals.create')"
                    labelAksi="Tulis Jurnal"
                />
            @else
                <table class="tabel tabel-responsif">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kegiatan</th>
                            <th>Status</th>
                            <th class="rata-kanan">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jurnalTerbaru as $jurnal)
                            <tr data-baris-tabel>
                                <td data-label="Tanggal" class="mono">{{ $jurnal->tanggal->format('d/m/Y') }}</td>
                                <td data-label="Kegiatan">{{ \Illuminate\Support\Str::limit($jurnal->kegiatan, 90) }}</td>
                                <td data-label="Status"><x-status :nilai="$jurnal->status" /></td>
                                <td data-label="Aksi" class="rata-kanan">
                                    <a href="{{ route('siswa.jurnals.show', $jurnal) }}" class="tombol tombol-sekunder tombol-kecil">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @else
        <div class="panel">
            <h2 class="panel-judul">Status Penempatan PKL</h2>
            @if ($penempatan)
                <p class="teks-redup" style="margin: 8px 0 16px;">
                    Pengajuan Anda ke <strong>{{ $penempatan->dudi->nama }}</strong> saat ini berstatus:
                    <x-status :nilai="$penempatan->status" />
                </p>
                @if ($penempatan->catatan)
                    <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">Catatan: {{ $penempatan->catatan }}</p>
                @endif
            @else
                <p class="teks-redup" style="margin: 8px 0 16px;">Anda belum mengajukan tempat PKL. Pilih mitra DUDI sesuai jurusan Anda untuk memulai Prakerin.</p>
            @endif
            <a href="{{ route('siswa.penempatan.index') }}" class="tombol tombol-utama tombol-kecil">Buka Halaman Penempatan</a>
        </div>
    @endif
@endsection
