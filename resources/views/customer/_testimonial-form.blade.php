@php
    $siteName = $site['site_name'] ?? 'Quin Salon';
    $testimonialOldRating = (int) old('rating', 5);
    $testimonialOldQuote = (string) old('quote', '');
    $testimonialOldQuoteLength = mb_strlen($testimonialOldQuote);
    $testimonialSuccess = session('testimonial_success');
@endphp

<section class="qs-testimonial-form-section" id="form-testimoni" aria-labelledby="testimoni-form-title">
    <div class="qs-testimonial-form-card qs-reveal">
        <div class="qs-testimonial-form-intro">
            <span class="qs-testimonial-form-eyebrow">
                <i class="fa fa-quote-left" aria-hidden="true"></i>
                Cerita pelanggan
            </span>
            <h3 class="qs-testimonial-form-title" id="testimoni-form-title">Bagikan pengalaman Anda</h3>
            <p>Sudah pernah menyewa pakaian atau menggunakan layanan {{ $siteName }}? Tulis cerita singkat dan unggah foto favorit Anda agar tampil di kartu testimoni pelanggan.</p>
            <ul class="qs-testimonial-form-points">
                <li><i class="fa fa-circle-check" aria-hidden="true"></i>Tanpa daftar akun</li>
                <li><i class="fa fa-circle-check" aria-hidden="true"></i>Foto opsional, maksimal 5 MB</li>
                <li><i class="fa fa-circle-check" aria-hidden="true"></i>Ditinjau admin sebelum tampil</li>
            </ul>
        </div>

        <div class="qs-testimonial-form-body">
            @if($testimonialSuccess)
                <div class="qs-testimonial-form-alert is-success" role="status">
                    <i class="fa fa-circle-check" aria-hidden="true"></i>
                    <div>
                        <strong>Terima kasih!</strong>
                        <p>{{ $testimonialSuccess }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="qs-testimonial-form-alert is-error" role="alert">
                    <i class="fa fa-circle-exclamation" aria-hidden="true"></i>
                    <div>
                        <strong>Periksa kembali isian Anda.</strong>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form
                action="{{ route('testimonials.submit') }}"
                method="POST"
                enctype="multipart/form-data"
                class="qs-testimonial-form"
                data-testimonial-form
            >
                @csrf

                <div class="qs-testimonial-hp" aria-hidden="true">
                    <label for="testimonial-website">Website</label>
                    <input type="text" id="testimonial-website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="qs-testimonial-form-grid">
                    <div class="qs-testimonial-field">
                        <label for="testimonial-name" class="form-label">Nama singkat <span class="qs-required" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="testimonial-name"
                            name="name"
                            maxlength="80"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Rina"
                            autocomplete="given-name"
                            required
                        >
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="qs-testimonial-field">
                        <label for="testimonial-event" class="form-label">Acara / layanan</label>
                        <input
                            type="text"
                            id="testimonial-event"
                            name="event_label"
                            maxlength="80"
                            value="{{ old('event_label') }}"
                            class="form-control @error('event_label') is-invalid @enderror"
                            placeholder="Contoh: Pernikahan Adat Jawa"
                        >
                        @error('event_label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <fieldset class="qs-testimonial-field qs-testimonial-rating">
                    <legend class="form-label">Rating <span class="qs-required" aria-hidden="true">*</span></legend>
                    <div class="qs-rating-options">
                        @foreach([1, 2, 3, 4, 5] as $ratingValue)
                            <label class="qs-rating-option">
                                <input
                                    type="radio"
                                    name="rating"
                                    value="{{ $ratingValue }}"
                                    aria-label="{{ $ratingValue }} dari 5 bintang"
                                    @checked($testimonialOldRating === $ratingValue)
                                    required
                                >
                                <span class="qs-rating-pill">
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    {{ $ratingValue }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('rating')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </fieldset>

                <div class="qs-testimonial-field">
                    <div class="qs-testimonial-label-row">
                        <label for="testimonial-quote" class="form-label">Cerita Anda <span class="qs-required" aria-hidden="true">*</span></label>
                        <span class="qs-testimonial-counter" aria-hidden="true"><span data-testimonial-count>{{ $testimonialOldQuoteLength }}</span>/600</span>
                    </div>
                    <textarea
                        id="testimonial-quote"
                        name="quote"
                        rows="4"
                        minlength="5"
                        maxlength="600"
                        class="form-control @error('quote') is-invalid @enderror"
                        placeholder="Ceritakan pengalaman Anda selama menyewa atau menggunakan layanan {{ $siteName }}."
                        data-testimonial-quote
                        required
                    >{{ $testimonialOldQuote }}</textarea>
                    @error('quote')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="qs-testimonial-field">
                    <label for="testimonial-image" class="form-label">Foto pelanggan <span class="qs-testimonial-optional">(opsional)</span></label>
                    <input
                        type="file"
                        id="testimonial-image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                        class="form-control qs-testimonial-file @error('image') is-invalid @enderror"
                        data-testimonial-image
                    >
                    <span class="qs-testimonial-hint">Format JPG, PNG, atau WEBP. Ukuran maksimal 5 MB.</span>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="qs-testimonial-photo-preview" data-testimonial-preview hidden>
                        <img alt="Pratinjau foto testimoni yang dipilih" data-testimonial-preview-image>
                    </div>
                </div>

                <div class="qs-testimonial-form-actions">
                    <button type="submit" class="qs-testimonial-submit">
                        <span>Kirim testimoni</span>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </button>
                    <p class="qs-testimonial-form-note">Dengan mengirim, Anda setuju testimoni ditinjau admin sebelum ditampilkan di situs.</p>
                </div>
            </form>
        </div>
    </div>
</section>
