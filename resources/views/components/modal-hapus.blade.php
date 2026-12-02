<div id="modal-hapus" class="modal-latar" role="dialog" aria-modal="true" aria-labelledby="modal-hapus-judul">
    <div class="modal-kotak">
        <h2 id="modal-hapus-judul" class="modal-judul">Hapus data?</h2>
        <p class="modal-isi">Data <strong id="modal-hapus-nama">ini</strong> akan dihapus permanen dan tidak bisa dikembalikan.</p>
        <div class="modal-aksi">
            <button type="button" class="tombol tombol-sekunder tombol-kecil" data-tutup-modal>Batal</button>
            <form id="form-hapus" method="POST" action="#">
                @csrf
                @method('DELETE')
                <button type="submit" class="tombol tombol-bahaya tombol-kecil">Ya, hapus data</button>
            </form>
        </div>
    </div>
</div>
