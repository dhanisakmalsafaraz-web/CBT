@extends('layouts.panel')

@section('judul', 'Data Mitra DUDI')
@section('judul_halaman', 'Mitra DUDI')
@section('deskripsi_halaman', 'Kelola tempat praktik kerja lapangan, kuota penerimaan, dan kode QR absensi harian.')

@section('aksi_halaman')
    <a href="{{ route('admin.dudis.create') }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="plus"></i>
        <span>Tambah DUDI</span>
    </a>
@endsection

@section('konten')
    <form method="GET" action="{{ route('admin.dudis.index') }}" class="bar-filter">
        <div class="grup-input">
            <label for="q" class="label-input">Cari nama, bidang, atau kota</label>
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

        <div class="grup-input" style="max-width: 170px;">
            <label for="status" class="label-input">Status</label>
            <select id="status" name="status" class="select">
                <option value="">Semua status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
        </div>

        <div class="bar-filter-aksi">
            <button type="submit" class="tombol tombol-utama tombol-kecil">
                <i data-lucide="search"></i>
                <span>Saring</span>
            </button>
            <a href="{{ route('admin.dudis.index') }}" class="tombol tombol-sekunder tombol-kecil">Reset</a>
        </div>
    </form>

    <div class="tabel-bungkus">
        @if ($dudis->isEmpty())
            <x-empty-state
                judul="Tidak ada DUDI yang cocok"
                teks="Ubah kata kunci pencarian atau tambah mitra DUDI baru."
                :urlAksi="route('admin.dudis.create')"
                labelAksi="Tambah DUDI"
            />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th><x-sort-header kolom="nama" label="Nama Mitra" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th>Jurusan</th>
                        <th><x-sort-header kolom="kota" label="Kota" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th class="rata-kanan"><x-sort-header kolom="kuota" label="Kuota" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th><x-sort-header kolom="aktif" label="Status" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th class="rata-kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dudis as $dudi)
                        <tr data-baris-tabel>
                            <td data-label="Nama Mitra">
                                <strong>{{ $dudi->nama }}</strong>
                                <div class="teks-mikro teks-redup">{{ $dudi->bidang }} &middot; CP: {{ $dudi->kontak_person }}</div>
                            </td>
                            <td data-label="Jurusan" class="mono">{{ $dudi->jurusan->kode }}</td>
                            <td data-label="Kota">{{ $dudi->kota }}</td>
                            <td data-label="Kuota" class="rata-kanan mono">
                                {{ $dudi->terisi_count }} / {{ $dudi->kuota }}
                            </td>
                            <td data-label="Status">
                                <x-status :nilai="$dudi->aktif ? 'aktif' : 'nonaktif'" />
                            </td>
                            <td data-label="Aksi" class="rata-kanan">
                                <div class="aksi-tabel">
                                    <a href="{{ route('admin.dudis.qr', $dudi) }}" class="tombol tombol-sekunder tombol-kecil">
                                        <i data-lucide="qr-code"></i>
                                        <span>QR</span>
                                    </a>
                                    <a href="{{ route('admin.dudis.edit', $dudi) }}" class="tombol tombol-sekunder tombol-kecil">
                                        <i data-lucide="edit-3"></i>
                                        <span>Ubah</span>
                                    </a>
                                    <button
                                        type="button"
                                        class="tombol tombol-bahaya tombol-kecil"
                                        data-buka-hapus
                                        data-url="{{ route('admin.dudis.destroy', $dudi) }}"
                                        data-nama="{{ $dudi->nama }}"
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
            {{ $dudis->links() }}
        @endif
    </div>
@endsection
