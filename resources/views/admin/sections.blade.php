@extends('admin.layout')
@section('title','Homepage Banners') @section('header','Homepage Banners')
@section('content')
<div class="admin-title"><div><h1>Homepage Banners</h1><p style="color:var(--muted)">Manage the homepage hero banner and About Us section.</p></div><div class="homepage-top-actions"><a class="admin-button secondary" href="{{ route('admin.dashboard') }}">Cancel</a><button form="homepage-sections-form" type="submit" class="admin-button">Save Changes</button></div></div>
@if(session('status'))<p class="admin-card admin-status">{{ session('status') }}</p>@endif
<form id="homepage-sections-form" method="post" enctype="multipart/form-data" action="{{ route('admin.homepage.save') }}" class="admin-form">@csrf
@foreach(['hero'=>'Hero Banner','about'=>'About Us'] as $key=>$label) @php($s=$sections->firstWhere('key',$key)) @php($currentImage=$s?->image ?: ($key==='hero'?'assets/images/hero.jpg':'assets/images/about.jpg'))
<section class="homepage-editor-card"><div class="homepage-editor-heading"><div class="homepage-section-icon">▧</div><div><h2>{{ $label }}</h2><p>Manage the {{ strtolower($label) }} heading, text, and imagery{{ $key==='hero'?', and promotional video':'' }}.</p></div></div><div class="homepage-editor-body"><label>Heading<input name="sections[{{ $key }}][heading]" value="{{ $s?->heading ?: ($key==='hero'?'Journeys that stay with you.':'Your local guide to the Northeast') }}"></label><label>Text<textarea name="sections[{{ $key }}][body]" rows="4">{{ $s?->body }}</textarea></label><div class="homepage-media-block"><h3>{{ $key==='hero'?'Hero Image':'About Image' }}</h3><div class="homepage-media-row"><div class="homepage-selected-media"><strong>Selected image</strong><div class="homepage-selected-frame"><img id="preview-{{ $key }}" src="{{ str_starts_with($currentImage,'assets/')?asset($currentImage):asset('storage/'.$currentImage) }}" alt="Selected image"><button type="button" class="icon-action danger homepage-remove-media" data-key="{{ $key }}" title="Remove selected image" aria-label="Remove selected image"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button></div></div><div class="homepage-upload-column"><strong>Upload image</strong><label class="homepage-dropzone">▧<span>Choose an image file</span><input type="file" name="sections[{{ $key }}][image_upload]" accept="image/*"></label><button type="button" class="admin-button select-media" data-key="{{ $key }}">▣ &nbsp; Select from Media Library</button></div></div></div><input type="hidden" name="sections[{{ $key }}][image_media]" id="selected-media-{{ $key }}" value=""><input type="hidden" name="sections[{{ $key }}][image_remove]" id="remove-media-{{ $key }}" value="0">
@if($key==='hero')<div class="homepage-media-block"><h3>Hero Video</h3><div class="homepage-video-row"><div><strong>Upload hero video</strong><label class="homepage-dropzone video-dropzone">▣<span>Choose an MP4, WEBM or MOV file</span><input type="file" name="sections[hero][video_upload]" accept="video/mp4,video/webm,video/quicktime"></label></div><div class="homepage-video-preview">@if($s?->video)<strong>Selected video</strong><div class="homepage-video-frame"><video controls preload="metadata" src="{{ str_starts_with($s->video,'assets/')?asset($s->video):asset('storage/'.$s->video) }}"></video><button type="button" class="icon-action danger homepage-remove-video" title="Remove selected video" aria-label="Remove selected video"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button></div>@else<p class="gallery-help">No hero video selected.</p>@endif</div></div><input type="hidden" name="sections[hero][video_remove]" id="video-remove" value="0"></div>@endif</div></section>
@endforeach</form>
<div class="testimonial-modal" id="media-picker" hidden>
    <div class="testimonial-modal-panel">
        <div class="gallery-section-heading"><h2 id="media-picker-title">Select from Media Library</h2><button type="button" class="icon-action" id="close-media-picker" aria-label="Close">×</button></div>
        <div class="gallery-library-grid">
            @foreach($media as $item)
                @php($mediaPath = str_starts_with($item->path,'assets/')?asset($item->path):asset('storage/'.$item->path))
                <button type="button" class="homepage-media-choice" data-id="{{ $item->id }}" data-path="{{ $mediaPath }}" data-type="{{ str_starts_with($item->mime_type,'video/')?'video':'image' }}">
                    @if(str_starts_with($item->mime_type,'video/'))
                        <video src="{{ $mediaPath }}" muted preload="metadata"></video>
                    @else
                        <img src="{{ $mediaPath }}" alt="{{ $item->alt_text ?: $item->name }}">
                    @endif
                    <span>{{ $item->name }}</span>
                </button>
            @endforeach
        </div>
    </div>
</div>
<script>
(() => {
    const picker = document.getElementById('media-picker');
    const close = document.getElementById('close-media-picker');
    const title = document.getElementById('media-picker-title');
    let targetKey = '';
    let targetType = 'image';

    const openPicker = (type, key = '') => {
        targetType = type;
        targetKey = key;
        title.textContent = type === 'video' ? 'Select Video from Media Library' : 'Select Image from Media Library';
        document.querySelectorAll('.homepage-media-choice').forEach(choice => {
            choice.hidden = choice.dataset.type !== type;
        });
        picker.hidden = false;
    };

    close.addEventListener('click', () => picker.hidden = true);
    picker.addEventListener('click', event => { if (event.target === picker) picker.hidden = true; });

    document.querySelectorAll('.select-media').forEach(button => {
        button.addEventListener('click', () => openPicker('image', button.dataset.key));
    });

    const videoButton = document.querySelector('.homepage-video-row');
    if (videoButton) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'admin-button secondary select-video-media';
        button.textContent = '▣  Select from Media Library';
        document.querySelector('.video-dropzone').parentElement.appendChild(button);
        button.addEventListener('click', () => openPicker('video'));
    }

    document.querySelectorAll('.homepage-media-choice').forEach(choice => {
        choice.addEventListener('click', () => {
            if (choice.hidden) return;
            if (targetType === 'image') {
                document.getElementById('selected-media-' + targetKey).value = choice.dataset.id;
                document.getElementById('remove-media-' + targetKey).value = '0';
                document.getElementById('preview-' + targetKey).src = choice.dataset.path;
            } else {
                let hidden = document.getElementById('video-media');
                if (!hidden) {
                    hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'sections[hero][video_media]';
                    hidden.id = 'video-media';
                    document.getElementById('homepage-sections-form').appendChild(hidden);
                }
                hidden.value = choice.dataset.id;
                document.getElementById('video-remove').value = '0';
                let preview = document.querySelector('.homepage-video-frame');
                if (!preview) {
                    const container = document.querySelector('.homepage-video-preview');
                    container.innerHTML = '<strong>Selected video</strong><div class="homepage-video-frame"></div>';
                    preview = container.querySelector('.homepage-video-frame');
                }
                preview.innerHTML = '<video controls preload="metadata" src="' + choice.dataset.path + '"></video>';
            }
            picker.hidden = true;
        });
    });

    document.querySelectorAll('.homepage-remove-media').forEach(button => {
        button.addEventListener('click', () => {
            const key = button.dataset.key;
            document.getElementById('selected-media-' + key).value = '';
            document.getElementById('remove-media-' + key).value = '1';
            document.getElementById('preview-' + key).removeAttribute('src');
        });
    });
    document.querySelector('.homepage-remove-video')?.addEventListener('click', () => {
        document.getElementById('video-remove').value = '1';
        document.querySelector('.homepage-video-frame')?.remove();
    });
})();
</script>
@endsection
