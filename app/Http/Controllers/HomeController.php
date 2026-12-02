<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use App\Models\Jurnal;
use App\Models\Jurusan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $totalSiswa = Siswa::count();
        $totalDudiAktif = Dudi::where('aktif', true)->count();
        $totalJurnal = Jurnal::count();

        // Ambil 5 entri jurnal terbaru yang sudah disetujui untuk panel Log hari ini
        $logTerbaru = Jurnal::with(['penempatan.siswa.user', 'penempatan.dudi'])
            ->where('status', 'disetujui')
            ->orderByDesc('tanggal')
            ->orderByDesc('diverifikasi_pada')
            ->limit(5)
            ->get();

        // Daftar DUDI aktif tanpa relasi dengan filter kota dan whitelist sorting
        $kolomDiizinkan = ['nama', 'kota', 'kuota'];
        $sort = in_array($request->query('sort'), $kolomDiizinkan, true) ? $request->query('sort') : 'nama';
        $arah = $request->query('arah') === 'desc' ? 'desc' : 'asc';
        $kota = $request->query('kota');

        $daftarMitra = Dudi::where('aktif', true)
            ->when($kota, fn ($query) => $query->where('kota', $kota))
            ->orderBy($sort, $arah)
            ->get(['id', 'nama', 'bidang', 'kota', 'kuota']);

        // Daftar 7 jurusan beserta jumlah DUDI aktif yang membuka lowongan
        $daftarJurusan = Jurusan::withCount([
            'dudis as jumlah_dudi' => fn ($query) => $query->where('aktif', true),
        ])
            ->orderBy('kode')
            ->get();

        return view('home', compact(
            'totalSiswa',
            'totalDudiAktif',
            'totalJurnal',
            'logTerbaru',
            'daftarMitra',
            'daftarJurusan',
        ));
    }
}
