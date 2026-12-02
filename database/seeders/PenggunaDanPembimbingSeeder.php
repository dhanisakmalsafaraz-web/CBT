<?php

namespace Database\Seeders;

use App\Models\Pembimbing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaDanPembimbingSeeder extends Seeder
{
    public function run(): void
    {
        $passwordDefault = Hash::make('admin12345');

        // Akun admin Hubin demo
        User::create([
            'name' => 'Ratna Dewi Sari',
            'email' => 'admin@logbook.test',
            'password' => $passwordDefault,
            'role' => 'admin',
            'no_hp' => '081280010001',
        ]);

        // 6 pembimbing termasuk akun demo guru@logbook.test
        $daftarPembimbing = [
            [
                'name' => 'Sri Rahayu, S.Kom',
                'email' => 'guru@logbook.test',
                'no_hp' => '081280020001',
                'nip' => '198604122014022001',
                'bidang' => 'Pengembangan Perangkat Lunak',
            ],
            [
                'name' => 'Hendra Gunawan, S.Pd',
                'email' => 'hendra.gunawan@logbook.test',
                'no_hp' => '081280020002',
                'nip' => '198409152012011002',
                'bidang' => 'Jaringan dan Infrastruktur IT',
            ],
            [
                'name' => 'Dewi Anggraini, S.Sn',
                'email' => 'dewi.anggraini@logbook.test',
                'no_hp' => '081280020003',
                'nip' => '198902242015032004',
                'bidang' => 'Desain Komunikasi Visual',
            ],
            [
                'name' => 'Agus Setiawan, S.T.',
                'email' => 'agus.setiawan@logbook.test',
                'no_hp' => '081280020004',
                'nip' => '198211032010011005',
                'bidang' => 'Perkantoran dan Pemasaran',
            ],
            [
                'name' => 'Lilis Suryani, S.Pd',
                'email' => 'lilis.suryani@logbook.test',
                'no_hp' => '081280020005',
                'nip' => '198707192014022006',
                'bidang' => 'Kuliner dan Jasa Boga',
            ],
            [
                'name' => 'Yusuf Hidayat, M.Pd',
                'email' => 'yusuf.hidayat@logbook.test',
                'no_hp' => '081280020006',
                'nip' => '198105282009021007',
                'bidang' => 'Perhotelan dan Layanan Tamu',
            ],
            [
                'name' => 'dhanis',
                'email' => 'dhanis@logbook.test',
                'no_hp' => '08123456789',
                'nip' => '198105282009021007',
                'bidang' => 'jagoan programming',
            ],
        ];

        foreach ($daftarPembimbing as $item) {
            $user = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => $passwordDefault,
                'role' => 'pembimbing',
                'no_hp' => $item['no_hp'],
            ]);

            Pembimbing::create([
                'user_id' => $user->id,
                'nip' => $item['nip'],
                'bidang' => $item['bidang'],
            ]);
        }
    }
}
