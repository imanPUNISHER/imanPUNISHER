@extends('layouts.panel')

@section('title', __('ui.account.profile'))

@section('content')
    <form class="card stack narrow" method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')
        <h2>{{ __('ui.account.profile') }}</h2>
        <p class="muted">{{ __('ui.account.role_note', ['role' => $user->role->label()]) }}</p>
        <label class="field">
            <span>{{ __('ui.auth.name') }}</span>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </label>
        <label class="field">
            <span>{{ __('ui.auth.email') }}</span>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </label>
        <label class="field">
            <span>{{ __('ui.account.current_password') }}</span>
            <input type="password" name="current_password" autocomplete="current-password" required>
        </label>
        <label class="field">
            <span>{{ __('ui.account.new_password_optional') }}</span>
            <input type="password" name="password" autocomplete="new-password">
        </label>
        <label class="field">
            <span>{{ __('ui.account.new_password_repeat') }}</span>
            <input type="password" name="password_confirmation" autocomplete="new-password">
        </label>
        <button class="btn btn-primary" type="submit">{{ __('ui.account.save') }}</button>
    </form>
@endsection
