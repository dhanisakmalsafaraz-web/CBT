<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Jurnal PKL - {{ $siswa->user->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.45;
            color: #15181C;
            margin: 24px;
        }
        .kop {
            border-bottom: 2px solid #15181C;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop-sekolah {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-judul {
            font-size: 13px;
            color: #1F5A47;
            margin-top: 2px;
        }
        .tabel-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .tabel-info td {
            padding: 4px 6px;
            vertical-align: top;
        }
        .tabel-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .tabel-data th,
        .tabel-data td {
            border: 1px solid #C8C3B8;
            padding: 6px 8px;
            vertical-align: top;
            text-align: left;
        }
        .tabel-data th {
            background-color: #F6F3EC;
            font-size: 10px;
            text-transform: uppercase;
        }
        .bagian-judul {
            font-size: 12px;
            font-weight: bold;
            margin: 14px 0 6px;
            color: #15181C;
        }
        .ttd {
            width: 100%;
            margin-top: 28px;
        }
        .ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .ruang-ttd {
            height: 60px;
        }
    </style>
</head>
<body>
    <div class="kop">
        <div class="kop-sekolah">{{ config('app.school_name') }}</div>
        <div class="kop-judul">Laporan Jurnal Kegiatan Praktik Kerja Lapangan (PKL)</div>
    </div>

    <table class="tabel-info">
        <tr>
            <td style="width: 18%;">Nama Siswa</td>
            <td style="width: 32%;">: {{ $siswa->user->name }}</td>
            <td style="width: 18%;">Mitra DUDI</td>
            <td style="width: 32%;">: {{ $penempatan->dudi->nama }}</td>
        </tr>
        <tr>
            <td>NIS / Kelas</td>
            <td>: {{ $siswa->nis }} / {{ $siswa->kelas }}</td>
            <td>Kota DUDI</td>
            <td>: {{ $penempatan->dudi->kota }}</td>
        </tr>
        <tr>
            <td>Jurusan</td>
            <td>: {{ $siswa->jurusan->kode }} — {{ $siswa->jurusan->nama }}</td>
            <td>Periode PKL</td>
            <td>: {{ $penempatan->tanggal_mulai->format('d/m/Y') }} s.d. {{ $penempatan->tanggal_selesai->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td>Pembimbing</td>
            <td>: {{ $penempatan->pembimbing?->user?->name ?? '-' }}</td>
            <td>Status PKL</td>
            <td>: {{ strtoupper($penempatan->status) }}</td>
        </tr>
    </table>

    <div class="bagian-judul">Rekap Kehadiran</div>
    <table class="tabel-data">
        <thead>
            <tr>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Total Tercatat</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $rekapHadir }} hari</td>
                <td>{{ $rekapIzin }} hari</td>
                <td>{{ $rekapSakit }} hari</td>
                <td>{{ $rekapHadir + $rekapIzin + $rekapSakit }} hari</td>
            </tr>
        </tbody>
    </table>

    <div class="bagian-judul">Catatan Jurnal Harian</div>
    <table class="tabel-data">
        <thead>
            <tr>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 44%;">Kegiatan</th>
                <th style="width: 26%;">Kendala &amp; Catatan</th>
                <th style="width: 16%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penempatan->jurnals as $jurnal)
                <tr>
                    <td>{{ $jurnal->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $jurnal->kegiatan }}</td>
                    <td>
                        {{ $jurnal->kendala ?: '-' }}
                        @if ($jurnal->catatan_pembimbing)
                            <br><small><em>Pembimbing: {{ $jurnal->catatan_pembimbing }}</em></small>
                        @endif
                    </td>
                    <td>{{ strtoupper($jurnal->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada jurnal kegiatan tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($penempatan->penilaian)
        <div class="bagian-judul">Penilaian Akhir Pembimbing</div>
        <table class="tabel-data">
            <thead>
                <tr>
                    <th>Disiplin</th>
                    <th>Kompetensi</th>
                    <th>Komunikasi</th>
                    <th>Tanggung Jawab</th>
                    <th>Nilai Akhir</th>
                    <th>Predikat</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $penempatan->penilaian->nilai_disiplin }}</td>
                    <td>{{ $penempatan->penilaian->nilai_kompetensi }}</td>
                    <td>{{ $penempatan->penilaian->nilai_komunikasi }}</td>
                    <td>{{ $penempatan->penilaian->nilai_tanggung_jawab }}</td>
                    <td><strong>{{ number_format((float) $penempatan->penilaian->nilai_akhir, 2) }}</strong></td>
                    <td><strong>{{ $penempatan->penilaian->predikat }}</strong></td>
                </tr>
            </tbody>
        </table>
    @endif

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Pembimbing Lapangan ({{ $penempatan->dudi->nama }})
                <div class="ruang-ttd"></div>
                <strong>{{ $penempatan->dudi->kontak_person }}</strong>
            </td>
            <td>
                Bogor, {{ now()->translatedFormat('d F Y') }}<br>
                Guru Pembimbing {{ config('app.school_name') }}
                <div class="ruang-ttd"></div>
                <strong>{{ $penempatan->pembimbing?->user?->name ?? 'Pembimbing PKL' }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
