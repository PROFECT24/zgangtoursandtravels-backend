<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title','Admin') · ZGANG</title>@include('partials.favicon')<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}"></head><body><div class="admin-shell">@include('admin.sidebar')<div class="admin-main"><header class="admin-topbar"><div class="admin-top-left"><img class="admin-avatar" src="{{ asset('assets/images/logo.png') }}" alt=""><span><strong>{{ auth()->user()->name }}</strong><small style="display:block;color:#817779">Admin</small></span></div><div class="admin-top-right"><span class="admin-date">▣ &nbsp; {{ now()->format('d M Y') }}<small style="display:block;color:#817779">{{ now()->format('l, g:i A') }}</small></span><a class="admin-website-button" href="{{ route('home') }}" target="_blank"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3h7v7M10 14 21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/></svg>View Website</a></div></header><main class="admin-content">@if($errors->any())<div class="admin-card" style="color:#a21d3d">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif @yield('content')</main></div></div>
<div class="admin-lightbox" id="admin-lightbox" hidden role="dialog" aria-modal="true" aria-label="Image preview"><button type="button" class="admin-lightbox-close" id="admin-lightbox-close" aria-label="Close preview">×</button><img id="admin-lightbox-image" src="" alt=""></div>
<script>
(() => {
    const lightbox = document.getElementById('admin-lightbox');
    const image = document.getElementById('admin-lightbox-image');
    const close = document.getElementById('admin-lightbox-close');
    if (!lightbox || !image || !close) return;
    document.querySelectorAll('.admin-content img').forEach(preview => {
        preview.addEventListener('click', () => {
            if (!preview.currentSrc && !preview.src) return;
            image.src = preview.currentSrc || preview.src;
            image.alt = preview.alt || 'Image preview';
            lightbox.hidden = false;
        });
    });
    close.addEventListener('click', () => lightbox.hidden = true);
    lightbox.addEventListener('click', event => { if (event.target === lightbox) lightbox.hidden = true; });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') lightbox.hidden = true; });
})();
</script>
</body></html>
