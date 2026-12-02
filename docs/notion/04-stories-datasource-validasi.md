# 04. User Stories, Data Source, dan Form Validation

## A. User Stories dan Kriteria Penerimaan

1. **Registrasi Siswa**
   - Sebagai calon peserta PKL, saya ingin mendaftar akun siswa mandiri di `/register` supaya bisa mengajukan tempat PKL.
   - Kriteria penerimaan: Akun tersimpan sekaligus di `users` dan `siswas` melalui transaksi; NIS atau email duplikat ditolak dengan pesan error di bawah input; pengguna otomatis masuk ke `/siswa`.
2. **Pengajuan Penempatan dengan Batas Kuota**
   - Sebagai siswa tanpa penempatan aktif, saya ingin mengajukan satu DUDI yang sesuai jurusan saya di `/siswa/penempatan` supaya usulan saya diproses Hubin.
   - Kriteria penerimaan: Siswa hanya melihat DUDI aktif sesuai jurusannya; pengajuan ke DUDI penuh ditolak dalam transaksi `lockForUpdate`; siswa tidak bisa memiliki lebih dari satu penempatan berstatus `diajukan` atau `disetujui`.
3. **Persetujuan Penempatan oleh Admin**
   - Sebagai admin Hubin, saya ingin menyetujui atau menolak pengajuan siswa di `/admin/penempatans` supaya siswa mendapatkan pembimbing dan jadwal resmi.
   - Kriteria penerimaan: Saat disetujui, DUDI dikunci terlebih dahulu untuk memastikan kuota tidak terlampaui, `pembimbing_id` wajib terisi, dan pengajuan `diajukan` lain milik siswa yang sama otomatis ditutup.
4. **Cetak dan Scan QR Absensi Harian**
   - Sebagai admin, saya ingin menampilkan dan mencetak QR harian tiap DUDI di `/admin/dudis/{dudi}/qr`, dan sebagai siswa saya ingin memindai QR itu di `/siswa/absen` supaya kehadiran saya tercatat sah.
   - Kriteria penerimaan: Token dibuat satu kali per DUDI per hari (`firstOrCreate`); token DUDI lain atau token kemarin ditolak; scan pertama mengisi `jam_masuk`; scan kedua hanya diterima minimal 60 menit setelah `jam_masuk` untuk mengisi `jam_pulang`.
5. **Pengisian dan Verifikasi Jurnal Harian**
   - Sebagai siswa, saya ingin menulis dan mengajukan jurnal kegiatan harian di `/siswa/jurnals`, dan sebagai guru pembimbing saya ingin menyetujui atau meminta revisi di `/pembimbing/jurnals` supaya progres kerja siswa terpantau.
   - Kriteria penerimaan: Satu penempatan hanya boleh memiliki satu jurnal per tanggal; jurnal berstatus `diajukan` atau `disetujui` tidak bisa diubah siswa; pembimbing yang bukan pembimbing siswa terkait mendapat `403`.
6. **Kunjungan, Penilaian Akhir, dan Export Laporan**
   - Sebagai guru pembimbing, saya ingin mencatat kunjungan di `/pembimbing/kunjungans` dan mengisi nilai akhir di `/pembimbing/penilaians/{penempatan}` supaya siswa memperoleh nilai serta predikat resmi dan laporan PDF dapat dicetak.
   - Kriteria penerimaan: Rata-rata empat nilai dihitung otomatis (`A` >= 90, `B` >= 80, `C` >= 70, lainnya `D`), status penempatan berubah menjadi `selesai` dalam satu transaksi, siswa tetap bisa membuka `/siswa/nilai`, dan export `.pdf` serta `.xlsx` menghasilkan file valid.

## B. Data Source per Halaman

| Rute / Halaman | Controller & Method | Tabel / Model Sumber Data |
|---|---|---|
| `/` (Home) | `HomeController@index` | `siswas`, `dudis`, `jurnals` (+ `penempatans`, `users`), `jurusans` |
| `/admin` | `Admin\DashboardController@index` | `siswas`, `dudis`, `penempatans`, `jurnals`, `absensis`, `jurusans` |
| `/admin/jurusans` | `Admin\JurusanController@index` | `jurusans` (dengan hitungan `siswas` dan `dudis`) |
| `/admin/dudis` | `Admin\DudiController@index` | `dudis`, `jurusans`, `penempatans` |
| `/admin/dudis/{dudi}/qr` | `Admin\DudiController@qr` | `dudis`, `qr_absensis` |
| `/admin/siswas` | `Admin\SiswaController@index` | `siswas`, `users`, `jurusans`, `penempatans`, `dudis` |
| `/admin/pembimbings` | `Admin\PembimbingController@index` | `pembimbings`, `users`, `penempatans` |
| `/admin/penempatans` | `Admin\PenempatanController@index` | `penempatans`, `siswas`, `users`, `jurusans`, `dudis`, `pembimbings` |
| `/admin/absensis` | `Admin\AbsensiController@index` | `absensis`, `penempatans`, `siswas`, `users`, `dudis`, `jurusans` |
| `/admin/jurnals` | `Admin\JurnalController@index` | `jurnals`, `penempatans`, `siswas`, `users`, `dudis`, `jurusans` |
| `/admin/penilaians` | `Admin\PenilaianController@index` | `penilaians`, `penempatans`, `siswas`, `dudis`, `pembimbings` |
| `/pembimbing` | `Pembimbing\DashboardController@index` | `penempatans`, `jurnals`, `absensis`, `kunjungans` |
| `/pembimbing/siswa` | `Pembimbing\SiswaController@index` | `penempatans`, `siswas`, `dudis`, `penilaians`, `absensis`, `jurnals` |
| `/pembimbing/jurnals` | `Pembimbing\JurnalController@index` | `jurnals`, `penempatans`, `siswas`, `dudis` |
| `/pembimbing/kunjungans` | `Pembimbing\KunjunganController@index` | `kunjungans`, `penempatans`, `siswas`, `dudis` |
| `/siswa` | `Siswa\DashboardController@index` | `siswas`, `penempatans`, `dudis`, `absensis`, `jurnals` |
| `/siswa/penempatan` | `Siswa\PenempatanController@index` | `penempatans`, `dudis`, `jurusans` |
| `/siswa/absen` | `Siswa\AbsenController@index` | `penempatans`, `absensis`, `qr_absensis` |
| `/siswa/jurnals` | `Siswa\JurnalController@index` | `jurnals`, `penempatans` |
| `/siswa/nilai` | `Siswa\NilaiController@index` | `penempatans`, `penilaians`, `dudis`, `pembimbings` |

## C. Form Validation

| Form & Endpoint | Aturan Validasi di Controller |
|---|---|
| Login (`POST /login`) | `email`: required, email; `password`: required, string |
| Register Siswa (`POST /register`) | `name`: required, string, max:255; `email`: required, email, unique:users,email; `no_hp`: nullable, max:20; `nis`: required, max:20, unique:siswas,nis; `kelas`: required, max:20; `jurusan_id`: required, exists:jurusans,id; `angkatan`: required, integer, min:2020, max:2035; `password`: required, min:8, confirmed |
| Jurusan (`POST /admin/jurusans`, `PUT .../jurusans/{jurusan}`) | `kode`: required, string, max:10, unique:jurusans,kode (abaikan id saat update); `nama`: required, string, max:100 |
| DUDI (`POST /admin/dudis`, `PUT .../dudis/{dudi}`) | `nama`: required, max:150; `bidang`: required, max:100; `alamat`: required; `kota`: required, max:80; `kontak_person`: required, max:100; `no_telp`: required, max:25; `email`: nullable, email, max:150; `jurusan_id`: required, exists:jurusans,id; `kuota`: required, integer, min:1, max:50; `aktif`: nullable, boolean |
| Setujui Penempatan (`POST /admin/penempatans/{id}/setujui`) | `pembimbing_id`: required, exists:pembimbings,id; `tanggal_mulai`: required, date; `tanggal_selesai`: required, date, after_or_equal:tanggal_mulai; `catatan`: nullable, max:500 |
| Tolak Penempatan (`POST /admin/penempatans/{id}/tolak`) | `catatan`: required, string, max:500 |
| Ajukan Penempatan Siswa (`POST /siswa/penempatan`) | `dudi_id`: required, exists:dudis,id; `tanggal_mulai`: required, date; `tanggal_selesai`: required, date, after_or_equal:tanggal_mulai; `catatan`: nullable, max:500 |
| Scan QR (`POST /siswa/absen/scan`) | `token`: required, string (+ verifikasi cocok `dudi_id`, tanggal hari ini, dan `berlaku_sampai`) |
| Izin / Sakit (`POST /siswa/absen/izin`) | `status`: required, in:izin,sakit; `keterangan`: required, string, min:5, max:500 |
| Jurnal Harian (`POST /siswa/jurnals`, `PUT .../jurnals/{jurnal}`) | `tanggal`: required, date, before_or_equal:today (+ cek unik per `penempatan_id`); `kegiatan`: required, string, min:10; `kendala`: nullable, string; `aksi`: required, in:draft,diajukan |
| Verifikasi Jurnal (`POST /pembimbing/jurnals/{id}/verifikasi`) | `aksi`: required, in:disetujui,revisi; `catatan_pembimbing`: required_if:aksi,revisi, nullable, max:500 |
| Kunjungan (`POST /pembimbing/kunjungans`) | `penempatan_id`: required, exists:penempatans,id; `tanggal`: required, date, before_or_equal:today; `catatan`: required, min:10; `tindak_lanjut`: nullable |
| Penilaian Akhir (`POST /pembimbing/penilaians/{penempatan}`) | `nilai_disiplin`, `nilai_kompetensi`, `nilai_komunikasi`, `nilai_tanggung_jawab`: required, integer, min:0, max:100; `catatan`: nullable, max:500 |
