@php
    $title = $package->seo_title ?: $package->name;
    $coverUrl = $package->cover_image
        ? (str_starts_with($package->cover_image, 'assets/') ? asset($package->cover_image) : \Illuminate\Support\Facades\Storage::disk('public')->url($package->cover_image))
        : asset('assets/images/hero.jpg');
    $packagePhotos = $package->images->map(fn ($image) => [
        'src' => str_starts_with($image->path, 'assets/') ? asset($image->path) : \Illuminate\Support\Facades\Storage::disk('public')->url($image->path),
        'alt' => $image->alt_text ?: $package->name,
    ]);
    $whatsappNumber = preg_replace('/\D/', '', $settings['whatsapp'] ?? $settings['phone'] ?? '916003604350');
    $bookingDetails = array_filter([
        'Package: '.$package->name,
        $package->destination ? 'Destination: '.$package->destination : null,
        $package->duration ? 'Duration: '.$package->duration : null,
        $package->price ? 'Price per person: Rs. '.number_format((float) $package->price) : null,
    ]);
    $bookingUrl = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode("Hello, I would like to inquire and book this tour package.\n\n".implode("\n", $bookingDetails));
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $title }} · ZGANG Tours &amp; Travels</title>
    <meta name="description" content="{{ $package->seo_description ?: $package->summary }}">
    <link rel="canonical" href="{{ rtrim(config('app.url'), '/') }}/packages/{{ $package->slug }}">
    @include('partials.favicon')
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ filemtime(public_path('assets/css/site.css')) }}">
</head>
<body class="package-detail-page">
    @include('partials.site-header')
    <main class="package-detail-main">
        <div class="package-detail-shell">
            <div class="package-detail-heading">
                <div class="package-detail-tags">
                    @if($package->duration)<span class="detail-tag detail-tag-duration">{{ $package->duration }}</span>@endif
                    @if($package->category)<span class="detail-tag">{{ $package->category }}</span>@endif
                    @if($package->destination)<span class="detail-tag">{{ $package->destination }}</span>@endif
                </div>
                <div class="package-heading-row">
                    <h1>{{ $package->name }}</h1>
                    <button class="package-share-button" type="button" id="package-share" aria-label="Share this package"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.7 10.7 6.6-4.4M8.7 13.3l6.6 4.4"/></svg> Share</button>
                </div>
                @if($package->destination)<div class="package-rating-line"><span class="package-location-line"><span aria-hidden="true">&#9678;</span> {{ $package->destination }}</span></div>@endif
            </div>

            <div class="package-photo-grid">
                <div class="package-photo-main"><img src="{{ $coverUrl }}" alt="{{ $package->name }}" fetchpriority="high"></div>
                <div class="package-photo-side">
                    @foreach($packagePhotos->take(2) as $photo)
                        <div><img src="{{ $photo['src'] }}" alt="{{ $photo['alt'] }}" loading="lazy"></div>
                    @endforeach
                    @if($packagePhotos->isEmpty())<div><img src="{{ $coverUrl }}" alt="{{ $package->name }}" loading="lazy"></div><div><img src="{{ $coverUrl }}" alt="{{ $package->name }}" loading="lazy"></div>@endif
                    @if($packagePhotos->isNotEmpty())<button type="button" class="package-photos-button" id="open-package-photos"><span aria-hidden="true">&#9638;</span> View all {{ $packagePhotos->count() + 1 }} photos</button>@endif
                </div>
            </div>

            <div class="package-facts">
                @foreach([
                    ['Duration', $package->duration, '◷'],
                    ['Group size', $package->group_size, '♙'],
                    ['Difficulty', $package->difficulty, '▥'],
                    ['Season', $package->season, '▦'],
                    ['Transport', $package->transport, '▱'],
                ] as [$label, $value, $icon])
                    @if($value)<div class="package-fact"><span aria-hidden="true">{!! $icon !!}</span><p><small>{{ $label }}</small><strong>{{ $value }}</strong></p></div>@endif
                @endforeach
            </div>

            <div class="package-detail-columns">
                <div class="package-detail-content">
                    <section class="package-overview">
                        <h2>Overview <span aria-hidden="true">&#10043;</span></h2>
                        <p>{{ $package->description ?: $package->summary }}</p>
                    </section>

                    @if($package->itinerary)
                        <section class="package-itinerary">
                            <h2>Detailed Itinerary</h2>
                            @foreach($package->itinerary as $index => $entry)
                                @php($parts = array_pad(explode(' | ', $entry, 2), 2, ''))
                                <details @if($index === 0) open @endif>
                                    <summary>{{ $parts[0] }}<span aria-hidden="true">+</span></summary>
                                    @if($parts[1])<p>{{ $parts[1] }}</p>@endif
                                </details>
                            @endforeach
                        </section>
                    @endif

                    @if($package->inclusions || $package->exclusions)
                        <section class="package-include-exclude">
                            @if($package->inclusions)<div class="package-inclusion-box"><h2>What's Included</h2><ul>@foreach($package->inclusions as $item)<li>{{ $item }}</li>@endforeach</ul></div>@endif
                            @if($package->exclusions)<div class="package-exclusion-box"><h2>What's Excluded</h2><ul>@foreach($package->exclusions as $item)<li>{{ $item }}</li>@endforeach</ul></div>@endif
                        </section>
                    @endif

                    @if($package->terms)
                        <section class="package-terms"><h2>Terms &amp; Conditions</h2><p>{{ $package->terms }}</p></section>
                    @endif

                    @if($package->faqs)
                        <section class="package-faqs"><h2>Frequently Asked Questions</h2>
                            @foreach($package->faqs as $faq)
                                @php($faqParts = array_pad(explode(' | ', $faq, 2), 2, ''))
                                <details><summary>{{ $faqParts[0] }}<span aria-hidden="true">+</span></summary>@if($faqParts[1])<p>{{ $faqParts[1] }}</p>@endif</details>
                            @endforeach
                        </section>
                    @endif
                </div>

                <aside class="package-booking-card">
                    <p class="package-price">@if($package->price)&#8377;{{ number_format((float) $package->price) }}@else Custom quote @endif <small>/ person</small></p>
                    <p class="package-tax-note">All taxes &amp; fees included</p>
                    <ul class="package-booking-points"><li>Group &amp; private departures available</li><li>Flexible booking options</li><li>Local community experiences included</li></ul>
                    <a class="package-book-button" href="{{ $bookingUrl }}" target="_blank" rel="noopener noreferrer">Inquire &amp; Book Now <span aria-hidden="true">&rarr;</span></a>
                    <ul class="package-assurances"><li>Instant booking support</li><li>Secure payments</li><li>24/7 on-ground support</li></ul>
                    <a class="package-expert-box" href="{{ route('home') }}#contact"><span aria-hidden="true">&#9742;</span><span><small>Questions? Speak to our Northeast Expert:</small><strong>{{ $settings['phone'] ?? '+91 60036 04350' }}</strong></span></a>
                </aside>
            </div>
        </div>
    </main>

    @if($packagePhotos->isNotEmpty())
        <div class="package-photo-modal" id="package-photo-modal" hidden>
            <div class="package-photo-modal-panel" role="dialog" aria-modal="true" aria-label="{{ $package->name }} photos">
                <button type="button" class="package-photo-modal-close" aria-label="Close photos">&times;</button>
                <h2>{{ $package->name }} photos</h2>
                <div class="package-modal-gallery">
                    <button type="button" class="package-modal-thumb" data-full-src="{{ $coverUrl }}" data-full-alt="{{ $package->name }}"><img src="{{ $coverUrl }}" alt="{{ $package->name }}" loading="lazy"></button>
                    @foreach($packagePhotos as $photo)<button type="button" class="package-modal-thumb" data-full-src="{{ $photo['src'] }}" data-full-alt="{{ $photo['alt'] }}"><img src="{{ $photo['src'] }}" alt="{{ $photo['alt'] }}" loading="lazy"></button>@endforeach
                </div>
            </div>
            <div class="package-image-lightbox" id="package-image-lightbox" hidden><button type="button" aria-label="Close full image">&times;</button><img src="" alt=""></div>
        </div>
    @endif

    @include('partials.site-footer')
    @include('partials.site-menu')
    <script>
    (() => {
        const menu = document.getElementById('zg-menu');
        const toggle = document.querySelector('header button[aria-label="Open menu"]');
        const closeMenu = () => { menu.hidden = true; toggle.setAttribute('aria-expanded', 'false'); document.body.style.overflow = ''; };
        toggle.addEventListener('click', () => { menu.hidden = false; toggle.setAttribute('aria-expanded', 'true'); document.body.style.overflow = 'hidden'; menu.querySelector('[data-close]').focus(); });
        menu.addEventListener('click', (event) => { if (event.target === menu || event.target.closest('[data-close]') || event.target.closest('a')) closeMenu(); });
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && !menu.hidden) closeMenu(); });
        const photoModal = document.getElementById('package-photo-modal');
        const openPhotos = document.getElementById('open-package-photos');
        const lightbox = document.getElementById('package-image-lightbox');
        if (photoModal && openPhotos) {
            const closeLightbox = () => { lightbox.hidden = true; };
            const closePhotos = () => { closeLightbox(); photoModal.hidden = true; document.body.style.overflow = ''; openPhotos.focus(); };
            openPhotos.addEventListener('click', () => { photoModal.hidden = false; document.body.style.overflow = 'hidden'; photoModal.querySelector('button').focus(); });
            photoModal.addEventListener('click', (event) => { if (event.target === photoModal || event.target.closest('.package-photo-modal-close')) closePhotos(); });
            photoModal.querySelectorAll('.package-modal-thumb').forEach(thumb => thumb.addEventListener('click', () => {
                const image = lightbox.querySelector('img'); image.src = thumb.dataset.fullSrc; image.alt = thumb.dataset.fullAlt;
                lightbox.hidden = false; lightbox.querySelector('button').focus();
            }));
            lightbox.addEventListener('click', event => { if (event.target === lightbox || event.target.closest('button')) closeLightbox(); });
            document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && !lightbox.hidden) closeLightbox(); else if (event.key === 'Escape' && !photoModal.hidden) closePhotos(); });
        }
        const share = document.getElementById('package-share');
        share.addEventListener('click', async () => {
            if (navigator.share) await navigator.share({ title: document.title, url: window.location.href });
            else { await navigator.clipboard.writeText(window.location.href); share.textContent = 'Link copied'; }
        });
    })();
    </script>
</body>
</html>
