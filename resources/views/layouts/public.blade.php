@php
    $site = $site ?? \App\Services\SiteSettings::defaults();
    $locale = app()->getLocale();
    $siteName = \App\Services\SiteSettings::text($site, 'site_name');
    $tagline = \App\Services\SiteSettings::text($site, 'tagline');
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle !== '' ? $pageTitle.' | '.$siteName : $siteName.' | '.$tagline;
    $pageDescription = trim($__env->yieldContent('description'));
    $description = $pageDescription !== '' ? $pageDescription : \App\Services\SiteSettings::text($site, 'meta_description');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    @if(!empty($site['meta_keywords']))
        <meta name="keywords" content="{{ \App\Services\SiteSettings::text($site, 'meta_keywords') }}">
    @endif
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="theme-color" content="#07090f">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:locale" content="{{ $locale === 'fa' ? 'fa_IR' : 'en_US' }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta name="twitter:card" content="summary">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/Vazirmatn-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>
    <a class="skip" href="#content">{{ __('ui.nav.skip') }}</a>
    @include('partials.header')
    <main id="content">
        <div class="container">
            @include('partials.flash')
            @yield('content')
        </div>
    </main>
    @include('partials.footer')
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
