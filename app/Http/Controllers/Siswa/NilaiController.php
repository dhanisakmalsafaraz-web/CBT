<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = $request->user()->siswa;

        $penempatan = $siswa->penempatans()
            ->with(['dudi', 'pembimbing.user', 'penilaian'])
            ->whereIn('status', ['disetujui', 'selesai'])
            ->latest()
            ->firstOrFail();

        return view('siswa.nilai.index', compact('siswa', 'penempatan'));
    }
}
