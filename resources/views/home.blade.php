@extends('layouts.public')

@push('head')
    <script type="application/ld+json" nonce="{{ $cspNonce ?? '' }}">
        {!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}
    </script>
@endpush

@section('content')
    <section class="hero">
        <div>
            <p class="eyebrow"><span class="dot" aria-hidden="true"></span> {{ \App\Services\SiteSettings::text($site, 'tagline') }}</p>
            <h1>{{ \App\Services\SiteSettings::text($site, 'hero_title') }}</h1>
            <p class="lead">{{ \App\Services\SiteSettings::text($site, 'hero_text') }}</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('portfolio.index') }}">{{ __('ui.home.view_work') }}</a>
                <a class="btn btn-ghost" href="{{ auth()->check() ? route('tickets.create') : route('register') }}">{{ __('ui.home.start_ticket') }}</a>
            </div>
        </div>
        <aside class="status-card" aria-label="{{ __('ui.home.status_label') }}">
            <p class="status-kicker">STATUS / 01</p>
            <div class="status-row"><span>{{ __('ui.home.status') }}</span><strong>{{ \App\Services\SiteSettings::text($site, 'availability') }}</strong></div>
            <div class="status-row"><span>{{ __('ui.home.clients') }}</span><strong data-client-count="{{ $clientCount }}">{{ $clientCount }}</strong></div>
            <div class="status-row"><span>{{ __('ui.home.published') }}</span><strong>{{ $projectCount }}</strong></div>
            <p class="stack-line">Python · Lua · HTML · CSS · PHP</p>
        </aside>
    </section>

    <section class="stats" aria-label="{{ __('ui.home.stats') }}">
        <div><strong data-client-count="{{ $clientCount }}">{{ $clientCount }}</strong><span>{{ __('ui.home.active_clients') }}</span></div>
        <div><strong>{{ $projectCount }}</strong><span>{{ __('ui.home.published') }}</span></div>
        <div><strong>{{ \App\Services\SiteSettings::text($site, 'response_time') }}</strong><span>{{ __('ui.home.response') }}</span></div>
    </section>

    <section class="about-grid" id="about">
        <div>
            <p class="eyebrow">{{ __('ui.home.about_kicker') }}</p>
            <h2>{{ __('ui.home.about_title') }}</h2>
        </div>
        <div class="card prose">
            {!! nl2br(e(\App\Services\SiteSettings::text($site, 'about'))) !!}
        </div>
    </section>

    <section id="skills">
        <div class="section-head">
            <div>
                <p class="eyebrow">{{ __('ui.nav.skills') }}</p>
                <h2>{{ __('ui.home.skills_title') }}</h2>
            </div>
        </div>
        @forelse($skills as $skill)
            <div class="meter" style="--level: {{ (int) $skill->level }}">
                <div class="meter-row">
                    <span>{{ $skill->name }}</span>
                    <strong>{{ $skill->level }}{{ app()->getLocale() === 'fa' ? '٪' : '%' }}</strong>
                </div>
                <div class="meter-track" role="img" aria-label="{{ __('ui.home.level', ['name' => $skill->name, 'level' => $skill->level]) }}"><span></span></div>
            </div>
        @empty
            <p class="muted">{{ __('ui.home.skills_empty') }}</p>
        @endforelse
    </section>

    <section>
        <div class="section-head">
            <div>
                <p class="eyebrow">{{ __('ui.home.work_kicker') }}</p>
                <h2>{{ __('ui.home.work_title') }}</h2>
            </div>
            <a class="text-link" href="{{ route('portfolio.index') }}">{{ __('ui.home.all_work') }}</a>
        </div>
        @if($projects->isEmpty())
            <p class="muted">{{ __('ui.home.work_empty') }}</p>
        @else
            <div class="project-grid">
                @foreach($projects as $project)
                    @include('partials.project-card', ['project' => $project])
                @endforeach
            </div>
        @endif
    </section>

    <section>
        <div class="section-head">
            <div>
                <p class="eyebrow">{{ __('ui.home.services_kicker') }}</p>
                <h2>{{ __('ui.home.services_title') }}</h2>
            </div>
        </div>
        <div class="service-grid">
            <article class="card">
                <h3>{{ __('ui.home.web_title') }}</h3>
                <p class="muted">{{ __('ui.home.web_text') }}</p>
            </article>
            <article class="card">
                <h3>{{ __('ui.home.auto_title') }}</h3>
                <p class="muted">{{ __('ui.home.auto_text') }}</p>
            </article>
            <article class="card">
                <h3>{{ __('ui.home.lua_title') }}</h3>
                <p class="muted">{{ __('ui.home.lua_text') }}</p>
            </article>
        </div>
    </section>

    <section id="contact">
        <div class="section-head">
            <div>
                <p class="eyebrow">{{ __('ui.nav.contact') }}</p>
                <h2>{{ __('ui.home.contact_title') }}</h2>
            </div>
        </div>
        <div class="steps">
            <article>
                <strong>01</strong>
                <h3>{{ __('ui.home.step_account') }}</h3>
                <p class="muted">{{ __('ui.home.step_account_text') }}</p>
            </article>
            <article>
                <strong>02</strong>
                <h3>{{ __('ui.home.step_ticket') }}</h3>
                <p class="muted">{{ __('ui.home.step_ticket_text') }}</p>
            </article>
            <article>
                <strong>03</strong>
                <h3>{{ __('ui.home.step_thread') }}</h3>
                <p class="muted">{{ __('ui.home.step_thread_text') }}</p>
            </article>
        </div>
        <div class="hero-actions">
            <a class="btn btn-primary" href="{{ auth()->check() ? route('tickets.create') : route('register') }}">{{ __('ui.home.submit_ticket') }}</a>
            <a class="btn btn-ghost" href="{{ route('agreement') }}">{{ __('ui.home.read_agreement') }}</a>
        </div>
    </section>
@endsection
