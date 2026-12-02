@extends('layouts.panel')

@section('judul', 'Verifikasi Jurnal')
@section('judul_halaman', 'Verifikasi Jurnal Siswa')
@section('deskripsi_halaman', 'Setujui laporan harian siswa bimbingan atau minta revisi dengan catatan.')

@section('konten')
    <form method="GET" action="{{ route('pembimbing.jurnals.index') }}" class="bar-filter">
        <div class="grup-input">
            <label for="q" class="label-input">Cari nama siswa atau kegiatan</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..." class="input">
        </div>

        <div class="grup-input" style="max-width: 165px;">
            <label for="tanggal" class="label-input">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ request('tanggal') }}" class="input mono">
        </div>

        <div class="grup-input" style="max-width: 165px;">
            <label for="status" class="label-input">Status</label>
            <select id="status" name="status" class="select">
                <option value="">Semua status</option>
                <option value="diajukan" @selected(request('status') === 'diajukan')>Menunggu</option>
                <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                <option value="revisi" @selected(request('status') === 'revisi')>Perlu Revisi</option>
                <option value="draft" @selected(request('status') === 'draft')>Draf</option>
            </select>
        </div>

        <div class="bar-filter-aksi">
            <button type="submit" class="tombol tombol-utama tombol-kecil">
                <i data-lucide="search"></i>
                <span>Saring</span>
            </button>
            <a href="{{ route('pembimbing.jurnals.index') }}" class="tombol tombol-sekunder tombol-kecil">Reset</a>
        </div>
    </form>

    <div class="tabel-bungkus">
        @if ($jurnals->isEmpty())
            <x-empty-state judul="Tidak ada jurnal" teks="Belum ada jurnal siswa bimbingan yang sesuai filter." />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th><x-sort-header kolom="tanggal" label="Tanggal" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th>Siswa</th>
                        <th>Kegiatan &amp; Kendala</th>
                        <th><x-sort-header kolom="status" label="Status" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th class="rata-kanan">Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jurnals as $jurnal)
                        <tr data-baris-tabel>
                            <td data-label="Tanggal" class="mono">{{ $jurnal->tanggal->format('d/m/Y') }}</td>
                            <td data-label="Siswa">
                                <strong>{{ $jurnal->penempatan->siswa->user->name }}</strong>
                                <div class="teks-mikro teks-redup">{{ $jurnal->penempatan->dudi->nama }}</div>
                            </td>
                            <td data-label="Kegiatan">
                                <div>{{ $jurnal->kegiatan }}</div>
                                @if ($jurnal->kendala)
                                    <div class="teks-mikro teks-redup" style="margin-top: 4px;">Kendala: {{ $jurnal->kendala }}</div>
                                @endif
                                @if ($jurnal->catatan_pembimbing)
                                    <div class="teks-mikro" style="color: var(--aksen); margin-top: 4px;">Catatan: {{ $jurnal->catatan_pembimbing }}</div>
                                @endif
                            </td>
                            <td data-label="Status"><x-status :nilai="$jurnal->status" /></td>
                            <td data-label="Verifikasi" class="rata-kanan">
                                @if ($jurnal->status === 'diajukan')
                                    <div style="display: grid; gap: 8px; justify-items: end;">
                                        <form action="{{ route('pembimbing.jurnals.verifikasi', $jurnal) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="aksi" value="disetujui">
                                            <button type="submit" class="tombol tombol-utama tombol-kecil">
                                                <i data-lucide="check"></i>
                                                <span>Setujui</span>
                                            </button>
                                        </form>

                                        <details style="text-align: left; max-width: 260px; width: 100%;">
                                            <summary class="tombol tombol-bahaya tombol-kecil" style="list-style: none;">
                                                <i data-lucide="edit-3"></i>
                                                <span>Minta Revisi</span>
                                            </summary>
                                            <form action="{{ route('pembimbing.jurnals.verifikasi', $jurnal) }}" method="POST" class="panel panel-padat" style="margin-top: 8px;">
                                                @csrf
                                                <input type="hidden" name="aksi" value="revisi">
                                                <div class="grup-input">
                                                    <label class="label-input">Catatan revisi <span class="wajib-tanda">*</span></label>
                                                    <textarea name="catatan_pembimbing" class="textarea" style="min-height: 70px;" required placeholder="Bagian yang perlu dilengkapi..."></textarea>
                                                </div>
                                                <button type="submit" class="tombol tombol-bahaya tombol-kecil tombol-penuh">Kirim Revisi</button>
                                            </form>
                                        </details>
                                    </div>
                                @else
                                    <span class="mono teks-mikro teks-redup">
                                        {{ $jurnal->diverifikasi_pada ? 'Selesai ' . $jurnal->diverifikasi_pada->format('d/m H:i') : '-' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $jurnals->links() }}
        @endif
    </div>
@endsection
