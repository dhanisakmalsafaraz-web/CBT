@extends('layouts.panel')

@section('judul', 'Data Siswa')
@section('judul_halaman', 'Data Siswa PKL')
@section('deskripsi_halaman', 'Kelola peserta Prakerin per jurusan dan pantau status penempatannya.')

@section('aksi_halaman')
    <a href="{{ route('admin.siswas.create') }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="plus"></i>
        <span>Tambah Siswa</span>
    </a>
@endsection

@section('konten')
    <form method="GET" action="{{ route('admin.siswas.index') }}" class="bar-filter">
        <div class="grup-input">
            <label for="q" class="label-input">Cari nama, NIS, atau kelas</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..." class="input">
        </div>

        <div class="grup-input" style="max-width: 190px;">
            <label for="jurusan" class="label-input">Jurusan</label>
            <select id="jurusan" name="jurusan" class="select">
                <option value="">Semua jurusan</option>
                @foreach ($jurusans as $j)
                    <option value="{{ $j->id }}" @selected(request('jurusan') == $j->id)>{{ $j->kode }}</option>
                @endforeach
            </select>
        </div>

        <div class="bar-filter-aksi">
            <button type="submit" class="tombol tombol-utama tombol-kecil">
                <i data-lucide="search"></i>
                <span>Saring</span>
            </button>
            <a href="{{ route('admin.siswas.index') }}" class="tombol tombol-sekunder tombol-kecil">Reset</a>
        </div>
    </form>

    <div class="tabel-bungkus">
        @if ($siswas->isEmpty())
            <x-empty-state
                judul="Data siswa kosong"
                teks="Belum ada siswa yang sesuai pencarian."
                :urlAksi="route('admin.siswas.create')"
                labelAksi="Tambah Siswa"
            />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th><x-sort-header kolom="nis" label="NIS" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th>Nama Siswa</th>
                        <th><x-sort-header kolom="kelas" label="Kelas" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th>Jurusan</th>
                        <th><x-sort-header kolom="angkatan" label="Angkatan" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th>DUDI Aktif</th>
                        <th class="rata-kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswas as $siswa)
                        <tr data-baris-tabel>
                            <td data-label="NIS" class="mono">{{ $siswa->nis }}</td>
                            <td data-label="Nama">
                                <strong>{{ $siswa->user->name }}</strong>
                                <div class="teks-mikro teks-redup">{{ $siswa->user->email }}</div>
                            </td>
                            <td data-label="Kelas">{{ $siswa->kelas }}</td>
                            <td data-label="Jurusan" class="mono">{{ $siswa->jurusan->kode }}</td>
                            <td data-label="Angkatan" class="mono">{{ $siswa->angkatan }}</td>
                            <td data-label="DUDI Aktif">
                                {{ $siswa->penempatanAktif?->dudi?->nama ?? '-' }}
                            </td>
                            <td data-label="Aksi" class="rata-kanan">
                                <div class="aksi-tabel">
                                    @if ($siswa->penempatans()->whereIn('status', ['disetujui', 'selesai'])->exists())
                                        <a href="{{ route('admin.export.jurnal', $siswa) }}" class="tombol tombol-sekunder tombol-kecil">
                                            <i data-lucide="file-text"></i>
                                            <span>PDF</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.siswas.edit', $siswa) }}" class="tombol tombol-sekunder tombol-kecil">
                                        <i data-lucide="edit-3"></i>
                                        <span>Ubah</span>
                                    </a>
                                    <button
                                        type="button"
                                        class="tombol tombol-bahaya tombol-kecil"
                                        data-buka-hapus
                                        data-url="{{ route('admin.siswas.destroy', $siswa) }}"
                                        data-nama="{{ $siswa->user->name }}"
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
            {{ $siswas->links() }}
        @endif
    </div>
@endsection
