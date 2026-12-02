<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Dudi;
use App\Models\Jurnal;
use App\Models\Kunjungan;
use App\Models\Penempatan;
use App\Models\Penilaian;
use App\Models\QrAbsensi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AktivitasPklSeeder extends Seeder
{
    public function run(): void
    {
        $hariIni = Carbon::today();

        // Buat QR token harian untuk hari ini dan kemarin untuk semua DUDI
        $semuaDudi = Dudi::all();
        foreach ($semuaDudi as $dudi) {
            QrAbsensi::create([
                'dudi_id' => $dudi->id,
                'tanggal' => $hariIni->copy()->subDay(),
                'token' => hash('sha256', 'kemarin-' . $dudi->id . '-' . Str::random(16)),
                'berlaku_sampai' => $hariIni->copy()->subDay()->endOfDay(),
            ]);

            if ($dudi->aktif) {
                QrAbsensi::create([
                    'dudi_id' => $dudi->id,
                    'tanggal' => $hariIni,
                    'token' => hash('sha256', 'hari-ini-' . $dudi->id . '-' . Str::random(16)),
                    'berlaku_sampai' => $hariIni->copy()->endOfDay(),
                ]);
            }
        }

        // Kumpulkan 20 hari kerja terakhir sebelum hari ini
        $hariKerja = collect();
        $cursor = $hariIni->copy()->subDay();
        while ($hariKerja->count() < 20) {
            if (! $cursor->isWeekend()) {
                $hariKerja->push($cursor->copy());
            }
            $cursor->subDay();
        }
        $hariKerja = $hariKerja->reverse()->values();

        $kegiatanPerJurusan = [
            'PPLG' => [
                'Membangun halaman daftar produk dan validasi form pada modul Laravel.',
                'Memperbaiki bug pagination dan filter pencarian di panel admin.',
                'Menyusun skema migrasi tabel transaksi dan relasi Eloquent.',
                'Menguji endpoint autentikasi serta pencatatan log aktivitas pengguna.',
                'Melakukan code review bersama mentor dan merapikan tampilan responsif.',
            ],
            'DKV' => [
                'Merancang layout poster promosi acara sekolah dengan grid tiga kolom.',
                'Membuat set ikon vektor untuk kebutuhan antarmuka aplikasi mitra.',
                'Melakukan color grading foto produk klien dan ekspor aset siap cetak.',
                'Menyusun panduan tipografi dan palet warna untuk katalog digital.',
                'Menyiapkan revisi desain kemasan sesuai masukan tim kreatif.',
            ],
            'TJKT' => [
                'Melakukan crimping kabel UTP Cat6 dan pengujian koneksi antar-rack.',
                'Mengonfigurasi VLAN dan pembagian bandwidth pada router Mikrotik.',
                'Mengecek kondisi switch distribusi dan mencatat latensi jaringan.',
                'Membantu instalasi access point baru di ruang rapat lantai dua.',
                'Membuat dokumentasi topologi jaringan lokal kantor cabang.',
            ],
            'MPLB' => [
                'Mengarsipkan surat masuk dan surat keluar ke dalam buku agenda digital.',
                'Menyusun rekapitulasi invoice bulanan dan mencocokkan bukti bayar.',
                'Menyiapkan agenda rapat mingguan serta notula hasil koordinasi tim.',
                'Mengelola data inventaris alat tulis kantor dan jadwal pengadaan.',
                'Melayani tamu mitra dan mengarahkan ke bagian administrasi terkait.',
            ],
            'KLN' => [
                'Menyiapkan bahan baku dapur utama sesuai standar takaran resep.',
                'Membantu proses pengolahan dan plating menu makan siang prasmanan.',
                'Melakukan pengecekan suhu penyimpanan bahan segar di ruang dingin.',
                'Menjaga kebersihan area kerja dapur dan menata peralatan saji.',
                'Mempelajari teknik pemanggangan pastri dan pencatatan stok harian.',
            ],
            'PMN' => [
                'Menata display produk unggulan di rak depan sesuai panduan visual.',
                'Mencatat stok keluar masuk barang harian dan laporan penjualan shift.',
                'Membuat draf konten katalog promosi produk untuk media sosial.',
                'Melayani pertanyaan pelanggan terkait promo dan ketersediaan barang.',
                'Melakukan riset harga pembanding produk serupa di pasar lokal.',
            ],
            'HTL' => [
                'Membantu proses penyiapan kamar tamu sesuai standar tata graha.',
                'Mendampingi petugas resepsionis saat pencatatan check-in tamu rombongan.',
                'Mengecek kelengkapan fasilitas kamar dan laporan kondisi perlengkapan.',
                'Menyusun daftar kebutuhan linen bersih untuk layanan lantai dua.',
                'Melayani permintaan informasi fasilitas hotel kepada pengunjung.',
            ],
        ];

        $penempatans = Penempatan::with(['siswa.jurusan', 'pembimbing'])
            ->whereIn('status', ['disetujui', 'selesai'])
            ->get();

        foreach ($penempatans as $idx => $penempatan) {
            $kode = $penempatan->siswa->jurusan->kode;
            $daftarKegiatan = $kegiatanPerJurusan[$kode] ?? $kegiatanPerJurusan['PPLG'];

            // Untuk siswa selesai, pakai rentang 20 hari sebelum tanggal_selesai
            $daftarTanggal = $penempatan->status === 'selesai'
                ? $this->ambilHariKerjaSebelum($penempatan->tanggal_selesai, 20)
                : $hariKerja;

            foreach ($daftarTanggal as $hariIdx => $tanggal) {
                $statusAbsen = 'hadir';
                $metode = 'qr';
                $jamMasuk = sprintf('07:%02d:00', 40 + (($idx + $hariIdx) % 19));
                $jamPulang = sprintf('16:%02d:00', ($idx + $hariIdx) % 25);
                $keterangan = null;

                if ($hariIdx === 6 && $idx % 4 === 1) {
                    $statusAbsen = 'izin';
                    $metode = 'form';
                    $jamMasuk = null;
                    $jamPulang = null;
                    $keterangan = 'Izin mengikuti kegiatan ujian praktik di sekolah.';
                } elseif ($hariIdx === 13 && $idx % 5 === 2) {
                    $statusAbsen = 'sakit';
                    $metode = 'form';
                    $jamMasuk = null;
                    $jamPulang = null;
                    $keterangan = 'Sakit demam, sudah melampirkan surat keterangan.';
                }

                Absensi::create([
                    'penempatan_id' => $penempatan->id,
                    'tanggal' => $tanggal,
                    'jam_masuk' => $jamMasuk,
                    'jam_pulang' => $jamPulang,
                    'status' => $statusAbsen,
                    'metode' => $metode,
                    'keterangan' => $keterangan,
                ]);

                if ($statusAbsen === 'hadir') {
                    $statusJurnal = 'disetujui';
                    $catatanPembimbing = 'Kegiatan tercatat jelas dan sesuai kompetensi keahlian.';
                    $diverifikasiPada = $tanggal->copy()->setTime(18, 15);

                    if ($penempatan->status === 'disetujui' && $hariIdx >= 18) {
                        if ($idx % 3 === 0) {
                            $statusJurnal = 'diajukan';
                            $catatanPembimbing = null;
                            $diverifikasiPada = null;
                        } elseif ($idx % 3 === 1 && $hariIdx === 18) {
                            $statusJurnal = 'revisi';
                            $catatanPembimbing = 'Mohon lengkapi detail hasil pekerjaan dan kendala teknisnya.';
                            $diverifikasiPada = null;
                        } elseif ($idx % 3 === 2 && $hariIdx === 19) {
                            $statusJurnal = 'draft';
                            $catatanPembimbing = null;
                            $diverifikasiPada = null;
                        }
                    }

                    Jurnal::create([
                        'penempatan_id' => $penempatan->id,
                        'tanggal' => $tanggal,
                        'kegiatan' => $daftarKegiatan[($hariIdx + $idx) % count($daftarKegiatan)],
                        'kendala' => $hariIdx % 4 === 0 ? 'Menyesuaikan alur kerja baru dengan standar tim industri.' : null,
                        'status' => $statusJurnal,
                        'catatan_pembimbing' => $catatanPembimbing,
                        'diverifikasi_pada' => $diverifikasiPada,
                    ]);
                }
            }

            // Tambahkan catatan untuk 5 siswa non-demo pada hari ini agar panel "Log hari ini" di Home berisi entri terbaru
            if ($penempatan->status === 'disetujui' && $penempatan->siswa->user->email !== 'siswa@logbook.test' && $idx <= 5) {
                $jamMasukHariIni = sprintf('07:%02d:00', 42 + $idx);
                Absensi::create([
                    'penempatan_id' => $penempatan->id,
                    'tanggal' => $hariIni,
                    'jam_masuk' => $jamMasukHariIni,
                    'jam_pulang' => null,
                    'status' => 'hadir',
                    'metode' => 'qr',
                    'keterangan' => null,
                ]);

                Jurnal::create([
                    'penempatan_id' => $penempatan->id,
                    'tanggal' => $hariIni,
                    'kegiatan' => $daftarKegiatan[$idx % count($daftarKegiatan)],
                    'kendala' => null,
                    'status' => 'disetujui',
                    'catatan_pembimbing' => 'Terverifikasi pada pemantauan harian.',
                    'diverifikasi_pada' => $hariIni->copy()->setTime(11, 30),
                ]);
            }

            // Catatan kunjungan pembimbing untuk sebagian penempatan
            if ($penempatan->pembimbing_id && $idx % 2 === 0) {
                Kunjungan::create([
                    'penempatan_id' => $penempatan->id,
                    'pembimbing_id' => $penempatan->pembimbing_id,
                    'tanggal' => $hariIni->copy()->subDays(12 - ($idx % 5)),
                    'catatan' => 'Koordinasi dengan pembimbing industri mengenai kedisiplinan dan target proyek siswa.',
                    'tindak_lanjut' => 'Siswa diarahkan memperbanyak latihan mandiri sebelum evaluasi akhir.',
                ]);
            }

            // Penilaian untuk semua penempatan berstatus selesai
            if ($penempatan->status === 'selesai' && $penempatan->pembimbing_id) {
                $disiplin = 84 + (($idx * 3) % 14);
                $kompetensi = 82 + (($idx * 5) % 16);
                $komunikasi = 85 + (($idx * 2) % 13);
                $tanggungJawab = 86 + (($idx * 4) % 12);
                $rataRata = round(($disiplin + $kompetensi + $komunikasi + $tanggungJawab) / 4, 2);

                $predikat = 'D';
                if ($rataRata >= 90) {
                    $predikat = 'A';
                } elseif ($rataRata >= 80) {
                    $predikat = 'B';
                } elseif ($rataRata >= 70) {
                    $predikat = 'C';
                }

                Penilaian::create([
                    'penempatan_id' => $penempatan->id,
                    'pembimbing_id' => $penempatan->pembimbing_id,
                    'nilai_disiplin' => $disiplin,
                    'nilai_kompetensi' => $kompetensi,
                    'nilai_komunikasi' => $komunikasi,
                    'nilai_tanggung_jawab' => $tanggungJawab,
                    'nilai_akhir' => $rataRata,
                    'predikat' => $predikat,
                    'catatan' => 'Menunjukkan sikap kerja baik selama periode PKL berlangsung.',
                ]);
            }
        }
    }

    private function ambilHariKerjaSebelum(Carbon $akhir, int $jumlah)
    {
        $hasil = collect();
        $cursor = $akhir->copy();
        while ($hasil->count() < $jumlah) {
            if (! $cursor->isWeekend()) {
                $hasil->push($cursor->copy());
            }
            $cursor->subDay();
        }
        return $hasil->reverse()->values();
    }
}
