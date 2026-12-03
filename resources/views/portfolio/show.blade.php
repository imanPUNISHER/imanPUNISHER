@extends('layouts.public')

@section('title', $portfolio->localized('title'))
@section('description', $portfolio->localized('excerpt') ?: \Illuminate\Support\Str::limit($portfolio->localized('description'), 150))
@section('og_type', 'article')

@section('content')
    <article class="page-intro">
        <p class="client">{{ $portfolio->localized('client_name') }}</p>
        <h1>{{ $portfolio->localized('title') }}</h1>
        @if($portfolio->localized('excerpt') !== '')
            <p class="lead">{{ $portfolio->localized('excerpt') }}</p>
        @endif
        <div class="cover project-cover">
            @if($portfolio->coverUrl())
                <img src="{{ $portfolio->coverUrl() }}" alt="{{ __('ui.portfolio.cover_alt', ['title' => $portfolio->localized('title')]) }}">
            @else
                <span class="cover-fallback" aria-hidden="true">{{ mb_substr($portfolio->localized('title'), 0, 1) }}</span>
            @endif
        </div>
        <div class="chips project-chips">
            @foreach($portfolio->technologies ?? [] as $tech)
                <span class="chip">{{ $tech }}</span>
            @endforeach
            @if($portfolio->completed_on)
                <span class="chip">{{ $portfolio->completed_on->format('Y/m/d') }}</span>
            @endif
        </div>
        <div class="prose">
            {!! nl2br(e($portfolio->localized('description'))) !!}
        </div>
        <div class="hero-actions">
            @if($portfolio->project_url)
                <a class="btn btn-primary" href="{{ $portfolio->project_url }}" rel="noopener noreferrer" target="_blank">{{ __('ui.portfolio.visit') }}</a>
            @endif
            <a class="btn btn-ghost" href="{{ route('portfolio.index') }}">{{ __('ui.portfolio.back') }}</a>
        </div>
    </article>
@endsection
