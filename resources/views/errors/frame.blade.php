@php
    $locale = app()->getLocale();
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code')</title>
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="error-page">
        <div class="error-card">
            <p class="eyebrow">@yield('code')</p>
            <h1>@yield('heading')</h1>
            @hasSection('text')
                <p class="muted">@yield('text')</p>
            @endif
            <a class="btn btn-primary" href="{{ url('/') }}">{{ __('ui.errors.home') }}</a>
        </div>
    </main>
</body>
</html>
