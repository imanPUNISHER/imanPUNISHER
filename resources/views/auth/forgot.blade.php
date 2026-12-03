@extends('layouts.public')

@section('title', __('ui.auth.reset_title'))
@section('robots', 'noindex, nofollow')

@section('content')
    <div class="auth-wrap">
        <form class="card auth-card stack" method="post" action="{{ route('password.email') }}">
            @csrf
            <div>
                <p class="eyebrow">{{ __('ui.auth.kicker') }}</p>
                <h1>{{ __('ui.auth.reset_title') }}</h1>
            </div>
            <label class="field">
                <span>{{ __('ui.auth.email') }}</span>
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            </label>
            <button class="btn btn-primary" type="submit">{{ __('ui.auth.send_link') }}</button>
            <p class="muted"><a href="{{ route('login') }}">{{ __('ui.auth.back_login') }}</a></p>
        </form>
    </div>
@endsection
