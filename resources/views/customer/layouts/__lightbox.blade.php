<div
    class="qs-lightbox"
    id="qsLightbox"
    data-lightbox
    role="dialog"
    aria-modal="true"
    aria-labelledby="qsLightboxName"
    hidden
>
    <div class="qs-lightbox-backdrop" data-lightbox-close></div>

    <figure class="qs-lightbox-figure">
        <button type="button" class="qs-lightbox-close" data-lightbox-close aria-label="Tutup foto">
            <i class="fa fa-xmark" aria-hidden="true"></i>
        </button>

        <div class="qs-lightbox-media">
            <img
                src="{{ asset('img_item_upload/default.jpg') }}"
                alt=""
                decoding="async"
                data-lightbox-image
            >
            <button type="button" class="qs-lightbox-nav is-prev" data-lightbox-prev aria-label="Foto sebelumnya">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
            </button>
            <button type="button" class="qs-lightbox-nav is-next" data-lightbox-next aria-label="Foto berikutnya">
                <i class="fa fa-arrow-right" aria-hidden="true"></i>
            </button>
        </div>

        <figcaption class="qs-lightbox-caption">
            <span class="qs-lightbox-who">
                <strong id="qsLightboxName" data-lightbox-name></strong>
                <small data-lightbox-event></small>
                <time class="qs-lightbox-date" data-lightbox-date hidden></time>
            </span>
            <p data-lightbox-quote></p>
        </figcaption>
    </figure>
</div>
