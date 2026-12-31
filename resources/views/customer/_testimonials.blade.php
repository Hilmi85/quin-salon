@php
    $testimonialItems = $testimonials ?? [];
    $isTestimonialMarquee = !empty($marquee);
@endphp

@if($isTestimonialMarquee)
    <div class="qs-testimonial-marquee" data-testimonial-marquee>
        <div class="qs-testimonial-track" data-testimonial-track>
            @for($testimonialLoop = 0; $testimonialLoop < 2; $testimonialLoop++)
                @php
                    $isTestimonialClone = $testimonialLoop > 0;
                @endphp
                <div
                    class="qs-testimonial-group"
                    @if($isTestimonialClone) data-testimonial-clone aria-hidden="true" @endif
                >
                    @foreach($testimonialItems as $testimonial)
                        @include('customer._testimonial-card', [
                            'testimonial' => $testimonial,
                            'isClone' => $isTestimonialClone,
                            'imageSizes' => '(max-width: 575.98px) 46vw, (max-width: 767.98px) 31vw, (max-width: 991.98px) 29vw, 23vw',
                        ])
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
@else
    <div class="qs-testimonial-grid">
        @foreach($testimonialItems as $testimonial)
            @include('customer._testimonial-card', ['testimonial' => $testimonial])
        @endforeach
    </div>
@endif
