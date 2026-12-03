@if($tickets->isEmpty())
    <p class="muted">{{ !empty($staff) ? __('ui.admin.no_tickets') : __('ui.tickets.empty') }}</p>
@else
<div class="table-wrap card">
    <table class="responsive-table">
        <thead>
            <tr>
                <th>{{ __('ui.tickets.number') }}</th>
                <th>{{ __('ui.tickets.subject') }}</th>
                @if($staff)
                    <th>{{ __('ui.tickets.sender') }}</th>
                @endif
                <th>{{ __('ui.tickets.status') }}</th>
                <th>{{ __('ui.tickets.priority') }}</th>
                <th>{{ __('ui.tickets.updated') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
                <tr>
                    <td class="mono" data-label="{{ __('ui.tickets.number') }}">{{ $ticket->number }}</td>
                    <td data-label="{{ __('ui.tickets.subject') }}">
                        <a href="{{ $staff ? route('admin.tickets.show', $ticket) : route('tickets.show', $ticket) }}">{{ $ticket->subject }}</a>
                        @if($staff && $ticket->awaiting_staff)
                            <span class="pill urgent">{{ __('ui.tickets.needs_reply') }}</span>
                        @endif
                    </td>
                    @if($staff)
                        <td data-label="{{ __('ui.tickets.sender') }}">{{ $ticket->user->name ?? __('ui.tickets.deleted_user') }}</td>
                    @endif
                    <td data-label="{{ __('ui.tickets.status') }}"><span class="pill {{ $ticket->status->value }}">{{ $ticket->status->label() }}</span></td>
                    <td data-label="{{ __('ui.tickets.priority') }}"><span class="pill {{ $ticket->priority->value }}">{{ $ticket->priority->label() }}</span></td>
                    <td class="mono" data-label="{{ __('ui.tickets.updated') }}">{{ optional($ticket->last_reply_at)->timezone(config('app.timezone'))->format('Y/m/d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
