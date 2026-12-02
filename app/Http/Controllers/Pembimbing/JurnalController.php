<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Models\Penempatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JurnalController extends Controller
{
    public function index(Request $request): View
    {
        $pembimbing = $request->user()->pembimbing;
        $penempatanIds = Penempatan::where('pembimbing_id', $pembimbing->id)->pluck('id');

        $q = $request->query('q');
        $status = $request->query('status');
        $tanggal = $request->query('tanggal');

        $kolomDiizinkan = ['tanggal', 'status', 'created_at'];
        $sort = in_array($request->query('sort'), $kolomDiizinkan, true) ? $request->query('sort') : 'tanggal';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $jurnals = Jurnal::query()
            ->with(['penempatan.siswa.user', 'penempatan.siswa.jurusan', 'penempatan.dudi'])
            ->whereIn('penempatan_id', $penempatanIds)
            ->when($q, function ($query) use ($q) {
                $kata = '%' . $q . '%';
                $query->where(function ($sub) use ($kata) {
                    $sub->where('kegiatan', 'like', $kata)
                        ->orWhereHas('penempatan.siswa.user', fn ($u) => $u->where('name', 'like', $kata));
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($tanggal, fn ($query) => $query->whereDate('tanggal', $tanggal))
            ->orderBy($sort, $arah)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pembimbing.jurnals.index', compact('jurnals', 'sort', 'arah'));
    }

    public function verifikasi(Request $request, Jurnal $jurnal): RedirectResponse
    {
        $pembimbing = $request->user()->pembimbing;
        $jurnal->load('penempatan');

        // Pastikan jurnal berasal dari siswa yang dibimbing oleh pembimbing ini
        if ($jurnal->penempatan->pembimbing_id !== $pembimbing->id) {
            abort(403, 'Anda tidak berhak memverifikasi jurnal siswa ini.');
        }

        if ($jurnal->status !== 'diajukan') {
            return back()->with('galat', 'Hanya jurnal berstatus menunggu yang bisa diverifikasi.');
        }

        $data = $request->validate([
            'aksi' => ['required', 'in:disetujui,revisi'],
            'catatan_pembimbing' => ['required_if:aksi,revisi', 'nullable', 'string', 'max:500'],
        ], [
            'catatan_pembimbing.required_if' => 'Tuliskan catatan revisi agar siswa tahu bagian yang harus diperbaiki.',
        ]);

        $jurnal->update([
            'status' => $data['aksi'],
            'catatan_pembimbing' => $data['catatan_pembimbing'] ?? ($data['aksi'] === 'disetujui' ? 'Disetujui pembimbing.' : null),
            'diverifikasi_pada' => $data['aksi'] === 'disetujui' ? now() : null,
        ]);

        $pesan = $data['aksi'] === 'disetujui'
            ? 'Jurnal berhasil disetujui.'
            : 'Jurnal dikembalikan kepada siswa untuk direvisi.';

        return back()->with('sukses', $pesan);
    }
}
