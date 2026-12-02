# 05. Representasi Desain Halaman Web (UI dan UX)

## Konsep Visual: "Tenang dan Presisi"

Antarmuka **Logbook PKL** dirancang menyerupai buku catatan kerja yang rapi dan mudah dibaca tanpa hiasan berlebihan, bayangan tebal, atau gradasi warna.

## Palet Warna (`resources/css/base.css`)

| Token CSS | Kode Warna | Kegunaan |
|---|---|---|
| `--kertas` | `#F6F3EC` | Latar belakang halaman utama dan sidebar |
| `--permukaan` | `#FFFFFF` | Panel konten, form, dan tabel |
| `--tinta` | `#15181C` | Teks utama, judul, dan footer gelap |
| `--tinta-redup` | `#626870` | Subjudul, label kecil, dan keterangan |
| `--garis` | `#E2DDD1` | Garis pemisah tipis 1px antar komponen |
| `--aksen` | `#1F5A47` | Tombol aksi utama, indikator aktif, dan garis bawah hero |
| `--aksen-lembut` | `#E3EEE8` | Latar menu aktif, hover baris tabel, dan flash sukses |
| `--sinyal` | `#C8461B` | Tombol hapus/tolak, pesan validasi, dan status revisi |
| `--sinyal-lembut` | `#F7E4DB` | Latar notifikasi gagal |
| `--emas` | `#B7862B` | Indikator status menunggu dan izin |

## Tipografi

- **Young Serif**: Dipakai pada judul halaman, hero landing page, dan angka statistik besar.
- **Hanken Grotesk** (`400`, `500`, `600`): Dipakai untuk teks isi, navigasi, label formulir, dan tombol.
- **JetBrains Mono** (`400`, `500` dengan `tabular-nums`): Dipakai pada NIS, kode jurusan, tanggal, jam masuk/pulang, dan kepala kolom tabel.

## Tata Letak dan Komponen UX (`resources/css/komponen.css`)

1. **Halaman Home (`/`)**: Navbar satu baris, bagian hero dua kolom (judul beranimasi dengan garis bawah SVG dan panel "Log hari ini" berisi lima entri jurnal terbaru), strip statistik tiga angka, tiga baris bernomor alur kerja (`01 Absen QR`, `02 Jurnal harian`, `03 Penilaian`), marquee mitra DUDI dari database, dan daftar tujuh program keahlian.
2. **Login & Register (`/login`, `/register`)**: Layout dua kolom dengan panel kiri gelap berisi kutipan sekolah dan panel kanan formulir bersih di atas latar `#F6F3EC`.
3. **Panel Kerja (Admin, Pembimbing, Siswa)**:
   - Desktop: Sidebar kiri tetap selebar `232px` dengan menu berikon Lucide dan blok identitas pengguna di bagian bawah.
   - Mobile (`<= 768px`): Sidebar berubah menjadi bar navigasi bawah dengan tombol utama serta menu "Lainnya", dan tabel responsif (`.tabel-responsif`) tersusun vertikal per baris agar seluruh data tetap terbaca tanpa terpotong ke samping.
   - Status ditampilkan lewat titik berwarna `8px` dan teks singkat (`.status`), bukan pil warna mencolok.
   - Penghapusan data memakai satu modal konfirmasi bersama (`#modal-hapus`) yang menyebutkan nama item secara eksplisit.
   - Animasi di `resources/js/animasi.js` memakai `animejs` v4.5.0 dan dinonaktifkan penuh saat `prefers-reduced-motion: reduce` aktif.
