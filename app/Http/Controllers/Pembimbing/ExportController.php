<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExportController extends Controller
{
    public function jurnalPdf(Request $request, Siswa $siswa): Response
    {
        $pembimbing = $request->user()->pembimbing;
        $siswa->load(['user', 'jurusan']);

        $penempatan = $siswa->penempatans()
            ->with([
                'dudi',
                'pembimbing.user',
                'penilaian',
                'jurnals' => fn ($q) => $q->orderBy('tanggal'),
                'absensis',
            ])
            ->where('pembimbing_id', $pembimbing->id)
            ->whereIn('status', ['disetujui', 'selesai'])
            ->latest()
            ->first();

        if (! $penempatan) {
            abort(403, 'Siswa ini bukan bimbingan Anda atau penempatan belum disetujui.');
        }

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
