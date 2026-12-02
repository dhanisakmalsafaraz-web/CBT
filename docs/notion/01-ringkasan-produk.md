# 01. Ringkasan Produk (Highlight, Background, Problem Statement, Objective)

> Catatan: Halaman salinan Notion pribadi belum terhubung (`ISI_URL_SALINAN_NOTION_DI_SINI`), sehingga seluruh draf isi disusun di folder `docs/notion/` agar siap disalin ke Notion pengguna tanpa mengubah struktur template.

## Highlight

**Logbook PKL** adalah aplikasi web untuk memantau kegiatan Praktik Kerja Lapangan (Prakerin) siswa **SMK Wikrama Bogor** lintas tujuh program keahlian: PPLG, DKV, TJKT, MPLB, KLN, PMN, dan HTL. Aplikasi menghubungkan tiga peran utama dalam satu alur kerja: siswa mengisi absen QR dan jurnal harian, guru pembimbing memverifikasi jurnal dan memberi nilai akhir, dan admin Hubin mengelola data master serta persetujuan penempatan DUDI.

Fitur inti yang sudah berjalan di aplikasi:
- Halaman publik (`HomeController@index`) berisi log kegiatan terbaru, statistik dari database, daftar mitra DUDI, dan sebaran tujuh jurusan.
- Registrasi mandiri khusus siswa (`AuthController@register`) dalam satu transaksi database ke `users` dan `siswas`.
- Absensi harian memakai QR Code khusus DUDI (`Admin\DudiController@qr` dan `Siswa\AbsenController@scan`) dengan validasi token harian serta jeda minimal 1 jam sebelum absen pulang.
- Manajemen jurnal harian, verifikasi oleh pembimbing, catatan kunjungan lapangan, dan perhitungan nilai akhir beserta predikat (`A`/`B`/`C`/`D`).
- Export laporan jurnal per siswa ke format PDF (`barryvdh/laravel-dompdf`) dan rekap absensi ke format Excel (`maatwebsite/excel`).

## Background

Setiap tahun ajaran, siswa kelas XI SMK Wikrama Bogor melaksanakan Prakerin di berbagai perusahaan mitra (DUDI) di wilayah Bogor dan sekitarnya. Selama ini pencatatan kehadiran, laporan kegiatan harian, pemantauan kunjungan guru pembimbing, serta rekap nilai akhir kerap tersebar di buku catatan fisik, pesan singkat, dan spreadsheet terpisah. Akibatnya, sekolah kesulitan melihat siapa siswa yang belum hadir hari itu, jurnal mana yang belum diperiksa pembimbing, dan berapa sisa kuota DUDI yang masih tersedia.

## Problem Statement

1. Pengajuan tempat PKL sulit dikontrol kapasitasnya ketika dilakukan manual karena tidak ada pengecekan kuota DUDI secara langsung sebelum admin menyetujui penempatan.
2. Bukti kehadiran siswa di lokasi DUDI sulit dipastikan keabsahannya jika hanya mengandalkan pengisian manual tanpa validasi lokasi/hari melalui token QR harian.
3. Guru pembimbing membutuhkan tempat terpusat untuk memeriksa jurnal harian siswa bimbingannya, memberi catatan revisi, mendokumentasikan kunjungan, dan menghitung nilai akhir.
4. Tim Hubin memerlukan rekap absensi dan laporan jurnal per siswa yang bisa langsung diunduh dalam format Excel maupun PDF tanpa menyusun tabel ulang secara manual.

## Objective

1. Menyediakan sistem pengajuan dan persetujuan penempatan DUDI dengan penguncian baris (`lockForUpdate`) sehingga kuota DUDI tidak pernah terlampaui.
2. Memastikan kehadiran harian siswa tercatat akurat melalui pemindaian token QR yang berganti setiap hari per DUDI, dilengkapi form izin atau sakit sebagai alternatif sah.
3. Mempercepat siklus penulisan dan verifikasi jurnal harian antara siswa dan guru pembimbing, sekaligus menghubungkan catatan kunjungan dan penilaian akhir ke status selesai PKL.
4. Menyediakan dashboard analitik dengan Chart.js untuk admin dan pembimbing, tabel master dengan DataTables, serta export langsung ke `.xlsx` dan `.pdf`.
