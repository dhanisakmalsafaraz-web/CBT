<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Dudi;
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
        $siswa = $request->user()->siswa->load('jurusan');

        $riwayatPenempatan = $siswa->penempatans()
            ->with(['dudi', 'pembimbing.user'])
            ->latest()
            ->get();

        $punyaPengajuanAktif = $siswa->penempatans()
            ->whereIn('status', ['diajukan', 'disetujui'])
            ->exists();

        $dudisTersedia = Dudi::where('aktif', true)
            ->where('jurusan_id', $siswa->jurusan_id)
            ->withCount([
                'penempatans as terisi_count' => fn ($q) => $q->whereIn('status', ['diajukan', 'disetujui']),
            ])
            ->orderBy('nama')
            ->get();

        return view('siswa.penempatan.index', compact(
            'siswa',
            'riwayatPenempatan',
            'punyaPengajuanAktif',
            'dudisTersedia',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $siswa = $request->user()->siswa;

        $data = $request->validate([
            'dudi_id' => ['required', 'exists:dudis,id'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'dudi_id.required' => 'Pilih mitra DUDI tujuan terlebih dahulu.',
            'tanggal_mulai.required' => 'Tanggal mulai PKL wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai PKL wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        try {
            // Kunci baris DUDI agar pengecekan kuota akurat saat banyak siswa mengajukan bersamaan
            DB::transaction(function () use ($data, $siswa) {
                $sudahAda = Penempatan::where('siswa_id', $siswa->id)
                    ->whereIn('status', ['diajukan', 'disetujui'])
                    ->lockForUpdate()
                    ->exists();

                if ($sudahAda) {
                    throw new RuntimeException('Anda sudah memiliki pengajuan atau penempatan PKL yang aktif.');
                }

                $dudi = Dudi::whereKey($data['dudi_id'])->lockForUpdate()->firstOrFail();

                if (! $dudi->aktif || $dudi->jurusan_id !== $siswa->jurusan_id) {
                    throw new RuntimeException('DUDI yang dipilih tidak aktif atau tidak sesuai jurusan Anda.');
                }

                $jumlahTerisi = Penempatan::where('dudi_id', $dudi->id)
                    ->whereIn('status', ['diajukan', 'disetujui'])
                    ->count();

                if ($jumlahTerisi >= $dudi->kuota) {
                    throw new RuntimeException('Kuota di ' . $dudi->nama . ' sudah penuh.');
                }

                Penempatan::create([
                    'siswa_id' => $siswa->id,
                    'dudi_id' => $dudi->id,
                    'tanggal_mulai' => $data['tanggal_mulai'],
                    'tanggal_selesai' => $data['tanggal_selesai'],
                    'status' => 'diajukan',
                    'catatan' => $data['catatan'] ?? null,
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('galat', $e->getMessage());
        } catch (Throwable $e) {
            return back()->withInput()->with('galat', 'Pengajuan penempatan gagal disimpan.');
        }

        return redirect()
            ->route('siswa.penempatan.index')
            ->with('sukses', 'Pengajuan tempat PKL berhasil dikirim ke admin Hubin.');
    }
}
