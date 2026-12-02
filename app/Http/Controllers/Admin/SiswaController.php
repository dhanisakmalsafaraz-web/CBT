<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $jurusanId = $request->query('jurusan');

        // Whitelist kolom pengurutan untuk keamanan query
        $kolomDiizinkan = ['nis', 'kelas', 'angkatan', 'created_at'];
        $sort = in_array($request->query('sort'), $kolomDiizinkan, true) ? $request->query('sort') : 'nis';
        $arah = $request->query('arah') === 'desc' ? 'desc' : 'asc';

        $siswas = Siswa::query()
            ->with(['user', 'jurusan', 'penempatanAktif.dudi'])
            ->when($q, function ($query) use ($q) {
                $kata = '%' . $q . '%';
                $query->where(function ($sub) use ($kata) {
                    $sub->where('nis', 'like', $kata)
                        ->orWhere('kelas', 'like', $kata)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $kata)->orWhere('email', 'like', $kata));
                });
            })
            ->when($jurusanId, fn ($query) => $query->where('jurusan_id', $jurusanId))
            ->orderBy($sort, $arah)
            ->paginate(10)
            ->withQueryString();

        $jurusans = Jurusan::orderBy('kode')->get();

        return view('admin.siswas.index', compact('siswas', 'jurusans', 'sort', 'arah'));
    }

    public function create(): View
    {
        $jurusans = Jurusan::orderBy('nama')->get();

        return view('admin.siswas.form', [
            'siswa' => new Siswa(['angkatan' => (int) date('Y')]),
            'jurusans' => $jurusans,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'nis' => ['required', 'string', 'max:20', 'unique:siswas,nis'],
            'kelas' => ['required', 'string', 'max:20'],
            'jurusan_id' => ['required', 'exists:jurusans,id'],
            'angkatan' => ['required', 'integer', 'min:2020', 'max:2035'],
        ]);

        try {
            // Simpan user dan profil siswa bersama dalam transaksi
            DB::transaction(function () use ($data) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'no_hp' => $data['no_hp'] ?? null,
                    'password' => Hash::make($data['password']),
                    'role' => 'siswa',
                ]);

                Siswa::create([
                    'user_id' => $user->id,
                    'jurusan_id' => $data['jurusan_id'],
                    'nis' => $data['nis'],
                    'kelas' => $data['kelas'],
                    'angkatan' => $data['angkatan'],
                ]);
            });
        } catch (Throwable $e) {
            return back()->withInput()->with('galat', 'Gagal menambahkan data siswa.');
        }

        return redirect()
            ->route('admin.siswas.index')
            ->with('sukses', 'Data siswa ' . $data['name'] . ' berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa): View
    {
        $siswa->load('user');
        $jurusans = Jurusan::orderBy('nama')->get();

        return view('admin.siswas.form', compact('siswa', 'jurusans'));
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $siswa->load('user');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($siswa->user_id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
            'nis' => ['required', 'string', 'max:20', Rule::unique('siswas', 'nis')->ignore($siswa->id)],
            'kelas' => ['required', 'string', 'max:20'],
            'jurusan_id' => ['required', 'exists:jurusans,id'],
            'angkatan' => ['required', 'integer', 'min:2020', 'max:2035'],
        ]);

        try {
            DB::transaction(function () use ($data, $siswa) {
                $atributUser = [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'no_hp' => $data['no_hp'] ?? null,
                ];
                if (! empty($data['password'])) {
                    $atributUser['password'] = Hash::make($data['password']);
                }
                $siswa->user->update($atributUser);

                $siswa->update([
                    'jurusan_id' => $data['jurusan_id'],
                    'nis' => $data['nis'],
                    'kelas' => $data['kelas'],
                    'angkatan' => $data['angkatan'],
                ]);
            });
        } catch (Throwable $e) {
            return back()->withInput()->with('galat', 'Gagal memperbarui data siswa.');
        }

        return redirect()
            ->route('admin.siswas.index')
            ->with('sukses', 'Data siswa ' . $data['name'] . ' berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        if ($siswa->penempatans()->whereIn('status', ['disetujui', 'selesai'])->exists()) {
            return back()->with('galat', 'Siswa tidak bisa dihapus karena memiliki penempatan aktif atau selesai.');
        }

        $nama = $siswa->user->name;
        $siswa->user->delete();

        return redirect()
            ->route('admin.siswas.index')
            ->with('sukses', 'Data siswa ' . $nama . ' berhasil dihapus.');
    }
}
