@extends('layouts.panel')

@section('judul', $kunjungan->exists ? 'Ubah Kunjungan' : 'Tambah Kunjungan')
@section('judul_halaman', $kunjungan->exists ? 'Ubah Catatan Kunjungan' : 'Catat Kunjungan DUDI')
@section('deskripsi_halaman', 'Dokumentasikan kondisi siswa di lokasi praktik dan rencana tindak lanjut.')

@section('aksi_halaman')
    <a href="{{ route('pembimbing.kunjungans.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 720px;">
        <form
            action="{{ $kunjungan->exists ? route('pembimbing.kunjungans.update', $kunjungan) : route('pembimbing.kunjungans.store') }}"
            method="POST"
        >
            @csrf
            @if ($kunjungan->exists)
                @method('PUT')
            @endif

            <div class="grid-form-2">
                <div class="grup-input">
                    <label for="penempatan_id" class="label-input">Siswa &amp; DUDI <span class="wajib-tanda">*</span></label>
                    <select id="penempatan_id" name="penempatan_id" class="select @error('penempatan_id') input-error @enderror" required>
                        <option value="">Pilih siswa bimbingan</option>
                        @foreach ($penempatans as $p)
                            <option value="{{ $p->id }}" @selected(old('penempatan_id', $kunjungan->penempatan_id) == $p->id)>
                                {{ $p->siswa->user->name }} — {{ $p->dudi->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('penempatan_id') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="tanggal" class="label-input">Tanggal kunjungan <span class="wajib-tanda">*</span></label>
                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ old('tanggal', $kunjungan->tanggal ? $kunjungan->tanggal->format('Y-m-d') : date('Y-m-d')) }}"
                        max="{{ date('Y-m-d') }}"
                        class="input mono @error('tanggal') input-error @enderror"
                        required
                    >
                    @error('tanggal') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grup-input">
                <label for="catatan" class="label-input">Catatan hasil kunjungan <span class="wajib-tanda">*</span></label>
                <textarea id="catatan" name="catatan" class="textarea @error('catatan') input-error @enderror" required>{{ old('catatan', $kunjungan->catatan) }}</textarea>
                @error('catatan') <span class="error-input">{{ $message }}</span> @enderror
            </div>

            <div class="grup-input">
                <label for="tindak_lanjut" class="label-input">Tindak lanjut (opsional)</label>
                <textarea id="tindak_lanjut" name="tindak_lanjut" class="textarea @error('tindak_lanjut') input-error @enderror">{{ old('tindak_lanjut', $kunjungan->tindak_lanjut) }}</textarea>
                @error('tindak_lanjut') <span class="error-input">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="tombol tombol-utama">
                    {{ $kunjungan->exists ? 'Simpan Perubahan' : 'Simpan Kunjungan' }}
                </button>
                <a href="{{ route('pembimbing.kunjungans.index') }}" class="tombol tombol-sekunder">Batal</a>
            </div>
        </form>
    </div>
@endsection
