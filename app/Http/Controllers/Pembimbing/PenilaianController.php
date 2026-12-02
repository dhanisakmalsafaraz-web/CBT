<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Penempatan;
use App\Models\Penilaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class PenilaianController extends Controller
{
    public function edit(Request $request, Penempatan $penempatan): View
    {
        $pembimbing = $request->user()->pembimbing;
        if ($penempatan->pembimbing_id !== $pembimbing->id) {
            abort(403, 'Anda tidak berhak menilai siswa ini.');
        }

        $penempatan->load(['siswa.user', 'siswa.jurusan', 'dudi', 'penilaian']);
        $penilaian = $penempatan->penilaian ?? new Penilaian();

        return view('pembimbing.penilaians.form', compact('penempatan', 'penilaian'));
    }

    public function store(Request $request, Penempatan $penempatan): RedirectResponse
    {
        $pembimbing = $request->user()->pembimbing;
        if ($penempatan->pembimbing_id !== $pembimbing->id) {
            abort(403, 'Anda tidak berhak menilai siswa ini.');
        }

        if (! in_array($penempatan->status, ['disetujui', 'selesai'], true)) {
            return back()->with('galat', 'Hanya penempatan aktif atau selesai yang bisa dinilai.');
        }

        $data = $request->validate([
            'nilai_disiplin' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_kompetensi' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_komunikasi' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_tanggung_jawab' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'nilai_disiplin.required' => 'Nilai disiplin wajib diisi (0 sampai 100).',
            'nilai_kompetensi.required' => 'Nilai kompetensi wajib diisi (0 sampai 100).',
            'nilai_komunikasi.required' => 'Nilai komunikasi wajib diisi (0 sampai 100).',
            'nilai_tanggung_jawab.required' => 'Nilai tanggung jawab wajib diisi (0 sampai 100).',
        ]);

        $rataRata = round((
            $data['nilai_disiplin']
            + $data['nilai_kompetensi']
            + $data['nilai_komunikasi']
            + $data['nilai_tanggung_jawab']
        ) / 4, 2);

        $predikat = 'D';
        if ($rataRata >= 90) {
            $predikat = 'A';
        } elseif ($rataRata >= 80) {
            $predikat = 'B';
        } elseif ($rataRata >= 70) {
            $predikat = 'C';
        }

        try {
            // Simpan penilaian lalu ubah status penempatan menjadi selesai dalam satu transaksi
            DB::transaction(function () use ($data, $penempatan, $pembimbing, $rataRata, $predikat) {
                Penilaian::updateOrCreate(
                    ['penempatan_id' => $penempatan->id],
                    [
                        'pembimbing_id' => $pembimbing->id,
                        'nilai_disiplin' => $data['nilai_disiplin'],
                        'nilai_kompetensi' => $data['nilai_kompetensi'],
                        'nilai_komunikasi' => $data['nilai_komunikasi'],
                        'nilai_tanggung_jawab' => $data['nilai_tanggung_jawab'],
                        'nilai_akhir' => $rataRata,
                        'predikat' => $predikat,
                        'catatan' => $data['catatan'] ?? null,
                    ]
                );

                $penempatan->update(['status' => 'selesai']);
            });
        } catch (Throwable $e) {
            return back()->withInput()->with('galat', 'Penilaian gagal disimpan.');
        }

        return redirect()
            ->route('pembimbing.siswa.index')
            ->with('sukses', 'Penilaian akhir berhasil disimpan dan status PKL menjadi selesai.');
    }
}
