@extends('admin.layout')
@section('title','Website Settings')
@section('header','Website Settings')
@section('content')
<div class="settings-page-heading"><div><h1>Website Settings</h1><p>Manage branding, contact details and SEO defaults.</p></div></div>
@if(session('status'))<p class="admin-card">{{ session('status') }}</p>@endif
<form id="settings-form" class="admin-form" method="post" enctype="multipart/form-data" action="{{ route('admin.settings.save') }}">
@csrf
<div class="settings-brand-card">
<div class="settings-brand-heading"><div class="settings-brand-title"><span class="settings-brand-icon">⚙</span><div><h2>Branding</h2><p>Manage your website name, logo, favicon, and brand identity assets.</p></div></div></div>
<div class="settings-brand-grid">
<label class="settings-field-card settings-name-field"><strong>Browser Title</strong><span>The title shown in browser tabs</span><div class="settings-inline-input"><input name="values[site_name]" value="{{ old('values.site_name',$settings['site_name']->value??'ZGANG Tours & Travels') }}"><button type="button" class="icon-action" title="Edit website name" aria-label="Edit website name">✎</button></div></label>
@foreach(['favicon'=>'Favicon','logo'=>'Logo'] as $key=>$label)
@php($current=$settings[$key]->value??($key==='logo'?'assets/images/logo.png':'assets/images/favicon.png'))
<div class="settings-image-option {{ $key }}-option">
    <strong>{{ $label }}</strong>
    <span class="{{ $key }}-description">{{ $key==='logo'?'Primary website logo (recommended transparent PNG)':'Browser tab icon (recommended 32×32px, PNG or ICO)' }}</span>
    <div class="settings-image-preview">
        @if($current)<img id="settings-preview-{{ $key }}" class="settings-preview settings-{{ $key }}" src="{{ str_starts_with($current,'assets/')?asset($current):asset($current) }}" alt="Current {{ strtolower($label) }}">@else<div class="settings-preview-empty" id="settings-preview-{{ $key }}">No {{ strtolower($label) }} selected</div>@endif
        <button type="button" class="icon-action danger settings-remove-media" data-key="{{ $key }}" title="Remove {{ strtolower($label) }}" aria-label="Remove {{ strtolower($label) }}">×</button>
    </div>
    <label>Upload {{ strtolower($label) }}<input type="file" name="{{ $key }}_upload" accept="image/*"></label>
    <button type="button" class="admin-button secondary settings-select-media" data-key="{{ $key }}">▣ &nbsp; Select from Media Library</button>
    <input type="hidden" name="{{ $key }}_media" id="settings-media-{{ $key }}" value="">
    <input type="hidden" name="{{ $key }}_remove" id="settings-remove-{{ $key }}" value="0">
</div>
@endforeach
</div></div>
<div class="admin-card"><h2>Contact</h2><div class="admin-settings-grid">@foreach(['phone'=>'Phone','whatsapp'=>'WhatsApp number','email'=>'Email','address'=>'Address','facebook'=>'Facebook URL','instagram'=>'Instagram URL','youtube'=>'YouTube URL'] as $key=>$label)<label>{{ $label }}<input name="values[{{ $key }}]" value="{{ old('values.'.$key,$settings[$key]->value??'') }}"></label>@endforeach</div></div>
<div class="admin-card"><h2>SEO and footer</h2><label>Copyright text<input name="values[footer]" value="{{ old('values.footer', ($settings['footer']->value ?? '') === 'ZGANG Tours & Travels' ? '' : ($settings['footer']->value ?? '')) }}"></label>@foreach(['footer_description'=>'Footer description','seo_title'=>'Default SEO title','seo_description'=>'Default SEO description'] as $key=>$label)<label>{{ $label }}<textarea name="values[{{ $key }}]" rows="{{ $key==='footer_description'||$key==='seo_description'?'3':'2' }}">{{ old('values.'.$key,$settings[$key]->value??'') }}</textarea></label>@endforeach</div>
<div class="settings-heading-actions" style="justify-content:flex-end;margin-top:4px"><button type="submit" class="admin-button">Save Changes</button><a href="{{ route('admin.dashboard') }}" class="admin-button secondary">Cancel</a></div>
</form>
<div class="testimonial-modal" id="settings-media-picker" hidden>
    <div class="testimonial-modal-panel"><div class="gallery-section-heading"><h2>Select Branding Image</h2><button type="button" class="icon-action" id="settings-media-close" aria-label="Close">×</button></div><div class="gallery-library-grid">
        @foreach($media as $item)
        @php($path=str_starts_with($item->path,'assets/')?asset($item->path):asset('storage/'.$item->path))
        <button type="button" class="homepage-media-choice settings-media-choice" data-id="{{ $item->id }}" data-path="{{ $path }}"><img src="{{ $path }}" alt="{{ $item->alt_text ?: $item->name }}"><span>{{ $item->name }}</span></button>
        @endforeach
    </div></div>
</div>
<script>
(() => {
    const picker=document.getElementById('settings-media-picker');
    let key='';
    document.querySelectorAll('.settings-select-media').forEach(button=>button.addEventListener('click',()=>{
        key=button.dataset.key;
        picker.hidden=false;
    }));
    document.getElementById('settings-media-close').addEventListener('click',()=>picker.hidden=true);
    picker.addEventListener('click',event=>{if(event.target===picker)picker.hidden=true;});
    document.querySelectorAll('.settings-media-choice').forEach(choice=>choice.addEventListener('click',()=>{
        document.getElementById('settings-media-'+key).value=choice.dataset.id;
        document.getElementById('settings-remove-'+key).value='0';
        const preview=document.getElementById('settings-preview-'+key);
        if(preview?.tagName==='IMG')preview.src=choice.dataset.path;
        else if(preview){const image=document.createElement('img');image.id='settings-preview-'+key;image.className='settings-preview settings-'+key;image.src=choice.dataset.path;image.alt=key+' preview';preview.replaceWith(image);}
        picker.hidden=true;
    }));
    document.querySelectorAll('.settings-remove-media').forEach(button=>button.addEventListener('click',()=>{
        const removeKey=button.dataset.key;
        document.getElementById('settings-media-'+removeKey).value='';
        document.getElementById('settings-remove-'+removeKey).value='1';
        const preview=document.getElementById('settings-preview-'+removeKey);
        if(preview){const empty=document.createElement('div');empty.id='settings-preview-'+removeKey;empty.className='settings-preview-empty';empty.textContent='No '+removeKey+' selected';preview.replaceWith(empty);}
    }));
})();
</script>
@endsection
