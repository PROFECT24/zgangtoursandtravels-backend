<?xml version="1.0" encoding="UTF-8"?>
@php($siteUrl = rtrim(config('app.url'), '/'))
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ $siteUrl }}/</loc>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ $siteUrl }}/packages</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    @foreach($packages as $package)
        <url>
            <loc>{{ $siteUrl }}/packages/{{ $package->slug }}</loc>
            @if($package->updated_at)<lastmod>{{ $package->updated_at->toAtomString() }}</lastmod>@endif
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
</urlset>
