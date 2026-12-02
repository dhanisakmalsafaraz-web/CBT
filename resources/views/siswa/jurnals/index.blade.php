@extends('layouts.panel')

@section('judul', 'Jurnal Harian')
@section('judul_halaman', 'Jurnal Kegiatan Harian')
@section('deskripsi_halaman', $penempatan->dudi->nama . ' · Hanya jurnal draf atau revisi yang dapat diubah.')

@section('aksi_halaman')
    <a href="{{ route('siswa.jurnals.create') }}" class="tombol tombol-utama tombol-kecil">
        <i data-lucide="plus"></i>
        <span>Tulis Jurnal</span>
    </a>
@endsection

@section('konten')
    <form method="GET" action="{{ route('siswa.jurnals.index') }}" class="bar-filter">
        <div class="grup-input">
            <label for="q" class="label-input">Cari uraian kegiatan</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci kegiatan..." class="input">
        </div>

        <div class="grup-input" style="max-width: 170px;">
            <label for="status" class="label-input">Status</label>
            <select id="status" name="status" class="select">
                <option value="">Semua status</option>
                <option value="draft" @selected(request('status') === 'draft')>Draf</option>
                <option value="diajukan" @selected(request('status') === 'diajukan')>Menunggu</option>
                <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                <option value="revisi" @selected(request('status') === 'revisi')>Perlu Revisi</option>
            </select>
        </div>

        <div class="bar-filter-aksi">
            <button type="submit" class="tombol tombol-utama tombol-kecil">
                <i data-lucide="search"></i>
                <span>Saring</span>
            </button>
            <a href="{{ route('siswa.jurnals.index') }}" class="tombol tombol-sekunder tombol-kecil">Reset</a>
        </div>
    </form>

    <div class="tabel-bungkus">
        @if ($jurnals->isEmpty())
            <x-empty-state
                judul="Belum ada jurnal harian"
                teks="Catat kegiatan PKL harian Anda untuk dilaporkan ke guru pembimbing."
                :urlAksi="route('siswa.jurnals.create')"
                labelAksi="Tulis Jurnal"
            />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th><x-sort-header kolom="tanggal" label="Tanggal" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th>Kegiatan</th>
                        <th><x-sort-header kolom="status" label="Status" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th class="rata-kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jurnals as $jurnal)
                        <tr data-baris-tabel>
                            <td data-label="Tanggal" class="mono">{{ $jurnal->tanggal->format('d/m/Y') }}</td>
                            <td data-label="Kegiatan">
                                <div>{{ \Illuminate\Support\Str::limit($jurnal->kegiatan, 95) }}</div>
                                @if ($jurnal->catatan_pembimbing)
                                    <div class="teks-mikro" style="color: var(--aksen); margin-top: 4px;">Catatan: {{ $jurnal->catatan_pembimbing }}</div>
                                @endif
                            </td>
                            <td data-label="Status"><x-status :nilai="$jurnal->status" /></td>
                            <td data-label="Aksi" class="rata-kanan">
                                <div class="aksi-tabel">
                                    <a href="{{ route('siswa.jurnals.show', $jurnal) }}" class="tombol tombol-sekunder tombol-kecil">Lihat</a>
                                    @if (in_array($jurnal->status, ['draft', 'revisi'], true))
                                        <form action="{{ route('siswa.jurnals.update', $jurnal) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="mode" value="ajukan_cepat">
                                            <button type="submit" class="tombol tombol-utama tombol-kecil">Ajukan</button>
                                        </form>
                                        <a href="{{ route('siswa.jurnals.edit', $jurnal) }}" class="tombol tombol-sekunder tombol-kecil">Ubah</a>
                                        <button
                                            type="button"
                                            class="tombol tombol-bahaya tombol-kecil"
                                            data-buka-hapus
                                            data-url="{{ route('siswa.jurnals.destroy', $jurnal) }}"
                                            data-nama="jurnal tanggal {{ $jurnal->tanggal->format('d/m/Y') }}"
                                        >Hapus</button>
                                    @endif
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
