@php
    $isClone = !empty($isClone);
    $imageSizes = $imageSizes ?? '(max-width: 575.98px) 92vw, (max-width: 767.98px) 31vw, (max-width: 991.98px) 29vw, 23vw';
@endphp

<article class="qs-testimonial-card{{ $testimonial->has_image ? ' has-media' : ' is-text-only' }}">
    @if($testimonial->has_image)
        <button
            type="button"
            class="qs-testimonial-media"
            data-gallery-open
            data-gallery-src="{{ $testimonial->image_url }}"
            @if($testimonial->image_srcset) data-gallery-srcset="{{ $testimonial->image_srcset }}" @endif
            data-gallery-name="{{ $testimonial->name }}"
            data-gallery-event="{{ $testimonial->event_label }}"
            data-gallery-date="{{ $testimonial->created_at_label }}"
            data-gallery-date-iso="{{ $testimonial->created_at?->toIso8601String() }}"
            data-gallery-quote="{{ $testimonial->quote }}"
            aria-label="Perbesar foto {{ $testimonial->name }}{{ $testimonial->event_label ? ' — ' . $testimonial->event_label : '' }}"
            @if($isClone) tabindex="-1" @endif
        >
            <img
                src="{{ $testimonial->image_url }}"
                @if($testimonial->image_srcset) srcset="{{ $testimonial->image_srcset }}" sizes="{{ $imageSizes }}" @endif
                width="{{ $testimonial->image_dimensions['width'] }}"
                height="{{ $testimonial->image_dimensions['height'] }}"
                alt="Foto {{ $testimonial->name }}{{ $testimonial->event_label ? ' — ' . $testimonial->event_label : '' }}"
                loading="lazy"
                decoding="async"
                data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
            >
            <span class="qs-testimonial-zoom" aria-hidden="true">
                <i class="fa fa-magnifying-glass"></i>
            </span>
        </button>
    @endif

    <div class="qs-testimonial-body">
        <div class="qs-testimonial-stars" role="img" aria-label="Rating {{ $testimonial->rating }} dari 5">
            @for($star = 1; $star <= 5; $star++)
                <i class="fa fa-star{{ $star <= $testimonial->rating ? '' : ' is-empty' }}" aria-hidden="true"></i>
            @endfor
        </div>

        @if($testimonial->quote)
            <blockquote class="qs-testimonial-quote">
                <i class="fa fa-quote-left" aria-hidden="true"></i>
                <p>{{ $testimonial->quote }}</p>
            </blockquote>
        @endif

        <footer class="qs-testimonial-author">
            <span class="qs-testimonial-seal" aria-hidden="true">{{ $testimonial->initial }}</span>
            <span class="qs-testimonial-who">
                <strong>{{ $testimonial->name }}</strong>
                @if($testimonial->event_label)
                    <small>{{ $testimonial->event_label }}</small>
                @endif
                <time
                    class="qs-testimonial-date"
                    @if($testimonial->created_at) datetime="{{ $testimonial->created_at->toIso8601String() }}" @endif
                >
                    <i class="fa fa-clock" aria-hidden="true"></i>
                    <span>{{ $testimonial->created_at_label }}</span>
                </time>
            </span>
        </footer>
    </div>
</article>
