@extends('layouts.panel')

@section('judul', $siswa->exists ? 'Ubah Data Siswa' : 'Tambah Siswa')
@section('judul_halaman', $siswa->exists ? 'Ubah Data Siswa' : 'Tambah Siswa')
@section('deskripsi_halaman', 'Simpan akun login siswa sekaligus profil kelas dan jurusannya.')

@section('aksi_halaman')
    <a href="{{ route('admin.siswas.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 760px;">
        <form
            action="{{ $siswa->exists ? route('admin.siswas.update', $siswa) : route('admin.siswas.store') }}"
            method="POST"
        >
            @csrf
            @if ($siswa->exists)
                @method('PUT')
            @endif

            <div class="grid-form-2">
                <div class="grup-input">
                    <label for="name" class="label-input">Nama lengkap <span class="wajib-tanda">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $siswa->user?->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="email" class="label-input">Email <span class="wajib-tanda">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $siswa->user?->email) }}" class="input @error('email') input-error @enderror" required>
                    @error('email') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid-form-3">
                <div class="grup-input">
                    <label for="nis" class="label-input">NIS <span class="wajib-tanda">*</span></label>
                    <input type="text" id="nis" name="nis" value="{{ old('nis', $siswa->nis) }}" class="input mono @error('nis') input-error @enderror" required>
                    @error('nis') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="kelas" class="label-input">Kelas <span class="wajib-tanda">*</span></label>
                    <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" class="input @error('kelas') input-error @enderror" required>
                    @error('kelas') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="angkatan" class="label-input">Angkatan <span class="wajib-tanda">*</span></label>
                    <input type="number" id="angkatan" name="angkatan" value="{{ old('angkatan', $siswa->angkatan) }}" class="input mono @error('angkatan') input-error @enderror" required>
                    @error('angkatan') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid-form-2">
                <div class="grup-input">
                    <label for="jurusan_id" class="label-input">Jurusan <span class="wajib-tanda">*</span></label>
                    <select id="jurusan_id" name="jurusan_id" class="select @error('jurusan_id') input-error @enderror" required>
                        <option value="">Pilih jurusan</option>
                        @foreach ($jurusans as $j)
                            <option value="{{ $j->id }}" @selected(old('jurusan_id', $siswa->jurusan_id) == $j->id)>
                                {{ $j->kode }} — {{ $j->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('jurusan_id') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="no_hp" class="label-input">Nomor HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $siswa->user?->no_hp) }}" class="input mono @error('no_hp') input-error @enderror">
                    @error('no_hp') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grup-input">
                <label for="password" class="label-input">
                    Kata sandi @if (! $siswa->exists)<span class="wajib-tanda">*</span>@endif
                </label>
                <input type="password" id="password" name="password" class="input @error('password') input-error @enderror" @if (! $siswa->exists) required @endif>
                @if ($siswa->exists)
                    <span class="petunjuk-input">Kosongkan jika tidak ingin mengubah kata sandi.</span>
                @endif
                @error('password') <span class="error-input">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="tombol tombol-utama">
                    {{ $siswa->exists ? 'Simpan Perubahan' : 'Simpan Siswa' }}
                </button>
                <a href="{{ route('admin.siswas.index') }}" class="tombol tombol-sekunder">Batal</a>
            </div>
        </form>
    </div>
@endsection
