@php
    $faviconPath = \App\Models\WebsiteSetting::where('key', 'favicon')->value('value') ?: 'assets/images/favicon.png';
    $faviconUrl = str_starts_with($faviconPath, 'assets/') || str_starts_with($faviconPath, 'storage/')
        ? asset($faviconPath)
        : \Illuminate\Support\Facades\Storage::disk('public')->url($faviconPath);
@endphp
<link rel="icon" href="{{ $faviconUrl }}">
