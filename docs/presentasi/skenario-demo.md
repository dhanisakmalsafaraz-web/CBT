# Skenario Demo Presentasi (5 sampai 7 Menit)

Semua akun demo memakai kata sandi `admin12345`. Pastikan sebelum mulai demo, database sudah siap lewat `php artisan migrate:fresh --seed` dan server lokal berjalan di `http://127.0.0.1:8000`.

## Menit 0:00 - 0:50 | Halaman Awal dan Pendaftaran Siswa

1. Buka `http://127.0.0.1:8000/` (belum login).
2. Tunjukkan bagian hero dan panel **Log hari ini** yang langsung mengambil 5 jurnal disetujui terbaru dari tabel `jurnals`, lalu tunjukkan strip statistik (`Siswa PKL Terdaftar`, `DUDI Mitra Aktif`, `Jurnal Kegiatan Tercatat`), alur tiga langkah, marquee mitra DUDI, dan tujuh baris jurusan.
3. Klik **Daftar Akun Siswa** (`/register`), jelaskan sekilas bahwa halaman ini memakai `AuthController@register` untuk menyimpan data ke dua tabel (`users` dan `siswas`) dalam satu transaksi, lalu kembali ke `/login`.

## Menit 0:50 - 2:20 | Admin Hubin (`admin@logbook.test`)

1. Masuk di `/login` sebagai `admin@logbook.test`.
2. Di `/admin`, tunjukkan 4 angka ringkasan dan 3 grafik Chart.js (kehadiran 14 hari terakhir, siswa aktif per DUDI, dan sebaran penempatan per jurusan).
3. Buka menu **Jurusan** (`/admin/jurusans`) untuk menunjukkan CRUD Data Master tanpa relasi FK keluar sekaligus tabel interaktif DataTables.
4. Buka menu **Mitra DUDI** (`/admin/dudis`), coba ketik di kolom pencarian dan klik kepala kolom `Nama Mitra` atau `Kota` untuk menunjukkan filter serta sorting server-side.
5. Klik tombol **QR** pada salah satu DUDI (`/admin/dudis/1/qr`) untuk menunjukkan kode QR harian dan token yang dibuat otomatis lewat `QrAbsensi::firstOrCreate`. Salin token atau biarkan tab terbuka untuk langkah siswa nanti.
6. Buka menu **Penempatan** (`/admin/penempatans`), saring status `Menunggu`, lalu setujui satu pengajuan siswa (pilih pembimbing `Sri Rahayu, S.Kom` dan tanggal PKL) sebagai contoh transaksi `lockForUpdate`.
7. Buka menu **Absensi** (`/admin/absensis`) lalu klik **Export Excel** (`/admin/export/absensi`) untuk membuktikan file `.xlsx` langsung terunduh.

## Menit 2:20 - 4:30 | Siswa PKL (`siswa@logbook.test`)

1. Keluar dari akun admin, lalu masuk sebagai `siswa@logbook.test` (`Rafi Maulana`, jurusan PPLG, ditempatkan di `PT Sinar Kode Nusantara`).
2. Di `/siswa`, tunjukkan progres hari PKL dan ringkasan kehadiran bulan ini.
3. Buka **Penempatan** (`/siswa/penempatan`) untuk memperlihatkan status penempatan aktif serta daftar mitra DUDI PPLG beserta sisa kuotanya (termasuk `CV Lentera Sistem Bogor` yang penuh `0 / 2`).
4. Buka **Absen QR** (`/siswa/absen`), tunjukkan tombol **Scan QR sekarang** untuk kamera (`html5-qrcode`) dan form token di bawahnya.
5. Masukkan token QR hari ini milik `PT Sinar Kode Nusantara` (dari halaman `/admin/dudis/1/qr`), klik **Kirim Token QR**. Jelaskan bahwa scan pertama mencatat `jam_masuk`, sedangkan scan pulang baru diizinkan setelah lewat 1 jam.
6. Buka **Jurnal Harian** (`/siswa/jurnals`), klik **Tulis Jurnal** (`/siswa/jurnals/create`), isi kegiatan hari ini, lalu klik **Ajukan ke pembimbing** agar statusnya langsung menjadi `diajukan`.

## Menit 4:30 - 6:15 | Guru Pembimbing (`guru@logbook.test`)

1. Keluar dari akun siswa, lalu masuk sebagai `guru@logbook.test` (`Sri Rahayu, S.Kom`).
2. Di `/pembimbing`, tunjukkan 2 grafik Chart.js (status jurnal bimbingan dan rekap kehadiran) serta antrean jurnal terbaru.
3. Buka **Verifikasi Jurnal** (`/pembimbing/jurnals`), saring status `Menunggu`, temukan jurnal yang baru dikirim oleh `Rafi Maulana`, lalu klik **Setujui**.
4. Buka **Kunjungan** (`/pembimbing/kunjungans`) dan tunjukkan catatan kunjungan lapangan yang sudah tersimpan.
5. Buka **Siswa Bimbingan** (`/pembimbing/siswa`), klik **PDF** untuk mengunduh laporan jurnal PKL siswa, dan klik **Isi Nilai** (`/pembimbing/penilaians/{penempatan}`) untuk menunjukkan perhitungan otomatis `nilai_akhir` serta `predikat` (`A`/`B`/`C`/`D`) dan perubahan status penempatan menjadi `selesai`.

## Menit 6:15 - 7:00 | Cek Akhir Nilai Siswa dan Hak Akses

1. Jika pada langkah pembimbing Anda menyimpan nilai akhir `Rafi Maulana`, masuk kembali sebagai `siswa@logbook.test` dan buka **Nilai Akhir** (`/siswa/nilai`) untuk memperlihatkan hasil nilai yang sudah terbit.
2. Sebagai penutup singkat (opsional bila diminta penguji), buka `/admin` sambil masih login sebagai siswa untuk membuktikan middleware `role:admin` mengembalikan halaman `403`.
