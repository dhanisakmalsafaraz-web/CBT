@extends('layouts.panel')

@section('judul', 'Penempatan PKL')
@section('judul_halaman', 'Pengajuan Tempat PKL')
@section('deskripsi_halaman', 'Pilih mitra DUDI yang membuka jurusan ' . $siswa->jurusan->kode . ' dan memiliki sisa kuota.')

@section('konten')
    @if (! $punyaPengajuanAktif)
        <div class="panel" style="margin-bottom: 24px; max-width: 780px;">
            <h2 class="panel-judul">Ajukan Penempatan Baru</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">Satu siswa hanya dapat memiliki satu pengajuan aktif atau disetujui pada waktu bersamaan.</p>

            <form action="{{ route('siswa.penempatan.store') }}" method="POST">
                @csrf

                <div class="grup-input">
                    <label for="dudi_id" class="label-input">Mitra DUDI tujuan ({{ $siswa->jurusan->kode }}) <span class="wajib-tanda">*</span></label>
                    <select id="dudi_id" name="dudi_id" class="select @error('dudi_id') input-error @enderror" required>
                        <option value="">Pilih DUDI tujuan</option>
                        @foreach ($dudisTersedia as $dudi)
                            @php $sisa = max(0, $dudi->kuota - $dudi->terisi_count); @endphp
                            <option value="{{ $dudi->id }}" @selected(old('dudi_id') == $dudi->id)>
                                {{ $dudi->nama }} ({{ $dudi->kota }}) — Sisa kuota: {{ $sisa }} dari {{ $dudi->kuota }}
                            </option>
                        @endforeach
                    </select>
                    @error('dudi_id') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grid-form-2">
                    <div class="grup-input">
                        <label for="tanggal_mulai" class="label-input">Tanggal mulai <span class="wajib-tanda">*</span></label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" class="input mono @error('tanggal_mulai') input-error @enderror" required>
                        @error('tanggal_mulai') <span class="error-input">{{ $message }}</span> @enderror
                    </div>

                    <div class="grup-input">
                        <label for="tanggal_selesai" class="label-input">Tanggal selesai <span class="wajib-tanda">*</span></label>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', now()->addMonths(3)->format('Y-m-d')) }}" class="input mono @error('tanggal_selesai') input-error @enderror" required>
                        @error('tanggal_selesai') <span class="error-input">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grup-input">
                    <label for="catatan" class="label-input">Catatan untuk admin Hubin (opsional)</label>
                    <textarea id="catatan" name="catatan" class="textarea" style="min-height: 76px;">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit" class="tombol tombol-utama">Kirim Pengajuan PKL</button>
            </form>
        </div>
    @endif

    <div class="grid-2">
        <div class="panel">
            <h2 class="panel-judul">Riwayat Pengajuan Saya</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">Status pengajuan penempatan yang pernah dikirim.</p>

            @if ($riwayatPenempatan->isEmpty())
                <x-empty-state judul="Belum ada pengajuan" teks="Gunakan formulir di atas untuk mengajukan tempat PKL." />
            @else
                <table class="tabel tabel-responsif">
                    <thead>
                        <tr>
                            <th>DUDI</th>
                            <th>Periode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayatPenempatan as $item)
                            <tr data-baris-tabel>
                                <td data-label="DUDI">
                                    <strong>{{ $item->dudi->nama }}</strong>
                                    <div class="teks-mikro teks-redup">Pembimbing: {{ $item->pembimbing?->user?->name ?? 'Belum ditetapkan' }}</div>
                                </td>
                                <td data-label="Periode" class="mono teks-mikro">
                                    {{ $item->tanggal_mulai->format('d/m/Y') }} &ndash; {{ $item->tanggal_selesai->format('d/m/Y') }}
                                </td>
                                <td data-label="Status">
                                    <x-status :nilai="$item->status" />
                                    @if ($item->catatan)
                                        <div class="teks-mikro teks-redup" style="margin-top: 4px;">{{ $item->catatan }}</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="panel">
            <h2 class="panel-judul">Daftar DUDI Jurusan {{ $siswa->jurusan->kode }}</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">Mitra aktif beserta sisa kuota penerimaan.</p>

            @if ($dudisTersedia->isEmpty())
                <x-empty-state judul="Belum ada mitra aktif" teks="Hubungi admin Hubin untuk informasi pembukaan DUDI baru." />
            @else
                <table class="tabel tabel-responsif">
                    <thead>
                        <tr>
                            <th>Nama DUDI</th>
                            <th>Kota</th>
                            <th class="rata-kanan">Sisa Kuota</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dudisTersedia as $dudi)
                            @php $sisa = max(0, $dudi->kuota - $dudi->terisi_count); @endphp
                            <tr data-baris-tabel>
                                <td data-label="DUDI">
                                    <strong>{{ $dudi->nama }}</strong>
                                    <div class="teks-mikro teks-redup">{{ $dudi->bidang }}</div>
                                </td>
                                <td data-label="Kota">{{ $dudi->kota }}</td>
                                <td data-label="Sisa Kuota" class="rata-kanan mono">
                                    {{ $sisa }} / {{ $dudi->kuota }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
