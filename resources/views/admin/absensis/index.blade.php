@extends('layouts.panel')

@section('judul', 'Monitoring Absensi')
@section('judul_halaman', 'Rekap Absensi Siswa')
@section('deskripsi_halaman', 'Pantau kehadiran harian siswa dan unduh rekap Excel sesuai filter aktif.')

@section('aksi_halaman')
    <a href="{{ route('admin.export.absensi', request()->query()) }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="file-spreadsheet"></i>
        <span>Export Excel</span>
    </a>
@endsection

@section('konten')
    <form method="GET" action="{{ route('admin.absensis.index') }}" class="bar-filter">
        <div class="grup-input">
            <label for="q" class="label-input">Cari nama atau NIS</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Ketik nama atau NIS..." class="input">
        </div>

        <div class="grup-input" style="max-width: 165px;">
            <label for="tanggal" class="label-input">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ request('tanggal') }}" class="input mono">
        </div>

        <div class="grup-input" style="max-width: 180px;">
            <label for="jurusan_id" class="label-input">Jurusan</label>
            <select id="jurusan_id" name="jurusan_id" class="select">
                <option value="">Semua jurusan</option>
                @foreach ($jurusans as $j)
                    <option value="{{ $j->id }}" @selected(request('jurusan_id') == $j->id)>{{ $j->kode }}</option>
                @endforeach
            </select>
        </div>

        <div class="grup-input" style="max-width: 210px;">
            <label for="dudi_id" class="label-input">DUDI</label>
            <select id="dudi_id" name="dudi_id" class="select">
                <option value="">Semua DUDI</option>
                @foreach ($dudis as $d)
                    <option value="{{ $d->id }}" @selected(request('dudi_id') == $d->id)>{{ $d->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="grup-input" style="max-width: 145px;">
            <label for="status" class="label-input">Status</label>
            <select id="status" name="status" class="select">
                <option value="">Semua</option>
                <option value="hadir" @selected(request('status') === 'hadir')>Hadir</option>
                <option value="izin" @selected(request('status') === 'izin')>Izin</option>
                <option value="sakit" @selected(request('status') === 'sakit')>Sakit</option>
            </select>
        </div>

        <div class="bar-filter-aksi">
            <button type="submit" class="tombol tombol-utama tombol-kecil">
                <i data-lucide="search"></i>
                <span>Saring</span>
            </button>
            <a href="{{ route('admin.absensis.index') }}" class="tombol tombol-sekunder tombol-kecil">Reset</a>
        </div>
    </form>

    <div class="tabel-bungkus">
        @if ($absensis->isEmpty())
            <x-empty-state judul="Belum ada data absensi" teks="Tidak ada catatan kehadiran yang cocok dengan filter." />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th><x-sort-header kolom="tanggal" label="Tanggal" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th>Siswa</th>
                        <th>DUDI</th>
                        <th><x-sort-header kolom="jam_masuk" label="Masuk / Pulang" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th>Metode</th>
                        <th><x-sort-header kolom="status" label="Status" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($absensis as $absen)
                        <tr data-baris-tabel>
                            <td data-label="Tanggal" class="mono">{{ $absen->tanggal->format('d/m/Y') }}</td>
                            <td data-label="Siswa">
                                <strong>{{ $absen->penempatan->siswa->user->name }}</strong>
                                <div class="mono teks-mikro teks-redup">{{ $absen->penempatan->siswa->nis }} &middot; {{ $absen->penempatan->siswa->jurusan->kode }}</div>
                            </td>
                            <td data-label="DUDI">{{ $absen->penempatan->dudi->nama }}</td>
                            <td data-label="Jam" class="mono">
                                {{ $absen->jam_masuk ? substr($absen->jam_masuk, 0, 5) : '--:--' }} /
                                {{ $absen->jam_pulang ? substr($absen->jam_pulang, 0, 5) : '--:--' }}
                            </td>
                            <td data-label="Metode" class="mono">{{ strtoupper($absen->metode) }}</td>
                            <td data-label="Status">
                                <x-status :nilai="$absen->status" />
                                @if ($absen->keterangan)
                                    <div class="teks-mikro teks-redup" style="margin-top: 2px;">{{ $absen->keterangan }}</div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $absensis->links() }}
        @endif
    </div>
@endsection
