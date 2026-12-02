<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Jurnal;
use App\Models\Kunjungan;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $pembimbing = $request->user()->pembimbing;
        $penempatanIds = Penempatan::where('pembimbing_id', $pembimbing->id)->pluck('id');

        $jumlahSiswa = Penempatan::where('pembimbing_id', $pembimbing->id)
            ->where('status', 'disetujui')
            ->count();

        $jurnalMenunggu = Jurnal::whereIn('penempatan_id', $penempatanIds)
            ->where('status', 'diajukan')
            ->count();

        $totalKunjungan = Kunjungan::where('pembimbing_id', $pembimbing->id)->count();

        // Grafik 1: Distribusi status jurnal siswa bimbingan
        $statusJurnal = Jurnal::whereIn('penempatan_id', $penempatanIds)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $chartJurnal = [
            'labels' => ['Draf', 'Menunggu', 'Disetujui', 'Revisi'],
            'datasets' => [[
                'label' => 'Jumlah Jurnal',
                'data' => [
                    (int) ($statusJurnal['draft'] ?? 0),
                    (int) ($statusJurnal['diajukan'] ?? 0),
                    (int) ($statusJurnal['disetujui'] ?? 0),
                    (int) ($statusJurnal['revisi'] ?? 0),
                ],
                'backgroundColor' => ['#626870', '#B7862B', '#1F5A47', '#C8461B'],
                'borderRadius' => 4,
            ]],
        ];

        // Grafik 2: Rekap kehadiran siswa bimbingan
        $rekapAbsen = Absensi::whereIn('penempatan_id', $penempatanIds)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $chartAbsensi = [
            'labels' => ['Hadir', 'Izin', 'Sakit'],
            'datasets' => [[
                'label' => 'Total Catatan',
                'data' => [
                    (int) ($rekapAbsen['hadir'] ?? 0),
                    (int) ($rekapAbsen['izin'] ?? 0),
                    (int) ($rekapAbsen['sakit'] ?? 0),
                ],
                'backgroundColor' => ['#1F5A47', '#B7862B', '#C8461B'],
                'borderWidth' => 0,
            ]],
        ];

        $kunjunganTerakhir = Kunjungan::with(['penempatan.siswa.user', 'penempatan.dudi'])
            ->where('pembimbing_id', $pembimbing->id)
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        $antreanJurnal = Jurnal::with(['penempatan.siswa.user', 'penempatan.dudi'])
            ->whereIn('penempatan_id', $penempatanIds)
            ->where('status', 'diajukan')
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        return view('pembimbing.dashboard', compact(
            'jumlahSiswa',
            'jurnalMenunggu',
            'totalKunjungan',
            'chartJurnal',
            'chartAbsensi',
            'kunjunganTerakhir',
            'antreanJurnal',
        ));
    }
}
