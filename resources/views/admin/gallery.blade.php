@extends('admin.layout')

@section('title', 'Gallery')
@section('header', 'Gallery')

@section('content')
<div class="admin-title">
    <div><h1>Gallery</h1><p style="color:var(--muted)">Manage the images shown in the website gallery.</p></div>
    <button type="button" class="admin-button" id="gallery-add-button">+ Add images</button>
</div>
@if(session('status'))<p class="admin-card admin-status">{{ session('status') }}</p>@endif
<form method="post" action="{{ route('admin.gallery.save') }}" enctype="multipart/form-data" class="admin-form">
    @csrf
    <div class="admin-card">
        <div class="gallery-section-heading"><div><h2>Current gallery</h2><p class="gallery-help">These images are currently selected for the public gallery.</p></div><span class="gallery-count">{{ $selected->count() }} images</span></div>
        @if($selected->isEmpty())
            <div class="gallery-empty">No gallery images selected yet. Click <strong>+ Add images</strong> to get started.</div>
        @else
            <div class="gallery-current-grid">
                @foreach($selected as $entry)
                    @php($item = $entry->media)
                    @if($item)<article class="gallery-current-card" data-gallery-card="{{ $item->id }}"><img src="{{ str_starts_with($item->path, 'assets/') ? asset($item->path) : asset('storage/'.$item->path) }}" alt="{{ $item->alt_text ?: $item->name }}"><span>{{ $item->name }}</span><button type="submit" formaction="{{ route('admin.gallery.remove', $item->id) }}" formmethod="post" class="gallery-remove" title="Remove from gallery" aria-label="Remove {{ $item->name }} from gallery"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button></article>@endif
                @endforeach
            </div>
        @endif
    </div>
    <div class="admin-card gallery-picker" id="gallery-picker" hidden>
        <div class="gallery-section-heading"><div><h2>Add images</h2><p class="gallery-help">Upload new files or select existing images from the Media Library.</p></div><button type="button" class="admin-button secondary" id="gallery-close-button">Close</button></div>
        <div class="gallery-add-options">
            <div class="gallery-add-option"><h3>Upload new images</h3><p class="gallery-help">Choose one or more JPG, PNG, WEBP or GIF files.</p><label class="gallery-file-input">Choose files<input type="file" name="uploads[]" multiple accept="image/jpeg,image/png,image/webp,image/gif"></label></div>
            <div class="gallery-add-option"><h3>Select from Media Library</h3><p class="gallery-help">Tick the images you want to include.</p><div class="gallery-library-grid">
                @foreach($media as $item)<label class="gallery-choice"><input type="checkbox" name="media_ids[]" value="{{ $item->id }}" @checked($selected->contains('media_id', $item->id))><img src="{{ str_starts_with($item->path, 'assets/') ? asset($item->path) : asset('storage/'.$item->path) }}" alt="{{ $item->alt_text ?: $item->name }}"><span>{{ $item->name }}</span></label>@endforeach
            </div></div>
        </div>
        <button type="submit" class="admin-button">Save gallery</button>
    </div>
</form>
<script>
(() => { const add=document.getElementById('gallery-add-button'), close=document.getElementById('gallery-close-button'), picker=document.getElementById('gallery-picker'); if(!add||!close||!picker)return; add.addEventListener('click',()=>{picker.hidden=false;add.hidden=true;picker.scrollIntoView({behavior:'smooth',block:'start'});}); close.addEventListener('click',()=>{picker.hidden=true;add.hidden=false;}); })();
</script>
@endsection
