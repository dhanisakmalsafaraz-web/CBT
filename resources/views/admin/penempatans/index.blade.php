@extends('layouts.panel')

@section('judul', 'Kelola Penempatan')
@section('judul_halaman', 'Penempatan PKL')
@section('deskripsi_halaman', 'Setujui pengajuan tempat PKL siswa, tetapkan guru pembimbing, atau tolak dengan alasan.')

@section('konten')
    <form method="GET" action="{{ route('admin.penempatans.index') }}" class="bar-filter">
        <div class="grup-input">
            <label for="q" class="label-input">Cari siswa, NIS, atau DUDI</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Ketik nama siswa atau perusahaan..." class="input">
        </div>

        <div class="grup-input" style="max-width: 170px;">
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
                <option value="diajukan" @selected(request('status') === 'diajukan')>Menunggu</option>
                <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
            </select>
        </div>

        <div class="bar-filter-aksi">
            <button type="submit" class="tombol tombol-utama tombol-kecil">
                <i data-lucide="search"></i>
                <span>Saring</span>
            </button>
            <a href="{{ route('admin.penempatans.index') }}" class="tombol tombol-sekunder tombol-kecil">Reset</a>
        </div>
    </form>

    <div class="tabel-bungkus">
        @if ($penempatans->isEmpty())
            <x-empty-state judul="Belum ada data penempatan" teks="Tidak ada data penempatan yang sesuai filter." />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>DUDI Tujuan</th>
                        <th>Pembimbing</th>
                        <th><x-sort-header kolom="tanggal_mulai" label="Periode" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th><x-sort-header kolom="status" label="Status" :sortSaatIni="$sort" :arahSaatIni="$arah" /></th>
                        <th class="rata-kanan">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penempatans as $p)
                        <tr data-baris-tabel>
                            <td data-label="Siswa">
                                <strong>{{ $p->siswa->user->name }}</strong>
                                <div class="mono teks-mikro teks-redup">{{ $p->siswa->nis }} &middot; {{ $p->siswa->jurusan->kode }}</div>
                            </td>
                            <td data-label="DUDI">
                                {{ $p->dudi->nama }}
                                <div class="teks-mikro teks-redup">{{ $p->dudi->kota }}</div>
                            </td>
                            <td data-label="Pembimbing">
                                {{ $p->pembimbing?->user?->name ?? '-' }}
                            </td>
                            <td data-label="Periode" class="mono teks-mikro">
                                {{ $p->tanggal_mulai->format('d/m/Y') }} &ndash; {{ $p->tanggal_selesai->format('d/m/Y') }}
                            </td>
                            <td data-label="Status">
                                <x-status :nilai="$p->status" />
                                @if ($p->catatan)
                                    <div class="teks-mikro teks-redup" style="max-width: 220px; margin-top: 4px;">{{ $p->catatan }}</div>
                                @endif
                            </td>
                            <td data-label="Tindakan" class="rata-kanan">
                                @if ($p->status === 'diajukan')
                                    <div style="display: grid; gap: 8px; justify-items: end;">
                                        <details style="text-align: left; max-width: 300px; width: 100%;">
                                            <summary class="tombol tombol-utama tombol-kecil" style="list-style: none;">
                                                <i data-lucide="check"></i>
                                                <span>Setujui</span>
                                            </summary>
                                            <form action="{{ route('admin.penempatans.setujui', $p) }}" method="POST" class="panel panel-padat" style="margin-top: 8px;">
                                                @csrf
                                                <div class="grup-input">
                                                    <label class="label-input">Pembimbing <span class="wajib-tanda">*</span></label>
                                                    <select name="pembimbing_id" class="select" required>
                                                        <option value="">Pilih pembimbing</option>
                                                        @foreach ($pembimbings as $pb)
                                                            <option value="{{ $pb->id }}">{{ $pb->user->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="grid-form-2">
                                                    <div class="grup-input">
                                                        <label class="label-input">Mulai</label>
                                                        <input type="date" name="tanggal_mulai" value="{{ $p->tanggal_mulai->format('Y-m-d') }}" class="input mono" required>
                                                    </div>
                                                    <div class="grup-input">
                                                        <label class="label-input">Selesai</label>
                                                        <input type="date" name="tanggal_selesai" value="{{ $p->tanggal_selesai->format('Y-m-d') }}" class="input mono" required>
                                                    </div>
                                                </div>
                                                <button type="submit" class="tombol tombol-utama tombol-kecil tombol-penuh">Konfirmasi Setujui</button>
                                            </form>
                                        </details>

                                        <details style="text-align: left; max-width: 300px; width: 100%;">
                                            <summary class="tombol tombol-bahaya tombol-kecil" style="list-style: none;">
                                                <i data-lucide="x"></i>
                                                <span>Tolak</span>
                                            </summary>
                                            <form action="{{ route('admin.penempatans.tolak', $p) }}" method="POST" class="panel panel-padat" style="margin-top: 8px;">
                                                @csrf
                                                <div class="grup-input">
                                                    <label class="label-input">Alasan penolakan <span class="wajib-tanda">*</span></label>
                                                    <textarea name="catatan" class="textarea" style="min-height: 70px;" required placeholder="Tuliskan alasan penolakan..."></textarea>
                                                </div>
                                                <button type="submit" class="tombol tombol-bahaya tombol-kecil tombol-penuh">Kirim Penolakan</button>
                                            </form>
                                        </details>
                                    </div>
                                @else
                                    <span class="teks-mikro teks-redup mono">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $penempatans->links() }}
        @endif
    </div>
@endsection
