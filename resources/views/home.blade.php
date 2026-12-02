@extends('layouts.publik')

@section('judul', 'Pemantauan Prakerin')

@section('konten')
    <section class="hero-seksi">
        <div class="wadah-publik hero-grid">
            <div class="hero-salinan">
                <p class="label-hero" data-hero-lanjutan>
                    <span class="titik-label" aria-hidden="true"></span>
                    {{ config('app.school_name') }} · Prakerin {{ date('Y') }}
                </p>
                <h1 class="judul-hero">
                    <span style="display: block; overflow: hidden;">
                        <span data-hero-baris style="display: inline-block;">Catat kegiatan,</span>
                    </span>
                    <span style="display: block; overflow: hidden;">
                        <span data-hero-baris style="display: inline-block;">
                            pantau <span class="kata-aksen">progresnya</span>.
                        </span>
                    </span>
                </h1>
                <p class="deskripsi-hero" data-hero-lanjutan>
                    Siswa mencatat kehadiran dan kegiatan di DUDI. Pembimbing memverifikasi jurnal, sementara sekolah memantau progresnya.
                </p>
                <div class="aksi-hero" data-hero-lanjutan>
                    @auth
                        <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="tombol tombol-utama">Buka Panel Kerja</a>
                    @else
                        <a href="{{ route('register') }}" class="tombol tombol-utama">Daftar Akun Siswa</a>
                        <a href="{{ route('login') }}" class="tombol tombol-sekunder">Masuk</a>
                    @endauth
                </div>
                <div class="hero-kepercayaan" data-hero-lanjutan>
                    <span>Untuk siswa, pembimbing, dan Hubin</span>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-blob" aria-hidden="true"></div>

                <aside class="lembar-catatan" aria-label="Jurnal Prakerin terbaru">
                    <div class="lembar-kepala">
                        <div>
                            <span class="label-panel">Aktivitas terbaru</span>
                            <h2 class="lembar-judul">Jurnal Prakerin</h2>
                        </div>
                        <span class="ikon-panel"><i data-lucide="book-open" aria-hidden="true"></i></span>
                    </div>

                    @forelse ($logTerbaru as $jurnal)
                        <div class="lembar-baris" data-log-baris>
                            <span class="lembar-jam">
                                {{ $jurnal->diverifikasi_pada ? $jurnal->diverifikasi_pada->format('H:i') : $jurnal->tanggal->format('d/m') }}
                            </span>
                            <div>
                                <div class="lembar-nama">{{ $jurnal->penempatan->siswa->user->name }}</div>
                                <div class="lembar-kegiatan">{{ \Illuminate\Support\Str::limit($jurnal->kegiatan, 68) }}</div>
                            </div>
                            <x-status :nilai="$jurnal->status" />
                        </div>
                    @empty
                        <div class="log-kosong">
                            <span class="log-kosong-ikon"><i data-lucide="file-text" aria-hidden="true"></i></span>
                            <p>Jurnal yang disetujui akan tampil di sini.</p>
                        </div>
                    @endforelse
                </aside>
            </div>
        </div>
    </section>

    <section class="seksi-statistik" aria-label="Ringkasan data Prakerin">
        <div class="wadah-publik">
            <div class="strip-angka">
                <div class="strip-item">
                    <div class="strip-label">Siswa PKL Terdaftar</div>
                    <div class="strip-nilai" data-hitung="{{ $totalSiswa }}">{{ $totalSiswa }}</div>
                    <div class="strip-catatan">Peserta aktif lintas tujuh jurusan</div>
                </div>
                <div class="strip-item">
                    <div class="strip-label">DUDI Mitra Aktif</div>
                    <div class="strip-nilai" data-hitung="{{ $totalDudiAktif }}">{{ $totalDudiAktif }}</div>
                    <div class="strip-catatan">Perusahaan dan instansi mitra sekolah</div>
                </div>
                <div class="strip-item">
                    <div class="strip-label">Jurnal Kegiatan Tercatat</div>
                    <div class="strip-nilai" data-hitung="{{ $totalJurnal }}">{{ $totalJurnal }}</div>
                    <div class="strip-catatan">Catatan harian terhubung ke pembimbing</div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="seksi-home seksi-fitur">
        <div class="wadah-publik">
            <div class="kepala-seksi">
                <p class="label-seksi">Fitur utama</p>
                <h2 class="judul-seksi">Presensi, jurnal, dan penilaian dalam satu alur</h2>
                <p class="teks-seksi">Setiap peran mendapat informasi yang dibutuhkan selama pelaksanaan Prakerin.</p>
            </div>

            <div class="grid-fitur">
                <article class="kartu-fitur" data-ungkap>
                    <span class="ikon-fitur ikon-ungu"><i data-lucide="qr-code" aria-hidden="true"></i></span>
                    <h3>Presensi QR</h3>
                    <p>Catat kehadiran di lokasi DUDI dengan pemindaian kode QR harian.</p>
                </article>
                <article class="kartu-fitur" data-ungkap>
                    <span class="ikon-fitur ikon-pink"><i data-lucide="book-open" aria-hidden="true"></i></span>
                    <h3>Jurnal terverifikasi</h3>
                    <p>Dokumentasikan kegiatan dan kendala, lalu kirim ke pembimbing sekolah.</p>
                </article>
                <article class="kartu-fitur" data-ungkap>
                    <span class="ikon-fitur ikon-jingga"><i data-lucide="users" aria-hidden="true"></i></span>
                    <h3>Kolaborasi pembimbing</h3>
                    <p>Guru dapat memantau siswa, mencatat kunjungan, dan memverifikasi jurnal.</p>
                </article>
                <article class="kartu-fitur" data-ungkap>
                    <span class="ikon-fitur ikon-lavender"><i data-lucide="clipboard-check" aria-hidden="true"></i></span>
                    <h3>Rekap terstruktur</h3>
                    <p>Data kegiatan dan penilaian tersimpan untuk memudahkan pemantauan.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="seksi-home seksi-alur">
        <div class="wadah-publik">
            <div class="kepala-seksi kepala-seksi-tengah">
                <p class="label-seksi">Alur kerja</p>
                <h2 class="judul-seksi">Tiga langkah sepanjang Prakerin</h2>
                <p class="teks-seksi">Aktivitas harian terhubung dari siswa hingga pembimbing.</p>
            </div>

            <div class="grid-alur">
                <article class="baris-cara-kerja" data-ungkap>
                    <div class="nomor-langkah">01</div>
                    <span class="ikon-alur"><i data-lucide="qr-code" aria-hidden="true"></i></span>
                    <h3 class="judul-langkah">Absen QR</h3>
                    <p class="deskripsi-langkah teks-redup">
                        Siswa memindai kode QR harian yang tersedia di tempat DUDI untuk mencatat kehadiran.
                    </p>
                </article>
                <article class="baris-cara-kerja" data-ungkap>
                    <div class="nomor-langkah">02</div>
                    <span class="ikon-alur"><i data-lucide="file-text" aria-hidden="true"></i></span>
                    <h3 class="judul-langkah">Jurnal harian</h3>
                    <p class="deskripsi-langkah teks-redup">
                        Catat kegiatan dan kendala, lalu kirim jurnal kepada pembimbing untuk diverifikasi.
                    </p>
                </article>
                <article class="baris-cara-kerja" data-ungkap>
                    <div class="nomor-langkah">03</div>
                    <span class="ikon-alur"><i data-lucide="shield-check" aria-hidden="true"></i></span>
                    <h3 class="judul-langkah">Evaluasi progres</h3>
                    <p class="deskripsi-langkah teks-redup">
                        Pembimbing mencatat kunjungan dan penilaian sebagai bagian dari rekap Prakerin.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section id="mitra-dudi" class="seksi-home seksi-mitra">
        <div class="wadah-publik kepala-mitra">
            <div>
                <p class="label-seksi">Kolaborasi industri</p>
                <h2 class="judul-seksi">Tempat praktik dari mitra DUDI</h2>
                <p class="teks-seksi">Lihat mitra aktif dan kompetensi keahlian yang terkait.</p>
            </div>
            <span class="lencana-mitra"><i data-lucide="building-2" aria-hidden="true"></i> Mitra sekolah</span>
        </div>

        @if ($daftarMitra->isNotEmpty())
            <div class="daftar-mitra" aria-label="Daftar mitra DUDI">
                <div class="daftar-mitra-list">
                    @foreach ($daftarMitra as $mitra)
                        <span class="mitra-item">
                            {{ $mitra->nama }} <span class="teks-kecil">{{ $mitra->kota }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        @else
            <div class="wadah-publik">
                <p class="pesan-mitra">Daftar mitra aktif akan ditampilkan di sini.</p>
            </div>
        @endif

        <div class="wadah-publik bagian-jurusan">
            <div class="kepala-jurusan">
                <div>
                    <p class="label-seksi">Sebaran penempatan</p>
                    <h3 class="judul-subseksi">Mitra per kompetensi keahlian</h3>
                </div>
                <span class="catatan-jurusan">Program Keahlian {{ config('app.school_name') }}</span>
            </div>

            <div class="tabel-jurusan">
                @forelse ($daftarJurusan as $jurusan)
                    <div class="baris-jurusan" data-ungkap>
                        <span class="kode-jurusan">{{ $jurusan->kode }}</span>
                        <span class="nama-jurusan">{{ $jurusan->nama }}</span>
                        <span class="jumlah-jurusan">{{ $jurusan->jumlah_dudi }} mitra aktif</span>
                    </div>
                @empty
                    <p class="pesan-mitra">Data kompetensi keahlian belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="seksi-gabung">
        <div class="wadah-publik gabung-grid">
            <div>
                <p class="label-seksi">Akses sistem</p>
                <h2 class="judul-seksi">Mulai catat kegiatan Prakerinmu.</h2>
                <p class="teks-seksi">Daftar sebagai siswa atau masuk ke panel sesuai peranmu.</p>
                <div class="aksi-hero aksi-gabung">
                    @auth
                        <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="tombol tombol-utama">Buka Panel Kerja</a>
                    @else
                        <a href="{{ route('register') }}" class="tombol tombol-utama">Daftar Akun Siswa <i data-lucide="arrow-up" aria-hidden="true"></i></a>
                        <a href="{{ route('login') }}" class="tombol tombol-sekunder">Masuk</a>
                    @endauth
                </div>
            </div>
            <div class="kartu-gabung" aria-label="Ringkasan manfaat sistem Prakerin">
                <div class="gabung-ilustrasi" aria-hidden="true">
                    <span class="gabung-orbit orbit-satu"></span>
                    <span class="gabung-orbit orbit-dua"></span>
                    <span class="gabung-ikon"><i data-lucide="graduation-cap"></i></span>
                    <span class="gabung-mini mini-satu"><i data-lucide="check"></i></span>
                    <span class="gabung-mini mini-dua"><i data-lucide="book-open"></i></span>
                </div>
                <div class="gabung-keterangan">
                    <strong>Rekap aktivitas Prakerin</strong>
                    <span>Siswa · Pembimbing · Mitra DUDI</span>
                </div>
            </div>
        </div>
    </section>
@endsection
