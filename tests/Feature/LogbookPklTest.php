<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Dudi;
use App\Models\Jurnal;
use App\Models\Jurusan;
use App\Models\Penempatan;
use App\Models\QrAbsensi;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LogbookPklTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_home_menampilkan_statistik_dan_mitra(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Logbook PKL');
        $response->assertSee('SMK Wikrama Bogor');
        $response->assertSee('PT Sinar Kode Nusantara');
        $response->assertSee('PPLG');
    }

    public function test_registrasi_siswa_membuat_user_dan_profil_siswa(): void
    {
        $jurusan = Jurusan::where('kode', 'PPLG')->firstOrFail();

        $response = $this->post('/register', [
            'name' => 'Siswa Baru Uji',
            'email' => 'siswabaru@logbook.test',
            'no_hp' => '081234567890',
            'nis' => '12599999',
            'kelas' => 'XI PPLG-3',
            'jurusan_id' => $jurusan->id,
            'angkatan' => 2025,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/siswa');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'siswabaru@logbook.test', 'role' => 'siswa']);
        $this->assertDatabaseHas('siswas', ['nis' => '12599999', 'jurusan_id' => $jurusan->id]);
    }

    public function test_proteksi_role_dan_middleware_penempatan_aktif(): void
    {
        $admin = User::where('email', 'admin@logbook.test')->firstOrFail();
        $pembimbing = User::where('email', 'guru@logbook.test')->firstOrFail();
        $siswaBelumPkl = User::where('email', 'aldi.prasetyo@logbook.test')->firstOrFail();

        // Siswa tidak boleh buka area admin atau pembimbing
        $this->actingAs($siswaBelumPkl)->get('/admin')->assertStatus(403);
        $this->actingAs($siswaBelumPkl)->get('/pembimbing')->assertStatus(403);

        // Pembimbing tidak boleh buka area admin atau siswa
        $this->actingAs($pembimbing)->get('/admin')->assertStatus(403);
        $this->actingAs($pembimbing)->get('/siswa')->assertStatus(403);

        // Admin tidak boleh buka area pembimbing atau siswa
        $this->actingAs($admin)->get('/pembimbing')->assertStatus(403);
        $this->actingAs($admin)->get('/siswa')->assertStatus(403);

        // Siswa tanpa penempatan aktif diarahkan saat akses absen, jurnal, atau nilai
        $this->actingAs($siswaBelumPkl)->get('/siswa/absen')->assertRedirect('/siswa/penempatan');
        $this->actingAs($siswaBelumPkl)->get('/siswa/jurnals')->assertRedirect('/siswa/penempatan');
        $this->actingAs($siswaBelumPkl)->get('/siswa/nilai')->assertRedirect('/siswa/penempatan');
    }

    public function test_crud_data_master_jurusan_dan_validasi_relasi(): void
    {
        $admin = User::where('email', 'admin@logbook.test')->firstOrFail();

        $this->actingAs($admin)->post('/admin/jurusans', [
            'kode' => 'ANIM',
            'nama' => 'Animasi',
        ])->assertRedirect('/admin/jurusans');

        $jurusan = Jurusan::where('kode', 'ANIM')->firstOrFail();

        $this->actingAs($admin)->put('/admin/jurusans/' . $jurusan->id, [
            'kode' => 'ANIM',
            'nama' => 'Animasi Digital',
        ])->assertRedirect('/admin/jurusans');

        $this->assertDatabaseHas('jurusans', ['id' => $jurusan->id, 'nama' => 'Animasi Digital']);

        // Jurusan baru tanpa relasi bisa dihapus
        $this->actingAs($admin)->delete('/admin/jurusans/' . $jurusan->id)
            ->assertRedirect('/admin/jurusans');
        $this->assertDatabaseMissing('jurusans', ['id' => $jurusan->id]);

        // Jurusan PPLG yang masih dipakai siswa/DUDI tidak boleh dihapus
        $pplg = Jurusan::where('kode', 'PPLG')->firstOrFail();
        $this->actingAs($admin)->delete('/admin/jurusans/' . $pplg->id)
            ->assertSessionHas('galat');
        $this->assertDatabaseHas('jurusans', ['id' => $pplg->id]);
    }

    public function test_filter_dan_whitelist_sorting_aman_dari_kolom_sembarang(): void
    {
        $admin = User::where('email', 'admin@logbook.test')->firstOrFail();

        // Parameter sort sembarang tidak boleh membuat SQL error
        $this->actingAs($admin)
            ->get('/admin/dudis?q=Bogor&sort=drop_table_users&arah=invalid')
            ->assertStatus(200)
            ->assertSee('PT Sinar Kode Nusantara');

        $this->actingAs($admin)
            ->get('/admin/absensis?sort=kolom_ngawur&arah=asc')
            ->assertStatus(200);
    }

    public function test_alur_lengkap_pkl_dan_kasus_batas_kuota_serta_qr(): void
    {
        $admin = User::where('email', 'admin@logbook.test')->firstOrFail();
        $pembimbingUser = User::where('email', 'guru@logbook.test')->firstOrFail();
        $pembimbing = $pembimbingUser->pembimbing;

        // Buat siswa baru PPLG tanpa penempatan
        $pplg = Jurusan::where('kode', 'PPLG')->firstOrFail();
        $userBaru = User::create([
            'name' => 'Bagus Pratama',
            'email' => 'bagus.uji@logbook.test',
            'password' => Hash::make('admin12345'),
            'role' => 'siswa',
        ]);
        $siswaBaru = Siswa::create([
            'user_id' => $userBaru->id,
            'jurusan_id' => $pplg->id,
            'nis' => '12588888',
            'kelas' => 'XI PPLG-1',
            'angkatan' => 2025,
        ]);

        // Kasus batas 1: CV Lentera Sistem Bogor sudah penuh kuota (2/2)
        $dudiPenuh = Dudi::where('nama', 'CV Lentera Sistem Bogor')->firstOrFail();
        $this->actingAs($userBaru)->post('/siswa/penempatan', [
            'dudi_id' => $dudiPenuh->id,
            'tanggal_mulai' => today()->toDateString(),
            'tanggal_selesai' => today()->addDays(60)->toDateString(),
        ])->assertSessionHas('galat');

        // Ajukan ke PT Sinar Kode Nusantara (masih ada kuota)
        $dudiTersedia = Dudi::where('nama', 'PT Sinar Kode Nusantara')->firstOrFail();
        $this->actingAs($userBaru)->post('/siswa/penempatan', [
            'dudi_id' => $dudiTersedia->id,
            'tanggal_mulai' => today()->toDateString(),
            'tanggal_selesai' => today()->addDays(60)->toDateString(),
        ])->assertRedirect('/siswa/penempatan');

        $penempatan = Penempatan::where('siswa_id', $siswaBaru->id)->firstOrFail();
        $this->assertEquals('diajukan', $penempatan->status);

        // Admin menyetujui penempatan
        $this->actingAs($admin)->post('/admin/penempatans/' . $penempatan->id . '/setujui', [
            'pembimbing_id' => $pembimbing->id,
            'tanggal_mulai' => today()->toDateString(),
            'tanggal_selesai' => today()->addDays(60)->toDateString(),
        ])->assertSessionHas('sukses');

        $penempatan->refresh();
        $this->assertEquals('disetujui', $penempatan->status);

        // Kasus batas 2: Scan QR kemarin dan QR DUDI lain harus ditolak
        $qrKemarin = QrAbsensi::where('dudi_id', $dudiTersedia->id)
            ->whereDate('tanggal', today()->subDay())
            ->firstOrFail();
        $qrDudiLain = QrAbsensi::where('dudi_id', $dudiPenuh->id)
            ->whereDate('tanggal', today())
            ->firstOrFail();

        $this->actingAs($userBaru)->post('/siswa/absen/scan', ['token' => $qrKemarin->token])
            ->assertSessionHas('galat');
        $this->actingAs($userBaru)->post('/siswa/absen/scan', ['token' => $qrDudiLain->token])
            ->assertSessionHas('galat');

        // Scan QR hari ini yang valid -> catat jam_masuk
        $qrValid = QrAbsensi::where('dudi_id', $dudiTersedia->id)
            ->whereDate('tanggal', today())
            ->firstOrFail();
        $this->actingAs($userBaru)->post('/siswa/absen/scan', ['token' => $qrValid->token])
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('absensis', [
            'penempatan_id' => $penempatan->id,
            'status' => 'hadir',
            'metode' => 'qr',
        ]);

        // Scan pulang sebelum 1 jam harus ditolak
        $this->actingAs($userBaru)->post('/siswa/absen/scan', ['token' => $qrValid->token])
            ->assertSessionHas('galat');

        // Simulasikan jam masuk sudah lewat 90 menit lalu scan pulang berhasil
        Absensi::where('penempatan_id', $penempatan->id)->update([
            'jam_masuk' => now()->subMinutes(90)->format('H:i:s'),
        ]);
        $this->actingAs($userBaru)->post('/siswa/absen/scan', ['token' => $qrValid->token])
            ->assertSessionHas('sukses');

        // Siswa menulis dan mengajukan jurnal
        $this->actingAs($userBaru)->post('/siswa/jurnals', [
            'tanggal' => today()->toDateString(),
            'kegiatan' => 'Membuat modul laporan harian dan pengujian fitur.',
            'kendala' => 'Tidak ada kendala berarti.',
            'aksi' => 'diajukan',
        ])->assertRedirect('/siswa/jurnals');

        $jurnal = Jurnal::where('penempatan_id', $penempatan->id)->firstOrFail();
        $this->assertEquals('diajukan', $jurnal->status);

        // Pembimbing memverifikasi jurnal menjadi disetujui
        $this->actingAs($pembimbingUser)->post('/pembimbing/jurnals/' . $jurnal->id . '/verifikasi', [
            'aksi' => 'disetujui',
            'catatan_pembimbing' => 'Bagus dan jelas.',
        ])->assertSessionHas('sukses');

        $this->assertDatabaseHas('jurnals', ['id' => $jurnal->id, 'status' => 'disetujui']);

        // Pembimbing mengisi nilai akhir -> status penempatan menjadi selesai
        $this->actingAs($pembimbingUser)->post('/pembimbing/penilaians/' . $penempatan->id, [
            'nilai_disiplin' => 92,
            'nilai_kompetensi' => 90,
            'nilai_komunikasi' => 88,
            'nilai_tanggung_jawab' => 94,
            'catatan' => 'Sangat baik selama pelaksanaan PKL.',
        ])->assertRedirect('/pembimbing/siswa');

        $this->assertDatabaseHas('penilaians', ['penempatan_id' => $penempatan->id, 'predikat' => 'A']);
        $this->assertDatabaseHas('penempatans', ['id' => $penempatan->id, 'status' => 'selesai']);

        // Siswa tetap bisa melihat nilai akhirnya
        $this->actingAs($userBaru)->get('/siswa/nilai')
            ->assertStatus(200)
            ->assertSee('91.00');
    }

    public function test_export_pdf_dan_excel_menghasilkan_file_valid(): void
    {
        $admin = User::where('email', 'admin@logbook.test')->firstOrFail();
        $pembimbing = User::where('email', 'guru@logbook.test')->firstOrFail();
        $siswaDemo = User::where('email', 'siswa@logbook.test')->firstOrFail()->siswa;

        $excelResponse = $this->actingAs($admin)->get('/admin/export/absensi');
        $excelResponse->assertStatus(200);
        $excelFile = $excelResponse->getFile();
        $this->assertStringStartsWith('PK', file_get_contents($excelFile->getPathname(), false, null, 0, 2));

        $pdfAdmin = $this->actingAs($admin)->get('/admin/export/jurnal/' . $siswaDemo->id);
        $pdfAdmin->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdfAdmin->getContent());

        $pdfPembimbing = $this->actingAs($pembimbing)->get('/pembimbing/export/jurnal/' . $siswaDemo->id);
        $pdfPembimbing->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdfPembimbing->getContent());
    }

    public function test_semua_halaman_panel_role_dapat_diakses_tanpa_error(): void
    {
        $admin = User::where('email', 'admin@logbook.test')->firstOrFail();
        $pembimbing = User::where('email', 'guru@logbook.test')->firstOrFail();
        $siswa = User::where('email', 'siswa@logbook.test')->firstOrFail();
        $dudi = Dudi::where('aktif', true)->firstOrFail();
        $jurnal = Jurnal::firstOrFail();

        $halamanAdmin = [
            '/admin',
            '/admin/jurusans',
            '/admin/jurusans/create',
            '/admin/dudis',
            '/admin/dudis/create',
            '/admin/dudis/' . $dudi->id . '/qr',
            '/admin/siswas',
            '/admin/siswas/create',
            '/admin/pembimbings',
            '/admin/pembimbings/create',
            '/admin/penempatans',
            '/admin/absensis',
            '/admin/jurnals',
            '/admin/jurnals/' . $jurnal->id,
            '/admin/penilaians',
        ];
        foreach ($halamanAdmin as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }

        $halamanPembimbing = [
            '/pembimbing',
            '/pembimbing/siswa',
            '/pembimbing/jurnals',
            '/pembimbing/kunjungans',
            '/pembimbing/kunjungans/create',
        ];
        foreach ($halamanPembimbing as $url) {
            $this->actingAs($pembimbing)->get($url)->assertStatus(200);
        }

        $halamanSiswa = [
            '/siswa',
            '/siswa/penempatan',
            '/siswa/absen',
            '/siswa/jurnals',
            '/siswa/jurnals/create',
            '/siswa/nilai',
        ];
        foreach ($halamanSiswa as $url) {
            $this->actingAs($siswa)->get($url)->assertStatus(200);
        }
    }
}
