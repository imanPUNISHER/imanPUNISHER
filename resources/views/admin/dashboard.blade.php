@extends('layouts.panel')

@section('title', __('ui.panel.dashboard'))

@section('content')
    <div class="stat-grid">
        <article><strong>{{ $stats['clients'] }}</strong><span>{{ __('ui.admin.clients') }}</span></article>
        <article><strong>{{ $stats['users'] }}</strong><span>{{ __('ui.admin.all_users') }}</span></article>
        <article><strong>{{ $stats['queue'] }}</strong><span>{{ __('ui.admin.waiting') }}</span></article>
        <article><strong>{{ $stats['open'] }}</strong><span>{{ __('ui.admin.open') }}</span></article>
        <article><strong>{{ $stats['projects'] }}</strong><span>{{ __('ui.admin.published') }}</span></article>
    </div>
    <section>
        <h2>{{ __('ui.admin.recent_tickets') }}</h2>
        @include('partials.ticket-table', ['tickets' => $recentTickets, 'staff' => true])
    </section>
    <section>
        <h2>{{ __('ui.admin.recent_activity') }}</h2>
        <div class="card stack">
            @forelse($recentAudits as $log)
                <p><strong>{{ $log->label() }}</strong> <span class="muted">{{ $log->user->name ?? __('ui.admin.system') }} · {{ $log->created_at?->timezone(config('app.timezone'))->format('Y/m/d H:i') }}</span></p>
            @empty
                <p class="muted">{{ __('ui.admin.no_activity') }}</p>
            @endforelse
        </div>
    </section>
@endsection
