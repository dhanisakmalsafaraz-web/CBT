# Penjelasan 4 Transaksi, Daftar Tanya-Jawab Penguji, dan Persiapan Siswa

## A. Penjelasan 4 Transaksi Database dengan Bahasa Sederhana

Semua transaksi memakai `DB::transaction(...)` agar beberapa perubahan tabel dianggap satu paket: semua sukses bersama, atau semua dibatalkan (`rollback`) jika ada satu langkah yang gagal.

1. **Register Siswa (`AuthController@register`)**
   - **Apa yang dijaga:** Akun login di tabel `users` dan data NIS/kelas di tabel `siswas` harus selalu berpasangan. Tidak boleh ada akun siswa yang punya baris `users` tetapi tidak punya baris `siswas`.
   - **Kalau gagal di tengah:** Misalnya saat membuat `users` berhasil, tetapi `siswas` gagal karena NIS bentrok atau error database, `DB::transaction` membatalkan pembuatan baris `users` tadi sehingga tidak ada akun yatim di database.

2. **Ajukan Penempatan (`Siswa\PenempatanController@store`)**
   - **Apa yang dijaga:** Sisa kuota DUDI dan aturan bahwa satu siswa hanya boleh punya satu pengajuan aktif (`diajukan` atau `disetujui`). Baris DUDI dikunci dengan `lockForUpdate()` selama pengecekan berlangsung.
   - **Kalau gagal di tengah:** Jika dua siswa menekan tombol ajukan ke DUDI berkuota sisa 1 pada detik yang sama, siswa kedua menunggu kunci dilepas, lalu melihat kuota sudah 0 dan transaksi dilempar error tanpa membuat data penempatan melebihi kuota.

3. **Setujui Penempatan (`Admin\PenempatanController@setujui`)**
   - **Apa yang dijaga:** Kuota DUDI yang sudah benar-benar disetujui tidak boleh melebihi batas, dan tidak boleh ada pengajuan lama milik siswa yang masih menggantung sebagai `diajukan` setelah penempatan ini disetujui.
   - **Kalau gagal di tengah:** Jika kuota DUDI ternyata sudah penuh oleh persetujuan admin lain sepersekian detik sebelumnya, perubahan status dan penutupan pengajuan lain dibatalkan otomatis sehingga data tetap konsisten.

4. **Simpan Penilaian (`Pembimbing\PenilaianController@store`)**
   - **Apa yang dijaga:** Penyimpanan nilai ke tabel `penilaians` dan perubahan status di tabel `penempatans` menjadi `selesai` harus terjadi bersamaan.
   - **Kalau gagal di tengah:** Jika update status penempatan gagal, data nilai tidak disimpan setengah jadi, sehingga status siswa tidak pernah tertukar antara sudah dinilai dan belum selesai.

---

## B. 22 Perkiraan Pertanyaan Guru dan Jawabannya

1. **Kenapa memakai `lockForUpdate()` saat mengajukan dan menyetujui penempatan?**
   Supaya baris DUDI di database dikunci sementara selama transaksi berjalan. Kalau ada dua pengguna mengakses DUDI yang kuotanya tinggal 1 secara bersamaan, pengguna kedua harus menunggu transaksi pertama selesai dulu, sehingga jumlah siswa tidak mungkin melewati batas `kuota`.

2. **Bagaimana sistem mencegah siswa melakukan absen ganda atau curang di hari yang sama?**
   Di database, tabel `absensis` punya constraint `unique(['penempatan_id', 'tanggal'])`. Di controller `Siswa\AbsenController@scan`, sistem mengecek apakah siswa sudah absen hari ini: scan pertama mengisi `jam_masuk`, dan scan berikutnya hanya mengisi `jam_pulang` jika selisih waktu dari `jam_masuk` sudah minimal 60 menit. Jika `jam_pulang` sudah terisi atau siswa berstatus izin/sakit, scan ditolak.

3. **Kenapa parameter `sort` di controller harus di-whitelist ke dalam array?**
   Karena nama kolom pada `orderBy($sort, $arah)` tidak bisa memakai parameter binding `?` dari SQL. Kalau input `?sort=` dari URL langsung dimasukkan ke `orderBy`, pengguna bisa memasukkan karakter aneh atau nama kolom palsu yang memicu error SQL bahkan celah SQL injection. Dengan array `$kolomDiizinkan`, input selain yang ada di daftar otomatis diganti ke kolom default.

4. **Apa bedanya middleware `role` dan middleware `penempatan.aktif`?**
   Middleware `role` (`RoleMiddleware`) memeriksa kolom `role` pada tabel `users` (`admin`, `pembimbing`, `siswa`) dan mengembalikan HTTP `403` jika role tidak cocok. Middleware `penempatan.aktif` (`PastikanPenempatanAktif`) khusus untuk siswa: ia mengecek apakah siswa sudah punya penempatan berstatus `disetujui` (atau `disetujui`/`selesai` di halaman nilai). Jika belum, siswa tidak mendapat 403, melainkan diarahkan ke `/siswa/penempatan` dengan pesan pengingat.

5. **Bagaimana cara memvalidasi QR Code saat siswa melakukan scan?**
   Di `Siswa\AbsenController@scan`, token yang dikirim dibandingkan dengan tabel `qr_absensis` dengan syarat empat hal terpenuhi sekaligus: `token` cocok, `dudi_id` sama dengan `dudi_id` tempat penempatan aktif siswa tersebut, `tanggal` adalah hari ini, dan `berlaku_sampai >= now()`. Token kemarin atau token milik DUDI lain otomatis ditolak.

6. **Kenapa token QR dibuat berganti setiap hari per DUDI?**
   Agar siswa tidak bisa memfoto kode QR sekali lalu memakainya berulang kali di hari berikutnya dari rumah. Setiap hari, `Admin\DudiController@qr` memanggil `QrAbsensi::firstOrCreate` untuk tanggal hari ini dan membuat token acak baru (`bin2hex(random_bytes(20))`).

7. **Apa bedanya eager loading `with()` dengan lazy loading, dan mana yang dipakai di proyek ini?**
   Lazy loading mengambil relasi secara terpisah setiap kali dipanggil di dalam perulangan `@foreach`, yang menimbulkan masalah N+1 query (misalnya 1 query untuk daftar penempatan ditambah 10 query lagi untuk nama siswa dan DUDI). Eager loading `with(['siswa.user', 'dudi'])` mengambil data relasi dalam beberapa query sekaligus sebelum loop. Proyek ini selalu memakai `with()` pada semua halaman daftar.

8. **Bagaimana relasi tabel `penempatans` bekerja menghubungkan siswa, DUDI, pembimbing, absen, jurnal, kunjungan, dan nilai?**
   Tabel `penempatans` berperan sebagai pusat kegiatan PKL seorang siswa di satu DUDI. Ia punya `belongsTo` ke `Siswa`, `Dudi`, dan `Pembimbing`, lalu punya `hasMany` ke `Absensi`, `Jurnal`, dan `Kunjungan`, serta `hasOne` ke `Penilaian`. Jadi saat siswa pindah atau punya riwayat PKL sebelumnya, absensi dan jurnal tiap periode tetap terpisah rapi per `penempatan_id`.

9. **Kenapa aturan hapus di migration memakai `restrictOnDelete` di beberapa tabel dan `cascadeOnDelete` di tabel lain?**
   Data master seperti `jurusans` dan `dudis` memakai `restrictOnDelete` supaya tidak sengaja menghapus jurusan atau perusahaan yang masih punya riwayat siswa/penempatan. Sebaliknya, data turunan seperti `absensis`, `jurnals`, dan `qr_absensis` memakai `cascadeOnDelete` terhadap induk transaksinya agar data anak tidak yatim jika induknya dihapus.

10. **Mengapa `jurusans` disebut sebagai CRUD data master tanpa relasi di tugas praktik?**
    Karena tabel `jurusans` hanya memiliki kolom mandiri `id`, `kode`, `nama`, dan timestamps tanpa menyimpan foreign key ke tabel lain. Di `Admin\JurusanController`, CRUD bisa berjalan langsung pada satu model `Jurusan`, namun tetap ada penjagaan di `destroy()` agar tidak menghapus jurusan yang masih dipakai siswa atau DUDI.

11. **Bagaimana mencegah N+1 saat menampilkan jumlah terisi kuota DUDI di daftar DUDI?**
    Dengan memakai `withCount(['penempatans as terisi_count' => ...])` di `Admin\DudiController@index` dan `Siswa\PenempatanController@index`. Eloquent menghitungnya lewat subquery SQL dalam satu query daftar DUDI tanpa meload semua baris penempatan satu per satu.

12. **Mengapa di aplikasi ini tidak memakai Breeze atau Spatie Permission?**
    Karena auth manual (`Auth::attempt`) di `AuthController` dan pengecekan `role` di `RoleMiddleware` jauh lebih ringkas dan transparan: alur login, register transaksi, serta pembatasan role bisa dibaca langsung di 2 file kecil tanpa menyembunyikan logika di dalam trait atau package pihak ketiga.

13. **Bagaimana cara memastikan pembimbing A tidak bisa memverifikasi jurnal atau menilai siswa milik pembimbing B?**
    Di `Pembimbing\JurnalController@verifikasi`, `Pembimbing\KunjunganController`, `Pembimbing\PenilaianController`, dan `Pembimbing\ExportController`, controller selalu memeriksa `$penempatan->pembimbing_id === $pembimbing->id`. Jika tidak sama, controller langsung memanggil `abort(403)`.

14. **Hal yang sama untuk siswa, bagaimana mencegah siswa mengedit jurnal milik siswa lain lewat manipulasi URL?**
    Di `Siswa\JurnalController` (`show`, `edit`, `update`, `destroy`), controller mengambil penempatan aktif siswa yang sedang login lalu membandingkan `$jurnal->penempatan_id !== $penempatan->id`. Jika tidak cocok, server langsung menghentikan permintaan dengan `abort(403)`.

15. **Kapan siswa tidak boleh lagi mengubah atau menghapus jurnalnya sendiri?**
    Siswa hanya boleh mengedit atau menghapus jurnal jika statusnya `draft` atau `revisi`. Begitu statusnya berubah menjadi `diajukan` atau `disetujui`, controller menolak permintaan `edit`, `update`, maupun `destroy`.

16. **Bagaimana cara menghitung `nilai_akhir` dan `predikat` di sistem ini?**
    Di `Pembimbing\PenilaianController@store`, empat nilai (`nilai_disiplin`, `nilai_kompetensi`, `nilai_komunikasi`, `nilai_tanggung_jawab`) dijumlahkan lalu dibagi 4 dan dibulatkan 2 angka desimal (`round(..., 2)`). Predikat ditentukan berurutan: `>= 90` mendapat `A`, `>= 80` mendapat `B`, `>= 70` mendapat `C`, dan di bawah 70 mendapat `D`.

17. **Mengapa di halaman nilai (`siswa/nilai`) middleware yang dipakai adalah `penempatan.aktif:disetujui,selesai`?**
    Karena saat pembimbing menyimpan nilai akhir, status penempatan otomatis berubah dari `disetujui` menjadi `selesai`. Jika halaman nilai hanya mengizinkan status `disetujui`, siswa justru tidak bisa melihat nilainya setelah lulus penilaian. Dengan parameter `disetujui,selesai`, siswa yang sudah selesai tetap bisa melihat nilai, sementara siswa yang baru `diajukan` atau belum punya penempatan tetap diarahkan ke halaman pengajuan.

18. **Bagaimana cara agar DataTables dan filter/sorting server-side tidak bentrok?**
    Keduanya tidak pernah dipasang pada tabel yang sama. Tabel master sederhana (`admin/jurusans`, `admin/pembimbings`, `admin/penilaians`) memakai DataTables (`data-datatable`) di sisi browser karena datanya kecil. Tabel besar dengan pagination (`dudis`, `siswas`, `penempatans`, `absensis`, `jurnals`) murni memakai query Eloquent server-side dengan `when()`, whitelist sorting, dan `paginate(10)->withQueryString()`.

19. **Dari mana data grafik Chart.js di dashboard Admin dan Pembimbing diambil?**
    Controller (`Admin\DashboardController` dan `Pembimbing\DashboardController`) menghitung agregasinya dari Eloquent lalu mengirimkan array JSON ke atribut `data-chart-isi` pada elemen `<canvas>` di Blade, bukan memanggil endpoint API terpisah. File `resources/js/app.js` lalu membaca atribut tersebut dan merender grafik.

20. **Kenapa export PDF dan Excel memanggil data dengan cara yang berbeda?**
    Export PDF (`Admin\ExportController@jurnalPdf`) merender satu halaman HTML Blade (`resources/views/pdf/laporan-jurnal.blade.php`) memakai font `DejaVu Sans` lewat `barryvdh/laravel-dompdf` karena butuh kop sekolah, tabel terstruktur, dan kolom tanda tangan. Export Excel (`AbsensiExport`) memakai `FromQuery` dan `WithMapping` dari `maatwebsite/excel` agar query filter absensi yang sedang aktif di layar bisa langsung dialirkan per baris ke file `.xlsx`.

21. **Bagaimana animasi di `resources/js/animasi.js` menjaga aksesibilitas pengguna?**
    Di baris paling awal fungsi `jalankanAnimasi()`, script mengecek `window.matchMedia('(prefers-reduced-motion: reduce)').matches`. Jika pengguna mengaktifkan pengaturan kurangi gerak di sistem operasinya, fungsi langsung `return` dan tidak menyembunyikan elemen apa pun. Animasi juga hanya memanipulasi elemen setelah JavaScript termuat, jadi saat JS gagal termuat konten tetap terlihat normal.

22. **Bagaimana membuktikan query mentah pada tugas konversi ORM ke SQL menghasilkan data yang persis sama?**
    Proyek ini menyediakan command khusus `php artisan uji:raw-sql` di `app/Console/Commands/UjiRawSql.php` yang menjalankan kelima proses versi Eloquent ORM dan versi `DB::select` / `DB::beginTransaction` secara berurutan pada database yang sama, membandingkan jumlah dan isi barisnya, lalu mencetak status `SAMA` atau `BEDA` di terminal.

---

## C. Hal yang Perlu Dipahami Siswa Sebelum Presentasi

1. **Pahami alur relasi 11 tabel:** Bisa menjelaskan bahwa `users` menyimpan akun login untuk tiga role, sedangkan detail siswa ada di `siswas` dan detail guru ada di `pembimbings`, lalu keduanya bertemu di `penempatans` bersama `dudis`.
2. **Pahami letak file penting:** Hafal struktur `routes/web.php`, `bootstrap/app.php`, folder `app/Http/Controllers/{Admin,Pembimbing,Siswa}`, `app/Models`, dan `resources/views`.
3. **Pahami cara kerja parameter binding `?`:** Bisa menjelaskan kenapa variabel tidak boleh digabung langsung ke string SQL (`'... WHERE status = ' . $status`) dan harus dikirim terpisah sebagai array parameter `[$status]` agar aman dari SQL injection.
4. **Pahami 4 transaksi dan `lockForUpdate()`:** Bisa menjelaskan dengan contoh sederhana ("rebutan kuota DUDI sisa 1") mengapa baris DUDI perlu dikunci selama transaksi.
5. **Siapkan terminal & browser sebelum giliran maju:** Jalankan `php artisan migrate:fresh --seed`, `php artisan serve`, dan pastikan `npm run build` sudah dijalankan agar aset CSS/JS tampil sempurna.
