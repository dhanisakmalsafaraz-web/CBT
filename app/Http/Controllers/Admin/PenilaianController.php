<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(): View
    {
        $penilaians = Penilaian::with([
            'penempatan.siswa.user',
            'penempatan.siswa.jurusan',
            'penempatan.dudi',
            'pembimbing.user',
        ])
            ->orderByDesc('updated_at')
            ->get();

        return view('admin.penilaians.index', compact('penilaians'));
    }
}
