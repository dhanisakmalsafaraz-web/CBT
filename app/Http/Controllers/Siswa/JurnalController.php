<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JurnalController extends Controller
{
    public function index(Request $request): View
    {
        $penempatan = $request->user()->siswa->penempatanAktif()->with('dudi')->firstOrFail();

        $q = $request->query('q');
        $status = $request->query('status');

        $kolomDiizinkan = ['tanggal', 'status', 'created_at'];
        $sort = in_array($request->query('sort'), $kolomDiizinkan, true) ? $request->query('sort') : 'tanggal';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $jurnals = Jurnal::where('penempatan_id', $penempatan->id)
            ->when($q, fn ($query) => $query->where('kegiatan', 'like', '%' . $q . '%'))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy($sort, $arah)
            ->paginate(10)
            ->withQueryString();

        return view('siswa.jurnals.index', compact('penempatan', 'jurnals', 'sort', 'arah'));
    }

    public function create(Request $request): View
    {
        $penempatan = $request->user()->siswa->penempatanAktif()->firstOrFail();

        return view('siswa.jurnals.form', [
            'penempatan' => $penempatan,
            'jurnal' => new Jurnal(['tanggal' => today(), 'status' => 'draft']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $penempatan = $request->user()->siswa->penempatanAktif()->firstOrFail();

        $data = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'kegiatan' => ['required', 'string', 'min:10'],
            'kendala' => ['nullable', 'string'],
            'aksi' => ['required', 'in:draft,diajukan'],
        ], [
            'tanggal.required' => 'Tanggal jurnal wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal jurnal tidak boleh melebihi hari ini.',
            'kegiatan.required' => 'Uraian kegiatan wajib diisi.',
            'kegiatan.min' => 'Uraian kegiatan minimal 10 karakter.',
        ]);

        $duplikat = Jurnal::where('penempatan_id', $penempatan->id)
            ->whereDate('tanggal', $data['tanggal'])
            ->exists();

        if ($duplikat) {
            return back()
                ->withInput()
                ->withErrors(['tanggal' => 'Jurnal untuk tanggal ini sudah dibuat sebelumnya.']);
        }

        Jurnal::create([
            'penempatan_id' => $penempatan->id,
            'tanggal' => $data['tanggal'],
            'kegiatan' => $data['kegiatan'],
            'kendala' => $data['kendala'] ?? null,
            'status' => $data['aksi'],
        ]);

        $pesan = $data['aksi'] === 'diajukan'
            ? 'Jurnal berhasil disimpan dan diajukan ke pembimbing.'
            : 'Draf jurnal berhasil disimpan.';

        return redirect()->route('siswa.jurnals.index')->with('sukses', $pesan);
    }

    public function show(Request $request, Jurnal $jurnal): View
    {
        $penempatan = $request->user()->siswa->penempatanAktif()->with('dudi')->firstOrFail();
        if ($jurnal->penempatan_id !== $penempatan->id) {
            abort(403, 'Anda tidak berhak melihat jurnal ini.');
        }

        return view('siswa.jurnals.show', compact('penempatan', 'jurnal'));
    }

    public function edit(Request $request, Jurnal $jurnal): View|RedirectResponse
    {
        $penempatan = $request->user()->siswa->penempatanAktif()->firstOrFail();
        if ($jurnal->penempatan_id !== $penempatan->id) {
            abort(403, 'Anda tidak berhak mengubah jurnal ini.');
        }

        if (! in_array($jurnal->status, ['draft', 'revisi'], true)) {
            return redirect()
                ->route('siswa.jurnals.show', $jurnal)
                ->with('galat', 'Jurnal yang sudah diajukan atau disetujui tidak bisa diubah.');
        }

        return view('siswa.jurnals.form', compact('penempatan', 'jurnal'));
    }

    public function update(Request $request, Jurnal $jurnal): RedirectResponse
    {
        $penempatan = $request->user()->siswa->penempatanAktif()->firstOrFail();
        if ($jurnal->penempatan_id !== $penempatan->id) {
            abort(403, 'Anda tidak berhak mengubah jurnal ini.');
        }

        if (! in_array($jurnal->status, ['draft', 'revisi'], true)) {
            return back()->with('galat', 'Jurnal ini sudah dikunci karena sedang diajukan atau disetujui.');
        }

        // Mendukung tombol Ajukan langsung dari tabel atau simpan dari halaman edit
        if ($request->input('mode') === 'ajukan_cepat') {
            $jurnal->update(['status' => 'diajukan']);
            return back()->with('sukses', 'Jurnal berhasil diajukan ke pembimbing.');
        }

        $data = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'kegiatan' => ['required', 'string', 'min:10'],
            'kendala' => ['nullable', 'string'],
            'aksi' => ['required', 'in:draft,diajukan'],
        ]);

        $duplikat = Jurnal::where('penempatan_id', $penempatan->id)
            ->whereDate('tanggal', $data['tanggal'])
            ->where('id', '!=', $jurnal->id)
            ->exists();

        if ($duplikat) {
            return back()
                ->withInput()
                ->withErrors(['tanggal' => 'Sudah ada jurnal lain pada tanggal tersebut.']);
        }

        $jurnal->update([
            'tanggal' => $data['tanggal'],
            'kegiatan' => $data['kegiatan'],
            'kendala' => $data['kendala'] ?? null,
            'status' => $data['aksi'],
        ]);

        $pesan = $data['aksi'] === 'diajukan'
            ? 'Jurnal berhasil diperbarui dan diajukan ke pembimbing.'
            : 'Perubahan draf jurnal berhasil disimpan.';

        return redirect()->route('siswa.jurnals.index')->with('sukses', $pesan);
    }

    public function destroy(Request $request, Jurnal $jurnal): RedirectResponse
    {
        $penempatan = $request->user()->siswa->penempatanAktif()->firstOrFail();
        if ($jurnal->penempatan_id !== $penempatan->id) {
            abort(403, 'Anda tidak berhak menghapus jurnal ini.');
        }

        if (! in_array($jurnal->status, ['draft', 'revisi'], true)) {
            return back()->with('galat', 'Hanya jurnal draf atau revisi yang bisa dihapus.');
        }

        $jurnal->delete();

        return redirect()->route('siswa.jurnals.index')->with('sukses', 'Jurnal berhasil dihapus.');
    }
}
