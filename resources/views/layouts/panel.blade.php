@php
    $site = $site ?? \App\Services\SiteSettings::defaults();
    $locale = app()->getLocale();
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = ($pageTitle !== '' ? $pageTitle : __('ui.panel.fallback_title')).' | '.\App\Services\SiteSettings::text($site, 'site_name');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#07090f">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="panel-body">
    <div class="panel-backdrop" data-panel-close></div>
    <div class="panel-shell">
        <aside class="side" id="panel-nav">
            <div class="side-head">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">IA</span>
                    <span>
                        <strong>{{ \App\Services\SiteSettings::text($site, 'site_name') }}</strong>
                        <small>{{ auth()->user()->role?->label() }}</small>
                    </span>
                </a>
                <button class="btn btn-ghost btn-small side-close" type="button" data-panel-close>{{ __('ui.panel.close') }}</button>
            </div>
            <nav class="side-nav">
                @if(auth()->user()->isStaff())
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.home') }}" @if(request()->routeIs('admin.home')) aria-current="page" @endif>{{ __('ui.panel.dashboard') }}</a>
                    @endif
                    <a href="{{ route('admin.tickets.index') }}" @if(request()->routeIs('admin.tickets.*')) aria-current="page" @endif>
                        {{ __('ui.panel.tickets') }}
                        @if(($staffQueue ?? 0) > 0)<b>{{ $staffQueue }}</b>@endif
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>{{ __('ui.panel.users') }}</a>
                        <a href="{{ route('admin.portfolio.index') }}" @if(request()->routeIs('admin.portfolio.*')) aria-current="page" @endif>{{ __('ui.panel.portfolio') }}</a>
                        <a href="{{ route('admin.skills.index') }}" @if(request()->routeIs('admin.skills.*')) aria-current="page" @endif>{{ __('ui.panel.skills') }}</a>
                        <a href="{{ route('admin.pages.index') }}" @if(request()->routeIs('admin.pages.*')) aria-current="page" @endif>{{ __('ui.panel.pages') }}</a>
                        <a href="{{ route('admin.canned.index') }}" @if(request()->routeIs('admin.canned.*')) aria-current="page" @endif>{{ __('ui.panel.canned') }}</a>
                        <a href="{{ route('admin.settings.edit') }}" @if(request()->routeIs('admin.settings.*')) aria-current="page" @endif>{{ __('ui.panel.settings') }}</a>
                        <a href="{{ route('admin.audit.index') }}" @if(request()->routeIs('admin.audit.*')) aria-current="page" @endif>{{ __('ui.panel.audit') }}</a>
                    @endif
                @else
                    <a href="{{ route('account.home') }}" @if(request()->routeIs('account.home')) aria-current="page" @endif>{{ __('ui.panel.dashboard') }}</a>
                    <a href="{{ route('tickets.index') }}" @if(request()->routeIs('tickets.index') || request()->routeIs('tickets.show')) aria-current="page" @endif>
                        {{ __('ui.panel.my_tickets') }}
                        @if(($userQueue ?? 0) > 0)<b>{{ $userQueue }}</b>@endif
                    </a>
                    <a href="{{ route('tickets.create') }}" @if(request()->routeIs('tickets.create')) aria-current="page" @endif>{{ __('ui.panel.new_ticket') }}</a>
                @endif
                <a href="{{ route('profile.edit') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>{{ __('ui.panel.profile') }}</a>
                <a href="{{ route('home') }}">{{ __('ui.panel.view_site') }}</a>
            </nav>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost" type="submit">{{ __('ui.panel.logout') }}</button>
            </form>
        </aside>
        <div class="panel-main">
            <header class="panel-top">
                <div class="panel-ident">
                    <button class="nav-toggle panel-toggle" type="button" data-panel-toggle aria-expanded="false" aria-controls="panel-nav">
                        <span class="nav-toggle-bars" aria-hidden="true"></span>
                        <span class="sr-only">{{ __('ui.nav.menu') }}</span>
                    </button>
                    <div>
                        <p class="eyebrow">{{ auth()->user()->role?->label() }}</p>
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>
                </div>
                <div class="panel-top-end">
                    @include('partials.lang-switch')
                    @yield('actions')
                </div>
            </header>
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
