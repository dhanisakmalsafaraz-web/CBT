<?php

namespace Database\Seeders;

use App\Models\Dudi;
use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class DudiSeeder extends Seeder
{
    public function run(): void
    {
        $jurusan = Jurusan::pluck('id', 'kode');

        $daftarDudi = [
            // PPLG
            [
                'nama' => 'PT Sinar Kode Nusantara',
                'bidang' => 'Pengembangan Aplikasi Web',
                'alamat' => 'Jl. Pajajaran No. 84, Baranangsiang',
                'kota' => 'Bogor',
                'kontak_person' => 'Bagus Prakoso',
                'no_telp' => '0251-8312401',
                'email' => 'hrd@sinarkode.test',
                'jurusan_id' => $jurusan['PPLG'],
                'kuota' => 4,
                'aktif' => true,
            ],
            [
                'nama' => 'CV Lentera Sistem Bogor',
                'bidang' => 'Perangkat Lunak dan Sistem Informasi',
                'alamat' => 'Jl. Ahmad Yani No. 29, Tanah Sareal',
                'kota' => 'Bogor',
                'kontak_person' => 'Nadia Kusuma',
                'no_telp' => '0251-8349120',
                'email' => 'magang@lenterasistem.test',
                'jurusan_id' => $jurusan['PPLG'],
                'kuota' => 2,
                'aktif' => true,
            ],
            // DKV
            [
                'nama' => 'Studio Aksara Visual',
                'bidang' => 'Desain Grafis dan Branding',
                'alamat' => 'Jl. Taman Kencana No. 12, Babakan',
                'kota' => 'Bogor',
                'kontak_person' => 'Rizky Darmawan',
                'no_telp' => '0251-8390112',
                'email' => 'studio@aksaravisual.test',
                'jurusan_id' => $jurusan['DKV'],
                'kuota' => 4,
                'aktif' => true,
            ],
            [
                'nama' => 'Ruang Rupa Kreatif',
                'bidang' => 'Produksi Konten dan Ilustrasi',
                'alamat' => 'Jl. Margonda Raya No. 214, Beji',
                'kota' => 'Depok',
                'kontak_person' => 'Tania Wulandari',
                'no_telp' => '021-7721890',
                'email' => 'kontak@ruangrupa.test',
                'jurusan_id' => $jurusan['DKV'],
                'kuota' => 3,
                'aktif' => true,
            ],
            // TJKT
            [
                'nama' => 'PT Jala Data Pakuan',
                'bidang' => 'Penyedia Jaringan dan Infrastruktur',
                'alamat' => 'Jl. Sholeh Iskandar Km. 6, Kedungbadak',
                'kota' => 'Bogor',
                'kontak_person' => 'Fajar Ramadhan',
                'no_telp' => '0251-7541098',
                'email' => 'noc@jalapakuan.test',
                'jurusan_id' => $jurusan['TJKT'],
                'kuota' => 5,
                'aktif' => true,
            ],
            [
                'nama' => 'CV Pilar Akses Cibinong',
                'bidang' => 'Instalasi Jaringan dan Server',
                'alamat' => 'Jl. Tegar Beriman No. 45, Pakansari',
                'kota' => 'Kab. Bogor',
                'kontak_person' => 'Dimas Saputra',
                'no_telp' => '021-8791452',
                'email' => 'teknis@pilarakses.test',
                'jurusan_id' => $jurusan['TJKT'],
                'kuota' => 3,
                'aktif' => true,
            ],
            // MPLB
            [
                'nama' => 'Koperasi Niaga Padjadjaran',
                'bidang' => 'Administrasi Keuangan dan Kearsipan',
                'alamat' => 'Jl. Otista No. 56, Sukasari',
                'kota' => 'Bogor',
                'kontak_person' => 'Siti Marlina',
                'no_telp' => '0251-8327710',
                'email' => 'admin@niagapadjadjaran.test',
                'jurusan_id' => $jurusan['MPLB'],
                'kuota' => 4,
                'aktif' => true,
            ],
            [
                'nama' => 'PT Cakrawala Tata Kelola',
                'bidang' => 'Layanan Bisnis dan Sekretaris',
                'alamat' => 'Jl. MH Thamrin Kav. 8, Sentul City',
                'kota' => 'Kab. Bogor',
                'kontak_person' => 'Wahyu Nugroho',
                'no_telp' => '021-8796223',
                'email' => 'pkl@cakrawalatata.test',
                'jurusan_id' => $jurusan['MPLB'],
                'kuota' => 3,
                'aktif' => true,
            ],
            // KLN
            [
                'nama' => 'Dapur Sunda Wangun',
                'bidang' => 'Restoran dan Tata Boga Nusantara',
                'alamat' => 'Jl. Raya Wangun No. 118, Sindangsari',
                'kota' => 'Bogor',
                'kontak_person' => 'Chef Budi Santoso',
                'no_telp' => '0251-8245990',
                'email' => 'dapur@sundawangun.test',
                'jurusan_id' => $jurusan['KLN'],
                'kuota' => 6,
                'aktif' => true,
            ],
            [
                'nama' => 'Roti Hangat Ciawi',
                'bidang' => 'Produksi Pastri dan Rotiseri',
                'alamat' => 'Jl. Raya Puncak No. 32, Ciawi',
                'kota' => 'Kab. Bogor',
                'kontak_person' => 'Maya Puspita',
                'no_telp' => '0251-8243118',
                'email' => 'hr@rotihangat.test',
                'jurusan_id' => $jurusan['KLN'],
                'kuota' => 4,
                'aktif' => true,
            ],
            // PMN
            [
                'nama' => 'Toserba Pelita Tajur',
                'bidang' => 'Ritel Modern dan Merchandising',
                'alamat' => 'Jl. Raya Tajur No. 73, Muarasari',
                'kota' => 'Bogor',
                'kontak_person' => 'Rendi Kurniawan',
                'no_telp' => '0251-8356440',
                'email' => 'hrd@pelitatajur.test',
                'jurusan_id' => $jurusan['PMN'],
                'kuota' => 5,
                'aktif' => true,
            ],
            [
                'nama' => 'Agensi Arus Niaga',
                'bidang' => 'Pemasaran Digital dan E-Commerce',
                'alamat' => 'Jl. Juanda No. 19, Gudang',
                'kota' => 'Bogor',
                'kontak_person' => 'Citra Lestari',
                'no_telp' => '0251-8389012',
                'email' => 'tim@arusniaga.test',
                'jurusan_id' => $jurusan['PMN'],
                'kuota' => 3,
                'aktif' => true,
            ],
            // HTL
            [
                'nama' => 'Hotel Lembah Salak',
                'bidang' => 'Perhotelan dan Layanan Resepsionis',
                'alamat' => 'Jl. Raya Cihideung No. 25, Cijeruk',
                'kota' => 'Kab. Bogor',
                'kontak_person' => 'Arif Rahman',
                'no_telp' => '0251-8217740',
                'email' => 'hr@lembahsalak.test',
                'jurusan_id' => $jurusan['HTL'],
                'kuota' => 4,
                'aktif' => true,
            ],
            [
                'nama' => 'Penginapan Kebun Raya',
                'bidang' => 'Housekeeping dan Tata Graha',
                'alamat' => 'Jl. Jalak Harupat No. 41, Sempur',
                'kota' => 'Bogor',
                'kontak_person' => 'Novi Permatasari',
                'no_telp' => '0251-8319904',
                'email' => 'info@kebunrayainn.test',
                'jurusan_id' => $jurusan['HTL'],
                'kuota' => 3,
                'aktif' => false,
            ],
        ];

        foreach ($daftarDudi as $item) {
            Dudi::create($item);
        }
    }
}
