@extends('layouts.panel')

@section('judul', $jurusan->exists ? 'Ubah Jurusan' : 'Tambah Jurusan')
@section('judul_halaman', $jurusan->exists ? 'Ubah Jurusan' : 'Tambah Jurusan')
@section('deskripsi_halaman', 'Data master jurusan tanpa ketergantungan ke tabel lain.')

@section('aksi_halaman')
    <a href="{{ route('admin.jurusans.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 640px;">
        <form
            action="{{ $jurusan->exists ? route('admin.jurusans.update', $jurusan) : route('admin.jurusans.store') }}"
            method="POST"
        >
            @csrf
            @if ($jurusan->exists)
                @method('PUT')
            @endif

            <div class="grup-input">
                <label for="kode" class="label-input">Kode jurusan <span class="wajib-tanda">*</span></label>
                <input
                    type="text"
                    id="kode"
                    name="kode"
                    value="{{ old('kode', $jurusan->kode) }}"
                    placeholder="Contoh: PPLG"
                    maxlength="10"
                    class="input mono @error('kode') input-error @enderror"
                    required
                >
                @error('kode')
                    <span class="error-input">{{ $message }}</span>
                @enderror
            </div>

            <div class="grup-input">
                <label for="nama" class="label-input">Nama lengkap program keahlian <span class="wajib-tanda">*</span></label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $jurusan->nama) }}"
                    placeholder="Contoh: Pengembangan Perangkat Lunak dan Gim"
                    maxlength="100"
                    class="input @error('nama') input-error @enderror"
                    required
                >
                @error('nama')
                    <span class="error-input">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="tombol tombol-utama">
                    {{ $jurusan->exists ? 'Simpan Perubahan' : 'Simpan Jurusan' }}
                </button>
                <a href="{{ route('admin.jurusans.index') }}" class="tombol tombol-sekunder">Batal</a>
            </div>
        </form>
    </div>
@endsection
