@extends('layouts.public')

@section('title', __('ui.portfolio.title'))
@section('description', __('ui.portfolio.description', ['name' => \App\Services\SiteSettings::text($site, 'site_name')]))

@section('content')
    <section class="page-intro">
        <p class="eyebrow">{{ __('ui.portfolio.kicker') }}</p>
        <h1>{{ __('ui.portfolio.headline') }}</h1>
        <p class="lead">{{ __('ui.portfolio.lead') }}</p>
    </section>
    @if($projects->isEmpty())
        <p class="muted">{{ __('ui.portfolio.empty') }}</p>
    @else
        <div class="project-grid">
            @foreach($projects as $project)
                @include('partials.project-card', ['project' => $project])
            @endforeach
        </div>
        {{ $projects->links() }}
    @endif
@endsection
