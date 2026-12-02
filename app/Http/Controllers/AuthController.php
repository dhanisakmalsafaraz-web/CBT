<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function tampilLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->arahkanSesuaiRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::attempt($kredensial, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        $request->session()->regenerate();

        return $this->arahkanSesuaiRole(Auth::user()->role)
            ->with('sukses', 'Selamat datang kembali, ' . Auth::user()->name . '.');
    }

    public function tampilRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->arahkanSesuaiRole(Auth::user()->role);
        }

        $jurusans = Jurusan::orderBy('nama')->get();

        return view('auth.register', compact('jurusans'));
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'nis' => ['required', 'string', 'max:20', 'unique:siswas,nis'],
            'kelas' => ['required', 'string', 'max:20'],
            'jurusan_id' => ['required', 'exists:jurusans,id'],
            'angkatan' => ['required', 'integer', 'min:2020', 'max:2035'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS ini sudah terdaftar.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jurusan_id.required' => 'Pilih jurusan terlebih dahulu.',
            'angkatan.required' => 'Tahun angkatan wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        try {
            // Simpan akun user dan profil siswa bersamaan dalam satu transaksi
            $user = DB::transaction(function () use ($data) {
                $userBaru = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'role' => 'siswa',
                    'no_hp' => $data['no_hp'] ?? null,
                ]);

                Siswa::create([
                    'user_id' => $userBaru->id,
                    'jurusan_id' => $data['jurusan_id'],
                    'nis' => $data['nis'],
                    'kelas' => $data['kelas'],
                    'angkatan' => $data['angkatan'],
                ]);

                return $userBaru;
            });
        } catch (Throwable $e) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('galat', 'Pendaftaran gagal disimpan. Periksa kembali data Anda.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('siswa.dashboard')
            ->with('sukses', 'Akun siswa berhasil dibuat. Silakan ajukan tempat PKL.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('sukses', 'Anda telah keluar dari sistem.');
    }

    private function arahkanSesuaiRole(string $role): RedirectResponse
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pembimbing' => redirect()->route('pembimbing.dashboard'),
            default => redirect()->route('siswa.dashboard'),
        };
    }
}
