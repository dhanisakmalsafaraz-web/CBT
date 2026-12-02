# Changelog Proyek Logbook PKL

Catatan perubahan per tahap pengerjaan aplikasi **Logbook PKL** untuk **SMK Wikrama Bogor**.

---

## [2026-11-30] Tahap 1 — Setup Proyek & Referensi
- Membuat proyek Laravel (`laravel/laravel` v13.44.1) pada PHP 8.3.24 di direktori workspace `CBTWITHDANIS`.
- Mengonfigurasi `.env` dan `config/app.php`: `APP_NAME="Logbook PKL"`, `SCHOOL_NAME="SMK Wikrama Bogor"`, `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta`, serta koneksi MySQL `logbook_pkl` (`DB_PORT=3308` sesuai port instance MySQL Laragon lokal yang sedang berjalan; catatan kendala: koneksi awal port `3306` ditolak karena `mysqld` lokal berjalan pada port `3308`).
- Memasang package Composer yang diizinkan: `barryvdh/laravel-dompdf` (^3.1), `maatwebsite/excel` (^4.0), `simplesoftwareio/simple-qrcode` (^4.2), serta `laravel/boost` (--dev sesuai `AGENTS.md` bawaan repositori).
- Memasang package npm: `html5-qrcode` (^2.3.8), `chart.js` (^4.6.2), `datatables.net` (^3.1.6, build ESM bebas jQuery), `datatables.net-dt` (^3.1.6), `animejs` (^4.5.0), `lucide` (^1.84.0).
- Menghapus konfigurasi Tailwind dari `vite.config.js` agar styling murni memakai plain CSS (`resources/css/base.css` dan `resources/css/komponen.css`).
- Menyalin file referensi ke `docs/referensi/` dan menyiapkan struktur `docs/diagram/`, `docs/notion/`, `docs/manual-book/`, `docs/orm-ke-sql/`, `docs/presentasi/`.
- Catatan penyesuaian terhadap lampiran guru:
  - Lampiran `SOAL PENILAIAN SUMATIF TENGAH SEMESTER` menekankan Home Page, Register/Seeder, Login, Middleware, CRUD Data Master tanpa relasi (`jurusans`), serta struktur Dokumentasi Produk (Highlight, Background, Problem Statement, Objective, Tech Proposal DFD/ERD/Data Type, User & Data Flow, Stories/Data Source/Form Validation, UI/UX). Semua poin tersebut dijamin ada dan diprioritaskan.
  - `datatables.net` yang terpasang adalah versi `3.1.6` (ESM bebas jQuery secara bawaan), menggantikan penyebutan versi 2 agar sesuai arahan memakai build tanpa jQuery.

## [2026-11-30] Tahap 2 — Database, Model, dan Seeder
- Memperbarui migrasi `0001_01_01_000000_create_users_table.php` dengan kolom `role` dan `no_hp`, serta membuat 10 migrasi baru untuk tabel `jurusans`, `siswas`, `pembimbings`, `dudis`, `penempatans`, `absensis`, `jurnals`, `penilaians`, `qr_absensis`, dan `kunjungans`.
- Membuat 11 model Eloquent (`User`, `Jurusan`, `Siswa`, `Pembimbing`, `Dudi`, `Penempatan`, `Absensi`, `Jurnal`, `Penilaian`, `QrAbsensi`, `Kunjungan`) lengkap dengan relasi `hasOne`, `hasMany`, dan `belongsTo`.
- Membuat 6 seeder modular (`JurusanSeeder`, `PenggunaDanPembimbingSeeder`, `DudiSeeder`, `SiswaSeeder`, `PenempatanSeeder`, `AktivitasPklSeeder`) yang dipanggil oleh `DatabaseSeeder`.
- Verifikasi `php artisan migrate:fresh --seed` berhasil tanpa error (`users`: 35, `jurusans`: 7, `siswas`: 28, `pembimbings`: 6, `dudis`: 14, `penempatans`: 26, `absensis`: 384, `jurnals`: 375, `penilaians`: 4, `qr_absensis`: 27, `kunjungans`: 10).

## [2026-11-30] Tahap 3 — Auth, Middleware, Design System, dan Layout
- Membuat `RoleMiddleware` (`role`) dan `PastikanPenempatanAktif` (`penempatan.aktif`) lalu mendaftarkannya di `bootstrap/app.php`. Penyesuaian kecil: `penempatan.aktif` menerima parameter status opsional agar halaman nilai tetap dapat diakses saat penempatan berstatus `selesai`.
- Membuat `AuthController` untuk proses login (`Auth::attempt`), register siswa (transaksi `users` + `siswas`), dan logout secara manual.
- Menyusun design system plain CSS di `resources/css/base.css` dan `resources/css/komponen.css` dengan palet "Tenang dan Presisi", tipografi `Young Serif`, `Hanken Grotesk`, dan `JetBrains Mono`, tabel responsif bertumpuk di mobile, modal hapus bersama, dan flash bar.
- Menyiapkan `resources/js/app.js` (Lucide, DataTables 3.1.6, Chart.js, Html5Qrcode) dan `resources/js/animasi.js` (anime.js v4.5.0), serta memastikan `npm run build` berjalan sukses.
- Membuat layout `publik.blade.php`, `auth.blade.php`, `panel.blade.php` dan komponen Blade (`flash`, `status`, `empty-state`, `sort-header`, `modal-hapus`, pagination kustom).

## [2026-11-30] Tahap 4 & 5 — Controller, View, Export, Grafik, DataTables, dan Animasi
- Mengimplementasikan `HomeController` serta halaman awal (`home.blade.php`), `login.blade.php`, dan `register.blade.php`.
- Mengimplementasikan seluruh controller & view **Admin** (`DashboardController`, `JurusanController`, `DudiController` + QR harian `qr.blade.php`, `SiswaController`, `PembimbingController`, `PenempatanController` dengan transaksi `lockForUpdate`, `AbsensiController`, `JurnalController`, `PenilaianController`, `ExportController`).
- Mengimplementasikan seluruh controller & view **Pembimbing** (`DashboardController`, `SiswaController`, `JurnalController`, `KunjunganController`, `PenilaianController` dengan transaksi update status selesai, `ExportController`).
- Mengimplementasikan seluruh controller & view **Siswa** (`DashboardController`, `PenempatanController` dengan transaksi `lockForUpdate`, `AbsenController` dengan pemindai QR + batas 1 jam pulang + izin/sakit, `JurnalController`, `NilaiController`).
- Memasang `AbsensiExport` Excel (`maatwebsite/excel`), `pdf/laporan-jurnal.blade.php` (`barryvdh/laravel-dompdf`), Chart.js di dashboard Admin (3 grafik) dan Pembimbing (2 grafik), DataTables v3 pada tabel master, serta animasi `animejs` v4.5.0 di `resources/js/animasi.js`.

## [2026-11-30] Tahap 6 — Pengujian dan Perbaikan UI Bagian I
- Menjalankan 10 feature test PHPUnit (`92` asersi) mencakup Home, Register transaksi, Auth, proteksi middleware `role` dan `penempatan.aktif`, CRUD master `jurusans`, whitelist sorting, alur penuh PKL, kasus batas kuota DUDI penuh & QR salah/kedaluwarsa, serta validasi output Excel dan PDF: seluruh test lolos.
- Menjalankan verifikasi Playwright pada viewport `1280`, `768`, dan `375` serta mode `prefers-reduced-motion: reduce`.
- Menemukan dan memperbaiki empat detail tampilan dari pemeriksaan screenshot langsung:
  1. Memperbaiki teks bergaris bawah pada judul hero (`sampai nilai`) agar tanda titik tidak turun sendiri dan menghilangkan horizontal overflow 13px di layar `375px`.
  2. Menyembunyikan tautan anchor sekunder navbar di layar mobile agar header `375px` tetap satu baris rapi.
  3. Mengganti label status absensi hari ini yang belum tercatat dari "Draf" menjadi "Belum absen" dan menyembunyikan kontainer `#pembaca-qr:empty` saat kamera belum aktif.
  4. Menyembunyikan legend dataset tunggal pada grafik batang dashboard pembimbing agar lebih ringkas.
- Memeriksa kode di `app/`, `database/`, `routes/`, dan `resources/js/` untuk memastikan tidak ada docblock atau komentar bergaya AI.

## [2026-11-30] Tahap 7 — Dokumentasi, Konversi Raw SQL, Manual Book, dan Presentasi
- Membuat command `php artisan uji:raw-sql` (`app/Console/Commands/UjiRawSql.php`) dan menambahkan agregasi statistik DUDI (`GROUP BY` + `HAVING`) di `Admin\DashboardController@index`; hasil uji kelima proses menunjukkan seluruhnya `SAMA`.
- Menyusun hasil konversi ORM ke SQL mentah beserta penjelasan dan hasil uji di `docs/orm-ke-sql/konversi-orm-ke-sql.md` serta `docs/orm-ke-sql/Konversi_ORM_ke_SQL_Logbook_PKL.docx`.
- Membuat diagram Mermaid di `docs/diagram/`: `erd.mmd`, `dfd.mmd`, `flowchart.mmd`, dan `user-flow.mmd`.
- Menyusun draf dokumentasi produk lengkap untuk Notion di `docs/notion/` (`01-ringkasan-produk.md` sampai `05-desain-ui-ux.md`) karena URL salinan Notion pengguna masih placeholder (`ISI_URL_SALINAN_NOTION_DI_SINI`), sehingga tidak ada halaman Notion yang diubah.
- Mengambil 21 screenshot antarmuka langsung memakai Playwright, membubuhkan anotasi kotak merah serta lingkaran biru bernomor lewat Pillow, dan menghasilkan `docs/manual-book/manual-book.md` serta `docs/manual-book/Manual_Book_Logbook_PKL.docx` berfooter `"Manual Book Website Logbook PKL – SMK Wikrama Bogor 2026"`.
- Menyusun bahan presentasi di `docs/presentasi/`: `skenario-demo.md`, `peta-kode.md`, dan `penjelasan-transaksi-dan-qa.md` (berisi 4 penjelasan transaksi, 22 tanya-jawab, dan daftar persiapan siswa).
