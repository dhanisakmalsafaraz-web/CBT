# Manual Book Website Logbook PKL

**SMK Wikrama Bogor - Tahun Ajaran 2026/2027**

## Kata Pengantar

Puji syukur ke hadirat Tuhan Yang Maha Esa atas terselesaikannya Buku Panduan Pengguna (Manual Book) aplikasi **Logbook PKL** untuk lingkungan **SMK Wikrama Bogor**. Aplikasi ini disusun untuk mendampingi pelaksanaan Praktik Kerja Lapangan (Prakerin) secara tertib, mulai dari pengajuan tempat DUDI, absensi QR harian, penulisan dan verifikasi jurnal kegiatan, pencatatan kunjungan pembimbing, hingga rekap nilai akhir dan laporan cetak.

## Daftar Isi

- Deskripsi Aplikasi Logbook PKL
- Level Pengguna Aplikasi (Admin Hubin, Guru Pembimbing, Siswa)
- Alur Program / Flowchart
- 1. Halaman Awal (Home)
- 2. Register Akun Siswa
- 3. Login dan Logout Pengguna
- 4. Dashboard Admin & Logout
- 5. Pengelolaan Data Master Jurusan
- 6. Pengelolaan Mitra DUDI
- 7. Halaman QR Absensi Harian DUDI
- 8. Persetujuan Penempatan PKL
- 9. Monitoring Absensi dan Export Excel
- 10. Monitoring Jurnal dan Export PDF
- 11. Dashboard Guru Pembimbing
- 12. Daftar Siswa Bimbingan
- 13. Form Penilaian Akhir PKL
- 14. Verifikasi Jurnal Siswa
- 15. Catatan Kunjungan DUDI
- 16. Dashboard Siswa PKL
- 17. Pengajuan Tempat PKL
- 18. Absen QR Harian dan Form Izin/Sakit
- 19. Daftar Jurnal Harian Siswa
- 20. Formulir Tulis Jurnal Harian
- 21. Halaman Nilai Akhir PKL

## Deskripsi Aplikasi Logbook PKL

Logbook PKL adalah sistem informasi berbasis web yang digunakan untuk memantau aktivitas Praktik Kerja Lapangan siswa SMK Wikrama Bogor di tujuh kompetensi keahlian: PPLG, DKV, TJKT, MPLB, KLN, PMN, dan HTL. Aplikasi mencatat penempatan siswa ke DUDI mitra, memverifikasi kehadiran harian lewat kode QR yang berganti setiap hari, menampung jurnal kegiatan harian siswa beserta catatan revisi pembimbing, mendokumentasikan kunjungan guru ke industri, dan menghasilkan laporan PDF serta rekap Excel.

## Level Pengguna Aplikasi

1. **User Admin (Hubin)**: mengelola data master jurusan, DUDI, siswa, dan pembimbing; mencetak QR harian DUDI; menyetujui atau menolak pengajuan penempatan; memantau absensi dan jurnal; serta mengunduh rekap Excel dan laporan PDF.
2. **User Guru Pembimbing**: memantau siswa bimbingan, memverifikasi jurnal harian (menyetujui atau meminta revisi), mencatat kunjungan ke DUDI, menginput nilai akhir empat aspek, dan mencetak PDF laporan siswa bimbingan.
3. **User Siswa**: mendaftar akun mandiri, mengajukan tempat PKL sesuai jurusan, melakukan absen masuk/pulang via scan QR atau izin/sakit, menulis jurnal harian, dan melihat nilai akhir PKL.

## Alur Program / Flowchart

![Alur Program Website Logbook PKL](./gambar/00-flowchart.png)

## Interface Aplikasi

### Publik & Autentikasi

#### 1. Halaman Awal (Home)

Halaman awal dapat diakses oleh seluruh pengunjung melalui alamat root aplikasi (`/`). Halaman ini menampilkan ringkasan sistem Logbook PKL SMK Wikrama Bogor tanpa perlu login.

![1. Halaman Awal (Home)](./gambar/01-home.png)

1. Gunakan menu navigasi di kanan atas (1) untuk menuju bagian Cara Kerja, Mitra, halaman Masuk, atau tombol Daftar.
2. Klik tombol **Daftar Akun Siswa** atau **Masuk ke Sistem** (2) pada bagian hero di `http://127.0.0.1:8000/` untuk mulai memakai panel kerja.
3. Panel **Log hari ini** di sebelah kanan (3) menampilkan lima catatan jurnal terbaru yang sudah disetujui pembimbing.

#### 2. Register Akun Siswa

Pendaftaran mandiri disediakan khusus untuk akun siswa peserta PKL. Akun admin dan pembimbing dibuat langsung oleh admin Hubin atau melalui seeder.

![2. Register Akun Siswa](./gambar/02-register.png)

1. Isi data identitas siswa yang meliputi Nama lengkap, NIS, Kelas, Jurusan, dan Angkatan (1).
2. Masukkan alamat Email aktif, nomor HP opsional, serta kata sandi minimal 8 karakter beserta konfirmasinya (2).
3. Klik tombol **Buat Akun Siswa** (3). Sistem menyimpan data ke tabel `users` dan `siswas` sekaligus dalam satu transaksi, lalu langsung mengarahkan ke dashboard siswa.

#### 3. Login dan Logout Pengguna

Setiap pengguna (Admin, Pembimbing, dan Siswa) masuk melalui satu halaman login yang sama (`/login`), lalu diarahkan otomatis sesuai role masing-masing.

![3. Login dan Logout Pengguna](./gambar/03-login.png)

1. Ketikkan alamat Email akun pada kolom Email (1).
2. Masukkan kata sandi pada kolom Kata sandi (2).
3. Klik tombol **Masuk ke Panel** (3) untuk membuka dashboard sesuai role Anda. Untuk keluar dari sistem, klik tombol **Keluar** di bagian bawah sidebar kiri pada panel mana saja.

### User Admin (Hubin)

#### 4. Dashboard Admin & Logout

Halaman ringkasan admin (`/admin`) menyajikan angka utama Prakerin serta tiga grafik pemantauan untuk membantu tim Hubin mengambil keputusan cepat.

![4. Dashboard Admin & Logout](./gambar/04-admin-dashboard.png)

1. Bagian strip statistik atas (1) menampilkan Total Siswa, DUDI Aktif, Penempatan Berjalan, dan Jurnal Menunggu Verifikasi.
2. Bagian tengah menampilkan grafik garis kehadiran 14 hari terakhir, grafik batang siswa aktif per DUDI, serta sebaran penempatan per jurusan (2).
3. Di sisi kiri terdapat menu navigasi admin serta tombol **Keluar** di blok profil bawah (3) untuk mengakhiri sesi dengan aman.

#### 5. Pengelolaan Data Master Jurusan

Menu Jurusan (`/admin/jurusans`) mengelola tujuh program keahlian di SMK Wikrama Bogor tanpa ketergantungan foreign key ke tabel lain.

![5. Pengelolaan Data Master Jurusan](./gambar/05-admin-jurusans.png)

1. Klik tombol **Tambah Jurusan** (1) di kanan atas untuk membuka formulir penambahan kode dan nama jurusan.
2. Gunakan kotak pencarian instan DataTables (2) untuk mencari kode atau nama jurusan langsung di tabel.
3. Klik **Ubah** atau **Hapus** (3) pada baris yang diinginkan. Jurusan yang masih dipakai oleh data siswa atau DUDI tidak akan dihapus oleh sistem.

#### 6. Pengelolaan Mitra DUDI

Menu Mitra DUDI (`/admin/dudis`) mengatur daftar perusahaan mitra, jurusan yang dibuka, kapasitas kuota, serta status aktif.

![6. Pengelolaan Mitra DUDI](./gambar/06-admin-dudis.png)

1. Gunakan bar filter (1) untuk menyaring mitra berdasarkan kata kunci nama/kota, jurusan, atau status aktif.
2. Klik judul kolom seperti **Nama Mitra**, **Kota**, atau **Kuota** (2) untuk mengurutkan data naik atau turun secara server-side.
3. Pada setiap baris tersedia tombol **QR** untuk membuka kode QR absensi hari ini, **Ubah** untuk memperbarui data, dan **Hapus** (3).

#### 7. Halaman QR Absensi Harian DUDI

Halaman ini (`/admin/dudis/{dudi}/qr`) otomatis membuat token unik harian untuk tiap DUDI melalui `QrAbsensi::firstOrCreate` sehingga siap ditempel di lokasi praktik.

![7. Halaman QR Absensi Harian DUDI](./gambar/07-admin-qr.png)

1. Klik tombol **Cetak QR** (1) untuk mencetak halaman kode QR bersih tanpa menu sidebar.
2. Kode QR harian (2) berisi token acak yang hanya berlaku pada tanggal hari ini untuk DUDI bersangkutan.

#### 8. Persetujuan Penempatan PKL

Menu Penempatan (`/admin/penempatans`) menampilkan seluruh pengajuan siswa ke DUDI beserta statusnya.

![8. Persetujuan Penempatan PKL](./gambar/08-admin-penempatans.png)

1. Saring daftar menggunakan filter nama, jurusan, atau status `Menunggu` (1) untuk melihat pengajuan baru.
2. Pada kolom tindakan (2), klik **Setujui** lalu pilih guru pembimbing dan tanggal periode PKL, atau klik **Tolak** dengan menuliskan alasan penolakan.

#### 9. Monitoring Absensi dan Export Excel

Halaman Absensi (`/admin/absensis`) memantau jam masuk, jam pulang, metode absen (QR atau form izin/sakit), dan menyediakan unduhan spreadsheet.

![9. Monitoring Absensi dan Export Excel](./gambar/09-admin-absensis.png)

1. Klik tombol **Export Excel** (1) di kanan atas untuk mengunduh rekap `.xlsx` sesuai filter yang sedang aktif.
2. Gunakan bar filter (2) untuk menyaring berdasarkan nama siswa/NIS, tanggal, jurusan, DUDI, atau status kehadiran.

#### 10. Monitoring Jurnal dan Export PDF

Halaman Jurnal (`/admin/jurnals`) bersifat baca saja bagi admin untuk memeriksa keaktifan pengisian laporan harian siswa dan mencetak laporan PDF.

![10. Monitoring Jurnal dan Export PDF](./gambar/10-admin-jurnals.png)

1. Saring jurnal berdasarkan tanggal, jurusan, DUDI, atau status jurnal pada bar filter (1).
2. Klik **Detail** untuk membaca isi kegiatan dan kendala, atau klik **PDF** (2) untuk mengunduh laporan jurnal lengkap beserta rekap kehadiran dan tanda tangan pembimbing.

### User Guru Pembimbing

#### 11. Dashboard Guru Pembimbing

Dashboard Pembimbing (`/pembimbing`) merangkum aktivitas khusus siswa yang menjadi bimbingan guru yang sedang masuk.

![11. Dashboard Guru Pembimbing](./gambar/11-pembimbing-dashboard.png)

1. Strip angka di bagian atas (1) memperlihatkan jumlah siswa bimbingan aktif, jurnal menunggu verifikasi, dan total kunjungan DUDI.
2. Dua grafik di bawahnya (2) menampilkan distribusi status jurnal serta perbandingan hadir, izin, dan sakit siswa bimbingan.

#### 12. Daftar Siswa Bimbingan

Menu Siswa Bimbingan (`/pembimbing/siswa`) menampilkan data siswa bimbingan beserta jumlah hari hadir dan jumlah jurnal yang sudah disetujui.

![12. Daftar Siswa Bimbingan](./gambar/12-pembimbing-siswa.png)

1. Pada setiap baris siswa tersedia tombol **Isi Nilai** (atau **Ubah Nilai**) dan tombol **PDF** (1) untuk mencetak laporan jurnal siswa tersebut.

#### 13. Form Penilaian Akhir PKL

Halaman Penilaian (`/pembimbing/penilaians/{penempatan}`) dipakai pada akhir masa PKL untuk memberi nilai empat aspek kompetensi.

![13. Form Penilaian Akhir PKL](./gambar/13-pembimbing-nilai.png)

1. Isi nilai Disiplin, Kompetensi, Komunikasi, dan Tanggung Jawab dalam rentang angka 0 sampai 100 serta catatan evaluasi (1).
2. Klik tombol **Simpan Nilai Akhir** (2). Sistem otomatis menghitung rata-rata, menentukan predikat (`A`, `B`, `C`, `D`), dan mengubah status penempatan menjadi `selesai`.

#### 14. Verifikasi Jurnal Siswa

Menu Verifikasi Jurnal (`/pembimbing/jurnals`) membantu pembimbing memeriksa jurnal yang diajukan siswa bimbingan.

![14. Verifikasi Jurnal Siswa](./gambar/14-pembimbing-jurnals.png)

1. Gunakan bar filter (1) untuk menyaring status `Menunggu`, tanggal, atau nama siswa.
2. Pada kolom Verifikasi (2), klik **Setujui** untuk mengesahkan jurnal atau **Minta Revisi** lalu isi catatan bagian yang harus diperbaiki siswa.

#### 15. Catatan Kunjungan DUDI

Menu Kunjungan (`/pembimbing/kunjungans`) mencatat hasil pemantauan langsung guru pembimbing ke lokasi DUDI.

![15. Catatan Kunjungan DUDI](./gambar/15-pembimbing-kunjungans.png)

1. Klik tombol **Tambah Kunjungan** (1) di kanan atas untuk mencatat kunjungan baru.
2. Gunakan tombol **Ubah** atau **Hapus** (2) untuk memperbarui catatan dan tindak lanjut kunjungan yang pernah dibuat.

### User Siswa PKL

#### 16. Dashboard Siswa PKL

Dashboard Siswa (`/siswa`) menampilkan ringkasan progres waktu PKL, kehadiran bulan berjalan, dan lima status jurnal terbaru.

![16. Dashboard Siswa PKL](./gambar/16-siswa-dashboard.png)

1. Gunakan dua tombol cepat di kanan atas (1) untuk langsung membuka halaman **Scan QR Sekarang** atau **Tulis Jurnal**.
2. Strip ringkasan di atas (2) menunjukkan persentase progres hari PKL, total hadir bulan ini, serta nama DUDI dan pembimbing Anda.

#### 17. Pengajuan Tempat PKL

Sebelum dapat mengisi absen dan jurnal, siswa wajib mengajukan DUDI melalui menu Penempatan (`/siswa/penempatan`) dan menunggu persetujuan admin Hubin.

![17. Pengajuan Tempat PKL](./gambar/17-siswa-penempatan.png)

1. Pilih mitra DUDI tujuan sesuai jurusan Anda, tentukan tanggal mulai dan tanggal selesai, lalu klik **Kirim Pengajuan PKL** (1).
2. Panel daftar DUDI (2) menampilkan seluruh mitra aktif untuk jurusan Anda beserta sisa kuota yang masih tersedia.

#### 18. Absen QR Harian dan Form Izin/Sakit

Menu Absen QR (`/siswa/absen`) tersedia setelah penempatan disetujui admin. Scan pertama mencatat jam masuk, sedangkan scan kedua minimal 1 jam setelahnya mencatat jam pulang.

![18. Absen QR Harian dan Form Izin/Sakit](./gambar/18-siswa-absen.png)

1. Klik tombol **Scan QR sekarang** (1) untuk membuka kamera dan mengarahkannya ke QR Code DUDI.
2. Jika kamera tidak tersedia, masukkan token QR hari ini ke kotak input token lalu klik **Kirim Token QR** (2).
3. Bila berhalangan hadir karena izin atau sakit, isi formulir di sebelah kanan (3) dan klik **Kirim Keterangan**.

#### 19. Daftar Jurnal Harian Siswa

Menu Jurnal Harian (`/siswa/jurnals`) menyimpan riwayat kegiatan kerja siswa. Jurnal hanya bisa diubah atau dihapus selama statusnya `Draf` atau `Perlu Revisi`.

![19. Daftar Jurnal Harian Siswa](./gambar/19-siswa-jurnals.png)

1. Klik **Tulis Jurnal** (1) untuk membuat catatan baru pada hari kerja berjalan.
2. Saring daftar jurnal menggunakan pencarian kegiatan dan pilihan status pada bar filter (2).
3. Pada jurnal berstatus `Draf` atau `Perlu Revisi`, gunakan tombol **Ajukan**, **Ubah**, atau **Hapus** pada kolom aksi (3).

#### 20. Formulir Tulis Jurnal Harian

Formulir ini (`/siswa/jurnals/create`) menerima satu entri jurnal per tanggal untuk setiap penempatan PKL.

![20. Formulir Tulis Jurnal Harian](./gambar/20-siswa-jurnal-form.png)

1. Tentukan tanggal kegiatan lalu tulis uraian pekerjaan dan kendala yang ditemui pada kolom teks (1).
2. Klik **Ajukan ke pembimbing** (2) untuk langsung mengirim ke antrean verifikasi, atau pilih **Simpan draf** bila ingin dilanjutkan nanti.

#### 21. Halaman Nilai Akhir PKL

Menu Nilai Akhir (`/siswa/nilai`) menampilkan hasil evaluasi pembimbing setelah penilaian diinput.

![21. Halaman Nilai Akhir PKL](./gambar/21-siswa-nilai.png)

1. Bagian strip atas (1) menampilkan **Nilai Akhir** rata-rata dan **Predikat** huruf mutu (`A`, `B`, `C`, atau `D`).
2. Tabel di bawahnya (2) merinci skor Disiplin, Kompetensi Keahlian, Komunikasi, Tanggung Jawab, serta catatan evaluasi dari pembimbing.
