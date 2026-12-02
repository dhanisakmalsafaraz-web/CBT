<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\QrAbsensi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsenController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = $request->user()->siswa;
        $penempatan = $siswa->penempatanAktif()->with('dudi')->firstOrFail();

        $absenHariIni = Absensi::where('penempatan_id', $penempatan->id)
            ->whereDate('tanggal', today())
            ->first();

        $riwayatAbsen = $penempatan->absensis()
            ->orderByDesc('tanggal')
            ->paginate(10);

        return view('siswa.absen.index', compact('penempatan', 'absenHariIni', 'riwayatAbsen'));
    }

    public function scan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
        ], [
            'token.required' => 'Token QR tidak boleh kosong.',
        ]);

        $siswa = $request->user()->siswa;
        $penempatan = $siswa->penempatanAktif()->firstOrFail();
        $hariIni = today();

        // Cocokkan token QR dengan DUDI penempatan siswa pada hari ini
        $qr = QrAbsensi::where('token', trim($data['token']))
            ->where('dudi_id', $penempatan->dudi_id)
            ->whereDate('tanggal', $hariIni)
            ->where('berlaku_sampai', '>=', now())
            ->first();

        if (! $qr) {
            return back()->with('galat', 'Token QR tidak valid, kedaluwarsa, atau bukan milik DUDI penempatan Anda.');
        }

        $absensi = Absensi::where('penempatan_id', $penempatan->id)
            ->whereDate('tanggal', $hariIni)
            ->first();

        if (! $absensi) {
            Absensi::create([
                'penempatan_id' => $penempatan->id,
                'tanggal' => $hariIni,
                'jam_masuk' => now()->format('H:i:s'),
                'status' => 'hadir',
                'metode' => 'qr',
            ]);

            return back()->with('sukses', 'Absen masuk berhasil dicatat pada pukul ' . now()->format('H:i') . '.');
        }

        if ($absensi->status !== 'hadir') {
            return back()->with('galat', 'Anda sudah tercatat ' . $absensi->status . ' hari ini.');
        }

        if ($absensi->jam_pulang !== null) {
            return back()->with('galat', 'Absen masuk dan pulang hari ini sudah lengkap.');
        }

        // Absen pulang hanya boleh dilakukan minimal 60 menit setelah jam masuk
        $waktuMasuk = Carbon::parse($hariIni->toDateString() . ' ' . $absensi->jam_masuk);
        $selisihMenit = $waktuMasuk->diffInMinutes(now(), false);

        if ($selisihMenit < 60) {
            $sisaMenit = max(1, (int) ceil(60 - $selisihMenit));
            return back()->with('galat', 'Absen pulang baru bisa dilakukan minimal 1 jam setelah absen masuk (' . $sisaMenit . ' menit lagi).');
        }

        $absensi->update([
            'jam_pulang' => now()->format('H:i:s'),
        ]);

        return back()->with('sukses', 'Absen pulang berhasil dicatat pada pukul ' . now()->format('H:i') . '.');
    }

    public function izin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:izin,sakit'],
            'keterangan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'status.required' => 'Pilih jenis keterangan izin atau sakit.',
            'keterangan.required' => 'Tuliskan keterangan alasan tidak hadir.',
            'keterangan.min' => 'Keterangan minimal 5 karakter.',
        ]);

        $siswa = $request->user()->siswa;
        $penempatan = $siswa->penempatanAktif()->firstOrFail();
        $hariIni = today();

        $sudahAbsen = Absensi::where('penempatan_id', $penempatan->id)
            ->whereDate('tanggal', $hariIni)
            ->exists();

        if ($sudahAbsen) {
            return back()->with('galat', 'Kehadiran Anda untuk hari ini sudah tercatat.');
        }

        Absensi::create([
            'penempatan_id' => $penempatan->id,
            'tanggal' => $hariIni,
            'status' => $data['status'],
            'metode' => 'form',
            'keterangan' => $data['keterangan'],
        ]);

        return back()->with('sukses', 'Pengajuan ' . $data['status'] . ' hari ini berhasil dicatat.');
    }
}
