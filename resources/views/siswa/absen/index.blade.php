@extends('layouts.panel')

@section('judul', 'Absen QR Harian')
@section('judul_halaman', 'Absen QR Harian')
@section('deskripsi_halaman', $penempatan->dudi->nama . ' · ' . now()->translatedFormat('l, d F Y'))

@section('konten')
    <div class="grid-2" style="margin-bottom: 24px;">
        <div class="panel">
            <h2 class="panel-judul">Scan QR di Lokasi DUDI</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">
                Scan pertama mencatat jam masuk. Scan berikutnya minimal 1 jam setelah masuk mencatat jam pulang.
            </p>

            <div class="panel panel-padat" style="background-color: var(--kertas); margin-bottom: 16px;">
                <div class="mono teks-mikro teks-redup" style="margin-bottom: 4px;">STATUS HARI INI</div>
                @if (! $absenHariIni)
                    <span class="status status-redup">
                        <span class="status-titik" aria-hidden="true"></span>
                        <span>Belum absen</span>
                    </span>
                    <span class="teks-kecil teks-redup" style="margin-left: 8px;">Silakan scan QR DUDI saat tiba di lokasi.</span>
                @else
                    <x-status :nilai="$absenHariIni->status" />
                    <div class="mono teks-kecil" style="margin-top: 6px;">
                        Masuk: {{ $absenHariIni->jam_masuk ? substr($absenHariIni->jam_masuk, 0, 5) : '--:--' }} &middot;
                        Pulang: {{ $absenHariIni->jam_pulang ? substr($absenHariIni->jam_pulang, 0, 5) : '--:--' }}
                    </div>
                @endif
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                <button type="button" id="tombol-mulai-qr" class="tombol tombol-utama tombol-penuh">
                    <i data-lucide="qr-code"></i>
                    <span>Scan QR sekarang</span>
                </button>
                <button type="button" id="tombol-stop-qr" class="tombol tombol-sekunder tombol-penuh" style="display: none;">
                    <span>Tutup Kamera</span>
                </button>
            </div>

            <p id="status-kamera-qr" class="teks-mikro teks-redup" style="margin-bottom: 12px;"></p>

            <div id="pembaca-qr" class="pemindai-qr" style="margin-bottom: 16px;"></div>

            <form id="form-scan-qr" action="{{ route('siswa.absen.scan') }}" method="POST" style="border-top: 1px solid var(--garis); padding-top: 16px;">
                @csrf
                <div class="grup-input">
                    <label for="input-token-qr" class="label-input">Atau masukkan token QR hari ini</label>
                    <input type="text" id="input-token-qr" name="token" value="{{ old('token') }}" placeholder="Tempel kode token QR dari DUDI..." class="input mono @error('token') input-error @enderror" required>
                    @error('token') <span class="error-input">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="tombol tombol-sekunder tombol-kecil">Kirim Token QR</button>
            </form>
        </div>

        <div class="panel">
            <h2 class="panel-judul">Form Izin atau Sakit</h2>
            <p class="teks-kecil teks-redup" style="margin-bottom: 16px;">
                Gunakan formulir ini jika Anda tidak dapat hadir di tempat PKL hari ini.
            </p>

            @if ($absenHariIni)
                <p class="teks-kecil teks-redup">Kehadiran Anda untuk hari ini sudah tercatat sehingga form izin/sakit tidak diperlukan.</p>
            @else
                <form action="{{ route('siswa.absen.izin') }}" method="POST">
                    @csrf
                    <div class="grup-input">
                        <label for="status_izin" class="label-input">Jenis keterangan <span class="wajib-tanda">*</span></label>
                        <select id="status_izin" name="status" class="select @error('status') input-error @enderror" required>
                            <option value="izin" @selected(old('status') === 'izin')>Izin</option>
                            <option value="sakit" @selected(old('status') === 'sakit')>Sakit</option>
                        </select>
                        @error('status') <span class="error-input">{{ $message }}</span> @enderror
                    </div>

                    <div class="grup-input">
                        <label for="keterangan" class="label-input">Alasan tidak hadir <span class="wajib-tanda">*</span></label>
                        <textarea id="keterangan" name="keterangan" class="textarea @error('keterangan') input-error @enderror" placeholder="Tuliskan alasan izin atau sakit..." required>{{ old('keterangan') }}</textarea>
                        @error('keterangan') <span class="error-input">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="tombol tombol-sekunder">Kirim Keterangan</button>
                </form>
            @endif
        </div>
    </div>

    <div class="tabel-bungkus">
        @if ($riwayatAbsen->isEmpty())
            <x-empty-state judul="Belum ada riwayat absensi" teks="Riwayat kehadiran harian Anda akan muncul di sini." />
        @else
            <table class="tabel tabel-responsif">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayatAbsen as $item)
                        <tr data-baris-tabel>
                            <td data-label="Tanggal" class="mono">{{ $item->tanggal->format('d/m/Y') }}</td>
                            <td data-label="Masuk" class="mono">{{ $item->jam_masuk ? substr($item->jam_masuk, 0, 5) : '-' }}</td>
                            <td data-label="Pulang" class="mono">{{ $item->jam_pulang ? substr($item->jam_pulang, 0, 5) : '-' }}</td>
                            <td data-label="Metode" class="mono">{{ strtoupper($item->metode) }}</td>
                            <td data-label="Status"><x-status :nilai="$item->status" /></td>
                            <td data-label="Keterangan" class="teks-redup">{{ $item->keterangan ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $riwayatAbsen->links() }}
        @endif
    </div>
@endsection
