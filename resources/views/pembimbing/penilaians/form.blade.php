@extends('layouts.panel')

@section('judul', 'Penilaian Akhir PKL')
@section('judul_halaman', 'Penilaian Siswa')
@section('deskripsi_halaman', $penempatan->siswa->user->name . ' · ' . $penempatan->dudi->nama)

@section('aksi_halaman')
    <a href="{{ route('pembimbing.siswa.index') }}" class="tombol tombol-sekunder tombol-kecil">Kembali</a>
@endsection

@section('konten')
    <div class="panel" style="max-width: 720px;">
        <div style="padding-bottom: 16px; margin-bottom: 20px; border-bottom: 1px solid var(--garis);">
            <div class="mono teks-mikro teks-redup">IDENTITAS PENEMPATAN</div>
            <div><strong>{{ $penempatan->siswa->user->name }}</strong> ({{ $penempatan->siswa->nis }} &middot; {{ $penempatan->siswa->jurusan->kode }})</div>
            <div class="teks-kecil teks-redup">{{ $penempatan->dudi->nama }} &middot; {{ $penempatan->tanggal_mulai->format('d/m/Y') }} s.d. {{ $penempatan->tanggal_selesai->format('d/m/Y') }}</div>
        </div>

        <form action="{{ route('pembimbing.penilaians.store', $penempatan) }}" method="POST">
            @csrf

            <div class="grid-form-2">
                <div class="grup-input">
                    <label for="nilai_disiplin" class="label-input">Nilai Disiplin (0–100) <span class="wajib-tanda">*</span></label>
                    <input type="number" id="nilai_disiplin" name="nilai_disiplin" value="{{ old('nilai_disiplin', $penilaian->nilai_disiplin) }}" min="0" max="100" class="input mono @error('nilai_disiplin') input-error @enderror" required>
                    @error('nilai_disiplin') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="nilai_kompetensi" class="label-input">Nilai Kompetensi (0–100) <span class="wajib-tanda">*</span></label>
                    <input type="number" id="nilai_kompetensi" name="nilai_kompetensi" value="{{ old('nilai_kompetensi', $penilaian->nilai_kompetensi) }}" min="0" max="100" class="input mono @error('nilai_kompetensi') input-error @enderror" required>
                    @error('nilai_kompetensi') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="nilai_komunikasi" class="label-input">Nilai Komunikasi (0–100) <span class="wajib-tanda">*</span></label>
                    <input type="number" id="nilai_komunikasi" name="nilai_komunikasi" value="{{ old('nilai_komunikasi', $penilaian->nilai_komunikasi) }}" min="0" max="100" class="input mono @error('nilai_komunikasi') input-error @enderror" required>
                    @error('nilai_komunikasi') <span class="error-input">{{ $message }}</span> @enderror
                </div>

                <div class="grup-input">
                    <label for="nilai_tanggung_jawab" class="label-input">Nilai Tanggung Jawab (0–100) <span class="wajib-tanda">*</span></label>
                    <input type="number" id="nilai_tanggung_jawab" name="nilai_tanggung_jawab" value="{{ old('nilai_tanggung_jawab', $penilaian->nilai_tanggung_jawab) }}" min="0" max="100" class="input mono @error('nilai_tanggung_jawab') input-error @enderror" required>
                    @error('nilai_tanggung_jawab') <span class="error-input">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grup-input">
                <label for="catatan" class="label-input">Catatan evaluasi pembimbing</label>
                <textarea id="catatan" name="catatan" class="textarea @error('catatan') input-error @enderror">{{ old('catatan', $penilaian->catatan) }}</textarea>
                @error('catatan') <span class="error-input">{{ $message }}</span> @enderror
                <span class="petunjuk-input">Menyimpan nilai otomatis menghitung rata-rata, menentukan predikat (A/B/C/D), dan mengubah status penempatan menjadi selesai.</span>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="tombol tombol-utama">Simpan Nilai Akhir</button>
                <a href="{{ route('pembimbing.siswa.index') }}" class="tombol tombol-sekunder">Batal</a>
            </div>
        </form>
    </div>
@endsection
