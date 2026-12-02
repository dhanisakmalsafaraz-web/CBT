# 03. User Flow dan Data Flow

Sumber diagram Mermaid tersimpan di [user-flow.mmd](file:///c:/Users/Pongo/OneDrive/Documents/CBTWITHDANIS/docs/diagram/user-flow.mmd) dan [flowchart.mmd](file:///c:/Users/Pongo/OneDrive/Documents/CBTWITHDANIS/docs/diagram/flowchart.mmd).

## 1. Alur Pengguna per Role

### Role Admin (Hubin)
1. Masuk di `/login` dengan akun `admin@logbook.test` dan diarahkan ke `/admin`.
2. Mengelola data master jurusan di `/admin/jurusans` serta data mitra DUDI di `/admin/dudis`.
3. Membuka `/admin/dudis/{dudi}/qr` untuk menghasilkan atau mencetak token QR harian bagi tiap DUDI aktif.
4. Meninjau pengajuan penempatan di `/admin/penempatans`: menentukan pembimbing, tanggal mulai/selesai, lalu menyetujui atau menolak dengan alasan.
5. Memantau kehadiran di `/admin/absensis` (unduh Excel lewat `/admin/export/absensi`), memantau jurnal di `/admin/jurnals` (unduh PDF per siswa lewat `/admin/export/jurnal/{siswa}`), dan melihat rekap nilai di `/admin/penilaians`.

### Role Guru Pembimbing
1. Masuk di `/login` dengan akun `guru@logbook.test` dan diarahkan ke `/pembimbing`.
2. Melihat daftar siswa bimbingan di `/pembimbing/siswa` beserta jumlah hadir dan jurnal terverifikasi.
3. Membuka `/pembimbing/jurnals` untuk menyetujui jurnal berstatus `diajukan` atau mengembalikan dengan status `revisi` beserta catatan.
4. Mencatat kunjungan ke lokasi DUDI melalui `/pembimbing/kunjungans`.
5. Memasukkan empat aspek nilai akhir di `/pembimbing/penilaians/{penempatan}` dan mengunduh PDF laporan jurnal siswa bimbingan.

### Role Siswa
1. Mendaftar mandiri melalui `/register` (atau masuk dengan `siswa@logbook.test` di `/login`).
2. Mengajukan penempatan PKL di `/siswa/penempatan` ke DUDI yang membuka jurusannya dan masih memiliki kuota.
3. Setelah penempatan disetujui, middleware `penempatan.aktif` membuka akses `/siswa/absen`, `/siswa/jurnals`, dan `/siswa/nilai`.
4. Memindai QR harian di `/siswa/absen` untuk mencatat jam masuk dan jam pulang (minimal 1 jam setelah masuk), atau mengirim form izin/sakit.
5. Menulis jurnal harian di `/siswa/jurnals`, menyunting jika berstatus `draft` atau `revisi`, lalu mengajukannya ke pembimbing.
6. Melihat rincian nilai akhir dan predikat di `/siswa/nilai` setelah dinilai pembimbing.

## 2. Aliran Data Utama (Data Flow)

1. **Aliran Data Registrasi**: Form `/register` mengirim input ke `AuthController@register`, lalu transaksi menulis satu baris ke `users` (`role = 'siswa'`) dan satu baris ke `siswas`.
2. **Aliran Data Penempatan**: Pengajuan dari siswa masuk ke `penempatans` dengan `status = 'diajukan'`. Saat admin menyetujui di `Admin\PenempatanController@setujui`, baris `dudis` dikunci (`lockForUpdate`), kuota dihitung ulang, `pembimbing_id` diisi, dan `status` berubah menjadi `disetujui`.
3. **Aliran Data Absensi QR**: Halaman QR admin memicu `QrAbsensi::firstOrCreate` untuk hari ini. Saat siswa memindai token di `/siswa/absen/scan`, controller mencocokkan token terhadap `dudi_id` milik penempatan aktif siswa dan tanggal hari ini, lalu menyimpan atau memperbarui baris di `absensis`.
4. **Aliran Data Jurnal dan Nilai**: Siswa menulis di `jurnals` (`draft`/`diajukan`), pembimbing memverifikasi (`disetujui`/`revisi` beserta `diverifikasi_pada`), dan di akhir periode pembimbing menyimpan ke `penilaians` sekaligus mengubah `penempatans.status` menjadi `selesai`.
