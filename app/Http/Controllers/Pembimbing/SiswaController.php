<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $pembimbing = $request->user()->pembimbing;
        $q = $request->query('q');
        $status = $request->query('status');

        $kolomDiizinkan = ['tanggal_mulai', 'tanggal_selesai', 'status'];
        $sort = in_array($request->query('sort'), $kolomDiizinkan, true) ? $request->query('sort') : 'tanggal_mulai';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $penempatans = Penempatan::query()
            ->with(['siswa.user', 'siswa.jurusan', 'dudi', 'penilaian'])
            ->withCount([
                'jurnals as jurnal_disetujui_count' => fn ($query) => $query->where('status', 'disetujui'),
                'absensis as hadir_count' => fn ($query) => $query->where('status', 'hadir'),
            ])
            ->where('pembimbing_id', $pembimbing->id)
            ->when($q, function ($query) use ($q) {
                $kata = '%' . $q . '%';
                $query->where(function ($sub) use ($kata) {
                    $sub->whereHas('siswa.user', fn ($u) => $u->where('name', 'like', $kata))
                        ->orWhereHas('siswa', fn ($s) => $s->where('nis', 'like', $kata))
                        ->orWhereHas('dudi', fn ($d) => $d->where('nama', 'like', $kata));
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy($sort, $arah)
            ->paginate(10)
            ->withQueryString();

        return view('pembimbing.siswa.index', compact('penempatans', 'sort', 'arah'));
    }
}
