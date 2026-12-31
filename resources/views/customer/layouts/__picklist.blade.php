@php
    $pickService = $waService ?? app(\App\Services\WhatsappRentalService::class);
    $pickWaNumber = $pickService->adminNumber();
    $pickContactName = $pickService->contactName();
@endphp

<div
    class="qs-pick"
    id="qsPick"
    data-pick-root
    data-pick-wa="{{ $pickWaNumber }}"
    data-pick-contact="{{ $pickContactName }}"
    data-pick-storage="quin_pick_list_v1"
>
    <div class="qs-pick-toast" data-pick-toast role="status" aria-live="polite" hidden></div>

    <button
        type="button"
        class="qs-pick-fab"
        data-pick-open
        aria-controls="qsPickPanel"
        aria-expanded="false"
        aria-label="Buka daftar pilihan"
    >
        <span class="qs-pick-fab-icon" aria-hidden="true"><i class="fa fa-bag-shopping"></i></span>
        <span class="qs-pick-fab-label">Daftar pilihan</span>
        <span class="qs-pick-fab-count" data-pick-count>0</span>
    </button>

    <div class="qs-pick-backdrop" data-pick-close hidden></div>

    <aside
        class="qs-pick-panel"
        id="qsPickPanel"
        role="dialog"
        aria-modal="true"
        aria-labelledby="qsPickTitle"
        hidden
    >
        <header class="qs-pick-head">
            <div class="qs-pick-head-copy">
                <span class="qs-pick-eyebrow">Siap dikirim ke admin</span>
                <h2 id="qsPickTitle">Daftar pilihan</h2>
            </div>
            <button type="button" class="qs-pick-close" data-pick-close aria-label="Tutup daftar pilihan">
                <i class="fa fa-xmark" aria-hidden="true"></i>
            </button>
        </header>

        <div class="qs-pick-body">
            <div class="qs-pick-empty" data-pick-empty>
                <span class="qs-pick-empty-icon" aria-hidden="true"><i class="fa fa-bag-shopping"></i></span>
                <strong>Daftar masih kosong</strong>
                <p>Ketuk “Tambah ke daftar” pada item, paket, produk, atau layanan untuk menyusun pilihan sebelum dikirim ke admin melalui WhatsApp.</p>
            </div>
            <ul class="qs-pick-items" data-pick-items></ul>
        </div>

        <footer class="qs-pick-foot" data-pick-foot hidden>
            <div class="qs-pick-total">
                <span>Perkiraan total <small>(dikonfirmasi admin)</small></span>
                <strong data-pick-total>Rp0</strong>
            </div>

            <a href="#" class="qs-pick-send" data-pick-send target="_blank" rel="noopener noreferrer" aria-disabled="true">
                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                Kirim ke WhatsApp
            </a>

            <p class="qs-pick-note" data-pick-note hidden>Nomor WhatsApp admin belum diatur. Silakan hubungi admin melalui halaman kontak.</p>

            <button type="button" class="qs-pick-clear" data-pick-clear>
                <i class="fa fa-trash" aria-hidden="true"></i>
                Kosongkan daftar
            </button>
        </footer>
    </aside>
</div>
