@extends('layouts.panel')

@section('judul', $dudi->exists ? 'Ubah Mitra DUDI' : 'Tambah Mitra DUDI')
@section('judul_halaman', $dudi->exists ? 'Ubah Mitra DUDI' : 'Tambah Mitra DUDI')
@section('deskripsi_halaman', 'Lengkapi identitas perusahaan, jurusan yang diterima, dan kapasitas kuota.')

@section('aksi_halaman')
    <a href="{{ route('admin.dudis.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 820px;">
        <form
            action="{{ $dudi->exists ? route('admin.dudis.update', $dudi) : route('admin.dudis.store') }}"
            method="POST"
        >
            @csrf
            @if ($dudi->exists)
                @method('PUT')
            @endif

            <div class="grid-form-2">
                <div class="grup-input">
                    <label for="nama" class="label-input">Nama perusahaan / instansi <span class="wajib-tanda">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $dudi->nama) }}" class="input @error('nama') input-error @enderror" required>
                    @error('nama') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="bidang" class="label-input">Bidang usaha <span class="wajib-tanda">*</span></label>
                    <input type="text" id="bidang" name="bidang" value="{{ old('bidang', $dudi->bidang) }}" class="input @error('bidang') input-error @enderror" required>
                    @error('bidang') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grup-input">
                <label for="alamat" class="label-input">Alamat lengkap <span class="wajib-tanda">*</span></label>
                <textarea id="alamat" name="alamat" class="textarea @error('alamat') input-error @enderror" required>{{ old('alamat', $dudi->alamat) }}</textarea>
                @error('alamat') <span class="error-input">{{ $message }}</span> @enderror
            </div>

            <div class="grid-form-3">
                <div class="grup-input">
                    <label for="kota" class="label-input">Kota / Kabupaten <span class="wajib-tanda">*</span></label>
                    <input type="text" id="kota" name="kota" value="{{ old('kota', $dudi->kota) }}" class="input @error('kota') input-error @enderror" required>
                    @error('kota') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="jurusan_id" class="label-input">Jurusan dibuka <span class="wajib-tanda">*</span></label>
                    <select id="jurusan_id" name="jurusan_id" class="select @error('jurusan_id') input-error @enderror" required>
                        <option value="">Pilih jurusan</option>
                        @foreach ($jurusans as $j)
                            <option value="{{ $j->id }}" @selected(old('jurusan_id', $dudi->jurusan_id) == $j->id)>
                                {{ $j->kode }} — {{ $j->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('jurusan_id') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="kuota" class="label-input">Kuota siswa <span class="wajib-tanda">*</span></label>
                    <input type="number" id="kuota" name="kuota" value="{{ old('kuota', $dudi->kuota) }}" min="1" max="50" class="input mono @error('kuota') input-error @enderror" required>
                    @error('kuota') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid-form-3">
                <div class="grup-input">
                    <label for="kontak_person" class="label-input">Narahubung DUDI <span class="wajib-tanda">*</span></label>
                    <input type="text" id="kontak_person" name="kontak_person" value="{{ old('kontak_person', $dudi->kontak_person) }}" class="input @error('kontak_person') input-error @enderror" required>
                    @error('kontak_person') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="no_telp" class="label-input">Nomor telepon <span class="wajib-tanda">*</span></label>
                    <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $dudi->no_telp) }}" class="input mono @error('no_telp') input-error @enderror" required>
                    @error('no_telp') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="email" class="label-input">Email DUDI</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $dudi->email) }}" class="input @error('email') input-error @enderror">
                    @error('email') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grup-input">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $dudi->aktif))>
                    <span>DUDI aktif dan menerima pengajuan penempatan</span>
                </label>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="tombol tombol-utama">
                    {{ $dudi->exists ? 'Simpan Perubahan' : 'Simpan DUDI' }}
                </button>
                <a href="{{ route('admin.dudis.index') }}" class="tombol tombol-sekunder">Batal</a>
            </div>
        </form>
    </div>
@endsection
