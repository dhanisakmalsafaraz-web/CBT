<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dudi;
use App\Models\Jurusan;
use App\Models\QrAbsensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DudiController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $jurusanId = $request->query('jurusan');
        $status = $request->query('status');

        // Whitelist kolom pengurutan agar input pengguna aman
        $kolomDiizinkan = ['nama', 'kota', 'kuota', 'aktif', 'created_at'];
        $sort = in_array($request->query('sort'), $kolomDiizinkan, true) ? $request->query('sort') : 'nama';
        $arah = $request->query('arah') === 'desc' ? 'desc' : 'asc';

        $dudis = Dudi::query()
            ->with('jurusan')
            ->withCount([
                'penempatans as terisi_count' => fn ($query) => $query->whereIn('status', ['diajukan', 'disetujui']),
            ])
            ->when($q, function ($query) use ($q) {
                $kata = '%' . $q . '%';
                $query->where(function ($sub) use ($kata) {
                    $sub->where('nama', 'like', $kata)
                        ->orWhere('bidang', 'like', $kata)
                        ->orWhere('kota', 'like', $kata);
                });
            })
            ->when($jurusanId, fn ($query) => $query->where('jurusan_id', $jurusanId))
            ->when($status === 'aktif', fn ($query) => $query->where('aktif', true))
            ->when($status === 'nonaktif', fn ($query) => $query->where('aktif', false))
            ->orderBy($sort, $arah)
            ->paginate(10)
            ->withQueryString();

        $jurusans = Jurusan::orderBy('kode')->get();

        return view('admin.dudis.index', compact('dudis', 'jurusans', 'sort', 'arah'));
    }

    public function create(): View
    {
        $jurusans = Jurusan::orderBy('nama')->get();

        return view('admin.dudis.form', [
            'dudi' => new Dudi(['aktif' => true, 'kuota' => 4]),
            'jurusans' => $jurusans,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasiDudi($request);
        $dudi = Dudi::create($data);

        return redirect()
            ->route('admin.dudis.index')
            ->with('sukses', 'Mitra DUDI ' . $dudi->nama . ' berhasil ditambahkan.');
    }

    public function edit(Dudi $dudi): View
    {
        $jurusans = Jurusan::orderBy('nama')->get();

        return view('admin.dudis.form', compact('dudi', 'jurusans'));
    }

    public function update(Request $request, Dudi $dudi): RedirectResponse
    {
        $data = $this->validasiDudi($request);
        $dudi->update($data);

        return redirect()
            ->route('admin.dudis.index')
            ->with('sukses', 'Data DUDI ' . $dudi->nama . ' berhasil diperbarui.');
    }

    public function destroy(Dudi $dudi): RedirectResponse
    {
        if ($dudi->penempatans()->exists()) {
            return back()->with('galat', 'DUDI tidak bisa dihapus karena masih memiliki riwayat penempatan siswa.');
        }

        $nama = $dudi->nama;
        $dudi->delete();

        return redirect()
            ->route('admin.dudis.index')
            ->with('sukses', 'DUDI ' . $nama . ' berhasil dihapus.');
    }

    public function qr(Dudi $dudi): View
    {
        $hariIni = today();

        // Buat token harian otomatis jika hari ini belum tersedia
        $qr = QrAbsensi::firstOrCreate(
            [
                'dudi_id' => $dudi->id,
                'tanggal' => $hariIni,
            ],
            [
                'token' => bin2hex(random_bytes(20)),
                'berlaku_sampai' => $hariIni->copy()->endOfDay(),
            ]
        );

        $svgQr = QrCode::size(240)->margin(1)->generate($qr->token);

        return view('admin.dudis.qr', compact('dudi', 'qr', 'svgQr'));
    }

    private function validasiDudi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'bidang' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'kota' => ['required', 'string', 'max:80'],
            'kontak_person' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:150'],
            'jurusan_id' => ['required', 'exists:jurusans,id'],
            'kuota' => ['required', 'integer', 'min:1', 'max:50'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama perusahaan atau instansi wajib diisi.',
            'bidang.required' => 'Bidang usaha wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'kota.required' => 'Kota atau kabupaten wajib diisi.',
            'kontak_person.required' => 'Nama narahubung wajib diisi.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'jurusan_id.required' => 'Jurusan tujuan wajib dipilih.',
            'kuota.required' => 'Kuota siswa wajib diisi.',
        ]);

        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
