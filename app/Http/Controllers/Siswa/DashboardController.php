<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = $request->user()->siswa->load(['jurusan', 'user']);

        $penempatan = $siswa->penempatans()
            ->with(['dudi', 'pembimbing.user', 'penilaian'])
            ->latest()
            ->first();

        $totalHari = 0;
        $hariBerjalan = 0;
        $persenProgres = 0;
        $hadirBulanIni = 0;
        $izinBulanIni = 0;
        $sakitBulanIni = 0;
        $jurnalTerbaru = collect();

        if ($penempatan && in_array($penempatan->status, ['disetujui', 'selesai'], true)) {
            $totalHari = max(1, $penempatan->tanggal_mulai->diffInDays($penempatan->tanggal_selesai) + 1);
            $hariBerjalan = max(0, min($totalHari, $penempatan->tanggal_mulai->diffInDays(today(), false) + 1));
            $persenProgres = (int) round(($hariBerjalan / $totalHari) * 100);

            $absenBulanIni = $penempatan->absensis()
                ->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->get();

            $hadirBulanIni = $absenBulanIni->where('status', 'hadir')->count();
            $izinBulanIni = $absenBulanIni->where('status', 'izin')->count();
            $sakitBulanIni = $absenBulanIni->where('status', 'sakit')->count();

            $jurnalTerbaru = $penempatan->jurnals()
                ->orderByDesc('tanggal')
                ->limit(5)
                ->get();
        }

        return view('siswa.dashboard', compact(
            'siswa',
            'penempatan',
            'totalHari',
            'hariBerjalan',
            'persenProgres',
            'hadirBulanIni',
            'izinBulanIni',
            'sakitBulanIni',
            'jurnalTerbaru',
        ));
    }
}
