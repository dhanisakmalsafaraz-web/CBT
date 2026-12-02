@extends('layouts.panel')

@section('judul', 'Data Jurusan')
@section('judul_halaman', 'Data Master Jurusan')
@section('deskripsi_halaman', 'Kelola tujuh program keahlian di ' . config('app.school_name') . '.')

@section('aksi_halaman')
    <a href="{{ route('admin.jurusans.create') }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="plus"></i>
        <span>Tambah Jurusan</span>
    </a>
@endsection

@section('konten')
    <div class="panel">
        @if ($jurusans->isEmpty())
            <x-empty-state
                judul="Belum ada data jurusan"
                teks="Tambahkan kompetensi keahlian sebelum mengisi data siswa dan DUDI."
                :urlAksi="route('admin.jurusans.create')"
                labelAksi="Tambah Jurusan"
            />
        @else
            <table class="tabel tabel-responsif" data-datatable>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Program Keahlian</th>
                        <th class="rata-kanan">Siswa</th>
                        <th class="rata-kanan">DUDI</th>
                        <th class="rata-kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jurusans as $jurusan)
                        <tr data-baris-tabel>
                            <td data-label="Kode" class="mono"><strong>{{ $jurusan->kode }}</strong></td>
                            <td data-label="Nama">{{ $jurusan->nama }}</td>
                            <td data-label="Siswa" class="rata-kanan mono">{{ $jurusan->siswas_count }}</td>
                            <td data-label="DUDI" class="rata-kanan mono">{{ $jurusan->dudis_count }}</td>
                            <td data-label="Aksi" class="rata-kanan">
                                <div class="aksi-tabel">
                                    <a href="{{ route('admin.jurusans.edit', $jurusan) }}" class="tombol tombol-sekunder tombol-kecil">
                                        <i data-lucide="edit-3"></i>
                                        <span>Ubah</span>
                                    </a>
                                    <button
                                        type="button"
                                        class="tombol tombol-bahaya tombol-kecil"
                                        data-buka-hapus
                                        data-url="{{ route('admin.jurusans.destroy', $jurusan) }}"
                                        data-nama="jurusan {{ $jurusan->kode }}"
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
