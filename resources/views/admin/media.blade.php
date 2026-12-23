@extends('admin.layout')
@section('title','Media Library')
@section('header','Media Library')
@section('content')
<div class="admin-title"><div><h1>Media Library</h1><p style="color:var(--muted)">Upload and manage images, video and files used by the website.</p></div></div>
@if(session('status'))<p class="admin-card admin-status">{{ session('status') }}</p>@endif
<div class="media-upload-card">
    <form method="post" enctype="multipart/form-data" action="{{ route('admin.media.store') }}" id="media-upload-form">
        @csrf
        <h2>Choose files</h2>
        <label class="media-dropzone" id="media-dropzone">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.4 11.6 12.8 20a6 6 0 0 1-8.5-8.5l8-8a4 4 0 0 1 5.7 5.7l-8 8a2 2 0 0 1-2.8-2.8l7.5-7.5"/></svg>
            <span>Drag &amp; drop files here or click to browse</span>
            <input type="file" name="files[]" id="media-files" multiple required accept="image/*,video/*,.pdf,.woff,.woff2">
        </label>
        <button type="submit" class="media-upload-button">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L7 9m5-5 5 5M5 14v5h14v-5"/></svg>
            Upload files
        </button>
    </form>
</div>
<div class="media-library-grid">
@foreach($items as $item)
    @php($mediaUrl = str_starts_with($item->path,'assets/')?asset($item->path):asset('storage/'.$item->path))
    <article class="media-library-card">
        @if(str_starts_with($item->mime_type,'image/'))
            <img class="media-library-image" src="{{ $mediaUrl }}" alt="{{ $item->alt_text ?: $item->name }}">
        @elseif(str_starts_with($item->mime_type,'video/'))
            <video class="media-library-image" controls preload="metadata" src="{{ $mediaUrl }}"></video>
        @else
            <div class="media-library-file">{{ $item->mime_type }}</div>
        @endif
        <form method="post" action="{{ route('admin.media.update',$item) }}" class="media-library-details">
            @csrf
            @method('PUT')
            <h3>{{ $item->name }}</h3>
            <label>Alt text<input name="alt_text" value="{{ $item->alt_text }}" placeholder="Alt text"></label>
            <div class="media-card-actions">
                <button type="submit" class="media-save-button">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h12l2 2v16H5zM8 3v6h8V3M8 21v-7h8v7"/></svg>
                    Save
                </button>
                <button type="submit" form="delete-media-{{ $item->id }}" class="media-delete-button" onclick="return confirm('Delete media?')">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 11v5m4-5v5"/></svg>
                    Delete
                </button>
            </div>
        </form>
        <form method="post" action="{{ route('admin.media.destroy',$item) }}" id="delete-media-{{ $item->id }}" class="media-delete-form">
            @csrf
            @method('DELETE')
        </form>
    </article>
@endforeach
</div>
<div class="media-pagination">{{ $items->links() }}</div>
<script>
(() => {
    const dropzone = document.getElementById('media-dropzone');
    const input = document.getElementById('media-files');
    if (!dropzone || !input) return;
    ['dragenter', 'dragover'].forEach(name => dropzone.addEventListener(name, event => {
        event.preventDefault();
        dropzone.classList.add('is-dragging');
    }));
    ['dragleave', 'drop'].forEach(name => dropzone.addEventListener(name, event => {
        event.preventDefault();
        dropzone.classList.remove('is-dragging');
    }));
    dropzone.addEventListener('drop', event => {
        if (event.dataTransfer?.files.length) input.files = event.dataTransfer.files;
    });
})();
</script>
@endsection
