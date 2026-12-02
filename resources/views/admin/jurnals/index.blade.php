@extends('layouts.panel')

@section('judul', 'Pantau Jurnal Siswa')
@section('judul_halaman', 'Monitoring Jurnal Kegiatan')
@section('deskripsi_halaman', 'Pantau catatan harian siswa dan cetak laporan PDF per siswa.')

@section('konten')
    <form method="GET" action="{{ route('admin.jurnals.index') }}" class="bar-filter">
        <div class="grup-input">
            <label for="q" class="label-input">Cari siswa atau kegiatan</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..." class="input">
        </div>

        <div class="grup-input" style="max-width: 165px;">
            <label for="tanggal" class="label-input">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ request('tanggal') }}" class="input mono">
        </div>

        <div class="grup-input" style="max-width: 160px;">
            <label for="jurusan_id" class="label-input">Jurusan</label>
            <select id="jurusan_id" name="jurusan_id" class="select">
                <option value="">Semua jurusan</option>
                @foreach ($jurusans as $j)
                    <option value="{{ $j->id }}" @selected(request('jurusan_id') == $j->id)>{{ $j->kode }}</option>
                @endforeach
            </select>
        </div>

        <div class="grup-input" style="max-width: 200px;">
            <label for="dudi_id" class="label-input">DUDI</label>
            <select id="dudi_id" name="dudi_id" class="select">
                <option value="">Semua DUDI</option>
                @foreach ($dudis as $d)
                    <option value="{{ $d->id }}" @selected(request('dudi_id') == $d->id)>{{ $d->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="grup-input" style="max-width: 150px;">
            <label for="status" class="label-input">Status</label>
            <select id="status" name="status" class="select">
                <option value="">Semua</option>
                <option value="draft" @selected(request('status') === 'draft')>Draf</option>
                <option value="diajukan" @selected(request('status') === 'diajukan')>Menunggu</option>
                <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                <option value="revisi" @selected(request('status') === 'revisi')>Revisi</option>
            </select>
        </div>

        <div class="bar-filter-aksi">
            <button type="submit" class="tombol tombol-utama tombol-kecil">
                <i data-lucide="search"></i>
                <span>Saring</span>
            </button>
            <a href="{{ route('admin.jurnals.index') }}" class="tombol tombol-sekunder tombol-kecil">Reset</a>
        </div>
    </form>

    <div class="tabel-bungkus">
        @if ($jurnals->isEmpty())
            <x-empty-state judul="Belum ada jurnal" teks="Belum ada entri jurnal yang cocok dengan kriteria pencarian." />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th><x-sort-header kolom="tanggal" label="Tanggal" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th>Siswa</th>
                        <th>Kegiatan</th>
                        <th><x-sort-header kolom="status" label="Status" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th class="rata-kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jurnals as $jurnal)
                        <tr data-baris-tabel>
                            <td data-label="Tanggal" class="mono">{{ $jurnal->tanggal->format('d/m/Y') }}</td>
                            <td data-label="Siswa">
                                <strong>{{ $jurnal->penempatan->siswa->user->name }}</strong>
                                <div class="teks-mikro teks-redup">{{ $jurnal->penempatan->siswa->jurusan->kode }} &middot; {{ $jurnal->penempatan->dudi->nama }}</div>
                            </td>
                            <td data-label="Kegiatan">{{ \Illuminate\Support\Str::limit($jurnal->kegiatan, 90) }}</td>
                            <td data-label="Status"><x-status :nilai="$jurnal->status" /></td>
                            <td data-label="Aksi" class="rata-kanan">
                                <div class="aksi-tabel">
                                    <a href="{{ route('admin.jurnals.show', $jurnal) }}" class="tombol tombol-sekunder tombol-kecil">Detail</a>
                                    <a href="{{ route('admin.export.jurnal', $jurnal->penempatan->siswa) }}" class="tombol tombol-sekunder tombol-kecil">
                                        <i data-lucide="file-text"></i>
                                        <span>PDF</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $jurnals->links() }}
        @endif
    </div>
@endsection
