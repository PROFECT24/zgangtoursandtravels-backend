@extends('admin.layout')
@section('title', ($package->exists ? 'Edit' : 'Add').' Package')
@section('header', ($package->exists ? 'Edit' : 'Add').' Package')
@section('content')
@php
    $asLines = fn ($value) => is_array($value) ? implode("\n", $value) : ($value ?? '');
    $coverUrl = $package->cover_image
        ? (str_starts_with($package->cover_image, 'assets/') ? asset($package->cover_image) : \Illuminate\Support\Facades\Storage::disk('public')->url($package->cover_image))
        : null;
@endphp
<div class="admin-title">
    <div><a href="{{ route('admin.packages.index') }}">&larr; Packages</a><h1>{{ $package->exists ? 'Edit' : 'Add' }} Package</h1></div>
</div>
@if($errors->any())
    <div class="admin-card" style="color:#a21d3d">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
@endif
<form class="admin-form package-editor" method="post" enctype="multipart/form-data" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}">
    @csrf
    @if($package->exists) @method('PUT') @endif

    <div class="admin-card">
        <h2>Package overview</h2>
        <p class="package-editor-help">Add the core information visitors see on package cards and the detail page.</p>
        <div class="admin-settings-grid">
            <label>Package name<input name="name" required value="{{ old('name', $package->name) }}"></label>
            <label>URL slug<input name="slug" value="{{ old('slug', $package->slug) }}" placeholder="Generated from package name"></label>
            <label>Destination<input name="destination" value="{{ old('destination', $package->destination) }}" placeholder="Nagaland"></label>
            <label>Location shown on cards<input name="location_details" value="{{ old('location_details', $package->location_details) }}" placeholder="Kisama Heritage Village &amp; Kohima"></label>
            <label>Category<input name="category" value="{{ old('category', $package->category) }}" placeholder="Cultural &amp; Heritage"></label>
            <label>Duration<input name="duration" value="{{ old('duration', $package->duration) }}" placeholder="6 Days / 5 Nights"></label>
            <label>Price per person<input type="number" min="0" step="0.01" name="price" value="{{ old('price', $package->price) }}"></label>
            <label>Group size<input name="group_size" value="{{ old('group_size', $package->group_size) }}" placeholder="Max 12 People"></label>
            <label>Difficulty<input name="difficulty" value="{{ old('difficulty', $package->difficulty) }}" placeholder="Easy-Moderate"></label>
            <label>Best season<input name="season" value="{{ old('season', $package->season) }}" placeholder="Dec 1 - Dec 10 (Festival)"></label>
            <label>Transport<input name="transport" value="{{ old('transport', $package->transport) }}" placeholder="Private 4x4 SUV"></label>
        </div>
        <label>Short description<textarea name="summary" rows="2" maxlength="500">{{ old('summary', $package->summary) }}</textarea></label>
        <label>Overview<textarea name="description" rows="5">{{ old('description', $package->description) }}</textarea></label>
    </div>

    <div class="admin-card">
        <h2>Package photos</h2>
        <div class="package-cover-selection">
            <div id="package-cover-preview">@if($coverUrl)<div class="package-cover-card"><img src="{{ $coverUrl }}" alt="Current cover image"><button type="button" class="package-remove-image" aria-label="Remove cover image">&times;</button></div>@endif</div>
            <input type="hidden" name="cover_media_id" id="package-cover-media-id">
            <input type="hidden" name="remove_cover" id="package-remove-cover-value" value="0">
        </div>
        <div class="package-media-actions"><label>Upload cover image<input type="file" name="cover_upload" id="package-cover-upload" accept="image/*"></label><button class="admin-button secondary" type="button" data-open-package-media="cover">Select cover from Media Library</button></div>
        <h3>Gallery images</h3>
        <div class="package-editor-gallery" id="package-gallery-selection">
            @foreach($package->images as $image)
                @php($imageUrl = str_starts_with($image->path, 'assets/') ? asset($image->path) : \Illuminate\Support\Facades\Storage::disk('public')->url($image->path))
                <div class="package-editor-image-card" data-existing-image="{{ $image->id }}"><img src="{{ $imageUrl }}" alt="{{ $image->alt_text ?: $package->name }}"><button type="button" class="package-remove-image" aria-label="Remove selected image">&times;</button></div>
            @endforeach
        </div>
        <div id="package-gallery-removals"></div>
        <div id="package-gallery-media-ids"></div>
        <div class="package-media-actions"><label>Upload gallery images<input type="file" name="gallery_uploads[]" id="package-gallery-upload-input" accept="image/*" multiple><small>Choose several photos to add them to the gallery.</small></label><button class="admin-button secondary" type="button" data-open-package-media="gallery">Add from Media Library</button></div>
        <div class="package-editor-gallery package-upload-preview" id="package-upload-preview"></div>
    </div>

    <div class="admin-card">
        <h2>Highlights and itinerary</h2>
        <label>Highlights, one per line<textarea name="highlights" rows="5" placeholder="Hornbill Festival performances at Kisama Heritage Village">{{ old('highlights', $asLines($package->highlights)) }}</textarea></label>
        <label>Itinerary, one day per line<textarea name="itinerary" rows="9" placeholder="Day 1: Arrival in Dimapur &amp; Transfer to Kohima | Traditional welcome and scenic drive into the Naga hills.">{{ old('itinerary', $asLines($package->itinerary)) }}</textarea><small>Format each line as: Day 1: Title | Details. The text after the separator is optional.</small></label>
    </div>

    <div class="admin-card package-editor-inclusions">
        <div><h2>What's included</h2><label>Inclusions, one per line<textarea name="inclusions" rows="7">{{ old('inclusions', $asLines($package->inclusions)) }}</textarea></label></div>
        <div><h2>What's excluded</h2><label>Exclusions, one per line<textarea name="exclusions" rows="7">{{ old('exclusions', $asLines($package->exclusions)) }}</textarea></label></div>
    </div>

    <div class="admin-card">
        <h2>Search and publishing</h2>
        <div class="admin-settings-grid">
            <label>SEO title<input name="seo_title" value="{{ old('seo_title', $package->seo_title) }}"></label>
            <label>SEO description<input type="text" name="seo_description" maxlength="300" value="{{ old('seo_description', $package->seo_description) }}"></label>
        </div>
        <label>Terms and conditions<textarea class="auto-grow-textarea" name="terms" rows="4">{{ old('terms', $package->terms) }}</textarea></label>
        <label>FAQs, one per line<textarea class="auto-grow-textarea" name="faqs" rows="5" placeholder="How many people can join? | Up to 12 guests.">{{ old('faqs', $asLines($package->faqs)) }}</textarea><small>Format each line as: Question | Answer.</small></label>
        <div class="package-editor-flags">
            <label class="admin-toggle"><input type="checkbox" name="published" value="1" @checked(old('published', $package->published))><span class="admin-toggle-track" aria-hidden="true"></span><span>Published</span></label>
            <label class="admin-toggle"><input type="checkbox" name="featured" value="1" @checked(old('featured', $package->featured))><span class="admin-toggle-track" aria-hidden="true"></span><span>Featured package</span></label>
        </div>
    </div>

    <button class="package-editor-save" type="submit">{{ $package->exists ? 'Save package details' : 'Create package' }}</button>
</form>

<div class="testimonial-modal" id="package-media-picker" hidden>
    <div class="testimonial-modal-panel package-media-picker-panel">
        <div class="gallery-section-heading"><h2 id="package-media-picker-title">Select from Media Library</h2><button type="button" class="icon-action" id="close-package-media-picker" aria-label="Close">&times;</button></div>
        <div class="gallery-library-grid">
            @foreach($media as $item)
                @php($mediaPath = str_starts_with($item->path, 'assets/') ? asset($item->path) : \Illuminate\Support\Facades\Storage::disk('public')->url($item->path))
                <button type="button" class="homepage-media-choice package-media-choice" data-id="{{ $item->id }}" data-path="{{ $mediaPath }}" data-name="{{ $item->alt_text ?: $item->name }}">
                    <img src="{{ $mediaPath }}" alt="{{ $item->alt_text ?: $item->name }}"><span>{{ $item->name }}</span>
                </button>
            @endforeach
        </div>
    </div>
</div>
<script>
(() => {
    const picker = document.getElementById('package-media-picker');
    const title = document.getElementById('package-media-picker-title');
    let target = 'gallery';
    document.querySelectorAll('[data-open-package-media]').forEach(button => button.addEventListener('click', () => {
        target = button.dataset.openPackageMedia;
        title.textContent = target === 'cover' ? 'Select cover image' : 'Add gallery images';
        picker.hidden = false;
    }));
    document.getElementById('close-package-media-picker').addEventListener('click', () => picker.hidden = true);
    picker.addEventListener('click', event => { if (event.target === picker) picker.hidden = true; });
    document.querySelectorAll('.package-media-choice').forEach(choice => choice.addEventListener('click', () => {
        if (target === 'cover') {
            document.getElementById('package-cover-media-id').value = choice.dataset.id;
            document.getElementById('package-cover-preview').innerHTML = `<div class="package-cover-card"><img src="${choice.dataset.path}" alt="Selected cover image"><button type="button" class="package-remove-image" aria-label="Remove cover image">&times;</button></div>`;
            document.getElementById('package-remove-cover-value').value = '0';
        } else if (!document.querySelector(`[name="gallery_media_ids[]"][value="${choice.dataset.id}"]`)) {
            const input = document.createElement('input'); input.type = 'hidden'; input.name = 'gallery_media_ids[]'; input.value = choice.dataset.id;
            document.getElementById('package-gallery-media-ids').append(input);
            const card = document.createElement('div'); card.className = 'package-editor-image-card';
            card.innerHTML = `<img src="${choice.dataset.path}" alt=""><button type="button" class="package-remove-image" aria-label="Remove selected image">&times;</button>`;
            card.querySelector('button').addEventListener('click', () => { input.remove(); card.remove(); });
            document.getElementById('package-gallery-selection').append(card);
        }
        if (target === 'cover') picker.hidden = true;
    }));
    document.querySelectorAll('[data-existing-image] .package-remove-image').forEach(button => button.addEventListener('click', () => {
        const card = button.closest('[data-existing-image]');
        const input = document.createElement('input'); input.type = 'hidden'; input.name = 'remove_image_ids[]'; input.value = card.dataset.existingImage;
        document.getElementById('package-gallery-removals').append(input); card.remove();
    }));
    document.getElementById('package-cover-upload').addEventListener('change', event => {
        const file = event.target.files[0]; if (!file) return;
        document.getElementById('package-cover-media-id').value = '';
        document.getElementById('package-remove-cover-value').value = '0';
        document.getElementById('package-cover-preview').innerHTML = `<div class="package-cover-card"><img src="${URL.createObjectURL(file)}" alt="Selected cover image"><button type="button" class="package-remove-image" aria-label="Remove cover image">&times;</button></div>`;
    });
    const galleryUpload = document.getElementById('package-gallery-upload-input');
    galleryUpload.addEventListener('change', () => {
        const list = document.getElementById('package-upload-preview'); list.innerHTML = '';
        Array.from(galleryUpload.files).forEach(file => {
            const card = document.createElement('div'); card.className = 'package-editor-image-card';
            card.innerHTML = `<img src="${URL.createObjectURL(file)}" alt=""><button type="button" class="package-remove-image" aria-label="Remove selected image">&times;</button>`;
            card.querySelector('button').addEventListener('click', () => {
                const transfer = new DataTransfer(); Array.from(galleryUpload.files).forEach(current => { if (current !== file) transfer.items.add(current); });
                galleryUpload.files = transfer.files; card.remove();
            });
            list.append(card);
        });
    });
    document.getElementById('package-cover-preview').addEventListener('click', event => {
        if (!event.target.closest('.package-remove-image')) return;
        document.getElementById('package-cover-upload').value = '';
        document.getElementById('package-cover-media-id').value = '';
        document.getElementById('package-remove-cover-value').value = '1';
        document.getElementById('package-cover-preview').innerHTML = '';
    });
    document.querySelectorAll('.auto-grow-textarea').forEach(textarea => {
        const fit = () => { textarea.style.height = 'auto'; textarea.style.height = `${textarea.scrollHeight}px`; };
        textarea.addEventListener('input', fit); fit();
    });
})();
</script>
@endsection
