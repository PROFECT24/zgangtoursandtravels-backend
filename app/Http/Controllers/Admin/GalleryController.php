<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Media;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        foreach (glob(public_path('assets/images/gallery-*')) as $file) {
            $path = 'assets/images/'.basename($file);
            Media::firstOrCreate(['path' => $path], ['name' => basename($file), 'mime_type' => mime_content_type($file) ?: 'image/jpeg', 'size' => filesize($file)]);
        }
        if (GalleryItem::count() === 0) {
            $existing = Media::where('path', 'like', 'assets/images/gallery-%')->orderBy('id')->get();
            foreach ($existing as $order => $media) GalleryItem::create(['media_id' => $media->id, 'sort_order' => $order]);
        }
        $media = Media::where('mime_type', 'like', 'image/%')->latest()->get();
        $selected = GalleryItem::with('media')->orderBy('sort_order')->get();
        return view('admin.gallery', compact('media', 'selected'));
    }

    public function save(Request $r)
    {
        $r->validate([
            'media_ids' => 'nullable|array',
            'media_ids.*' => 'integer|exists:media,id',
            'remove_media_id' => 'nullable|integer|exists:media,id',
            'uploads' => 'nullable|array|max:20',
            'uploads.*' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
        ]);

        if ($r->filled('remove_media_id')) {
            GalleryItem::where('media_id', (int) $r->input('remove_media_id'))->delete();
            GalleryItem::orderBy('sort_order')->get()->values()->each(function (GalleryItem $item, int $order) {
                if ($item->sort_order !== $order) $item->update(['sort_order' => $order]);
            });
            return back()->with('status', 'Image removed from gallery.');
        }

        GalleryItem::query()->delete();
        foreach (array_values($r->input('media_ids', [])) as $order => $id) {
            GalleryItem::create(['media_id' => (int) $id, 'sort_order' => $order]);
        }
        if ($r->hasFile('uploads')) {
            foreach ($r->file('uploads') as $file) {
                $path = $file->store('media', 'public');
                $media = Media::create(['name' => $file->getClientOriginalName(), 'path' => $path, 'mime_type' => $file->getMimeType(), 'size' => $file->getSize()]);
                GalleryItem::create(['media_id' => $media->id, 'sort_order' => (GalleryItem::max('sort_order') ?? -1) + 1]);
            }
        }
        return back()->with('status', 'Gallery saved.');
    }

    public function remove(Media $media)
    {
        GalleryItem::where('media_id', $media->id)->delete();
        GalleryItem::orderBy('sort_order')->get()->values()->each(function (GalleryItem $item, int $order) {
            if ($item->sort_order !== $order) $item->update(['sort_order' => $order]);
        });
        return back()->with('status', 'Image removed from gallery.');
    }
}
