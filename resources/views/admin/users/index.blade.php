@extends('admin.layout')
@section('title', 'Users')
@section('header', 'Users')
@section('content')
<div class="admin-title">
    <div><h1>Users</h1><p style="color:var(--muted)">Manage accounts that can access the admin area.</p></div>
    <a class="button" href="{{ route('admin.users.create') }}">+ Add User</a>
</div>
@if(session('status'))<p class="admin-card">{{ session('status') }}</p>@endif
<div class="admin-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px"><strong>{{ $users->total() }} users</strong><input class="admin-search" placeholder="Search users..." oninput="document.querySelectorAll('[data-row]').forEach(r=>r.hidden=!r.innerText.toLowerCase().includes(this.value.toLowerCase()))"></div>
    <table class="admin-table"><thead><tr><th>Name</th><th>Email</th><th>Created</th><th>Actions</th></tr></thead><tbody>
    @forelse($users as $user)
        <tr data-row><td><strong>{{ $user->name }}</strong>@if($user->is(auth()->user())) <span class="status-pill">You</span>@endif</td><td>{{ $user->email }}</td><td>{{ $user->created_at?->format('d M Y') ?: '—' }}</td><td style="white-space:nowrap">
            <a href="{{ route('admin.users.edit', $user) }}" title="Edit user" aria-label="Edit {{ $user->name }}" style="display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1px solid var(--line);border-radius:7px"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg></a>
            <form style="display:inline" method="post" action="{{ route('admin.users.destroy', $user) }}">@csrf @method('DELETE')<button type="submit" title="Delete user" aria-label="Delete {{ $user->name }}" onclick="return confirm('Delete this user?')" @disabled($user->is(auth()->user())) style="display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;padding:0;background:#fff;color:#a21d3d;border:1px solid var(--line);border-radius:7px"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/></svg></button></form>
        </td></tr>
    @empty<tr><td colspan="4" class="admin-empty">No users found.</td></tr>@endforelse
    </tbody></table>{{ $users->links() }}
</div>
@endsection
