<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Dudi;
use App\Models\Jurnal;
use App\Models\Jurusan;
use App\Models\Penempatan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalSiswa = Siswa::count();
        $totalDudi = Dudi::where('aktif', true)->count();
        $penempatanBerjalan = Penempatan::where('status', 'disetujui')->count();
        $jurnalMenunggu = Jurnal::where('status', 'diajukan')->count();

        // Grafik 1: Kehadiran siswa dalam 14 hari terakhir
        $mulai14Hari = Carbon::today()->subDays(13);
        $rekapHarian = Absensi::query()
            ->select(DB::raw('DATE(tanggal) as hari'), DB::raw('COUNT(*) as total'))
            ->where('status', 'hadir')
            ->whereDate('tanggal', '>=', $mulai14Hari)
            ->groupBy('hari')
            ->pluck('total', 'hari');

        $labelKehadiran = [];
        $nilaiKehadiran = [];
        for ($i = 0; $i < 14; $i++) {
            $tgl = $mulai14Hari->copy()->addDays($i);
            $labelKehadiran[] = $tgl->format('d/m');
            $nilaiKehadiran[] = (int) ($rekapHarian[$tgl->toDateString()] ?? 0);
        }

        $chartKehadiran = [
            'labels' => $labelKehadiran,
            'datasets' => [[
                'label' => 'Siswa Hadir',
                'data' => $nilaiKehadiran,
                'borderColor' => '#1F5A47',
                'backgroundColor' => '#1F5A47',
                'borderWidth' => 2,
                'tension' => 0.25,
                'fill' => false,
            ]],
        ];

        // Grafik 2: Jumlah siswa PKL aktif per DUDI (8 terbanyak)
        $dudiTerbanyak = Dudi::withCount([
            'penempatans as aktif_count' => fn ($q) => $q->where('status', 'disetujui'),
        ])
            ->where('aktif', true)
            ->orderByDesc('aktif_count')
            ->limit(8)
            ->get();

        $chartDudi = [
            'labels' => $dudiTerbanyak->pluck('nama')->values(),
            'datasets' => [[
                'label' => 'Siswa Aktif',
                'data' => $dudiTerbanyak->pluck('aktif_count')->values(),
                'backgroundColor' => '#1F5A47',
                'borderRadius' => 4,
            ]],
        ];

        // Grafik 3: Sebaran penempatan per jurusan
        $sebaranJurusan = Jurusan::query()
            ->leftJoin('siswas', 'siswas.jurusan_id', '=', 'jurusans.id')
            ->leftJoin('penempatans', function ($join) {
                $join->on('penempatans.siswa_id', '=', 'siswas.id')
                    ->whereIn('penempatans.status', ['disetujui', 'selesai']);
            })
            ->select('jurusans.kode', DB::raw('COUNT(penempatans.id) as total'))
            ->groupBy('jurusans.id', 'jurusans.kode')
            ->orderBy('jurusans.kode')
            ->get();

        $chartJurusan = [
            'labels' => $sebaranJurusan->pluck('kode')->values(),
            'datasets' => [[
                'label' => 'Penempatan',
                'data' => $sebaranJurusan->pluck('total')->values(),
                'backgroundColor' => [
                    '#1F5A47',
                    '#15181C',
                    '#B7862B',
                    '#C8461B',
                    '#626870',
                    '#3B7A64',
                    '#8A6A2E',
                ],
                'borderWidth' => 0,
            ]],
        ];

        $pengajuanTerbaru = Penempatan::with(['siswa.user', 'siswa.jurusan', 'dudi'])
            ->where('status', 'diajukan')
            ->latest()
            ->limit(5)
            ->get();

        // Statistik agregasi jurnal disetujui dan kehadiran per DUDI aktif
        $statistikAktivitasDudi = Dudi::query()
            ->join('penempatans', 'penempatans.dudi_id', '=', 'dudis.id')
            ->leftJoin('jurnals', function ($join) {
                $join->on('jurnals.penempatan_id', '=', 'penempatans.id')
                    ->where('jurnals.status', '=', 'disetujui');
            })
            ->leftJoin('absensis', function ($join) {
                $join->on('absensis.penempatan_id', '=', 'penempatans.id')
                    ->where('absensis.status', '=', 'hadir');
            })
            ->where('dudis.aktif', true)
            ->select(
                'dudis.id',
                'dudis.nama',
                DB::raw('COUNT(DISTINCT jurnals.id) as total_jurnal'),
                DB::raw('COUNT(DISTINCT absensis.id) as total_hadir')
            )
            ->groupBy('dudis.id', 'dudis.nama')
            ->havingRaw('COUNT(DISTINCT jurnals.id) >= ?', [1])
            ->orderByDesc('total_jurnal')
            ->orderBy('dudis.id')
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalDudi',
            'penempatanBerjalan',
            'jurnalMenunggu',
            'chartKehadiran',
            'chartDudi',
            'chartJurusan',
            'pengajuanTerbaru',
            'statistikAktivitasDudi',
        ));
    }
}
