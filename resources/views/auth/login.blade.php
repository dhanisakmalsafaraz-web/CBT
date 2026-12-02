@extends('layouts.auth')

@section('judul', 'Masuk')

@section('konten')
    <div style="margin-bottom: 28px;">
        <h1 style="font-size: 32px; margin-bottom: 6px;">Masuk ke akun</h1>
        <p class="teks-redup teks-kecil">Gunakan email sekolah atau email yang terdaftar untuk mengakses panel Anda.</p>
    </div>

    <form action="{{ route('login.proses') }}" method="POST">
        @csrf

        <div class="grup-input">
            <label for="email" class="label-input">Email <span class="wajib-tanda">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="input @error('email') input-error @enderror" required autofocus>
            @error('email')
                <span class="error-input">{{ $message }}</span>
            @enderror
        </div>

        <div class="grup-input">
            <label for="password" class="label-input">Kata sandi <span class="wajib-tanda">*</span></label>
            <input type="password" id="password" name="password" class="input @error('password') input-error @enderror" required>
            @error('password')
                <span class="error-input">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat sesi ini</span>
            </label>
        </div>

        <button type="submit" class="tombol tombol-utama tombol-penuh">Masuk ke Panel</button>
    </form>

    <p class="teks-kecil teks-redup" style="margin-top: 20px;">
        Siswa belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>

    <div class="panel panel-padat" style="margin-top: 28px;">
        <div class="mono teks-mikro teks-redup" style="margin-bottom: 8px;">AKUN DEMO PENGUJIAN (SANDI: admin12345)</div>
        <div class="mono teks-mikro" style="display: grid; gap: 4px; color: var(--tinta);">
            <div>Admin Hubin: admin@logbook.test</div>
            <div>Pembimbing: guru@logbook.test</div>
            <div>Siswa: siswa@logbook.test</div>
        </div>
    </div>
@endsection
