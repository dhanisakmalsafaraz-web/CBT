@extends('layouts.panel')

@section('judul', 'Data Pembimbing')
@section('judul_halaman', 'Guru Pembimbing PKL')
@section('deskripsi_halaman', 'Daftar guru pembimbing yang memantau jurnal, kunjungan, dan nilai akhir siswa.')

@section('aksi_halaman')
    <a href="{{ route('admin.pembimbings.create') }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="plus"></i>
        <span>Tambah Pembimbing</span>
    </a>
@endsection

@section('konten')
    <div class="panel">
        @if ($pembimbings->isEmpty())
            <x-empty-state
                judul="Belum ada pembimbing"
                teks="Tambahkan akun guru pembimbing agar dapat ditugaskan saat menyetujui penempatan."
                :urlAksi="route('admin.pembimbings.create')"
                labelAksi="Tambah Pembimbing"
            />
        @else
            <table class="tabel tabel-responsif" data-datatable>
                <thead>
                    <tr>
                        <th>Nama Pembimbing</th>
                        <th>NIP</th>
                        <th>Bidang Keahlian</th>
                        <th>Kontak</th>
                        <th class="rata-kanan">Bimbingan Aktif</th>
                        <th class="rata-kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pembimbings as $pembimbing)
                        <tr data-baris-tabel>
                            <td data-label="Nama">
                                <strong>{{ $pembimbing->user->name }}</strong>
                                <div class="teks-mikro teks-redup">{{ $pembimbing->user->email }}</div>
                            </td>
                            <td data-label="NIP" class="mono">{{ $pembimbing->nip ?? '-' }}</td>
                            <td data-label="Bidang">{{ $pembimbing->bidang ?? '-' }}</td>
                            <td data-label="Kontak" class="mono">{{ $pembimbing->user->no_hp ?? '-' }}</td>
                            <td data-label="Bimbingan Aktif" class="rata-kanan mono">{{ $pembimbing->siswa_aktif_count }}</td>
                            <td data-label="Aksi" class="rata-kanan">
                                <div class="aksi-tabel">
                                    <a href="{{ route('admin.pembimbings.edit', $pembimbing) }}" class="tombol tombol-sekunder tombol-kecil">
                                        <i data-lucide="edit-3"></i>
                                        <span>Ubah</span>
                                    </a>
                                    <button
                                        type="button"
                                        class="tombol tombol-bahaya tombol-kecil"
                                        data-buka-hapus
                                        data-url="{{ route('admin.pembimbings.destroy', $pembimbing) }}"
                                        data-nama="{{ $pembimbing->user->name }}"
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
        @endif
    </div>
@endsection
