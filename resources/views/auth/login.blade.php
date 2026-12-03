@extends('layouts.public')

@section('title', __('ui.auth.login_title'))
@section('robots', 'noindex, nofollow')

@section('content')
    <div class="auth-wrap">
        <form class="card auth-card stack" method="post" action="{{ route('login') }}">
            @csrf
            <div>
                <p class="eyebrow">{{ __('ui.auth.kicker') }}</p>
                <h1>{{ __('ui.auth.login_title') }}</h1>
            </div>
            <label class="field">
                <span>{{ __('ui.auth.email') }}</span>
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
            </label>
            <label class="field">
                <span>{{ __('ui.auth.password') }}</span>
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <label class="check">
                <input type="checkbox" name="remember" value="1">
                {{ __('ui.auth.remember') }}
            </label>
            <button class="btn btn-primary" type="submit">{{ __('ui.auth.login_title') }}</button>
            <p class="muted"><a href="{{ route('password.request') }}">{{ __('ui.auth.forgot') }}</a> · <a href="{{ route('register') }}">{{ __('ui.nav.register') }}</a></p>
        </form>
    </div>
@endsection
