<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $passwordDefault = Hash::make('admin12345');
        $jurusan = Jurusan::pluck('id', 'kode');

        $daftarSiswa = [
            // PPLG (4 siswa, nomor 1 adalah siswa@logbook.test)
            ['name' => 'Rafi Maulana', 'email' => 'siswa@logbook.test', 'kode' => 'PPLG', 'nis' => '12501001', 'kelas' => 'XI PPLG-1', 'no_hp' => '085710010001'],
            ['name' => 'Nabila Azzahra', 'email' => 'nabila.azzahra@logbook.test', 'kode' => 'PPLG', 'nis' => '12501002', 'kelas' => 'XI PPLG-1', 'no_hp' => '085710010002'],
            ['name' => 'Farel Adriansyah', 'email' => 'farel.adriansyah@logbook.test', 'kode' => 'PPLG', 'nis' => '12501003', 'kelas' => 'XI PPLG-2', 'no_hp' => '085710010003'],
            ['name' => 'Salsa Putriani', 'email' => 'salsa.putriani@logbook.test', 'kode' => 'PPLG', 'nis' => '12501004', 'kelas' => 'XI PPLG-2', 'no_hp' => '085710010004'],

            // DKV (4 siswa)
            ['name' => 'Bima Sakti Nugraha', 'email' => 'bima.sakti@logbook.test', 'kode' => 'DKV', 'nis' => '12502001', 'kelas' => 'XI DKV-1', 'no_hp' => '085710020001'],
            ['name' => 'Keisha Amanda', 'email' => 'keisha.amanda@logbook.test', 'kode' => 'DKV', 'nis' => '12502002', 'kelas' => 'XI DKV-1', 'no_hp' => '085710020002'],
            ['name' => 'Galang Pratama', 'email' => 'galang.pratama@logbook.test', 'kode' => 'DKV', 'nis' => '12502003', 'kelas' => 'XI DKV-2', 'no_hp' => '085710020003'],
            ['name' => 'Zahra Maulida', 'email' => 'zahra.maulida@logbook.test', 'kode' => 'DKV', 'nis' => '12502004', 'kelas' => 'XI DKV-2', 'no_hp' => '085710020004'],

            // TJKT (4 siswa)
            ['name' => 'Ilham Firmansyah', 'email' => 'ilham.firmansyah@logbook.test', 'kode' => 'TJKT', 'nis' => '12503001', 'kelas' => 'XI TJKT-1', 'no_hp' => '085710030001'],
            ['name' => 'Dinda Rahmawati', 'email' => 'dinda.rahmawati@logbook.test', 'kode' => 'TJKT', 'nis' => '12503002', 'kelas' => 'XI TJKT-1', 'no_hp' => '085710030002'],
            ['name' => 'Raka Wijaya', 'email' => 'raka.wijaya@logbook.test', 'kode' => 'TJKT', 'nis' => '12503003', 'kelas' => 'XI TJKT-2', 'no_hp' => '085710030003'],
            ['name' => 'Tiara Oktaviani', 'email' => 'tiara.oktaviani@logbook.test', 'kode' => 'TJKT', 'nis' => '12503004', 'kelas' => 'XI TJKT-2', 'no_hp' => '085710030004'],

            // MPLB (4 siswa)
            ['name' => 'Aulia Nurul Huda', 'email' => 'aulia.nurul@logbook.test', 'kode' => 'MPLB', 'nis' => '12504001', 'kelas' => 'XI MPLB-1', 'no_hp' => '085710040001'],
            ['name' => 'Bagas Triyanto', 'email' => 'bagas.triyanto@logbook.test', 'kode' => 'MPLB', 'nis' => '12504002', 'kelas' => 'XI MPLB-1', 'no_hp' => '085710040002'],
            ['name' => 'Mutiara Lestari', 'email' => 'mutiara.lestari@logbook.test', 'kode' => 'MPLB', 'nis' => '12504003', 'kelas' => 'XI MPLB-2', 'no_hp' => '085710040003'],
            ['name' => 'Rizki Fadillah', 'email' => 'rizki.fadillah@logbook.test', 'kode' => 'MPLB', 'nis' => '12504004', 'kelas' => 'XI MPLB-2', 'no_hp' => '085710040004'],

            // KLN (4 siswa)
            ['name' => 'Siti Khadijah', 'email' => 'siti.khadijah@logbook.test', 'kode' => 'KLN', 'nis' => '12505001', 'kelas' => 'XI KLN-1', 'no_hp' => '085710050001'],
            ['name' => 'Yoga Permana', 'email' => 'yoga.permana@logbook.test', 'kode' => 'KLN', 'nis' => '12505002', 'kelas' => 'XI KLN-1', 'no_hp' => '085710050002'],
            ['name' => 'Anisa Febrianti', 'email' => 'anisa.febrianti@logbook.test', 'kode' => 'KLN', 'nis' => '12505003', 'kelas' => 'XI KLN-2', 'no_hp' => '085710050003'],
            ['name' => 'Reza Alamsyah', 'email' => 'reza.alamsyah@logbook.test', 'kode' => 'KLN', 'nis' => '12505004', 'kelas' => 'XI KLN-2', 'no_hp' => '085710050004'],

            // PMN (4 siswa)
            ['name' => 'Putri Amelia', 'email' => 'putri.amelia@logbook.test', 'kode' => 'PMN', 'nis' => '12506001', 'kelas' => 'XI PMN-1', 'no_hp' => '085710060001'],
            ['name' => 'Dicky Setiadi', 'email' => 'dicky.setiadi@logbook.test', 'kode' => 'PMN', 'nis' => '12506002', 'kelas' => 'XI PMN-1', 'no_hp' => '085710060002'],
            ['name' => 'Intan Cahyani', 'email' => 'intan.cahyani@logbook.test', 'kode' => 'PMN', 'nis' => '12506003', 'kelas' => 'XI PMN-2', 'no_hp' => '085710060003'],
            ['name' => 'Hafiz Alfarizi', 'email' => 'hafiz.alfarizi@logbook.test', 'kode' => 'PMN', 'nis' => '12506004', 'kelas' => 'XI PMN-2', 'no_hp' => '085710060004'],

            // HTL (4 siswa)
            ['name' => 'Nayla Safitri', 'email' => 'nayla.safitri@logbook.test', 'kode' => 'HTL', 'nis' => '12507001', 'kelas' => 'XI HTL-1', 'no_hp' => '085710070001'],
            ['name' => 'Taufik Hidayatullah', 'email' => 'taufik.hidayat@logbook.test', 'kode' => 'HTL', 'nis' => '12507002', 'kelas' => 'XI HTL-1', 'no_hp' => '085710070002'],
            ['name' => 'Vina Oktavia', 'email' => 'vina.oktavia@logbook.test', 'kode' => 'HTL', 'nis' => '12507003', 'kelas' => 'XI HTL-2', 'no_hp' => '085710070003'],
            ['name' => 'Aldi Prasetyo', 'email' => 'aldi.prasetyo@logbook.test', 'kode' => 'HTL', 'nis' => '12507004', 'kelas' => 'XI HTL-2', 'no_hp' => '085710070004'],
        ];

        foreach ($daftarSiswa as $item) {
            $user = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => $passwordDefault,
                'role' => 'siswa',
                'no_hp' => $item['no_hp'],
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'jurusan_id' => $jurusan[$item['kode']],
                'nis' => $item['nis'],
                'kelas' => $item['kelas'],
                'angkatan' => 2025,
            ]);
        }
    }
}
