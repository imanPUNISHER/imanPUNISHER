@extends('layouts.panel')

@section('title', __('ui.panel.tickets'))

@section('content')
    <form class="filters" method="get">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.admin.search_tickets') }}">
        <select name="status">
            <option value="">{{ __('ui.admin.all_statuses') }}</option>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <select name="priority">
            <option value="">{{ __('ui.admin.all_priorities') }}</option>
            @foreach($priorities as $priority)
                <option value="{{ $priority->value }}" @selected(request('priority') === $priority->value)>{{ $priority->label() }}</option>
            @endforeach
        </select>
        <select name="category">
            <option value="">{{ __('ui.admin.all_categories') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category->value }}" @selected(request('category') === $category->value)>{{ $category->label() }}</option>
            @endforeach
        </select>
        <label class="check"><input type="checkbox" name="queue" value="1" @checked(request()->boolean('queue'))> {{ __('ui.admin.queue_only') }}</label>
        <button class="btn btn-ghost btn-small" type="submit">{{ __('ui.admin.apply') }}</button>
    </form>
    @if($tickets->isEmpty())
        <p class="muted">{{ __('ui.admin.none') }}</p>
    @else
        @include('partials.ticket-table', ['tickets' => $tickets, 'staff' => true])
        {{ $tickets->links() }}
    @endif
@endsection
