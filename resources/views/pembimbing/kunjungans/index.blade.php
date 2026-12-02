@extends('layouts.panel')

@section('judul', 'Catatan Kunjungan')
@section('judul_halaman', 'Kunjungan Lapangan')
@section('deskripsi_halaman', 'Catat hasil kunjungan pendampingan siswa ke tempat DUDI.')

@section('aksi_halaman')
    <a href="{{ route('pembimbing.kunjungans.create') }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="plus"></i>
        <span>Tambah Kunjungan</span>
    </a>
@endsection

@section('konten')
    <div class="tabel-bungkus">
        @if ($kunjungans->isEmpty())
            <x-empty-state
                judul="Belum ada catatan kunjungan"
                teks="Buat catatan setiap kali Anda memantau siswa langsung di DUDI."
                :urlAksi="route('pembimbing.kunjungans.create')"
                labelAksi="Tambah Kunjungan"
            />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa &amp; DUDI</th>
                        <th>Catatan</th>
                        <th>Tindak Lanjut</th>
                        <th class="rata-kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kunjungans as $kunjungan)
                        <tr data-baris-tabel>
                            <td data-label="Tanggal" class="mono">{{ $kunjungan->tanggal->format('d/m/Y') }}</td>
                            <td data-label="Siswa & DUDI">
                                <strong>{{ $kunjungan->penempatan->siswa->user->name }}</strong>
                                <div class="teks-mikro teks-redup">{{ $kunjungan->penempatan->dudi->nama }}</div>
                            </td>
                            <td data-label="Catatan">{{ $kunjungan->catatan }}</td>
                            <td data-label="Tindak Lanjut" class="teks-redup">{{ $kunjungan->tindak_lanjut ?: '-' }}</td>
                            <td data-label="Aksi" class="rata-kanan">
                                <div class="aksi-tabel">
                                    <a href="{{ route('pembimbing.kunjungans.edit', $kunjungan) }}" class="tombol tombol-sekunder tombol-kecil">
                                        <i data-lucide="edit-3"></i>
                                        <span>Ubah</span>
                                    </a>
                                    <button
                                        type="button"
                                        class="tombol tombol-bahaya tombol-kecil"
                                        data-buka-hapus
                                        data-url="{{ route('pembimbing.kunjungans.destroy', $kunjungan) }}"
                                        data-nama="kunjungan tanggal {{ $kunjungan->tanggal->format('d/m/Y') }}"
                                    >
                                        <i data-lucide="trash-2"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $kunjungans->links() }}
        @endif
    </div>
@endsection
