<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JurusanController extends Controller
{
    public function index(): View
    {
        $jurusans = Jurusan::withCount(['siswas', 'dudis'])
            ->orderBy('kode')
            ->get();

        return view('admin.jurusans.index', compact('jurusans'));
    }

    public function create(): View
    {
        return view('admin.jurusans.form', ['jurusan' => new Jurusan()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:10', 'unique:jurusans,kode'],
            'nama' => ['required', 'string', 'max:100'],
        ], [
            'kode.required' => 'Kode jurusan wajib diisi.',
            'kode.unique' => 'Kode jurusan sudah digunakan.',
            'nama.required' => 'Nama lengkap jurusan wajib diisi.',
        ]);

        $data['kode'] = strtoupper(trim($data['kode']));
        Jurusan::create($data);

        return redirect()
            ->route('admin.jurusans.index')
            ->with('sukses', 'Jurusan ' . $data['kode'] . ' berhasil ditambahkan.');
    }

    public function edit(Jurusan $jurusan): View
    {
        return view('admin.jurusans.form', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:10', Rule::unique('jurusans', 'kode')->ignore($jurusan->id)],
            'nama' => ['required', 'string', 'max:100'],
        ], [
            'kode.required' => 'Kode jurusan wajib diisi.',
            'kode.unique' => 'Kode jurusan sudah digunakan.',
            'nama.required' => 'Nama lengkap jurusan wajib diisi.',
        ]);

        $data['kode'] = strtoupper(trim($data['kode']));
        $jurusan->update($data);

        return redirect()
            ->route('admin.jurusans.index')
            ->with('sukses', 'Data jurusan ' . $jurusan->kode . ' berhasil diperbarui.');
    }

    public function destroy(Jurusan $jurusan): RedirectResponse
    {
        if ($jurusan->siswas()->exists() || $jurusan->dudis()->exists()) {
            return back()->with('galat', 'Jurusan tidak bisa dihapus karena masih dipakai oleh data siswa atau DUDI.');
        }

        $kode = $jurusan->kode;
        $jurusan->delete();

        return redirect()
            ->route('admin.jurusans.index')
            ->with('sukses', 'Jurusan ' . $kode . ' berhasil dihapus.');
    }
}
