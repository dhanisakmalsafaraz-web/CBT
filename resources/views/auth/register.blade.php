@extends('layouts.auth')

@section('judul', 'Daftar Akun Siswa')

@section('konten')
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 30px; margin-bottom: 6px;">Daftar akun siswa</h1>
        <p class="teks-redup teks-kecil">Pendaftaran mandiri khusus peserta PKL {{ config('app.school_name') }}.</p>
    </div>

    <form action="{{ route('register.proses') }}" method="POST">
        @csrf

        <div class="grup-input">
            <label for="name" class="label-input">Nama lengkap <span class="wajib-tanda">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="input @error('name') input-error @enderror" required>
            @error('name')
                <span class="error-input">{{ $message }}</span>
            @enderror
        </div>

        <div class="grid-form-2">
            <div class="grup-input">
                <label for="nis" class="label-input">NIS <span class="wajib-tanda">*</span></label>
                <input type="text" id="nis" name="nis" value="{{ old('nis') }}" class="input mono @error('nis') input-error @enderror" required>
                @error('nis')
                    <span class="error-input">{{ $message }}</span>
                @enderror
            </div>

            <div class="grup-input">
                <label for="kelas" class="label-input">Kelas <span class="wajib-tanda">*</span></label>
                <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: XI PPLG-1" class="input @error('kelas') input-error @enderror" required>
                @error('kelas')
                    <span class="error-input">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid-form-2">
            <div class="grup-input">
                <label for="jurusan_id" class="label-input">Jurusan <span class="wajib-tanda">*</span></label>
                <select id="jurusan_id" name="jurusan_id" class="select @error('jurusan_id') input-error @enderror" required>
                    <option value="">Pilih jurusan</option>
                    @foreach ($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" @selected(old('jurusan_id') == $jurusan->id)>
                            {{ $jurusan->kode }} — {{ $jurusan->nama }}
                        </option>
                    @endforeach
                </select>
                @error('jurusan_id')
                    <span class="error-input">{{ $message }}</span>
                @enderror
            </div>

            <div class="grup-input">
                <label for="angkatan" class="label-input">Angkatan <span class="wajib-tanda">*</span></label>
                <input type="number" id="angkatan" name="angkatan" value="{{ old('angkatan', date('Y') - 1) }}" min="2020" max="2035" class="input mono @error('angkatan') input-error @enderror" required>
                @error('angkatan')
                    <span class="error-input">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid-form-2">
            <div class="grup-input">
                <label for="email" class="label-input">Email <span class="wajib-tanda">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="input @error('email') input-error @enderror" required>
                @error('email')
                    <span class="error-input">{{ $message }}</span>
                @enderror
            </div>

            <div class="grup-input">
                <label for="no_hp" class="label-input">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="input mono @error('no_hp') input-error @enderror">
                @error('no_hp')
                    <span class="error-input">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid-form-2">
            <div class="grup-input">
                <label for="password" class="label-input">Kata sandi <span class="wajib-tanda">*</span></label>
                <input type="password" id="password" name="password" class="input @error('password') input-error @enderror" required>
                @error('password')
                    <span class="error-input">{{ $message }}</span>
                @enderror
            </div>

            <div class="grup-input">
                <label for="password_confirmation" class="label-input">Ulangi sandi <span class="wajib-tanda">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="input" required>
            </div>
        </div>

        <button type="submit" class="tombol tombol-utama tombol-penuh">Buat Akun Siswa</button>
    </form>

    <p class="teks-kecil teks-redup" style="margin-top: 20px;">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </p>
@endsection
