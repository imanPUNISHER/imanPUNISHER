@extends('layouts.public')

@section('title', __('ui.auth.new_password_title'))
@section('robots', 'noindex, nofollow')

@section('content')
    <div class="auth-wrap">
        <form class="card auth-card stack" method="post" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <p class="eyebrow">{{ __('ui.auth.kicker') }}</p>
                <h1>{{ __('ui.auth.new_password_title') }}</h1>
            </div>
            <label class="field">
                <span>{{ __('ui.auth.email') }}</span>
                <input type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
            </label>
            <label class="field">
                <span>{{ __('ui.auth.new_password') }}</span>
                <input type="password" name="password" autocomplete="new-password" required>
            </label>
            <label class="field">
                <span>{{ __('ui.auth.password_confirm') }}</span>
                <input type="password" name="password_confirmation" autocomplete="new-password" required>
            </label>
            <button class="btn btn-primary" type="submit">{{ __('ui.auth.save_password') }}</button>
        </form>
    </div>
@endsection
