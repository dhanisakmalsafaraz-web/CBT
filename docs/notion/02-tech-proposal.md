# 02. Tech Proposal (DFD, ERD, dan Data Type)

## Arsitektur Teknis

- **Backend**: Laravel 13 (`laravel/framework` v13.44.1), PHP 8.3.24, MySQL 8.0.30 (`logbook_pkl`).
- **Frontend**: Blade template engine, plain CSS dengan CSS custom properties (`resources/css/base.css`, `resources/css/komponen.css`), Vite 8, `animejs` v4.5.0, `lucide`, `chart.js`, `datatables.net` v3.1.6 (tanpa jQuery), `html5-qrcode`.
- **Export & QR Server**: `barryvdh/laravel-dompdf`, `maatwebsite/excel`, `simplesoftwareio/simple-qrcode`.

## Data Flow Diagram (DFD)

Sumber diagram lengkap tersimpan di [dfd.mmd](file:///c:/Users/Pongo/OneDrive/Documents/CBTWITHDANIS/docs/diagram/dfd.mmd).

- **DFD Level 0**: Memetakan tiga entitas luar (`Siswa`, `Guru Pembimbing`, `Admin Hubin`) yang berinteraksi dengan `0.0 Sistem Informasi Logbook PKL`.
- **DFD Level 1**: Memecah sistem menjadi enam proses utama (`1.0 Autentikasi & Registrasi`, `2.0 Manajemen Master Data`, `3.0 Pengajuan & Persetujuan PKL`, `4.0 Absensi QR & Izin`, `5.0 Jurnal Harian & Verifikasi`, `6.0 Kunjungan, Penilaian & Laporan`) yang terhubung ke enam kelompok datastore (`D1` sampai `D6`).

## Entity Relationship Diagram (ERD)

Sumber diagram Mermaid tersimpan di [erd.mmd](file:///c:/Users/Pongo/OneDrive/Documents/CBTWITHDANIS/docs/diagram/erd.mmd). Sistem terdiri dari 11 tabel utama yang saling berelasi melalui foreign key dengan aturan `restrictOnDelete` pada data master (`jurusans`, `dudis`, `pembimbings` untuk riwayat penilaian/kunjungan) dan `cascadeOnDelete` pada data turunan.

## Data Type (Sesuai Migration Laravel)

### 1. Tabel `users` (`0001_01_01_000000_create_users_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas unik pengguna |
| `name` | `varchar` | 255 | - | Nama lengkap pengguna |
| `email` | `varchar` | 255 | UK | Email login unik |
| `email_verified_at` | `timestamp` | nullable | - | Waktu verifikasi email |
| `password` | `varchar` | 255 | - | Hash kata sandi |
| `role` | `enum` | `'admin','pembimbing','siswa'` | IDX | Hak akses peran (default `'siswa'`) |
| `no_hp` | `varchar` | 20, nullable | - | Nomor telepon pengguna |
| `remember_token` | `varchar` | 100, nullable | - | Token sesi ingat saya |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 2. Tabel `jurusans` (`2026_11_30_000001_create_jurusans_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas unik jurusan |
| `kode` | `varchar` | 10 | UK | Kode singkatan jurusan (PPLG, DKV, dll.) |
| `nama` | `varchar` | 100 | - | Nama lengkap kompetensi keahlian |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 3. Tabel `siswas` (`2026_11_30_000002_create_siswas_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas unik siswa |
| `user_id` | `bigint unsigned` | - | FK, UK | Mengacu ke `users.id` (`cascadeOnDelete`) |
| `jurusan_id` | `bigint unsigned` | - | FK | Mengacu ke `jurusans.id` (`restrictOnDelete`) |
| `nis` | `varchar` | 20 | UK | Nomor Induk Siswa |
| `kelas` | `varchar` | 20 | IDX | Rombongan belajar (contoh `XI PPLG-1`) |
| `angkatan` | `smallint unsigned` | - | - | Tahun masuk angkatan |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 4. Tabel `pembimbings` (`2026_11_30_000003_create_pembimbings_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas unik pembimbing |
| `user_id` | `bigint unsigned` | - | FK, UK | Mengacu ke `users.id` (`cascadeOnDelete`) |
| `nip` | `varchar` | 30, nullable | UK | Nomor Induk Pegawai |
| `bidang` | `varchar` | 100, nullable | - | Bidang keahlian pendampingan |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 5. Tabel `dudis` (`2026_11_30_000004_create_dudis_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas unik mitra DUDI |
| `nama` | `varchar` | 150 | IDX | Nama perusahaan atau instansi |
| `bidang` | `varchar` | 100 | - | Bidang usaha DUDI |
| `alamat` | `text` | - | - | Alamat lokasi praktik |
| `kota` | `varchar` | 80 | IDX | Kota atau kabupaten |
| `kontak_person` | `varchar` | 100 | - | Nama pembimbing/PIC industri |
| `no_telp` | `varchar` | 25 | - | Nomor telepon DUDI |
| `email` | `varchar` | 150, nullable | - | Email kontak DUDI |
| `jurusan_id` | `bigint unsigned` | - | FK | Mengacu ke `jurusans.id` (`restrictOnDelete`) |
| `kuota` | `int unsigned` | - | - | Kapasitas maksimal siswa |
| `aktif` | `tinyint(1)` | boolean default `1` | IDX | Status menerima penempatan |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 6. Tabel `penempatans` (`2026_11_30_000005_create_penempatans_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas penempatan PKL |
| `siswa_id` | `bigint unsigned` | - | FK, IDX | Mengacu ke `siswas.id` (`cascadeOnDelete`) |
| `dudi_id` | `bigint unsigned` | - | FK, IDX | Mengacu ke `dudis.id` (`restrictOnDelete`) |
| `pembimbing_id` | `bigint unsigned` | nullable | FK | Mengacu ke `pembimbings.id` (`nullOnDelete`) |
| `tanggal_mulai` | `date` | - | - | Tanggal awal periode PKL |
| `tanggal_selesai` | `date` | - | - | Tanggal akhir periode PKL |
| `status` | `enum` | `'diajukan','disetujui','ditolak','selesai'` | IDX | Status penempatan (index gabungan dengan `siswa_id` dan `dudi_id`) |
| `catatan` | `text` | nullable | - | Catatan pengajuan atau alasan penolakan |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 7. Tabel `absensis` (`2026_11_30_000006_create_absensis_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas catatan absensi |
| `penempatan_id` | `bigint unsigned` | - | FK, UK | Mengacu ke `penempatans.id` (`cascadeOnDelete`), unique bersama `tanggal` |
| `tanggal` | `date` | - | IDX, UK | Tanggal absensi |
| `jam_masuk` | `time` | nullable | - | Waktu scan QR masuk |
| `jam_pulang` | `time` | nullable | - | Waktu scan QR pulang |
| `status` | `enum` | `'hadir','izin','sakit'` | IDX | Status kehadiran |
| `metode` | `enum` | `'qr','form'` | - | Cara pencatatan absen |
| `keterangan` | `text` | nullable | - | Alasan izin atau sakit |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 8. Tabel `jurnals` (`2026_11_30_000007_create_jurnals_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas jurnal harian |
| `penempatan_id` | `bigint unsigned` | - | FK, UK | Mengacu ke `penempatans.id` (`cascadeOnDelete`), unique bersama `tanggal` |
| `tanggal` | `date` | - | IDX, UK | Tanggal kegiatan |
| `kegiatan` | `text` | - | - | Uraian pekerjaan harian |
| `kendala` | `text` | nullable | - | Kendala teknis saat praktik |
| `status` | `enum` | `'draft','diajukan','disetujui','revisi'` | IDX | Status alur jurnal |
| `catatan_pembimbing` | `text` | nullable | - | Masukan atau arahan revisi |
| `diverifikasi_pada` | `timestamp` | nullable | - | Waktu persetujuan pembimbing |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 9. Tabel `penilaians` (`2026_11_30_000008_create_penilaians_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas penilaian akhir |
| `penempatan_id` | `bigint unsigned` | - | FK, UK | Mengacu ke `penempatans.id` (`cascadeOnDelete`) |
| `pembimbing_id` | `bigint unsigned` | - | FK | Mengacu ke `pembimbings.id` (`restrictOnDelete`) |
| `nilai_disiplin` | `tinyint unsigned` | 0-100 | - | Skor kedisiplinan |
| `nilai_kompetensi` | `tinyint unsigned` | 0-100 | - | Skor kompetensi keahlian |
| `nilai_komunikasi` | `tinyint unsigned` | 0-100 | - | Skor komunikasi kerja |
| `nilai_tanggung_jawab` | `tinyint unsigned` | 0-100 | - | Skor tanggung jawab |
| `nilai_akhir` | `decimal` | (5,2) | - | Rata-rata empat aspek nilai |
| `predikat` | `enum` | `'A','B','C','D'` | - | Huruf mutu akhir |
| `catatan` | `text` | nullable | - | Evaluasi akhir pembimbing |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 10. Tabel `qr_absensis` (`2026_11_30_000009_create_qr_absensis_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas QR harian |
| `dudi_id` | `bigint unsigned` | - | FK, UK | Mengacu ke `dudis.id` (`cascadeOnDelete`), unique bersama `tanggal` |
| `tanggal` | `date` | - | IDX, UK | Tanggal berlaku QR |
| `token` | `varchar` | 64 | UK | Token acak harian |
| `berlaku_sampai` | `datetime` | - | - | Batas akhir masa berlaku token |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |

### 11. Tabel `kunjungans` (`2026_11_30_000010_create_kunjungans_table.php`)
| Kolom | Tipe | Panjang / Nilai | Key | Keterangan |
|---|---|---|---|---|
| `id` | `bigint unsigned` | auto increment | PK | Identitas catatan kunjungan |
| `penempatan_id` | `bigint unsigned` | - | FK | Mengacu ke `penempatans.id` (`cascadeOnDelete`) |
| `pembimbing_id` | `bigint unsigned` | - | FK | Mengacu ke `pembimbings.id` (`restrictOnDelete`) |
| `tanggal` | `date` | - | IDX | Tanggal kunjungan ke DUDI |
| `catatan` | `text` | - | - | Hasil pemantauan lapangan |
| `tindak_lanjut` | `text` | nullable | - | Rencana perbaikan atau arahan |
| `created_at`, `updated_at` | `timestamp` | nullable | - | Waktu buat dan ubah |
