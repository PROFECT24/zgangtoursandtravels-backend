@extends('admin.layout')
@section('title', ($user->exists ? 'Edit' : 'Add').' User')
@section('header', ($user->exists ? 'Edit' : 'Add').' User')
@section('content')
<div class="admin-title"><div><a href="{{ route('admin.users.index') }}">← Users</a><h1>{{ $user->exists ? 'Edit' : 'Add' }} User</h1></div></div>
<form class="admin-form" method="post" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf @if($user->exists) @method('PUT') @endif
    <div class="admin-card"><h2>Account details</h2>
        <div class="admin-settings-grid">
            <label>Name<input name="name" required maxlength="255" value="{{ old('name', $user->name) }}"></label>
            <label>Email<input type="email" name="email" required maxlength="255" value="{{ old('email', $user->email) }}"></label>
        </div>
        <label>Password<input type="password" name="password" @required(!$user->exists) minlength="8" autocomplete="new-password" placeholder="{{ $user->exists ? 'Leave blank to keep the current password.' : 'At least 8 characters' }}"></label>
        <label>Confirm password<input type="password" name="password_confirmation" @required(!$user->exists) minlength="8" autocomplete="new-password"></label>
    </div>
    <button type="submit">{{ $user->exists ? 'Update' : 'Create' }} User</button>
</form>
@endsection
