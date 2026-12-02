<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\Dudi;
use App\Models\Pembimbing;
use App\Models\Penempatan;
use App\Models\Siswa;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UjiRawSql extends Command
{
    protected $signature = 'uji:raw-sql';

    protected $description = 'Menjalankan 5 perbandingan query ORM Eloquent dan Raw SQL secara berdampingan';

    public function handle(): int
    {
        $semuaSama = true;

        $this->info('=== UJI PERBANDINGAN ORM VS RAW SQL (LOGBOOK PKL) ===');
        $this->newLine();

        // Proses 1: ORM tanpa relasi (satu tabel dudis dengan filter dan sorting)
        $kota = 'Bogor';
        $orm1 = Dudi::where('aktif', true)
            ->when($kota, fn ($query) => $query->where('kota', $kota))
            ->orderBy('nama', 'asc')
            ->get(['id', 'nama', 'bidang', 'kota', 'kuota'])
            ->map(fn ($d) => [
                'id' => (int) $d->id,
                'nama' => $d->nama,
                'bidang' => $d->bidang,
                'kota' => $d->kota,
                'kuota' => (int) $d->kuota,
            ])
            ->values()
            ->toArray();

        $raw1 = collect(DB::select(
            'SELECT id, nama, bidang, kota, kuota
             FROM dudis
             WHERE aktif = ? AND kota = ?
             ORDER BY nama ASC',
            [1, $kota]
        ))->map(fn ($r) => [
            'id' => (int) $r->id,
            'nama' => $r->nama,
            'bidang' => $r->bidang,
            'kota' => $r->kota,
            'kuota' => (int) $r->kuota,
        ])->values()->toArray();

        $sama1 = $orm1 === $raw1;
        $semuaSama = $semuaSama && $sama1;
        $this->cetakHasil(1, 'Daftar DUDI aktif di Bogor (tanpa relasi)', count($orm1), count($raw1), $sama1);

        // Proses 2: ORM dengan relasi (penempatans JOIN siswas, users, jurusans, dudis)
        $statusPenempatan = 'disetujui';
        $orm2 = Penempatan::query()
            ->with(['siswa.user', 'siswa.jurusan', 'dudi'])
            ->where('status', $statusPenempatan)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($p) => [
                'id' => (int) $p->id,
                'nis' => $p->siswa->nis,
                'nama_siswa' => $p->siswa->user->name,
                'kode_jurusan' => $p->siswa->jurusan->kode,
                'nama_dudi' => $p->dudi->nama,
                'status' => $p->status,
            ])
            ->values()
            ->toArray();

        $raw2 = collect(DB::select(
            'SELECT penempatans.id, siswas.nis, users.name AS nama_siswa, jurusans.kode AS kode_jurusan, dudis.nama AS nama_dudi, penempatans.status
             FROM penempatans
             INNER JOIN siswas ON siswas.id = penempatans.siswa_id
             INNER JOIN users ON users.id = siswas.user_id
             INNER JOIN jurusans ON jurusans.id = siswas.jurusan_id
             INNER JOIN dudis ON dudis.id = penempatans.dudi_id
             WHERE penempatans.status = ?
             ORDER BY penempatans.created_at DESC, penempatans.id ASC',
            [$statusPenempatan]
        ))->map(fn ($r) => [
            'id' => (int) $r->id,
            'nis' => $r->nis,
            'nama_siswa' => $r->nama_siswa,
            'kode_jurusan' => $r->kode_jurusan,
            'nama_dudi' => $r->nama_dudi,
            'status' => $r->status,
        ])->values()->toArray();

        $sama2 = $orm2 === $raw2;
        $semuaSama = $semuaSama && $sama2;
        $this->cetakHasil(2, 'Daftar penempatan disetujui (JOIN 5 tabel)', count($orm2), count($raw2), $sama2);

        // Proses 3: ORM dengan relasi (absensis JOIN penempatans, siswas, users)
        $statusAbsen = 'hadir';
        $orm3 = Absensi::query()
            ->with(['penempatan.siswa.user'])
            ->where('status', $statusAbsen)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($a) => [
                'id' => (int) $a->id,
                'tanggal' => $a->tanggal->format('Y-m-d'),
                'nis' => $a->penempatan->siswa->nis,
                'nama_siswa' => $a->penempatan->siswa->user->name,
                'status' => $a->status,
                'metode' => $a->metode,
            ])
            ->values()
            ->toArray();

        $raw3 = collect(DB::select(
            'SELECT absensis.id, absensis.tanggal, siswas.nis, users.name AS nama_siswa, absensis.status, absensis.metode
             FROM absensis
             INNER JOIN penempatans ON penempatans.id = absensis.penempatan_id
             INNER JOIN siswas ON siswas.id = penempatans.siswa_id
             INNER JOIN users ON users.id = siswas.user_id
             WHERE absensis.status = ?
             ORDER BY absensis.tanggal DESC, absensis.id ASC',
            [$statusAbsen]
        ))->map(fn ($r) => [
            'id' => (int) $r->id,
            'tanggal' => $r->tanggal,
            'nis' => $r->nis,
            'nama_siswa' => $r->nama_siswa,
            'status' => $r->status,
            'metode' => $r->metode,
        ])->values()->toArray();

        $sama3 = $orm3 === $raw3;
        $semuaSama = $semuaSama && $sama3;
        $this->cetakHasil(3, 'Rekap absensi hadir per siswa (JOIN 4 tabel)', count($orm3), count($raw3), $sama3);

        // Proses 4: Database Transaction dengan lockForUpdate / SELECT FOR UPDATE
        [$hasilOrm4, $hasilRaw4] = $this->ujiTransaksiSetujuiPenempatan();
        $sama4 = $hasilOrm4 === $hasilRaw4;
        $semuaSama = $semuaSama && $sama4;
        $this->cetakHasil(4, 'Transaksi setujui penempatan (lockForUpdate / FOR UPDATE)', 1, 1, $sama4);

        // Proses 5: Agregasi dengan GROUP BY dan HAVING
        $orm5 = Dudi::query()
            ->join('penempatans', 'penempatans.dudi_id', '=', 'dudis.id')
            ->leftJoin('jurnals', function ($join) {
                $join->on('jurnals.penempatan_id', '=', 'penempatans.id')
                    ->where('jurnals.status', '=', 'disetujui');
            })
            ->leftJoin('absensis', function ($join) {
                $join->on('absensis.penempatan_id', '=', 'penempatans.id')
                    ->where('absensis.status', '=', 'hadir');
            })
            ->where('dudis.aktif', true)
            ->select(
                'dudis.id',
                'dudis.nama',
                DB::raw('COUNT(DISTINCT jurnals.id) as total_jurnal'),
                DB::raw('COUNT(DISTINCT absensis.id) as total_hadir')
            )
            ->groupBy('dudis.id', 'dudis.nama')
            ->havingRaw('COUNT(DISTINCT jurnals.id) >= ?', [1])
            ->orderByDesc('total_jurnal')
            ->orderBy('dudis.id')
            ->get()
            ->map(fn ($r) => [
                'id' => (int) $r->id,
                'nama' => $r->nama,
                'total_jurnal' => (int) $r->total_jurnal,
                'total_hadir' => (int) $r->total_hadir,
            ])
            ->values()
            ->toArray();

        $raw5 = collect(DB::select(
            'SELECT dudis.id, dudis.nama,
                    COUNT(DISTINCT jurnals.id) AS total_jurnal,
                    COUNT(DISTINCT absensis.id) AS total_hadir
             FROM dudis
             INNER JOIN penempatans ON penempatans.dudi_id = dudis.id
             LEFT JOIN jurnals ON jurnals.penempatan_id = penempatans.id AND jurnals.status = ?
             LEFT JOIN absensis ON absensis.penempatan_id = penempatans.id AND absensis.status = ?
             WHERE dudis.aktif = ?
             GROUP BY dudis.id, dudis.nama
             HAVING COUNT(DISTINCT jurnals.id) >= ?
             ORDER BY total_jurnal DESC, dudis.id ASC',
            ['disetujui', 'hadir', 1, 1]
        ))->map(fn ($r) => [
            'id' => (int) $r->id,
            'nama' => $r->nama,
            'total_jurnal' => (int) $r->total_jurnal,
            'total_hadir' => (int) $r->total_hadir,
        ])->values()->toArray();

        $sama5 = $orm5 === $raw5;
        $semuaSama = $semuaSama && $sama5;
        $this->cetakHasil(5, 'Statistik jurnal & hadir per DUDI (GROUP BY + HAVING)', count($orm5), count($raw5), $sama5);

        $this->newLine();
        $this->info($semuaSama ? 'Kesimpulan: Semua 5 proses menghasilkan data SAMA.' : 'Kesimpulan: Ada proses yang BEDA.');

        return $semuaSama ? self::SUCCESS : self::FAILURE;
    }

    private function ujiTransaksiSetujuiPenempatan(): array
    {
        $siswa = Siswa::whereDoesntHave('penempatans', fn ($q) => $q->whereIn('status', ['diajukan', 'disetujui']))->first();
        $dudi = Dudi::where('aktif', true)->where('jurusan_id', $siswa->jurusan_id)->first();
        $pembimbing = Pembimbing::first();

        $penempatan = Penempatan::create([
            'siswa_id' => $siswa->id,
            'dudi_id' => $dudi->id,
            'tanggal_mulai' => today(),
            'tanggal_selesai' => today()->addDays(30),
            'status' => 'diajukan',
            'catatan' => 'Data uji transaksi sementara',
        ]);

        // 1. Uji versi ORM lalu kembalikan status ke diajukan agar dapat diuji versi Raw SQL
        $hasilOrm = DB::transaction(function () use ($penempatan, $pembimbing) {
            $p = Penempatan::whereKey($penempatan->id)->lockForUpdate()->firstOrFail();
            $d = Dudi::whereKey($p->dudi_id)->lockForUpdate()->firstOrFail();
            $terisi = Penempatan::where('dudi_id', $d->id)->where('status', 'disetujui')->count();
            if ($terisi < $d->kuota) {
                $p->update([
                    'pembimbing_id' => $pembimbing->id,
                    'status' => 'disetujui',
                ]);
            }
            return [
                'id' => (int) $p->id,
                'pembimbing_id' => (int) $p->pembimbing_id,
                'status' => $p->status,
            ];
        });

        $penempatan->update(['pembimbing_id' => null, 'status' => 'diajukan']);

        // 2. Uji versi Raw SQL (START TRANSACTION / SELECT FOR UPDATE / UPDATE / COMMIT)
        DB::beginTransaction();
        try {
            $pRow = DB::selectOne('SELECT * FROM penempatans WHERE id = ? FOR UPDATE', [$penempatan->id]);
            $dRow = DB::selectOne('SELECT * FROM dudis WHERE id = ? FOR UPDATE', [$pRow->dudi_id]);
            $terisiRow = DB::selectOne(
                'SELECT COUNT(*) AS terisi FROM penempatans WHERE dudi_id = ? AND status = ?',
                [$dRow->id, 'disetujui']
            );
            if ((int) $terisiRow->terisi < (int) $dRow->kuota) {
                DB::update(
                    'UPDATE penempatans SET pembimbing_id = ?, status = ?, updated_at = ? WHERE id = ?',
                    [$pembimbing->id, 'disetujui', now()->format('Y-m-d H:i:s'), $pRow->id]
                );
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $pAkhir = DB::selectOne('SELECT id, pembimbing_id, status FROM penempatans WHERE id = ?', [$penempatan->id]);
        $hasilRaw = [
            'id' => (int) $pAkhir->id,
            'pembimbing_id' => (int) $pAkhir->pembimbing_id,
            'status' => $pAkhir->status,
        ];

        // Bersihkan baris uji sementara agar database kembali seperti semula
        $penempatan->delete();

        return [$hasilOrm, $hasilRaw];
    }

    private function cetakHasil(int $nomor, string $judul, int $jumlahOrm, int $jumlahRaw, bool $sama): void
    {
        $label = $sama ? 'SAMA' : 'BEDA';
        $this->line(sprintf(
            'Proses %d: %s | ORM: %d baris | Raw SQL: %d baris | Status: %s',
            $nomor,
            $judul,
            $jumlahOrm,
            $jumlahRaw,
            $label
        ));
    }
}
