@if (session('sukses'))
    <div class="flash-bar" data-flash role="status">
        <span>{{ session('sukses') }}</span>
        <button type="button" class="flash-tutup" data-flash-tutup aria-label="Tutup pesan">
            <i data-lucide="x"></i>
        </button>
    </div>
@endif

@if (session('galat'))
    <div class="flash-bar flash-galat" data-flash role="alert">
        <span>{{ session('galat') }}</span>
        <button type="button" class="flash-tutup" data-flash-tutup aria-label="Tutup pesan">
            <i data-lucide="x"></i>
        </button>
    </div>
@endif
