@extends('layouts.panel')

@section('title', __('ui.account.dashboard'))
@section('actions')
    <a class="btn btn-primary" href="{{ route('tickets.create') }}">{{ __('ui.panel.new_ticket') }}</a>
@endsection

@section('content')
    <div class="stat-grid">
        <article><strong>{{ $openCount }}</strong><span>{{ __('ui.account.open_tickets') }}</span></article>
        <article><strong>{{ $userQueue }}</strong><span>{{ __('ui.account.waiting_you') }}</span></article>
        <article><strong>{{ auth()->user()->role?->label() }}</strong><span>{{ __('ui.account.current_role') }}</span></article>
    </div>
    <section>
        <h2>{{ __('ui.account.latest') }}</h2>
        @if($tickets->isEmpty())
            <p class="muted">{{ __('ui.account.empty') }}</p>
        @else
            @include('partials.ticket-table', ['tickets' => $tickets, 'staff' => false])
        @endif
    </section>
@endsection
