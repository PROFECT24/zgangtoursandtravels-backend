<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>All Tour Packages · ZGANG Tours &amp; Travels</title>
    <meta name="description" content="Browse all published tour packages across Northeast India from ZGANG Tours &amp; Travels.">
    <link rel="canonical" href="{{ rtrim(config('app.url'), '/') }}/packages">
    @include('partials.favicon')
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ filemtime(public_path('assets/css/site.css')) }}">
</head>
<body class="packages-page">
    @include('partials.site-header')
    <header class="all-packages-hero">
        <svg class="package-blossom package-blossom-left" aria-hidden="true" viewBox="0 0 180 150" fill="none">
            <path d="M-8 142C32 112 48 78 78 38M25 111c-2-22-12-34-24-42m29 34c18-12 28-26 33-44m-8-15c17-4 30-13 42-28" stroke="#9b6c68" stroke-width="2" stroke-linecap="round"/>
            <g fill="#eaa1a9" stroke="#d77b88" stroke-width="1"><circle cx="10" cy="66" r="7"/><circle cx="2" cy="73" r="6"/><circle cx="16" cy="76" r="6"/><circle cx="10" cy="84" r="6"/><circle cx="2" cy="59" r="5"/><circle cx="61" cy="57" r="7"/><circle cx="53" cy="64" r="6"/><circle cx="68" cy="67" r="6"/><circle cx="61" cy="75" r="6"/><circle cx="55" cy="50" r="5"/><circle cx="111" cy="22" r="6"/><circle cx="104" cy="29" r="5"/><circle cx="118" cy="31" r="5"/><circle cx="111" cy="38" r="5"/></g>
        </svg>
        <svg class="package-blossom package-blossom-right" aria-hidden="true" viewBox="0 0 180 150" fill="none">
            <path d="M188 142c-40-30-56-64-86-104m61 73c2-22 12-34 24-42m-29 34c-18-12-28-26-33-44m8-15c-17-4-30-13-42-28" stroke="#9b6c68" stroke-width="2" stroke-linecap="round"/>
            <g fill="#eaa1a9" stroke="#d77b88" stroke-width="1"><circle cx="170" cy="66" r="7"/><circle cx="178" cy="73" r="6"/><circle cx="164" cy="76" r="6"/><circle cx="170" cy="84" r="6"/><circle cx="178" cy="59" r="5"/><circle cx="119" cy="57" r="7"/><circle cx="127" cy="64" r="6"/><circle cx="112" cy="67" r="6"/><circle cx="119" cy="75" r="6"/><circle cx="125" cy="50" r="5"/><circle cx="69" cy="22" r="6"/><circle cx="76" cy="29" r="5"/><circle cx="62" cy="31" r="5"/><circle cx="69" cy="38" r="5"/></g>
        </svg>
        <div class="all-packages-hero-content">
            <h1>All Tour <span>Packages</span></h1>
            <p>Curated journeys across Northeast India. Discover untamed wilderness,<br class="desktop-break"> ancient tribal cultures, and breathtaking landscapes.</p>
        </div>
    </header>

    <main class="all-packages-main">
        @if($packages->count())
            <div class="all-packages-grid">
                @foreach($packages as $package)
                    @php
                        $cover = $package->cover_image
                            ? (str_starts_with($package->cover_image, 'assets/') ? asset($package->cover_image) : \Illuminate\Support\Facades\Storage::disk('public')->url($package->cover_image))
                            : asset('assets/images/hero.jpg');
                        $duration = trim((string) $package->duration);
                    @endphp
                    <article class="all-package-card">
                        <a class="all-package-image" href="{{ route('packages.show', $package) }}" aria-label="View {{ $package->name }} details">
                            <img src="{{ $cover }}" alt="{{ $package->name }}" loading="lazy">
                            @if($duration || $package->destination)<span class="package-duration">{{ $duration }}@if($package->destination && $duration) &middot; @endif{{ $package->destination }}</span>@endif
                            <span class="package-card-favorite" aria-hidden="true">&#9825;</span>
                        </a>
                        <div class="all-package-info">
                            <h2><a href="{{ route('packages.show', $package) }}">{{ $package->name }}</a></h2>
                            @if($package->location_details)<p class="package-card-location"><span aria-hidden="true">&#9678;</span> {{ $package->location_details }}</p>@endif
                            @if($package->summary)<p class="package-summary">{{ $package->summary }}</p>@endif
                            <div class="package-card-footer">
                                <p>From @if($package->price)<strong>&#8377;{{ number_format((float) $package->price) }}</strong>@else<strong>Custom quote</strong>@endif <span>/ person</span></p>
                                <a href="{{ route('packages.show', $package) }}">View Details <span aria-hidden="true">&rarr;</span></a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($packages->total() > 0)
                <nav class="packages-pagination" aria-label="Package pages">
                    @if($packages->onFirstPage())<span class="pagination-disabled" aria-hidden="true">&lsaquo;</span>@else<a href="{{ $packages->previousPageUrl() }}" aria-label="Previous page">&lsaquo;</a>@endif
                    @foreach(range(1, $packages->lastPage()) as $page)
                        @if($page === $packages->currentPage())<span class="pagination-current" aria-current="page">{{ $page }}</span>@else<a href="{{ $packages->url($page) }}">{{ $page }}</a>@endif
                    @endforeach
                    @if($packages->hasMorePages())<a class="pagination-next" href="{{ $packages->nextPageUrl() }}">Next <span aria-hidden="true">&rsaquo;</span></a>@else<span class="pagination-disabled">Next</span>@endif
                </nav>
            @endif
        @else
            <div class="packages-empty"><h2>Packages are on the way</h2><p>Contact us and we will plan a custom trip for you.</p><a href="{{ route('home') }}#quote">Plan a trip</a></div>
        @endif
    </main>

    <div class="packages-benefits" aria-label="Travel benefits">
        <div><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg></span><p><strong>Trusted &amp; Safe</strong><small>Your safety and comfort are our top priority.</small></p></div>
        <div><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 4 13c0-5 7-10 16-10 0 9-5 16-10 16Z"/><path d="M8 21c0-5 3-9 8-12"/></svg></span><p><strong>Responsible Travel</strong><small>We support local communities and sustainable tourism.</small></p></div>
        <div><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 2 9 5v10l-9 5-9-5V7l9-5Z"/><path d="m3.3 6.8 8.7 5 8.7-5M12 22V12"/></svg></span><p><strong>Best Price Guarantee</strong><small>Competitive prices with no hidden charges.</small></p></div>
        <div><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 13v-2a9 9 0 0 1 18 0v2"/><rect x="3" y="12" width="4" height="7" rx="2"/><rect x="17" y="12" width="4" height="7" rx="2"/><path d="M19 19a4 4 0 0 1-4 3h-2"/></svg></span><p><strong>24/7 Support</strong><small>We're here before, during and after your trip.</small></p></div>
    </div>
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
    })();
    </script>
</body>
</html>
