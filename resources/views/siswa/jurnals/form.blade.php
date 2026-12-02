@extends('layouts.panel')

@section('judul', $jurnal->exists ? 'Ubah Jurnal' : 'Tulis Jurnal')
@section('judul_halaman', $jurnal->exists ? 'Ubah Jurnal Harian' : 'Tulis Jurnal Harian')
@section('deskripsi_halaman', 'Satu jurnal untuk satu hari kerja. Simpan sebagai draf atau langsung ajukan ke pembimbing.')

@section('aksi_halaman')
    <a href="{{ route('siswa.jurnals.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 760px;">
        @if ($jurnal->catatan_pembimbing)
            <div class="flash-bar flash-galat" style="margin-bottom: 20px;">
                <span>Catatan revisi pembimbing: {{ $jurnal->catatan_pembimbing }}</span>
            </div>
        @endif

        <form
            action="{{ $jurnal->exists ? route('siswa.jurnals.update', $jurnal) : route('siswa.jurnals.store') }}"
            method="POST"
        >
            @csrf
            @if ($jurnal->exists)
                @method('PUT')
            @endif

            <div class="grup-input" style="max-width: 240px;">
                <label for="tanggal" class="label-input">Tanggal kegiatan <span class="wajib-tanda">*</span></label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="{{ old('tanggal', $jurnal->tanggal ? $jurnal->tanggal->format('Y-m-d') : date('Y-m-d')) }}"
                    max="{{ date('Y-m-d') }}"
                    class="input mono @error('tanggal') input-error @enderror"
                    required
                >
                @error('tanggal') <span class="error-input">{{ $message }}</span> @enderror
            </div>

            <div class="grup-input">
                <label for="kegiatan" class="label-input">Uraian kegiatan hari ini <span class="wajib-tanda">*</span></label>
                <textarea id="kegiatan" name="kegiatan" class="textarea @error('kegiatan') input-error @enderror" placeholder="Jelaskan pekerjaan yang dikerjakan hari ini..." required>{{ old('kegiatan', $jurnal->kegiatan) }}</textarea>
                @error('kegiatan') <span class="error-input">{{ $message }}</span> @enderror
            </div>

            <div class="grup-input">
                <label for="kendala" class="label-input">Kendala yang ditemui (opsional)</label>
                <textarea id="kendala" name="kendala" class="textarea @error('kendala') input-error @enderror" placeholder="Tuliskan kendala jika ada...">{{ old('kendala', $jurnal->kendala) }}</textarea>
                @error('kendala') <span class="error-input">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px;">
                <button type="submit" name="aksi" value="diajukan" class="tombol tombol-utama">Ajukan ke pembimbing</button>
                <button type="submit" name="aksi" value="draft" class="tombol tombol-sekunder">Simpan draf</button>
                <a href="{{ route('siswa.jurnals.index') }}" class="tombol tombol-sekunder">Batal</a>
            </div>
        </form>
    </div>
@endsection
