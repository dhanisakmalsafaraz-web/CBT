<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembimbing;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class PembimbingController extends Controller
{
    public function index(): View
    {
        $pembimbings = Pembimbing::with('user')
            ->withCount([
                'penempatans as siswa_aktif_count' => fn ($q) => $q->where('status', 'disetujui'),
            ])
            ->get();

        return view('admin.pembimbings.index', compact('pembimbings'));
    }

    public function create(): View
    {
        return view('admin.pembimbings.form', ['pembimbing' => new Pembimbing()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'nip' => ['nullable', 'string', 'max:30', 'unique:pembimbings,nip'],
            'bidang' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            DB::transaction(function () use ($data) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'no_hp' => $data['no_hp'] ?? null,
                    'password' => Hash::make($data['password']),
                    'role' => 'pembimbing',
                ]);

                Pembimbing::create([
                    'user_id' => $user->id,
                    'nip' => $data['nip'] ?? null,
                    'bidang' => $data['bidang'] ?? null,
                ]);
            });
        } catch (Throwable $e) {
            return back()->withInput()->with('galat', 'Gagal menambahkan data pembimbing.');
        }

        return redirect()
            ->route('admin.pembimbings.index')
            ->with('sukses', 'Pembimbing ' . $data['name'] . ' berhasil ditambahkan.');
    }

    public function edit(Pembimbing $pembimbing): View
    {
        $pembimbing->load('user');

        return view('admin.pembimbings.form', compact('pembimbing'));
    }

    public function update(Request $request, Pembimbing $pembimbing): RedirectResponse
    {
        $pembimbing->load('user');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pembimbing->user_id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
            'nip' => ['nullable', 'string', 'max:30', Rule::unique('pembimbings', 'nip')->ignore($pembimbing->id)],
            'bidang' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            DB::transaction(function () use ($data, $pembimbing) {
                $atributUser = [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'no_hp' => $data['no_hp'] ?? null,
                ];
                if (! empty($data['password'])) {
                    $atributUser['password'] = Hash::make($data['password']);
                }
                $pembimbing->user->update($atributUser);

                $pembimbing->update([
                    'nip' => $data['nip'] ?? null,
                    'bidang' => $data['bidang'] ?? null,
                ]);
            });
        } catch (Throwable $e) {
            return back()->withInput()->with('galat', 'Gagal memperbarui data pembimbing.');
        }

        return redirect()
            ->route('admin.pembimbings.index')
            ->with('sukses', 'Data pembimbing ' . $data['name'] . ' berhasil diperbarui.');
    }

    public function destroy(Pembimbing $pembimbing): RedirectResponse
    {
        if ($pembimbing->penilaians()->exists() || $pembimbing->kunjungans()->exists()) {
            return back()->with('galat', 'Pembimbing tidak bisa dihapus karena sudah memiliki catatan kunjungan atau penilaian.');
        }

        $nama = $pembimbing->user->name;
        $pembimbing->user->delete();

        return redirect()
            ->route('admin.pembimbings.index')
            ->with('sukses', 'Pembimbing ' . $nama . ' berhasil dihapus.');
    }
}
