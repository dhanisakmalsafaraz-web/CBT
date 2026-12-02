<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AbsensiExport;
use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ExportController extends Controller
{
    public function absensiExcel(Request $request): BinaryFileResponse
    {
        $filter = $request->only(['q', 'tanggal', 'dudi_id', 'jurusan_id', 'status']);
        $namaFile = 'rekap-absensi-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new AbsensiExport($filter), $namaFile);
    }

    public function jurnalPdf(Siswa $siswa): Response
    {
        $siswa->load(['user', 'jurusan']);

        $penempatan = $siswa->penempatans()
            ->with([
                'dudi',
                'pembimbing.user',
                'penilaian',
                'jurnals' => fn ($q) => $q->orderBy('tanggal'),
                'absensis',
            ])
            ->whereIn('status', ['disetujui', 'selesai'])
            ->latest()
            ->firstOrFail();

        $rekapHadir = $penempatan->absensis->where('status', 'hadir')->count();
        $rekapIzin = $penempatan->absensis->where('status', 'izin')->count();
        $rekapSakit = $penempatan->absensis->where('status', 'sakit')->count();

        $pdf = Pdf::loadView('pdf.laporan-jurnal', compact(
            'siswa',
            'penempatan',
            'rekapHadir',
            'rekapIzin',
            'rekapSakit',
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-jurnal-' . $siswa->nis . '-' . now()->format('Y-m-d') . '.pdf');
    }
}
