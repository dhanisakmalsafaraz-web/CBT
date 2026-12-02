@extends('layouts.panel')

@section('judul', $pembimbing->exists ? 'Ubah Pembimbing' : 'Tambah Pembimbing')
@section('judul_halaman', $pembimbing->exists ? 'Ubah Pembimbing' : 'Tambah Pembimbing')
@section('deskripsi_halaman', 'Lengkapi identitas guru pembimbing beserta akun login panelnya.')

@section('aksi_halaman')
    <a href="{{ route('admin.pembimbings.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 720px;">
        <form
            action="{{ $pembimbing->exists ? route('admin.pembimbings.update', $pembimbing) : route('admin.pembimbings.store') }}"
            method="POST"
        >
            @csrf
            @if ($pembimbing->exists)
                @method('PUT')
            @endif

            <div class="grid-form-2">
                <div class="grup-input">
                    <label for="name" class="label-input">Nama lengkap &amp; gelar <span class="wajib-tanda">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $pembimbing->user?->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="email" class="label-input">Email <span class="wajib-tanda">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $pembimbing->user?->email) }}" class="input @error('email') input-error @enderror" required>
                    @error('email') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid-form-3">
                <div class="grup-input">
                    <label for="nip" class="label-input">NIP</label>
                    <input type="text" id="nip" name="nip" value="{{ old('nip', $pembimbing->nip) }}" class="input mono @error('nip') input-error @enderror">
                    @error('nip') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="bidang" class="label-input">Bidang pendampingan</label>
                    <input type="text" id="bidang" name="bidang" value="{{ old('bidang', $pembimbing->bidang) }}" class="input @error('bidang') input-error @enderror">
                    @error('bidang') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="no_hp" class="label-input">Nomor HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $pembimbing->user?->no_hp) }}" class="input mono @error('no_hp') input-error @enderror">
                    @error('no_hp') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grup-input">
                <label for="password" class="label-input">
                    Kata sandi @if (! $pembimbing->exists)<span class="wajib-tanda">*</span>@endif
                </label>
                <input type="password" id="password" name="password" class="input @error('password') input-error @enderror" @if (! $pembimbing->exists) required @endif>
                @if ($pembimbing->exists)
                    <span class="petunjuk-input">Kosongkan jika tidak ingin mengubah kata sandi.</span>
                @endif
                @error('password') <span class="error-input">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="tombol tombol-utama">
                    {{ $pembimbing->exists ? 'Simpan Perubahan' : 'Simpan Pembimbing' }}
                </button>
                <a href="{{ route('admin.pembimbings.index') }}" class="tombol tombol-sekunder">Batal</a>
            </div>
        </form>
    </div>
@endsection
