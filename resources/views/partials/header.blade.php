<header class="site-header">
    <div class="container header-bar">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark" aria-hidden="true">IA</span>
            <span>
                <strong>{{ \App\Services\SiteSettings::text($site, 'site_name') }}</strong>
                <small>Iman Arabi</small>
            </span>
        </a>
        <nav id="site-nav" class="site-nav">
            <a href="{{ route('home') }}#skills">{{ __('ui.nav.skills') }}</a>
            <a href="{{ route('portfolio.index') }}" @if(request()->routeIs('portfolio.*')) aria-current="page" @endif>{{ __('ui.nav.portfolio') }}</a>
            <a href="{{ route('home') }}#contact">{{ __('ui.nav.contact') }}</a>
            <a href="{{ route('terms') }}" @if(request()->routeIs('terms')) aria-current="page" @endif>{{ __('ui.nav.terms') }}</a>
            <a href="{{ route('agreement') }}" @if(request()->routeIs('agreement')) aria-current="page" @endif>{{ __('ui.nav.agreement') }}</a>
            <div class="nav-auth">
                @auth
                    <a class="btn btn-primary" href="{{ auth()->user()->isStaff() ? route('admin.home') : route('account.home') }}">{{ __('ui.nav.panel') }}</a>
                @else
                    <a class="btn btn-ghost" href="{{ route('login') }}">{{ __('ui.nav.login') }}</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">{{ __('ui.nav.register') }}</a>
                @endauth
            </div>
        </nav>
        <div class="header-tools">
            @include('partials.lang-switch')
            <div class="header-actions">
                @auth
                    <a class="btn btn-primary" href="{{ auth()->user()->isStaff() ? route('admin.home') : route('account.home') }}">{{ __('ui.nav.panel') }}</a>
                @else
                    <a class="btn btn-ghost" href="{{ route('login') }}">{{ __('ui.nav.login') }}</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">{{ __('ui.nav.register') }}</a>
                @endauth
            </div>
            <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="site-nav">
                <span class="nav-toggle-bars" aria-hidden="true"></span>
                <span class="sr-only">{{ __('ui.nav.menu') }}</span>
            </button>
        </div>
    </div>
</header>
