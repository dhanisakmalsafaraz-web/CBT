<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dudi;
use App\Models\Jurnal;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JurnalController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $tanggal = $request->query('tanggal');
        $dudiId = $request->query('dudi_id');
        $jurusanId = $request->query('jurusan_id');
        $status = $request->query('status');

        $kolomDiizinkan = ['tanggal', 'status', 'created_at'];
        $sort = in_array($request->query('sort'), $kolomDiizinkan, true) ? $request->query('sort') : 'tanggal';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $jurnals = Jurnal::query()
            ->with(['penempatan.siswa.user', 'penempatan.siswa.jurusan', 'penempatan.dudi'])
            ->when($q, function ($query) use ($q) {
                $kata = '%' . $q . '%';
                $query->where(function ($sub) use ($kata) {
                    $sub->where('kegiatan', 'like', $kata)
                        ->orWhereHas('penempatan.siswa.user', fn ($u) => $u->where('name', 'like', $kata));
                });
            })
            ->when($tanggal, fn ($query) => $query->whereDate('tanggal', $tanggal))
            ->when($dudiId, fn ($query) => $query->whereHas('penempatan', fn ($p) => $p->where('dudi_id', $dudiId)))
            ->when($jurusanId, fn ($query) => $query->whereHas('penempatan.siswa', fn ($s) => $s->where('jurusan_id', $jurusanId)))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy($sort, $arah)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $dudis = Dudi::orderBy('nama')->get();
        $jurusans = Jurusan::orderBy('kode')->get();

        return view('admin.jurnals.index', compact('jurnals', 'dudis', 'jurusans', 'sort', 'arah'));
    }

    public function show(Jurnal $jurnal): View
    {
        $jurnal->load(['penempatan.siswa.user', 'penempatan.siswa.jurusan', 'penempatan.dudi', 'penempatan.pembimbing.user']);

        return view('admin.jurnals.show', compact('jurnal'));
    }
}
