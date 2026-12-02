<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dudi;
use App\Models\Jurusan;
use App\Models\Pembimbing;
use App\Models\Penempatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PenempatanController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $jurusanId = $request->query('jurusan');
        $status = $request->query('status');

        // Whitelist kolom pengurutan agar aman dari injeksi SQL
        $kolomDiizinkan = ['tanggal_mulai', 'tanggal_selesai', 'status', 'created_at'];
        $sort = in_array($request->query('sort'), $kolomDiizinkan, true) ? $request->query('sort') : 'created_at';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $penempatans = Penempatan::query()
            ->with(['siswa.user', 'siswa.jurusan', 'dudi', 'pembimbing.user'])
            ->when($q, function ($query) use ($q) {
                $kata = '%' . $q . '%';
                $query->where(function ($sub) use ($kata) {
                    $sub->whereHas('siswa.user', fn ($u) => $u->where('name', 'like', $kata))
                        ->orWhereHas('siswa', fn ($s) => $s->where('nis', 'like', $kata))
                        ->orWhereHas('dudi', fn ($d) => $d->where('nama', 'like', $kata));
                });
            })
            ->when($jurusanId, fn ($query) => $query->whereHas('siswa', fn ($s) => $s->where('jurusan_id', $jurusanId)))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy($sort, $arah)
            ->paginate(10)
            ->withQueryString();

        $jurusans = Jurusan::orderBy('kode')->get();
        $pembimbings = Pembimbing::with('user')->get();

        return view('admin.penempatans.index', compact('penempatans', 'jurusans', 'pembimbings', 'sort', 'arah'));
    }

    public function setujui(Request $request, Penempatan $penempatan): RedirectResponse
    {
        $data = $request->validate([
            'pembimbing_id' => ['required', 'exists:pembimbings,id'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'pembimbing_id.required' => 'Pilih guru pembimbing terlebih dahulu.',
            'tanggal_mulai.required' => 'Tanggal mulai PKL wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai PKL wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        try {
            // Kunci baris DUDI dan penempatan agar kuota tidak melebihi batas saat disetujui bersamaan
            DB::transaction(function () use ($data, $penempatan) {
                $penempatanTerkunci = Penempatan::whereKey($penempatan->id)->lockForUpdate()->firstOrFail();
                if ($penempatanTerkunci->status !== 'diajukan') {
                    throw new RuntimeException('Pengajuan ini sudah diproses sebelumnya.');
                }

                $dudi = Dudi::whereKey($penempatanTerkunci->dudi_id)->lockForUpdate()->firstOrFail();
                if (! $dudi->aktif) {
                    throw new RuntimeException('Mitra DUDI sedang nonaktif sehingga tidak bisa menerima penempatan.');
                }

                $terisi = Penempatan::where('dudi_id', $dudi->id)
                    ->where('status', 'disetujui')
                    ->count();

                if ($terisi >= $dudi->kuota) {
                    throw new RuntimeException('Kuota DUDI ' . $dudi->nama . ' sudah penuh.');
                }

                $penempatanTerkunci->update([
                    'pembimbing_id' => $data['pembimbing_id'],
                    'tanggal_mulai' => $data['tanggal_mulai'],
                    'tanggal_selesai' => $data['tanggal_selesai'],
                    'status' => 'disetujui',
                    'catatan' => $data['catatan'] ?? $penempatanTerkunci->catatan,
                ]);

                // Tutup pengajuan lain milik siswa yang sama jika masih berstatus diajukan
                Penempatan::where('siswa_id', $penempatanTerkunci->siswa_id)
                    ->where('id', '!=', $penempatanTerkunci->id)
                    ->where('status', 'diajukan')
                    ->update([
                        'status' => 'ditolak',
                        'catatan' => 'Ditutup otomatis karena penempatan lain telah disetujui.',
                    ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('galat', $e->getMessage());
        } catch (Throwable $e) {
            return back()->with('galat', 'Persetujuan penempatan gagal diproses.');
        }

        return back()->with('sukses', 'Penempatan siswa berhasil disetujui.');
    }

    public function tolak(Request $request, Penempatan $penempatan): RedirectResponse
    {
        if ($penempatan->status !== 'diajukan') {
            return back()->with('galat', 'Hanya pengajuan berstatus menunggu yang bisa ditolak.');
        }

        $data = $request->validate([
            'catatan' => ['required', 'string', 'max:500'],
        ], [
            'catatan.required' => 'Tuliskan alasan penolakan agar siswa dapat memperbaiki pengajuan.',
        ]);

        $penempatan->update([
            'status' => 'ditolak',
            'catatan' => $data['catatan'],
        ]);

        return back()->with('sukses', 'Pengajuan penempatan telah ditolak.');
    }
}
