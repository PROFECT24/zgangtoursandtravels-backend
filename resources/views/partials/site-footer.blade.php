<footer class="bg-plum text-plum-foreground">
    <div class="mx-auto grid max-w-6xl gap-10 px-5 py-14 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.3fr]">
        <div>
            <a class="inline-flex" href="{{ route('home') }}" aria-label="ZGANG Tours &amp; Travels home">
                <span class="flex items-center gap-3">
                    <img alt="" class="size-14 shrink-0 rounded-full" height="320" src="{{ asset($settings['logo'] ?? 'assets/images/logo.png') }}" width="320">
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-2xl font-medium tracking-wide text-plum-foreground">ZGANG</span>
                        <span class="mt-1 text-[0.6rem] font-semibold tracking-[0.28em] text-plum-foreground/80">TOURS &amp; TRAVELS</span>
                    </span>
                </span>
            </a>
            <p class="mt-5 max-w-xs text-sm leading-relaxed text-plum-foreground/75">Curating unforgettable journeys across Northeast India with love, passion and responsibility.</p>
            <div class="mt-5 flex flex-wrap gap-2">
                @if(!empty($settings['instagram']))<a aria-label="ZGANG on Instagram" class="inline-flex size-10 items-center justify-center rounded-full border border-plum-foreground/30 hover:bg-plum-foreground/10" href="{{ $settings['instagram'] }}" rel="noopener noreferrer" target="_blank"><svg aria-hidden="true" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect height="18" rx="5" width="18" x="3" y="3"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" fill="currentColor" r="0.6"></circle></svg></a>@endif
                @if(!empty($settings['facebook']))<a aria-label="ZGANG on Facebook" class="inline-flex size-10 items-center justify-center rounded-full border border-plum-foreground/30 hover:bg-plum-foreground/10" href="{{ $settings['facebook'] }}" rel="noopener noreferrer" target="_blank"><svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M13.4 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.2v3.1H10v8h3.4Z"/></svg></a>@endif
                @if(!empty($settings['whatsapp']))<a aria-label="Chat with us on WhatsApp" class="inline-flex size-10 items-center justify-center rounded-full border border-plum-foreground/30 hover:bg-plum-foreground/10" href="https://wa.me/{{ preg_replace('/\D/', '', $settings['whatsapp']) }}" rel="noopener noreferrer" target="_blank"><svg aria-hidden="true" class="size-5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.2-4.6A8.5 8.5 0 1 1 20.5 11.5Z"/><path d="M8 7.5 6.8 9c.9 3.8 4.2 7.1 8 8l1.5-1.2-2.5-2.5-1.4 1c-1.2-.6-2.3-1.7-2.9-2.9l1-1.4L8 7.5Z" fill="currentColor" stroke="none"/></svg></a>@endif
                @if(!empty($settings['youtube']))<a aria-label="ZGANG on YouTube" class="inline-flex size-10 items-center justify-center rounded-full border border-plum-foreground/30 hover:bg-plum-foreground/10" href="{{ $settings['youtube'] }}" rel="noopener noreferrer" target="_blank"><svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.7V8.3l6.3 3.7-6.3 3.7Z"/></svg></a>@endif
            </div>
        </div>
        <div>
            <h3 class="font-sans text-sm font-bold">Quick Links</h3>
            <ul class="mt-4 grid gap-2.5 text-sm text-plum-foreground/75">
                <li><a class="hover:text-plum-foreground" href="{{ route('home') }}#home">Home</a></li><li><a class="hover:text-plum-foreground" href="{{ route('home') }}#about">About</a></li><li><a class="hover:text-plum-foreground" href="{{ route('packages.index') }}">Packages</a></li><li><a class="hover:text-plum-foreground" href="{{ route('home') }}#gallery">Gallery</a></li><li><a class="hover:text-plum-foreground" href="{{ route('home') }}#quote">Get a Quote</a></li><li><a class="hover:text-plum-foreground" href="{{ route('home') }}#contact">Contact Us</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-sans text-sm font-bold">Packages</h3>
            <ul class="mt-4 grid gap-2.5 text-sm text-plum-foreground/75">
                @forelse(($packages ?? collect())->take(6) as $package)<li><a class="hover:text-plum-foreground" href="{{ route('packages.show', $package->slug) }}">{{ $package->name }}</a></li>@empty<li>Packages coming soon</li>@endforelse
            </ul>
        </div>
        <div>
            <h3 class="font-sans text-sm font-bold">Contact Us</h3>
            <ul class="mt-4 grid gap-3 text-sm text-plum-foreground/75">
                <li class="flex items-center gap-3"><svg aria-hidden="true" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{{ $settings['address'] ?? 'Northeast India' }}</li>
                <li><a class="flex items-center gap-3 hover:text-plum-foreground" href="tel:{{ preg_replace('/[^+0-9]/', '', $settings['phone'] ?? '+91 6003604350') }}"><svg aria-hidden="true" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 11.19 18a19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.09 3.18 2 2 0 0 1 4.08 1h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.8a2 2 0 0 1-.45 2.11L8.05 8.9a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.57 2.8.69A2 2 0 0 1 22 16.92Z"/></svg>{{ $settings['phone'] ?? '+91 6003604350' }}</a></li>
                <li><a class="flex items-center gap-3 break-all hover:text-plum-foreground" href="mailto:{{ $settings['email'] ?? 'info@zgangtoursandtravels.com' }}"><svg aria-hidden="true" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect height="16" rx="2" width="20" x="2" y="4"/></svg>{{ $settings['email'] ?? 'info@zgangtoursandtravels.com' }}</a></li>
            </ul>
        </div>
    </div>
    @if(($destinations ?? collect())->isNotEmpty())
        <section class="mx-auto max-w-6xl px-5 py-12">
            <h2 class="text-3xl text-plum-foreground">Destinations</h2>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($destinations as $destination)
                    <article class="rounded-xl border border-plum-foreground/20 p-5">
                        @if($destination->image)<img class="mb-4 aspect-video w-full rounded-lg object-cover" src="{{ asset($destination->image) }}" alt="{{ $destination->name }}">@endif
                        <h3 class="text-xl">{{ $destination->name }}</h3><p>{{ $destination->description }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
    @if(($testimonials ?? collect())->isNotEmpty())
        <section class="bg-muted px-5 py-12 text-secondary">
            <div class="mx-auto max-w-6xl">
                <h2 class="text-3xl">Traveller stories</h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($testimonials as $testimonial)
                        <blockquote class="rounded-xl bg-card p-6 shadow-card"><p>“{{ $testimonial->quote }}”</p><footer class="mt-4 font-semibold">{{ $testimonial->name }}@if($testimonial->location) · {{ $testimonial->location }}@endif</footer></blockquote>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    <div class="border-t border-plum-foreground/15">
        <div class="mx-auto max-w-6xl px-5 py-5 text-center text-xs text-plum-foreground/70">
            <p>{{ $settings['footer'] ?? ('&copy; ' . date('Y') . ' ZGANG Tours & Travels. All rights reserved.') }}</p>
            <p class="mt-2 font-medium tracking-wide text-blush">zgangtoursandtravels.com</p>
        </div>
    </div>
</footer>
