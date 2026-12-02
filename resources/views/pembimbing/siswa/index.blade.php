@extends('layouts.panel')

@section('judul', 'Siswa Bimbingan')
@section('judul_halaman', 'Daftar Siswa Bimbingan')
@section('deskripsi_halaman', 'Pantau kehadiran, jurnal terverifikasi, isi nilai akhir, dan unduh laporan PDF.')

@section('konten')
    <form method="GET" action="{{ route('pembimbing.siswa.index') }}" class="bar-filter">
        <div class="grup-input">
            <label for="q" class="label-input">Cari nama siswa, NIS, atau DUDI</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..." class="input">
        </div>

        <div class="grup-input" style="max-width: 180px;">
            <label for="status" class="label-input">Status</label>
            <select id="status" name="status" class="select">
                <option value="">Semua status</option>
                <option value="disetujui" @selected(request('status') === 'disetujui')>Aktif</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
            </select>
        </div>

        <div class="bar-filter-aksi">
            <button type="submit" class="tombol tombol-utama tombol-kecil">
                <i data-lucide="search"></i>
                <span>Saring</span>
            </button>
            <a href="{{ route('pembimbing.siswa.index') }}" class="tombol tombol-sekunder tombol-kecil">Reset</a>
        </div>
    </form>

    <div class="tabel-bungkus">
        @if ($penempatans->isEmpty())
            <x-empty-state judul="Belum ada siswa bimbingan" teks="Siswa yang ditugaskan kepada Anda akan tampil di halaman ini." />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>DUDI Mitra</th>
                        <th><x-sort-header kolom="tanggal_mulai" label="Periode" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th class="rata-kanan">Hadir</th>
                        <th class="rata-kanan">Jurnal Valid</th>
                        <th><x-sort-header kolom="status" label="Status" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th class="rata-kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penempatans as $p)
                        <tr data-baris-tabel>
                            <td data-label="Siswa">
                                <strong>{{ $p->siswa->user->name }}</strong>
                                <div class="mono teks-mikro teks-redup">{{ $p->siswa->nis }} &middot; {{ $p->siswa->kelas }}</div>
                            </td>
                            <td data-label="DUDI">{{ $p->dudi->nama }}</td>
                            <td data-label="Periode" class="mono teks-mikro">
                                {{ $p->tanggal_mulai->format('d/m/Y') }} &ndash; {{ $p->tanggal_selesai->format('d/m/Y') }}
                            </td>
                            <td data-label="Hadir" class="rata-kanan mono">{{ $p->hadir_count }}</td>
                            <td data-label="Jurnal Valid" class="rata-kanan mono">{{ $p->jurnal_disetujui_count }}</td>
                            <td data-label="Status">
                                <x-status :nilai="$p->status" />
                                @if ($p->penilaian)
                                    <div class="mono teks-mikro" style="color: var(--aksen); margin-top: 4px;">
                                        Nilai: {{ number_format((float) $p->penilaian->nilai_akhir, 2) }} ({{ $p->penilaian->predikat }})
                                    </div>
                                @endif
                            </td>
                            <td data-label="Aksi" class="rata-kanan">
                                <div class="aksi-tabel">
                                    <a href="{{ route('pembimbing.penilaians.edit', $p) }}" class="tombol tombol-utama tombol-kecil">
                                        <i data-lucide="award"></i>
                                        <span>{{ $p->penilaian ? 'Ubah Nilai' : 'Isi Nilai' }}</span>
                                    </a>
                                    <a href="{{ route('pembimbing.export.jurnal', $p->siswa) }}" class="tombol tombol-sekunder tombol-kecil">
                                        <i data-lucide="file-text"></i>
                                        <span>PDF</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $penempatans->links() }}
        @endif
    </div>
@endsection
