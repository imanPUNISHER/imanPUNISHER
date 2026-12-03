@extends('layouts.panel')

@section('title', __('ui.tickets.mine'))
@section('actions')
    <a class="btn btn-primary" href="{{ route('tickets.create') }}">{{ __('ui.panel.new_ticket') }}</a>
@endsection

@section('content')
    @if($tickets->isEmpty())
        <p class="muted">{{ __('ui.tickets.empty') }}</p>
    @else
        @include('partials.ticket-table', ['tickets' => $tickets, 'staff' => false])
        {{ $tickets->links() }}
    @endif
@endsection
