<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $daftarJurusan = [
            ['kode' => 'PPLG', 'nama' => 'Pengembangan Perangkat Lunak dan Gim'],
            ['kode' => 'DKV', 'nama' => 'Desain Komunikasi Visual'],
            ['kode' => 'TJKT', 'nama' => 'Teknik Jaringan Komputer dan Telekomunikasi'],
            ['kode' => 'MPLB', 'nama' => 'Manajemen Perkantoran dan Layanan Bisnis'],
            ['kode' => 'KLN', 'nama' => 'Kuliner'],
            ['kode' => 'PMN', 'nama' => 'Pemasaran'],
            ['kode' => 'HTL', 'nama' => 'Perhotelan'],
        ];

        foreach ($daftarJurusan as $item) {
            Jurusan::create($item);
        }
    }
}
