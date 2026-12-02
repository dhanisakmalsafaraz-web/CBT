# Konversi ORM Laravel ke Query SQL Mentah

Proyek: **Logbook PKL** (SMK Wikrama Bogor)
Nama / Rombel: ........................................

---

## Proses 1: ORM tanpa relasi (satu tabel)

**Lokasi file dan method:** `app/Http/Controllers/HomeController.php`, method `index`

**Kode ORM**

```php
$daftarMitra = Dudi::where('aktif', true)
    ->when($kota, fn ($query) => $query->where('kota', $kota))
    ->orderBy($sort, $arah)
    ->get(['id', 'nama', 'bidang', 'kota', 'kuota']);
```

**Query SQL mentah**

```sql
SELECT id, nama, bidang, kota, kuota
FROM dudis
WHERE aktif = ? AND kota = ?
ORDER BY nama ASC;
```

**Implementasi di Laravel**

```php
$daftarMitra = DB::select(
    'SELECT id, nama, bidang, kota, kuota
     FROM dudis
     WHERE aktif = ? AND kota = ?
     ORDER BY nama ASC',
    [1, $kota]
);
```

**Penjelasan:** Query ini hanya membaca satu tabel `dudis` tanpa memanggil relasi apa pun, menyaring mitra yang aktif pada kota tertentu memakai parameter binding `?`, lalu mengurutkan kolom yang sudah di-whitelist.

---

## Proses 2: ORM dengan relasi (`penempatans` JOIN 5 tabel)

**Lokasi file dan method:** `app/Http/Controllers/Admin/PenempatanController.php`, method `index`

**Kode ORM**

```php
$penempatans = Penempatan::query()
    ->with(['siswa.user', 'siswa.jurusan', 'dudi'])
    ->where('status', $statusPenempatan)
    ->orderBy('created_at', 'desc')
    ->orderBy('id', 'asc')
    ->get();
```

**Query SQL mentah**

```sql
SELECT penempatans.id,
       siswas.nis,
       users.name AS nama_siswa,
       jurusans.kode AS kode_jurusan,
       dudis.nama AS nama_dudi,
       penempatans.status
FROM penempatans
INNER JOIN siswas ON siswas.id = penempatans.siswa_id
INNER JOIN users ON users.id = siswas.user_id
INNER JOIN jurusans ON jurusans.id = siswas.jurusan_id
INNER JOIN dudis ON dudis.id = penempatans.dudi_id
WHERE penempatans.status = ?
ORDER BY penempatans.created_at DESC, penempatans.id ASC;
```

**Implementasi di Laravel**

```php
$penempatans = DB::select(
    'SELECT penempatans.id, siswas.nis, users.name AS nama_siswa,
            jurusans.kode AS kode_jurusan, dudis.nama AS nama_dudi, penempatans.status
     FROM penempatans
     INNER JOIN siswas ON siswas.id = penempatans.siswa_id
     INNER JOIN users ON users.id = siswas.user_id
     INNER JOIN jurusans ON jurusans.id = siswas.jurusan_id
     INNER JOIN dudis ON dudis.id = penempatans.dudi_id
     WHERE penempatans.status = ?
     ORDER BY penempatans.created_at DESC, penempatans.id ASC',
    [$statusPenempatan]
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Eloquent `with()` menjalankan beberapa query terpisah per relasi, sedangkan versi SQL mentah menggabungkannya dengan `INNER JOIN` pada `siswas.id = penempatans.siswa_id`, `users.id = siswas.user_id`, `jurusans.id = siswas.jurusan_id`, dan `dudis.id = penempatans.dudi_id`.

---

## Proses 3: ORM dengan relasi (`absensis` JOIN 4 tabel)

**Lokasi file dan method:** `app/Http/Controllers/Admin/AbsensiController.php`, method `index`

**Kode ORM**

```php
$absensis = Absensi::query()
    ->with(['penempatan.siswa.user'])
    ->where('status', $statusAbsen)
    ->orderBy('tanggal', 'desc')
    ->orderBy('id', 'asc')
    ->get();
```

**Query SQL mentah**

```sql
SELECT absensis.id,
       absensis.tanggal,
       siswas.nis,
       users.name AS nama_siswa,
       absensis.status,
       absensis.metode
FROM absensis
INNER JOIN penempatans ON penempatans.id = absensis.penempatan_id
INNER JOIN siswas ON siswas.id = penempatans.siswa_id
INNER JOIN users ON users.id = siswas.user_id
WHERE absensis.status = ?
ORDER BY absensis.tanggal DESC, absensis.id ASC;
```

**Implementasi di Laravel**

```php
$absensis = DB::select(
    'SELECT absensis.id, absensis.tanggal, siswas.nis,
            users.name AS nama_siswa, absensis.status, absensis.metode
     FROM absensis
     INNER JOIN penempatans ON penempatans.id = absensis.penempatan_id
     INNER JOIN siswas ON siswas.id = penempatans.siswa_id
     INNER JOIN users ON users.id = siswas.user_id
     WHERE absensis.status = ?
     ORDER BY absensis.tanggal DESC, absensis.id ASC',
    [$statusAbsen]
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Relasi bertingkat dari `absensis` menuju nama dan NIS siswa dipecah Eloquent menjadi empat query, sementara SQL mentah menyatukannya memakai `INNER JOIN` pada `penempatans.id = absensis.penempatan_id`, `siswas.id = penempatans.siswa_id`, dan `users.id = siswas.user_id`.

---

## Proses 4: ORM dengan database transaction

**Lokasi file dan method:** `app/Http/Controllers/Admin/PenempatanController.php`, method `setujui`

**Kode ORM**

```php
DB::transaction(function () use ($data, $penempatan) {
    $penempatanTerkunci = Penempatan::whereKey($penempatan->id)->lockForUpdate()->firstOrFail();
    $dudi = Dudi::whereKey($penempatanTerkunci->dudi_id)->lockForUpdate()->firstOrFail();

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
    ]);

    Penempatan::where('siswa_id', $penempatanTerkunci->siswa_id)
        ->where('id', '!=', $penempatanTerkunci->id)
        ->where('status', 'diajukan')
        ->update([
            'status' => 'ditolak',
            'catatan' => 'Ditutup otomatis karena penempatan lain telah disetujui.',
        ]);
});
```

**Query SQL mentah**

```sql
START TRANSACTION;

SELECT * FROM penempatans WHERE id = ? FOR UPDATE;
SELECT * FROM dudis WHERE id = ? FOR UPDATE;

SELECT COUNT(*) AS terisi
FROM penempatans
WHERE dudi_id = ? AND status = ?;

UPDATE penempatans
SET pembimbing_id = ?,
    tanggal_mulai = ?,
    tanggal_selesai = ?,
    status = ?,
    updated_at = ?
WHERE id = ?;

UPDATE penempatans
SET status = ?,
    catatan = ?,
    updated_at = ?
WHERE siswa_id = ? AND id <> ? AND status = ?;

COMMIT;
-- Jika kuota sudah penuh atau terjadi kegagalan di tengah proses:
ROLLBACK;
```

**Penjelasan (urutan operasi dalam transaction):** Transaksi mengunci baris `penempatans` dan `dudis` memakai `FOR UPDATE`, menghitung jumlah penempatan disetujui agar tidak melebihi kuota, memperbarui status penempatan menjadi `disetujui`, dan menutup pengajuan lain milik siswa yang sama sebelum `COMMIT` (atau `ROLLBACK` jika gagal).

---

## Proses 5: ORM agregasi dan operasi kompleks (`GROUP BY` dan `HAVING`)

**Lokasi file dan method:** `app/Http/Controllers/Admin/DashboardController.php`, method `index`

**Kode ORM**

```php
$statistikAktivitasDudi = Dudi::query()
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
    ->get();
```

**Query SQL mentah**

```sql
SELECT dudis.id,
       dudis.nama,
       COUNT(DISTINCT jurnals.id) AS total_jurnal,
       COUNT(DISTINCT absensis.id) AS total_hadir
FROM dudis
INNER JOIN penempatans ON penempatans.dudi_id = dudis.id
LEFT JOIN jurnals ON jurnals.penempatan_id = penempatans.id AND jurnals.status = ?
LEFT JOIN absensis ON absensis.penempatan_id = penempatans.id AND absensis.status = ?
WHERE dudis.aktif = ?
GROUP BY dudis.id, dudis.nama
HAVING COUNT(DISTINCT jurnals.id) >= ?
ORDER BY total_jurnal DESC, dudis.id ASC;
```

**Implementasi di Laravel**

```php
$statistikAktivitasDudi = DB::select(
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
);
```

**Penjelasan (fungsi agregat dan kolom GROUP BY / HAVING):** Query ini menghitung jumlah jurnal disetujui dan kehadiran memakai `COUNT(DISTINCT ...)`, mengelompokkan hasil berdasarkan `dudis.id` dan `dudis.nama` lewat `GROUP BY`, serta menyaring hanya DUDI dengan minimal satu jurnal terverifikasi menggunakan `HAVING`.

---

## Hasil Uji Perintah `php artisan uji:raw-sql`

```text
=== UJI PERBANDINGAN ORM VS RAW SQL (LOGBOOK PKL) ===

Proses 1: Daftar DUDI aktif di Bogor (tanpa relasi) | ORM: 8 baris | Raw SQL: 8 baris | Status: SAMA
Proses 2: Daftar penempatan disetujui (JOIN 5 tabel) | ORM: 15 baris | Raw SQL: 15 baris | Status: SAMA
Proses 3: Rekap absensi hadir per siswa (JOIN 4 tabel) | ORM: 375 baris | Raw SQL: 375 baris | Status: SAMA
Proses 4: Transaksi setujui penempatan (lockForUpdate / FOR UPDATE) | ORM: 1 baris | Raw SQL: 1 baris | Status: SAMA
Proses 5: Statistik jurnal & hadir per DUDI (GROUP BY + HAVING) | ORM: 13 baris | Raw SQL: 13 baris | Status: SAMA

Kesimpulan: Semua 5 proses menghasilkan data SAMA.
```
