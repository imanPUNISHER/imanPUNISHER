@extends('layouts.public')

@section('title', __('ui.auth.register_title'))
@section('robots', 'noindex, nofollow')

@section('content')
    <div class="auth-wrap">
        <form class="card auth-card stack" method="post" action="{{ route('register') }}">
            @csrf
            <div>
                <p class="eyebrow">{{ __('ui.auth.kicker') }}</p>
                <h1>{{ __('ui.auth.register_title') }}</h1>
                <p class="muted">{{ __('ui.auth.register_lead') }}</p>
            </div>
            <label class="hp" aria-hidden="true">{{ __('ui.auth.honeypot') }}<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label>
            <label class="field">
                <span>{{ __('ui.auth.name') }}</span>
                <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
            </label>
            <label class="field">
                <span>{{ __('ui.auth.email') }}</span>
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            </label>
            <label class="field">
                <span>{{ __('ui.auth.password') }}</span>
                <input type="password" name="password" autocomplete="new-password" required>
            </label>
            <label class="field">
                <span>{{ __('ui.auth.password_confirm') }}</span>
                <input type="password" name="password_confirmation" autocomplete="new-password" required>
            </label>
            <label class="check">
                <input type="checkbox" name="terms" value="1" @checked(old('terms')) required>
                <span><a href="{{ route('terms') }}">{{ __('ui.auth.terms') }}</a></span>
            </label>
            <button class="btn btn-primary" type="submit">{{ __('ui.auth.create') }}</button>
            <p class="muted">{{ __('ui.auth.have_account') }} <a href="{{ route('login') }}">{{ __('ui.nav.login') }}</a></p>
        </form>
    </div>
@endsection
