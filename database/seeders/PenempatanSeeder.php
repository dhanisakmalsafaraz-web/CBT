<?php

namespace Database\Seeders;

use App\Models\Dudi;
use App\Models\Pembimbing;
use App\Models\Penempatan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PenempatanSeeder extends Seeder
{
    public function run(): void
    {
        $hariIni = Carbon::today();
        $siswas = Siswa::with(['jurusan', 'user'])->orderBy('id')->get();
        $pembimbings = Pembimbing::with('user')->orderBy('id')->get();
        $dudisByJurusan = Dudi::orderBy('id')->get()->groupBy('jurusan_id');

        // Pemetaan pembimbing utama per kode jurusan agar realistis
        $pembimbingUtama = [
            'PPLG' => $pembimbings[0]->id,
            'TJKT' => $pembimbings[1]->id,
            'DKV' => $pembimbings[2]->id,
            'MPLB' => $pembimbings[3]->id,
            'PMN' => $pembimbings[3]->id,
            'KLN' => $pembimbings[4]->id,
            'HTL' => $pembimbings[5]->id,
        ];

        foreach ($siswas as $index => $siswa) {
            $kode = $siswa->jurusan->kode;
            $dudiJurusan = $dudisByJurusan[$siswa->jurusan_id] ?? collect();
            $dudiPertama = $dudiJurusan->first();
            $dudiKedua = $dudiJurusan->skip(1)->first() ?? $dudiPertama;
            $pembimbingId = $pembimbingUtama[$kode] ?? $pembimbings[0]->id;

            // Sisakan 2 siswa terakhir (index 26, 27) belum punya penempatan aktif agar bisa menguji pengajuan
            if ($index === 26 || $index === 27) {
                continue;
            }

            // Pastikan CV Lentera Sistem Bogor (kuota 2) terisi penuh oleh siswa PPLG index 1 & 2
            if ($kode === 'PPLG') {
                if ($index === 0) {
                    // Akun demo siswa@logbook.test disetujui di PT Sinar Kode Nusantara
                    Penempatan::create([
                        'siswa_id' => $siswa->id,
                        'dudi_id' => $dudiPertama->id,
                        'pembimbing_id' => $pembimbingId,
                        'tanggal_mulai' => $hariIni->copy()->subDays(45),
                        'tanggal_selesai' => $hariIni->copy()->addDays(45),
                        'status' => 'disetujui',
                        'catatan' => 'Penempatan aktif di tim backend.',
                    ]);
                } elseif ($index === 1 || $index === 2) {
                    // Mengisi penuh kuota CV Lentera Sistem Bogor (kuota 2)
                    Penempatan::create([
                        'siswa_id' => $siswa->id,
                        'dudi_id' => $dudiKedua->id,
                        'pembimbing_id' => $pembimbingId,
                        'tanggal_mulai' => $hariIni->copy()->subDays(40),
                        'tanggal_selesai' => $hariIni->copy()->addDays(50),
                        'status' => 'disetujui',
                        'catatan' => 'Penempatan aktif di divisi aplikasi web.',
                    ]);
                } else {
                    Penempatan::create([
                        'siswa_id' => $siswa->id,
                        'dudi_id' => $dudiPertama->id,
                        'pembimbing_id' => $pembimbingId,
                        'tanggal_mulai' => $hariIni->copy()->subDays(110),
                        'tanggal_selesai' => $hariIni->copy()->subDays(10),
                        'status' => 'selesai',
                        'catatan' => 'Periode PKL gelombang 1 selesai.',
                    ]);
                }
                continue;
            }

            $posisiDalamJurusan = $index % 4;

            if ($posisiDalamJurusan === 0 || $posisiDalamJurusan === 1) {
                $targetDudi = ($posisiDalamJurusan === 0 || !$dudiKedua->aktif) ? $dudiPertama : $dudiKedua;
                Penempatan::create([
                    'siswa_id' => $siswa->id,
                    'dudi_id' => $targetDudi->id,
                    'pembimbing_id' => $pembimbingId,
                    'tanggal_mulai' => $hariIni->copy()->subDays(35),
                    'tanggal_selesai' => $hariIni->copy()->addDays(55),
                    'status' => 'disetujui',
                    'catatan' => 'Penempatan aktif sesuai jurusan ' . $kode . '.',
                ]);
            } elseif ($posisiDalamJurusan === 2) {
                if (in_array($kode, ['DKV', 'TJKT', 'KLN'], true)) {
                    Penempatan::create([
                        'siswa_id' => $siswa->id,
                        'dudi_id' => $dudiPertama->id,
                        'pembimbing_id' => $pembimbingId,
                        'tanggal_mulai' => $hariIni->copy()->subDays(105),
                        'tanggal_selesai' => $hariIni->copy()->subDays(5),
                        'status' => 'selesai',
                        'catatan' => 'Periode PKL selesai dengan laporan lengkap.',
                    ]);
                } else {
                    Penempatan::create([
                        'siswa_id' => $siswa->id,
                        'dudi_id' => $dudiPertama->id,
                        'pembimbing_id' => null,
                        'tanggal_mulai' => $hariIni->copy()->addDays(7),
                        'tanggal_selesai' => $hariIni->copy()->addDays(97),
                        'status' => 'diajukan',
                        'catatan' => 'Menunggu persetujuan admin Hubin.',
                    ]);
                }
            } else {
                if (in_array($kode, ['MPLB', 'PMN'], true)) {
                    Penempatan::create([
                        'siswa_id' => $siswa->id,
                        'dudi_id' => $dudiKedua->id,
                        'pembimbing_id' => null,
                        'tanggal_mulai' => $hariIni->copy()->addDays(5),
                        'tanggal_selesai' => $hariIni->copy()->addDays(95),
                        'status' => 'ditolak',
                        'catatan' => 'Jadwal bentrok dengan kuota divisi bulan ini, silakan ajukan DUDI lain.',
                    ]);
                } else {
                    Penempatan::create([
                        'siswa_id' => $siswa->id,
                        'dudi_id' => $dudiPertama->id,
                        'pembimbing_id' => null,
                        'tanggal_mulai' => $hariIni->copy()->addDays(10),
                        'tanggal_selesai' => $hariIni->copy()->addDays(100),
                        'status' => 'diajukan',
                        'catatan' => 'Pengajuan baru menunggu verifikasi.',
                    ]);
                }
            }
        }
    }
}
