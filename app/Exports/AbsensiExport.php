<?php

namespace App\Exports;

use App\Models\Absensi;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class AbsensiExport implements FromQuery, WithHeadings, WithMapping, WithTitle, ShouldAutoSize
{
    public function __construct(
        private array $filter = []
    ) {
    }

    public function query(): Builder
    {
        $f = $this->filter;

        return Absensi::query()
            ->with(['penempatan.siswa.user', 'penempatan.siswa.jurusan', 'penempatan.dudi'])
            ->when(! empty($f['tanggal']), fn ($q) => $q->whereDate('tanggal', $f['tanggal']))
            ->when(! empty($f['status']), fn ($q) => $q->where('status', $f['status']))
            ->when(! empty($f['dudi_id']), fn ($q) => $q->whereHas('penempatan', fn ($p) => $p->where('dudi_id', $f['dudi_id'])))
            ->when(! empty($f['jurusan_id']), fn ($q) => $q->whereHas('penempatan.siswa', fn ($s) => $s->where('jurusan_id', $f['jurusan_id'])))
            ->when(! empty($f['q']), function ($q) use ($f) {
                $kata = '%' . $f['q'] . '%';
                $q->whereHas('penempatan.siswa', function ($s) use ($kata) {
                    $s->where('nis', 'like', $kata)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $kata));
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Jurusan',
            'DUDI Mitra',
            'Status',
            'Metode',
            'Jam Masuk',
            'Jam Pulang',
            'Keterangan',
        ];
    }

    public function map($absensi): array
    {
        $siswa = $absensi->penempatan?->siswa;
        $dudi = $absensi->penempatan?->dudi;

        return [
            $absensi->tanggal?->format('Y-m-d') ?? '-',
            $siswa?->nis ?? '-',
            $siswa?->user?->name ?? '-',
            $siswa?->kelas ?? '-',
            $siswa?->jurusan?->kode ?? '-',
            $dudi?->nama ?? '-',
            strtoupper($absensi->status),
            strtoupper($absensi->metode),
            $absensi->jam_masuk ?? '-',
            $absensi->jam_pulang ?? '-',
            $absensi->keterangan ?? '-',
        ];
    }

    public function title(): string
    {
        return 'Absensi ' . now()->format('d-m-Y');
    }
}
