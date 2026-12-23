<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', ['packages' => Package::latest()->paginate(10)]);
    }

    public function index()
    {
        return view('admin.packages.index', ['packages' => Package::latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admin.packages.form', ['package' => new Package, 'media' => Media::where('mime_type', 'like', 'image/%')->latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->slug($data['slug'] ?: $data['name']);
        if ($request->filled('cover_media_id')) $data['cover_image'] = Media::findOrFail($request->input('cover_media_id'))->path;
        if ($request->boolean('remove_cover') && !$request->filled('cover_media_id') && !$request->hasFile('cover_upload')) $data['cover_image'] = null;
        if ($request->hasFile('cover_upload')) {
            $data['cover_image'] = $request->file('cover_upload')->store('packages', 'public');
        }

        $package = Package::create($data);
        $this->saveImages($request, $package);

        return redirect()->route('admin.dashboard')->with('status', 'Package created.');
    }

    public function edit(Package $package)
    {
        $package->load('images');
        $media = Media::where('mime_type', 'like', 'image/%')->latest()->get();
        return view('admin.packages.form', compact('package', 'media'));
    }

    public function update(Request $request, Package $package)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->slug($data['slug'] ?: $data['name'], $package->id);
        if ($request->filled('cover_media_id')) $data['cover_image'] = Media::findOrFail($request->input('cover_media_id'))->path;
        if ($request->boolean('remove_cover') && !$request->filled('cover_media_id') && !$request->hasFile('cover_upload')) $data['cover_image'] = null;
        if ($request->hasFile('cover_upload')) {
            $data['cover_image'] = $request->file('cover_upload')->store('packages', 'public');
            if ($package->cover_image && str_starts_with($package->cover_image, 'packages/')) {
                Storage::disk('public')->delete($package->cover_image);
            }
        }

        $package->update($data);
        foreach ($request->input('remove_image_ids', []) as $imageId) {
            $package->images()->whereKey((int) $imageId)->delete();
        }
        $this->saveImages($request, $package);

        return redirect()->route('admin.dashboard')->with('status', 'Package updated.');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.dashboard')->with('status', 'Package deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:180',
            'slug' => 'nullable|string|max:200',
            'destination' => 'nullable|string|max:180',
            'location_details' => 'nullable|string|max:200',
            'category' => 'nullable|string|max:120',
            'summary' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:100',
            'group_size' => 'nullable|string|max:100',
            'difficulty' => 'nullable|string|max:100',
            'season' => 'nullable|string|max:160',
            'transport' => 'nullable|string|max:160',
            'price' => 'nullable|numeric|min:0',
            'cover_upload' => 'nullable|image|max:10240',
            'cover_media_id' => 'nullable|integer|exists:media,id',
            'remove_cover' => 'nullable|boolean',
            'gallery_uploads' => 'nullable|array|max:20',
            'gallery_uploads.*' => 'image|max:10240',
            'gallery_media_ids' => 'nullable|array|max:20',
            'gallery_media_ids.*' => 'integer|exists:media,id',
            'remove_image_ids' => 'nullable|array',
            'remove_image_ids.*' => 'integer',
            'highlights' => 'nullable|string',
            'itinerary' => 'nullable|string',
            'inclusions' => 'nullable|string',
            'exclusions' => 'nullable|string',
            'terms' => 'nullable|string',
            'faqs' => 'nullable|string',
            'seo_title' => 'nullable|string|max:180',
            'seo_description' => 'nullable|string|max:300',
            'published' => 'nullable|boolean',
            'featured' => 'nullable|boolean',
        ]);

        unset($data['cover_upload'], $data['cover_media_id'], $data['remove_cover'], $data['gallery_uploads'], $data['gallery_media_ids'], $data['remove_image_ids']);
        foreach (['highlights', 'itinerary', 'inclusions', 'exclusions', 'faqs'] as $field) {
            $data[$field] = array_values(array_filter(array_map(
                'trim',
                preg_split('/\r?\n/', $data[$field] ?? '')
            )));
        }
        $data['published'] = $request->boolean('published');
        $data['featured'] = $request->boolean('featured');

        return $data;
    }

    private function saveImages(Request $request, Package $package): void
    {
        foreach ($request->input('gallery_media_ids', []) as $mediaId) {
            $media = Media::find((int) $mediaId);
            if (!$media || $package->images()->where('path', $media->path)->exists()) continue;
            $package->images()->create([
                'path' => $media->path,
                'alt_text' => $media->alt_text ?: $media->name ?: $package->name,
                'sort_order' => $package->images()->count(),
            ]);
        }
        foreach ($request->file('gallery_uploads', []) as $file) {
            $package->images()->create([
                'path' => $file->store('packages/gallery', 'public'),
                'alt_text' => $package->name,
                'sort_order' => $package->images()->count(),
            ]);
        }
    }

    private function slug(string $value, ?int $ignore = null): string
    {
        $base = Str::slug($value) ?: 'package';
        $slug = $base;
        $number = 2;
        while (Package::where('slug', $slug)->when($ignore, fn ($query) => $query->whereKeyNot($ignore))->exists()) {
            $slug = $base.'-'.$number++;
        }
        return $slug;
    }
}
