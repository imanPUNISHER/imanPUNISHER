<article class="card project-card">
    <a href="{{ route('portfolio.show', $project) }}" class="cover">
        @if($project->coverUrl())
            <img src="{{ $project->coverUrl() }}" alt="{{ __('ui.portfolio.cover_alt', ['title' => $project->localized('title')]) }}" loading="lazy" decoding="async">
        @else
            <span class="cover-fallback" aria-hidden="true">{{ mb_substr($project->localized('title'), 0, 1) }}</span>
        @endif
    </a>
    <div class="project-body">
        <p class="client">{{ $project->localized('client_name') }}</p>
        <h3><a href="{{ route('portfolio.show', $project) }}">{{ $project->localized('title') }}</a></h3>
        @if($project->localized('excerpt') !== '')
            <p class="muted">{{ $project->localized('excerpt') }}</p>
        @endif
        @if($project->technologies)
            <div class="chips">
                @foreach($project->technologies as $tech)
                    <span class="chip">{{ $tech }}</span>
                @endforeach
            </div>
        @endif
    </div>
</article>
