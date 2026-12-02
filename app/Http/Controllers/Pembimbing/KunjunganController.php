<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Penempatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function index(Request $request): View
    {
        $pembimbing = $request->user()->pembimbing;

        $kunjungans = Kunjungan::with(['penempatan.siswa.user', 'penempatan.dudi'])
            ->where('pembimbing_id', $pembimbing->id)
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('pembimbing.kunjungans.index', compact('kunjungans'));
    }

    public function create(Request $request): View
    {
        $pembimbing = $request->user()->pembimbing;
        $penempatans = Penempatan::with(['siswa.user', 'dudi'])
            ->where('pembimbing_id', $pembimbing->id)
            ->whereIn('status', ['disetujui', 'selesai'])
            ->get();

        return view('pembimbing.kunjungans.form', [
            'kunjungan' => new Kunjungan(['tanggal' => today()]),
            'penempatans' => $penempatans,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $pembimbing = $request->user()->pembimbing;

        $data = $request->validate([
            'penempatan_id' => ['required', 'exists:penempatans,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'catatan' => ['required', 'string', 'min:10'],
            'tindak_lanjut' => ['nullable', 'string'],
        ], [
            'penempatan_id.required' => 'Pilih siswa dan DUDI yang dikunjungi.',
            'tanggal.required' => 'Tanggal kunjungan wajib diisi.',
            'catatan.required' => 'Catatan kunjungan wajib diisi.',
            'catatan.min' => 'Catatan kunjungan minimal 10 karakter.',
        ]);

        $penempatanMilik = Penempatan::whereKey($data['penempatan_id'])
            ->where('pembimbing_id', $pembimbing->id)
            ->exists();

        if (! $penempatanMilik) {
            abort(403, 'Penempatan tidak termasuk bimbingan Anda.');
        }

        Kunjungan::create([
            'penempatan_id' => $data['penempatan_id'],
            'pembimbing_id' => $pembimbing->id,
            'tanggal' => $data['tanggal'],
            'catatan' => $data['catatan'],
            'tindak_lanjut' => $data['tindak_lanjut'] ?? null,
        ]);

        return redirect()
            ->route('pembimbing.kunjungans.index')
            ->with('sukses', 'Catatan kunjungan berhasil disimpan.');
    }

    public function edit(Request $request, Kunjungan $kunjungan): View
    {
        $pembimbing = $request->user()->pembimbing;
        if ($kunjungan->pembimbing_id !== $pembimbing->id) {
            abort(403, 'Anda tidak berhak mengubah catatan kunjungan ini.');
        }

        $penempatans = Penempatan::with(['siswa.user', 'dudi'])
            ->where('pembimbing_id', $pembimbing->id)
            ->whereIn('status', ['disetujui', 'selesai'])
            ->get();

        return view('pembimbing.kunjungans.form', compact('kunjungan', 'penempatans'));
    }

    public function update(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $pembimbing = $request->user()->pembimbing;
        if ($kunjungan->pembimbing_id !== $pembimbing->id) {
            abort(403, 'Anda tidak berhak mengubah catatan kunjungan ini.');
        }

        $data = $request->validate([
            'penempatan_id' => ['required', 'exists:penempatans,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'catatan' => ['required', 'string', 'min:10'],
            'tindak_lanjut' => ['nullable', 'string'],
        ]);

        $penempatanMilik = Penempatan::whereKey($data['penempatan_id'])
            ->where('pembimbing_id', $pembimbing->id)
            ->exists();

        if (! $penempatanMilik) {
            abort(403, 'Penempatan tidak termasuk bimbingan Anda.');
        }

        $kunjungan->update($data);

        return redirect()
            ->route('pembimbing.kunjungans.index')
            ->with('sukses', 'Catatan kunjungan berhasil diperbarui.');
    }

    public function destroy(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $pembimbing = $request->user()->pembimbing;
        if ($kunjungan->pembimbing_id !== $pembimbing->id) {
            abort(403, 'Anda tidak berhak menghapus catatan kunjungan ini.');
        }

        $kunjungan->delete();

        return redirect()
            ->route('pembimbing.kunjungans.index')
            ->with('sukses', 'Catatan kunjungan berhasil dihapus.');
    }
}
