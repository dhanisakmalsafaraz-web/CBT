# PROMPT SEKALIGUS: LOGBOOK PKL (SMK Wikrama Bogor)

Kamu adalah engineer Laravel senior sekaligus desainer antarmuka. Kerjakan semua isi file ini dari awal sampai akhir dalam satu sesi: Bagian I membangun website, Bagian II membuat dokumentasi dan bahan presentasi. Jangan berhenti untuk bertanya kecuali ada hal yang benar-benar memblokir (misalnya file referensi tidak ada). Kalau ada keputusan kecil yang belum diatur di sini, putuskan sendiri yang paling sederhana, lalu catat di `docs/CHANGELOG.md`.

Pengguna adalah siswa SMK yang harus menjelaskan kodenya sendiri ke guru. Jadi semua keputusan teknis harus berpihak ke kode yang sederhana, lurus, dan gampang dijelaskan.

---

## 0. Cara kerja

1. Baca semua lampiran dulu: soal praktik guru (.docx), Manual Book contoh (.pdf), format tugas konversi ORM ke SQL (.docx). Kalau ada konflik antara file ini dan lampiran, lampiran guru yang menang. Catat konfliknya di `docs/CHANGELOG.md`.
2. Kerjakan berurutan sesuai bagian 12. Setelah tiap tahap, jalankan pengecekan singkat (bagian 13) sebelum lanjut.
3. Setiap tahap selesai, tambahkan satu entri ke `docs/CHANGELOG.md` (tanggal, apa yang dikerjakan, file yang berubah). Isi hanya hal yang benar-benar terjadi, termasuk bug nyata yang ketemu dan cara memperbaikinya.
4. Kalau sesi terhenti dan pengguna mengetik "lanjutkan dari terakhir", baca `docs/CHANGELOG.md` lalu lanjutkan dari tahap terakhir yang belum selesai.
5. Jangan pernah pura-pura sudah mengerjakan sesuatu. Kalau sebuah bagian gagal atau dilewati, tulis jujur di laporan akhir.

---

## 1. Konteks proyek

- Nama aplikasi: **Logbook PKL**. Simpan di `.env` sebagai `APP_NAME="Logbook PKL"`, supaya gampang diganti.
- Sekolah: **SMK Wikrama Bogor**. Tulis persis begitu di UI, footer, judul halaman, PDF, Excel, dan seeder. Simpan di `.env` sebagai `SCHOOL_NAME="SMK Wikrama Bogor"` dan baca lewat `config('app.school_name')`, jangan ditulis berulang di banyak file.
- Tujuan: sistem monitoring Praktik Kerja Lapangan (PKL/Prakerin). Siswa mengajukan tempat PKL ke DUDI (dunia usaha dan dunia industri), absen harian lewat scan QR, mengisi jurnal kegiatan, dan dinilai. Guru pembimbing memverifikasi jurnal, mencatat kunjungan, dan memberi nilai. Admin (Hubin) mengelola data master, menyetujui penempatan, dan memantau semuanya.
- Jurusan: **PPLG, DKV, TJKT, MPLB, KLN, PMN, HTL**.
  - PPLG: Pengembangan Perangkat Lunak dan Gim
  - DKV: Desain Komunikasi Visual
  - TJKT: Teknik Jaringan Komputer dan Telekomunikasi
  - MPLB: Manajemen Perkantoran dan Layanan Bisnis
  - KLN: Kuliner
  - PMN: Pemasaran
  - HTL: Perhotelan

---

## 2. Syarat guru (wajib lolos semuanya)

Jadikan ini checklist. Di akhir sesi, tampilkan checklist ini dengan status nyata dan bukti (nama file atau route).

| # | Syarat | Cara memenuhinya di proyek ini |
|---|--------|-------------------------------|
| 1 | Minimal 6 tabel | 11 tabel (bagian 4) |
| 2 | Login (register opsional) | Login manual, register khusus siswa |
| 3 | Multi-role + middleware | `admin`, `pembimbing`, `siswa`, middleware `role` dan `penempatan.aktif` |
| 4 | CRUD data master | `jurusans` dan `dudis` (CRUD penuh) |
| 5 | ORM: CRUD, filter, sorting | Semua list punya filter dan sorting lewat Eloquent |
| 6 | Relasi antar tabel | hasMany, belongsTo, hasOne, ada di semua model |
| 7 | Transaksi antar tabel | 4 transaksi (bagian 7) |
| 8 | Export PDF/Excel | PDF laporan jurnal siswa, Excel rekap absensi |
| 9 | Package tambahan (QR/DataTables/Chart) | Ketiganya dipakai: QR absen, DataTables di tabel admin, Chart.js di dashboard |

Poin tambahan dari soal praktik sekolah, kerjakan juga: **halaman Home**, **Register + Seeder**, **Login**, **Middleware**, **CRUD master tanpa relasi** (`jurusans`).

---

## 3. Stack dan aturan kode

**Stack**
- PHP 8.3 atau lebih baru, Laravel versi stabil terbaru (cek dengan `composer create-project laravel/laravel`), MySQL.
- Vite untuk aset. CSS ditulis sendiri (plain CSS dengan custom properties), tanpa Tailwind dan tanpa Bootstrap.
- Blade untuk tampilan, ditambah sedikit JavaScript biasa.

**Package yang BOLEH dipakai (hanya ini)**
- `barryvdh/laravel-dompdf` (export PDF)
- `maatwebsite/excel` (export Excel)
- `simplesoftwareio/simple-qrcode` (membuat QR di server)
- `html5-qrcode` lewat npm (scan QR pakai kamera di browser)
- `chart.js` (grafik dashboard)
- `datatables.net` versi 2 (tabel admin; pakai build tanpa jQuery kalau tersedia, cek dokumentasi resminya)
- `animejs` v4 (animasi)
- `lucide` (ikon)

**Package yang DILARANG**: Breeze, Jetstream, Fortify, Livewire, Inertia, Filament, Spatie permission, dan sejenisnya. Auth, role, dan validasi ditulis manual supaya mudah dijelaskan.

**Gaya kode Laravel (penting)**
- Login, register, logout ditulis manual di `AuthController` pakai `Auth::attempt`.
- Validasi langsung di controller dengan `$request->validate([...])`, bukan Form Request.
- Tidak ada Service class, Repository, Action class, Policy, atau Trait buatan sendiri. Controller langsung memakai model Eloquent.
- Satu resource, satu controller. Nama method standar: `index, create, store, show, edit, update, destroy`.
- Nama tabel, kolom, route, dan variabel pakai bahasa Indonesia yang konsisten (`penempatans`, `tanggal_mulai`). Nama class mengikuti konvensi Laravel.
- Filter dan sorting ditulis sederhana di controller. Kolom sorting wajib di-whitelist (array kolom yang diizinkan), jangan pernah memasukkan input pengguna langsung ke `orderBy`.
- Query dengan Eloquent. Pakai eager loading (`with`) untuk menghindari N+1.

**Komentar kode**
- Satu baris, singkat, gaya catatan pribadi. Contoh yang benar:
  - `// route ini untuk diarahkan ke dashboard siswa, ada di file routes/web.php`
  - `// cek kuota dudi dulu sebelum simpan`
- Dilarang: docblock panjang (`/** ... */`), komentar `@param`/`@return`, komentar yang menjelaskan hal yang sudah jelas dari kodenya, dan komentar bernada AI ("Here we...", "This method handles...").
- Komentar hanya di tempat yang membantu: route, query penting, transaksi, whitelist sorting.

---

## 4. Database (11 tabel)

Semua tabel pakai `id` auto increment dan `timestamps()`, kecuali disebut lain. Foreign key pakai `constrained()` dengan aturan hapus yang masuk akal (`restrictOnDelete` untuk master, `cascadeOnDelete` untuk data turunan). Buat index untuk kolom yang sering difilter.

1. **users**: `name`, `email` (unique), `password`, `role` enum(`admin`,`pembimbing`,`siswa`), `no_hp` nullable.
2. **jurusans** (master): `kode` (unique), `nama`.
3. **siswas**: `user_id` (unique, FK users), `jurusan_id` (FK), `nis` (unique), `kelas`, `angkatan`.
4. **pembimbings**: `user_id` (unique, FK users), `nip` nullable, `bidang` nullable.
5. **dudis** (master): `nama`, `bidang`, `alamat`, `kota`, `kontak_person`, `no_telp`, `email` nullable, `jurusan_id` (FK, jurusan yang dibuka), `kuota` (unsigned int), `aktif` boolean default true.
6. **penempatans**: `siswa_id` (FK), `dudi_id` (FK), `pembimbing_id` nullable (FK pembimbings), `tanggal_mulai`, `tanggal_selesai`, `status` enum(`diajukan`,`disetujui`,`ditolak`,`selesai`), `catatan` nullable.
7. **absensis**: `penempatan_id` (FK), `tanggal`, `jam_masuk` nullable, `jam_pulang` nullable, `status` enum(`hadir`,`izin`,`sakit`), `metode` enum(`qr`,`form`), `keterangan` nullable. Unique gabungan (`penempatan_id`, `tanggal`).
8. **jurnals**: `penempatan_id` (FK), `tanggal`, `kegiatan` text, `kendala` text nullable, `status` enum(`draft`,`diajukan`,`disetujui`,`revisi`), `catatan_pembimbing` nullable, `diverifikasi_pada` nullable. Unique gabungan (`penempatan_id`, `tanggal`).
9. **penilaians**: `penempatan_id` (unique, FK), `pembimbing_id` (FK), `nilai_disiplin`, `nilai_kompetensi`, `nilai_komunikasi`, `nilai_tanggung_jawab` (semua 0 sampai 100), `nilai_akhir` (rata-rata, dihitung di controller), `predikat` (A/B/C/D), `catatan` nullable.
10. **qr_absensis**: `dudi_id` (FK), `tanggal`, `token` (unique, string acak panjang), `berlaku_sampai` datetime. Unique gabungan (`dudi_id`, `tanggal`).
11. **kunjungans**: `penempatan_id` (FK), `pembimbing_id` (FK), `tanggal`, `catatan` text, `tindak_lanjut` text nullable.

**Relasi utama**
- User hasOne Siswa atau Pembimbing. Jurusan hasMany Siswa dan Dudi.
- Siswa hasMany Penempatan. Dudi hasMany Penempatan. Pembimbing hasMany Penempatan.
- Penempatan hasMany Absensi, Jurnal, Kunjungan dan hasOne Penilaian.
- Dudi hasMany QrAbsensi.

Buat juga ERD versi Mermaid di `docs/` (lihat Bagian II).

---

## 5. Role, middleware, dan route

**Middleware** (daftarkan alias di `bootstrap/app.php`, file middleware di `app/Http/Middleware/`)
- `role:admin,pembimbing` : cek `auth()->user()->role`, kalau tidak cocok `abort(403)`.
- `penempatan.aktif` : khusus siswa. Cek siswa punya penempatan berstatus `disetujui`. Kalau belum, redirect ke halaman penempatan dengan pesan singkat. Dipakai di absen, jurnal, dan nilai.

**Route** (semua di `routes/web.php`, dikelompokkan per role, beri komentar satu baris di tiap grup)

Publik
- `GET /` Home
- `GET /login`, `POST /login`, `POST /logout`
- `GET /register`, `POST /register` (hanya membuat akun siswa)

Admin (`role:admin`, prefix `/admin`)
- `GET /admin` dashboard
- Resource `jurusans`, `dudis`, `siswas`, `pembimbings`
- `GET /admin/dudis/{dudi}/qr` tampilkan QR hari ini untuk DUDI
- `GET /admin/penempatans`, `POST /admin/penempatans/{penempatan}/setujui`, `POST .../tolak`
- `GET /admin/absensis` monitoring absensi (filter + sorting)
- `GET /admin/jurnals` pantau jurnal (read-only)
- `GET /admin/penilaians` rekap nilai
- `GET /admin/export/absensi` (Excel), `GET /admin/export/jurnal/{siswa}` (PDF)

Pembimbing (`role:pembimbing`, prefix `/pembimbing`)
- `GET /pembimbing` dashboard
- `GET /pembimbing/siswa` daftar siswa bimbingan
- `GET /pembimbing/jurnals`, `POST /pembimbing/jurnals/{jurnal}/verifikasi` (setujui atau revisi + catatan)
- Resource `kunjungans`
- `GET/POST /pembimbing/penilaians/{penempatan}` isi nilai
- `GET /pembimbing/export/jurnal/{siswa}` PDF

Siswa (`role:siswa`, prefix `/siswa`)
- `GET /siswa` dashboard
- `GET /siswa/penempatan`, `POST /siswa/penempatan` (ajukan DUDI)
- Dengan `penempatan.aktif`:
  - `GET /siswa/absen`, `POST /siswa/absen/scan`, `POST /siswa/absen/izin`
  - Resource `jurnals` (hanya milik sendiri)
  - `GET /siswa/nilai`

Cek kepemilikan data di controller dengan cara sederhana: ambil data lewat relasi milik user yang login, atau `abort(403)` kalau bukan miliknya.

---

## 6. Fitur per role

**Home (publik)**: halaman pembuka yang menjelaskan aplikasi, tiga langkah alur (Absen QR, Jurnal, Penilaian), statistik singkat dari database (jumlah siswa PKL, DUDI mitra, jurnal tercatat), daftar DUDI mitra, tombol Masuk dan Daftar. Detail visual di bagian 10.

**Register**: hanya siswa. Field: nama, email, password, konfirmasi, NIS, kelas, jurusan, angkatan. Simpan `users` + `siswas` dalam satu transaksi.

**Admin**
- Dashboard: kartu angka (siswa, DUDI, penempatan berjalan, jurnal menunggu verifikasi), grafik kehadiran 14 hari terakhir, grafik jumlah siswa per DUDI, grafik penempatan per jurusan.
- CRUD jurusan dan DUDI dengan filter (pencarian, jurusan, status aktif) dan sorting.
- CRUD siswa dan pembimbing.
- Penempatan: daftar pengajuan, tombol setujui (pilih pembimbing + tanggal mulai dan selesai) dan tolak (dengan catatan).
- Halaman QR DUDI: tampilkan QR hari ini, tombol cetak. Token dibuat otomatis kalau belum ada untuk hari itu (`firstOrCreate`).
- Monitoring absensi dan jurnal dengan filter tanggal, DUDI, jurusan, status.
- Export Excel rekap absensi, export PDF laporan jurnal per siswa.

**Pembimbing**
- Dashboard: siswa bimbingan, jurnal menunggu verifikasi, kunjungan terakhir.
- Verifikasi jurnal: setujui, atau minta revisi dengan catatan.
- Kunjungan: CRUD catatan kunjungan ke DUDI.
- Penilaian: input empat aspek nilai. `nilai_akhir` dihitung rata-rata. Predikat: A (90 ke atas), B (80 ke atas), C (70 ke atas), selain itu D.
- Export PDF laporan jurnal siswa bimbingan.

**Siswa**
- Penempatan: lihat DUDI yang membuka jurusannya dengan sisa kuota, lalu ajukan. Satu siswa hanya boleh punya satu penempatan berstatus `diajukan` atau `disetujui`.
- Absen: tombol buka kamera, scan QR milik DUDI tempat dia ditempatkan. Scan pertama hari itu mencatat `jam_masuk`, scan berikutnya (minimal 1 jam setelah masuk) mencatat `jam_pulang`. Token harus cocok dengan DUDI siswa dan tanggal hari ini. Ada juga form izin atau sakit.
- Jurnal: CRUD jurnal harian. Hanya bisa diedit saat `draft` atau `revisi`. Tombol Ajukan mengubah status jadi `diajukan`. Satu jurnal per hari.
- Nilai: lihat nilai akhir kalau sudah diisi.
- Dashboard: progres hari PKL, kehadiran bulan ini, status jurnal terbaru.

---

## 7. Transaksi, filter, sorting

**Transaksi** (`DB::transaction`, beri komentar satu baris di tiap transaksi)
1. **Register siswa**: insert `users` + `siswas`.
2. **Ajukan penempatan**: kunci baris DUDI dengan `lockForUpdate()`, hitung penempatan `diajukan` dan `disetujui` untuk DUDI itu, tolak kalau sudah penuh, lalu insert `penempatans`.
3. **Setujui penempatan**: kunci DUDI, cek kuota lagi, update penempatan (status, pembimbing, tanggal), lalu pastikan tidak ada pengajuan lain milik siswa yang sama yang masih `diajukan`.
4. **Simpan penilaian**: insert `penilaians` lalu ubah status penempatan jadi `selesai`.

Tangani error dengan `try/catch` sederhana, tampilkan pesan gagal yang manusiawi, jangan tampilkan stack trace ke pengguna.

**Filter dan sorting** (minimal di: DUDI, siswa, penempatan, absensi, jurnal)
- Filter lewat query string (`?q=&jurusan=&status=`), dibaca di controller dengan `when(...)`.
- Sorting lewat `?sort=nama&arah=asc`, kolom di-whitelist, arah hanya `asc` atau `desc`.
- Pagination `paginate(10)->withQueryString()`.
- Kepala kolom bisa diklik untuk mengurutkan, dan ada penanda arah.

---

## 8. Export dan package

- **PDF (dompdf)**: laporan jurnal per siswa. Isi: kop `SCHOOL_NAME`, identitas siswa, DUDI, periode, tabel jurnal per tanggal, rekap kehadiran, nilai bila ada, kolom tanda tangan pembimbing. Font PDF cukup aman (DejaVu Sans) supaya tidak error.
- **Excel (maatwebsite/excel)**: rekap absensi dengan filter yang sedang aktif. Judul sheet dan nama file mengandung tanggal.
- **QR (simple-qrcode + html5-qrcode)**: server membuat QR dari token harian, browser siswa memindainya lalu mengirim token ke `POST /siswa/absen/scan`.
- **DataTables**: dipakai di tabel master admin untuk pencarian instan dan tampilan rapi. Tabel utama yang memakai filter dan sorting server-side (bagian 7) tetap memakai query Eloquent, jangan dicampur dua-duanya di tabel yang sama.
- **Chart.js**: tiga grafik di dashboard admin, dua di dashboard pembimbing. Data dikirim dari controller lewat variabel Blade, bukan fetch ke API terpisah.

---

## 9. Seeder (`php artisan migrate:fresh --seed` harus langsung jalan)

Pakai seeder biasa (`DatabaseSeeder` memanggil seeder per tabel). Tanggal pakai Carbon relatif terhadap hari ini supaya data selalu terasa baru.

- `jurusans`: 7 jurusan di bagian 1 (kolom `kode` diisi singkatan, `nama` nama lengkap).
- `users` demo (semua password `admin12345`):
  - `admin@logbook.test` (admin)
  - `guru@logbook.test` (pembimbing)
  - `siswa@logbook.test` (siswa, sudah punya penempatan disetujui)
- 6 pembimbing dengan nama Indonesia realistis (contoh: Sri Rahayu S.Kom, Hendra Gunawan S.Pd, Dewi Anggraini S.Sn, Agus Setiawan S.T., Lilis Suryani S.Pd, Yusuf Hidayat M.Pd).
- 14 DUDI fiktif dengan nama masuk akal dan tersebar di semua jurusan (misalnya perusahaan software, studio desain, penyedia jaringan, kantor administrasi, restoran, toko dan agensi pemasaran, hotel di Bogor dan sekitarnya). Jangan memakai nama perusahaan asli. Kuota 2 sampai 6.
- 28 siswa dengan nama Indonesia realistis, tersebar di semua jurusan, NIS dan kelas yang konsisten.
- Penempatan: campuran status (`diajukan`, `disetujui`, `ditolak`, `selesai`), dengan siswa disetujui diletakkan di DUDI yang sesuai jurusannya.
- Absensi dan jurnal untuk 20 hari kerja terakhir bagi siswa yang disetujui. Isi kegiatan jurnal harus sesuai bidang DUDI dan jurusan (siswa PPLG menulis soal membuat fitur dan memperbaiki bug, siswa KLN menulis soal persiapan bahan dan penyajian, dan seterusnya). Variasikan status jurnal.
- Beberapa penilaian untuk penempatan yang sudah `selesai`.
- QR hari ini untuk semua DUDI aktif.

---

## 10. Desain UI: "Tenang dan Presisi"

**Konsep**: antarmuka kerja yang tenang, rapi, dan elegan. Kesan seperti buku catatan kerja kelas atas: kertas hangat, tinta gelap, garis tipis, tipografi yang tegas, satu warna aksen. Bukan dashboard SaaS generik. Keindahannya datang dari ritme, jarak, dan tipografi, bukan dari dekorasi.

**Warna** (definisikan sebagai CSS custom properties di `resources/css/base.css`, solid semua, tanpa gradasi)

| Token | Nilai | Pakai untuk |
|-------|-------|-------------|
| `--kertas` | `#F6F3EC` | latar halaman |
| `--permukaan` | `#FFFFFF` | panel, tabel, form |
| `--tinta` | `#15181C` | teks utama |
| `--tinta-redup` | `#626870` | teks sekunder |
| `--garis` | `#E2DDD1` | garis pemisah 1px |
| `--aksen` | `#1F5A47` | tombol utama, tautan, elemen aktif (hijau tua) |
| `--aksen-lembut` | `#E3EEE8` | latar aktif/hover halus |
| `--sinyal` | `#C8461B` | peringatan, tolak, hapus (terakota) |
| `--sinyal-lembut` | `#F7E4DB` | latar pesan error |
| `--emas` | `#B7862B` | status menunggu |

Aturan warna: aksen dipakai hemat (tombol utama, tautan, indikator aktif). Status ditandai titik kecil berwarna + teks, bukan pil warna-warni besar. Tidak boleh ada gradasi, glow, atau bayangan berwarna.

**Tipografi** (Google Fonts, muat lewat `<link>` dengan `display=swap`, beri fallback `system-ui`/`serif`/`monospace`)
- Judul besar: **Young Serif**. Hanya untuk judul halaman, hero, dan angka statistik besar.
- Teks dan UI: **Hanken Grotesk** (400, 500, 600).
- Angka tabel, kode, NIS, tanggal, label kecil: **JetBrains Mono** (400, 500), ukuran kecil, `font-variant-numeric: tabular-nums`.
- Dilarang: Inter, Roboto, Poppins, Space Grotesk, dan font default sistem sebagai font utama.
- Skala ukuran: 12 / 14 / 16 / 20 / 28 / 44 / 72 px. Hero boleh memakai `clamp()` sampai 88px. Tinggi baris teks 1.55, judul 1.05 sampai 1.15, `letter-spacing` judul sedikit rapat (-0.01em).

**Bentuk dan jarak**
- Skala jarak berbasis 4px (4, 8, 12, 16, 24, 32, 48, 72, 112).
- Radius kecil: 6px untuk input dan tombol, 10px untuk panel. Tidak ada kartu sangat bulat, tidak ada pil di mana-mana.
- Pemisah utama berupa garis 1px `--garis`, bukan bayangan. Bayangan hanya untuk dropdown dan modal (satu bayangan netral, tipis).
- Konten dibatasi lebar maksimal 1200px (Home) dan 1360px (panel kerja). Banyak ruang kosong, jangan padat.

**Komponen**
- **Tombol**: utama (latar `--aksen`, teks putih), sekunder (garis 1px, latar transparan), bahaya (teks `--sinyal`, garis `--sinyal`). Tinggi 40px, hover mengubah warna saja, fokus punya ring 2px aksen yang jelas.
- **Input**: label di atas (bukan placeholder sebagai label), garis 1px, fokus mengganti warna garis ke aksen. Pesan error muncul di bawah field dengan warna `--sinyal`.
- **Tabel**: tanpa garis vertikal, garis horizontal tipis, baris 52px, kepala kolom huruf kecil mono kapital 12px, angka rata kanan, hover baris memakai `--aksen-lembut`. Di mobile, tabel menjadi daftar bertumpuk, bukan scroll horizontal yang memotong data.
- **Status**: titik 8px berwarna + teks (hadir hijau aksen, menunggu emas, ditolak/alfa sinyal, selesai tinta redup).
- **Empty state**: kalimat singkat yang manusiawi dan satu tombol aksi. Tanpa ilustrasi generik.
- **Notifikasi** (flash): bar tipis di atas konten, hilang otomatis, bukan toast bertumpuk dengan ikon besar.
- **Modal konfirmasi hapus**: satu modal kecil yang dipakai bersama, teks jelas menyebut data yang akan dihapus.
- **Ikon**: Lucide, stroke 1.5, ukuran 18px. Dilarang emoji sebagai ikon.

**Layout panel kerja (admin, pembimbing, siswa)**
- Sidebar kiri 232px, latar `--kertas` dengan garis kanan 1px. Berisi wordmark "Logbook PKL" (Young Serif), menu dengan ikon + teks, dan blok profil di bawah. Item aktif: latar `--aksen-lembut` dan garis aksen 2px di kiri.
- Di mobile, sidebar jadi bar bawah dengan 4 sampai 5 menu utama, sisanya di menu "Lainnya".
- Bagian atas halaman: judul serif besar, satu kalimat deskripsi redup, tombol aksi di kanan. Di bawahnya baris filter, lalu tabel.
- Dashboard: baris angka statistik (angka Young Serif besar, label mono kecil, dipisah garis vertikal tipis, bukan kartu berbayangan), lalu grafik dalam panel putih bergaris tipis. Warna grafik: aksen, tinta, emas, sinyal, tanpa gradasi dan tanpa area berisi.

**Halaman Home** (ini wajah pertama, buat dengan perhatian penuh)
1. **Navbar**: wordmark di kiri, tautan (Cara Kerja, Mitra, Masuk), tombol "Daftar" di kanan. Tipis, garis bawah 1px, tidak melayang.
2. **Hero**: dua kolom. Kiri: label mono kecil "SMK Wikrama Bogor · Prakerin 2026", judul serif sangat besar (contoh: "Catat setiap hari kerja, dari absen sampai nilai."), satu paragraf pendek, dua tombol. Kanan: panel "Log hari ini" yang meniru lembar catatan bergaris: lima baris entri (jam mono, nama siswa, kegiatan singkat, titik status) yang muncul berurutan dengan animasi. Datanya diambil dari seeder (entri jurnal terbaru yang disetujui), bukan hardcode.
3. **Strip statistik**: tiga angka besar (siswa PKL, DUDI mitra, jurnal tercatat) dengan count-up, dipisah garis tipis.
4. **Cara Kerja**: tiga baris besar bernomor (01 Absen QR, 02 Jurnal harian, 03 Penilaian). Tiap baris: nomor mono, judul serif, deskripsi satu kalimat, dan garis tipis di bawah. Bukan tiga kartu sejajar.
5. **Mitra**: daftar nama DUDI dari database dalam teks besar yang berjalan pelan (marquee teks), dipisah titik tengah. Tanpa logo palsu.
6. **Per jurusan**: tujuh baris tabel-gaya editorial (kode mono, nama lengkap, jumlah DUDI yang membuka) yang bisa di-hover.
7. **Footer**: latar tinta gelap, teks krem, wordmark besar, nama sekolah, tahun. Sederhana.

**Halaman Login dan Register**: dua kolom. Kiri blok tinta gelap dengan kutipan singkat dan teks besar serif. Kanan form bersih di atas `--kertas`. Tidak ada kartu mengambang dengan bayangan.

**Daftar larangan (ciri AI slop, jangan dilakukan)**
- Gradasi ungu, biru ke ungu, atau gradasi apa pun. Efek glassmorphism, glow, blur dekoratif, bentuk blob.
- Tiga kartu fitur sejajar dengan ikon dalam lingkaran. Hero dengan mockup dashboard palsu mengambang.
- Font Inter atau Roboto, judul semua huruf kapital berlebihan, emoji di judul dan tombol.
- Teks klise ("Revolusi", "Seamless", "Tingkatkan produktivitas Anda", "Solusi terbaik"). Tulis salinan UI yang spesifik dan sehari-hari.
- Lorem ipsum, nama "John Doe", angka bulat palsu (100%, 1000+). Semua data berasal dari seeder.
- Semua elemen rata tengah, jarak seragam monoton, dan sudut sangat bulat di semua komponen.

**Salinan teks UI**: bahasa Indonesia yang natural, pendek, dan langsung. Contoh tombol: "Simpan jurnal", "Ajukan ke pembimbing", "Scan QR sekarang". Pesan error menyebut masalahnya, bukan "Terjadi kesalahan".

**Responsif dan aksesibilitas**: uji di lebar 375, 768, dan 1280. Kontras teks minimal 4.5:1. Semua elemen interaktif bisa diakses keyboard dengan fokus terlihat. Target sentuh minimal 44px di mobile. Tombol scan QR harus nyaman dipakai satu tangan.

---

## 11. Animasi (anime.js v4)

Pasang `animejs` lewat npm dan impor modular. **Sintaks v4 berbeda dari v3.** Sebelum menulis kode animasi, baca dokumentasi resmi anime.js v4 dan cocokkan nama fungsi yang dipakai (misalnya `animate`, `createTimeline`, `stagger`, `onScroll`, `splitText`/`text.split` bisa berbeda antar versi minor). Jangan memakai gaya `anime({...})` dari v3. Kalau ada fungsi yang ternyata tidak ada di versi terpasang, ganti dengan yang setara dan catat di `docs/CHANGELOG.md`.

Kebutuhan, semuanya halus dan bertujuan:
1. **Hero Home**: judul muncul per baris (naik dari bawah dengan `clip`/translate, bukan per huruf yang berisik), lalu paragraf dan tombol, lalu panel "Log hari ini" yang barisnya masuk berurutan dengan jeda 90ms.
2. **Count-up** angka statistik saat terlihat di layar.
3. **Scroll reveal** pada bagian "Cara Kerja" dan "Per jurusan": naik 16px + memudar, sekali saja.
4. **Garis bawah SVG** yang tergambar di bawah satu kata kunci pada judul hero.
5. **Panel kerja**: baris tabel muncul dengan stagger sangat singkat saat halaman dibuka (maksimal 12 baris pertama), dan grafik Chart.js memakai animasi bawaannya saja.
6. **Mikro-interaksi**: tombol dan item menu cukup transisi CSS, jangan pakai anime.js untuk hal sekecil itu.

Aturan: durasi 300 sampai 700ms, easing lembut (`outExpo` atau `outQuart`). Semua animasi mati total jika `prefers-reduced-motion: reduce` aktif (elemen langsung tampil di posisi akhir). Konten tidak boleh tersembunyi kalau JavaScript gagal dimuat. Tulis animasi di satu file `resources/js/animasi.js` supaya gampang dijelaskan.

---

## 12. Urutan kerja

1. Setup proyek: `composer create-project`, `.env` (MySQL, `APP_NAME`, `SCHOOL_NAME`, locale `id`), `npm install` semua package, struktur folder `docs/` dan `docs/referensi/`, `docs/CHANGELOG.md`.
2. Migration + model + relasi untuk 11 tabel, jalankan `migrate`.
3. Seeder lengkap, jalankan `migrate:fresh --seed`.
4. Auth manual (login, register, logout) + middleware `role` dan `penempatan.aktif`.
5. Design system: `base.css`, `komponen.css`, layout Blade (publik dan panel), komponen Blade kecil (tombol, input, status, modal).
6. Home, Login, Register (poin tambahan soal praktik).
7. Admin: CRUD jurusan dan DUDI lebih dulu, lalu siswa, pembimbing, penempatan, QR DUDI, monitoring.
8. Siswa: penempatan, absen QR, jurnal, nilai.
9. Pembimbing: verifikasi jurnal, kunjungan, penilaian.
10. Dashboard + Chart.js, DataTables di tabel master.
11. Export PDF dan Excel.
12. Animasi (`animasi.js`) dan penyempurnaan tampilan.
13. Pengecekan menyeluruh (bagian 13).
14. Lanjut ke Bagian II.

Urutan ini sengaja mendahulukan poin yang dinilai guru.

---

## 13. Pengecekan sendiri (wajib sebelum lanjut ke Bagian II)

- `php artisan migrate:fresh --seed` berhasil tanpa error. `php artisan route:list` tidak ada route rusak.
- Login ketiga akun demo, pastikan tiap role hanya bisa mengakses area miliknya (coba buka URL admin sebagai siswa, harus 403).
- Jalankan alur lengkap lewat browser: siswa ajukan penempatan, admin setujui, siswa scan QR (atau simulasikan token), siswa isi dan ajukan jurnal, pembimbing verifikasi, pembimbing isi nilai.
- Uji dua kasus batas: kuota DUDI penuh, dan scan QR dengan token milik DUDI lain atau token kemarin.
- Filter dan sorting bekerja, dan mencoba `?sort=` dengan kolom sembarang tidak membuat error atau celah.
- Export PDF dan Excel menghasilkan file yang bisa dibuka.
- Tampilan di 375, 768, dan 1280 tidak pecah. Tidak ada teks terpotong, tidak ada scroll horizontal pada halaman.
- Animasi berjalan, dan mati saat reduced-motion aktif.
- Tidak ada komentar panjang, docblock, atau komentar bergaya AI di kode. Hapus kalau ada.
- Tampilkan checklist bagian 2 dengan status nyata.

---

# BAGIAN II: DOKUMENTASI DAN BAHAN PRESENTASI

Kerjakan setelah Bagian I lolos pengecekan. Semua isi harus berasal dari proyek yang nyata (nama file, tabel, route, kolom yang benar-benar ada), bukan teks umum.

## 14. Dokumentasi rekayasa perangkat lunak di Notion

Template dari guru: https://wiggly-library-a46.notion.site/Project-Board-4078bd4335498032872fe599c720e26d

- **URL salinan Notion milik pengguna (satu-satunya yang boleh diedit):** `ISI_URL_SALINAN_NOTION_DI_SINI`
  - Hanya baca dan tulis halaman dengan URL itu beserta sub-halamannya. Jangan menyentuh halaman Notion lain, termasuk halaman yang kebetulan bisa diakses lewat MCP.
  - Sebelum menulis apa pun ke Notion, cari halaman salinan itu dulu dan sebutkan judul serta URL-nya di chat. Kalau URL di atas masih berisi tulisan `ISI_URL...`, atau halaman itu tidak ditemukan, jangan menulis ke Notion. Pakai jalur "belum tersambung" di bawah.
  - Jangan memakai link template guru di atas sebagai tujuan tulis. Itu hanya referensi.
- Halaman template guru itu publik dan butuh JavaScript, jadi tidak bisa dibaca langsung. Pengguna harus sudah menduplikatnya ke workspace sendiri dan menyambungkan Notion lewat MCP. Cek apakah tool Notion tersedia.
- **Kalau Notion tersambung**: baca struktur template salinan pengguna, lalu isi tanpa mengubah struktur dan nama bagiannya. Isi mencakup yang diminta template (misalnya deskripsi proyek, tujuan, fitur, user stories, ERD, DFD, flowchart, tabel database dan tipe data, desain UI, progres). Dokumen wajib diperbarui berkala selama coding, jadi setiap tahap di bagian 12 selesai, perbarui halaman Notion yang terkait.
- **Kalau Notion belum tersambung**: jangan menebak struktur template. Tetap catat semuanya ke `docs/CHANGELOG.md` dan simpan draf isi dalam folder `docs/notion/` per bagian (Markdown), lalu laporkan di akhir bahwa Notion belum terisi dan apa yang perlu pengguna lakukan.
- Diagram dibuat dalam **Mermaid** dan disimpan juga sebagai file di `docs/diagram/`: ERD (11 tabel dengan kolom dan tipe data), DFD level 0 dan level 1, flowchart (login, ajukan penempatan, absen QR, jurnal sampai verifikasi, penilaian), dan user flow per role.
- User stories untuk tiap fitur utama dengan format "Sebagai [role], saya ingin [aksi] supaya [tujuan]", disertai kriteria penerimaan yang bisa diuji.
- Tabel data type: semua tabel, kolom, tipe, panjang, key, dan keterangan, sama persis dengan migration.

## 15. Panduan pengguna (Manual Book)

Dibuat setelah aplikasi selesai. Ikuti struktur contoh Manual Book dari guru: sampul, kata pengantar, daftar isi, deskripsi aplikasi, level user (admin, pembimbing, siswa), flowchart, lalu interface per fitur (Register, Login, Logout, lalu fitur tiap role).

- Screenshot diambil otomatis dari aplikasi yang berjalan memakai skrip (Playwright atau Puppeteer, boleh dipasang sebagai dev dependency khusus dokumentasi).
- Setiap screenshot diberi kotak merah dan lingkaran biru bernomor lewat skrip, nomornya cocok dengan nomor di teks penjelasan di bawahnya.
- Footer tiap halaman: "Manual Book Website Logbook PKL – SMK Wikrama Bogor 2026".
- Jangan menyalin teks dari contoh. Contoh masih mengandung sisa proyek lain. Tulis semua teks dari aplikasi ini.
- Keluaran: `docs/manual-book/manual-book.md` dan `docs/manual-book/Manual_Book_Logbook_PKL.docx`.

## 16. Konversi ORM ke raw SQL

Ikuti file "Format Tugas Konversi ORM Laravel ke Query SQL Mentah" dari guru. Aturan dari template:

- **Tepat 5 proses**, dengan komposisi: 1 tanpa relasi, 2 berelasi (wajib `JOIN`), 1 transaction atau trigger (wajib `START TRANSACTION`, `COMMIT`, `ROLLBACK`), 1 agregasi (`COUNT`/`GROUP BY`/`HAVING`).
- Semua query memakai parameter binding (`?`). Dilarang menyambung variabel ke string SQL.
- Query mentah harus benar-benar dijalankan di proyek dan hasilnya sama dengan versi ORM.

Proses yang dipilih dari proyek ini:
1. Daftar DUDI dengan filter dan sorting (tanpa relasi).
2. Daftar penempatan: `penempatans` JOIN `siswas`, `users`, `dudis` (berelasi).
3. Rekap absensi per siswa: `absensis` JOIN `penempatans` JOIN `siswas` (berelasi).
4. Setujui penempatan (transaction dengan `lockForUpdate`, yang di SQL jadi `SELECT ... FOR UPDATE`).
5. Statistik jurnal dan kehadiran per DUDI dengan `GROUP BY` dan `HAVING`.

Buat command `php artisan uji:raw-sql` yang menjalankan versi ORM dan versi raw berdampingan untuk tiap proses, lalu mencetak SAMA atau BEDA. Ini dipakai untuk demo ke guru. Tulis hasilnya ke dokumen sesuai template guru (`docs/orm-ke-sql/`), isi tiap proses: kode ORM, query SQL, penjelasan singkat, dan hasil uji.

## 17. Bahan presentasi

Buat `docs/presentasi/` berisi:
- **Skenario demo** 5 sampai 7 menit, urut dari login sampai nilai akhir, dengan akun demo yang dipakai di tiap langkah.
- **Peta kode per fitur**: untuk tiap fitur, sebutkan route, controller dan method, model, migration, dan view-nya. Ini supaya siswa tahu persis di file mana harus membuka kode saat ditanya.
- **Penjelasan 4 transaksi** dengan bahasa awam: apa yang dijaga, apa yang terjadi kalau gagal di tengah.
- **Minimal 20 perkiraan pertanyaan guru beserta jawabannya**, spesifik ke proyek ini. Contoh arah pertanyaan: kenapa pakai `lockForUpdate`, bagaimana mencegah absen ganda, kenapa sorting di-whitelist, apa bedanya middleware `role` dan `penempatan.aktif`, bagaimana QR divalidasi, kenapa token QR berganti tiap hari, apa beda `with()` dan lazy loading, bagaimana relasi `penempatans` bekerja.
- **Daftar hal yang perlu dipahami siswa** sebelum presentasi, dalam bahasa sederhana.

## 18. Gaya tulisan semua dokumen

- Bahasa Indonesia yang natural dan tidak kaku, seperti ditulis siswa yang paham proyeknya sendiri. Kalimat pendek sampai sedang, bervariasi.
- Spesifik: sebut nama file, tabel, kolom, dan route yang nyata.
- Tanpa em dash. Tanpa frasa klise ("di era digital ini", "dalam rangka meningkatkan", "tidak dapat dipungkiri", "komprehensif", "holistik", "memanfaatkan teknologi terkini").
- Tanpa kalimat pembuka dan penutup yang basa-basi. Tanpa daftar poin yang dipaksakan di tempat yang cukup satu paragraf.
- Catatan bug atau kendala hanya yang benar-benar terjadi saat pengerjaan.

## 19. Laporan akhir (tulis di chat setelah semuanya selesai)

Singkat dan jujur, berisi:
1. Cara menjalankan proyek (perintah dari nol: `composer install`, `.env`, `migrate:fresh --seed`, `npm run build`, `php artisan serve`) dan akun demo.
2. Checklist syarat guru (bagian 2) dengan status dan bukti.
3. Apa yang sudah dibuat di Bagian II, dan lokasinya.
4. Yang belum selesai atau dilewati, beserta alasannya (misalnya Notion belum tersambung, fungsi anime.js yang diganti, file referensi yang tidak ada).
5. Hal yang perlu dicek pengguna sendiri: nama lengkap jurusan sesuai penulisan resmi sekolah, dan kecocokan dengan soal praktik terbaru dari guru.

Kalau file referensi di lampiran tidak bisa disalin ke `docs/referensi/`, berhenti di bagian itu dan minta pengguna menaruhnya sendiri, jangan menebak isinya.
