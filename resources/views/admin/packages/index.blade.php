@extends('admin.layout')
@section('title', 'Packages')
@section('header', 'Packages')
@section('content')
<div class="admin-title">
    <div><h1>Packages</h1><p style="color:var(--muted)">Manage your tour packages and their publishing status.</p></div>
    <a class="button" href="{{ route('admin.packages.create') }}">+ Add Package</a>
</div>
@if(session('status'))<p class="admin-card">{{ session('status') }}</p>@endif
<div class="admin-card">
    <div class="package-list-toolbar"><strong>{{ $packages->total() }} packages</strong><input class="admin-search" placeholder="Search packages..." aria-label="Search packages" oninput="document.querySelectorAll('[data-row]').forEach(row => row.hidden = !row.innerText.toLowerCase().includes(this.value.toLowerCase()))"></div>
    <div class="package-table-scroll">
        <table class="admin-table admin-package-table">
            <thead><tr><th>Package</th><th>Destination</th><th>Duration</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($packages as $package)
                <tr data-row>
                    <td class="package-name-cell">
                        <div class="package-name-inner">
                            @if($package->cover_image)<img class="admin-thumb" src="{{ str_starts_with($package->cover_image, 'assets/') ? asset($package->cover_image) : \Illuminate\Support\Facades\Storage::disk('public')->url($package->cover_image) }}" alt="">@endif
                            <strong>{{ $package->name }}</strong>
                        </div>
                    </td>
                    <td>{{ $package->destination ?: '—' }}</td>
                    <td>{{ $package->duration ?: '—' }}</td>
                    <td><span class="status-pill {{ $package->published ? '' : 'draft' }}">{{ $package->published ? 'Published' : 'Draft' }}</span></td>
                    <td>
                        <div class="package-row-actions">
                            <a class="package-row-icon" href="{{ route('admin.packages.edit', $package) }}" title="Edit {{ $package->name }}" aria-label="Edit {{ $package->name }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16.5-.8 4.3 4.3-.8L19.8 7.7a2.1 2.1 0 0 0-3-3L4 16.5Z"/><path d="m14.8 6.7 3 3"/></svg></a>
                            <form method="post" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('Delete this package?')">
                                @csrf @method('DELETE')
                                <button class="package-row-icon danger" type="submit" title="Delete {{ $package->name }}" aria-label="Delete {{ $package->name }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="admin-empty">No packages yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $packages->links() }}
</div>
@endsection
