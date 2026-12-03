@extends('layouts.panel')

@section('title', __('ui.panel.audit'))

@section('content')
    <div class="table-wrap card">
        <table class="responsive-table">
            <thead>
                <tr>
                    <th>{{ __('ui.admin.audit_time') }}</th>
                    <th>{{ __('ui.admin.audit_action') }}</th>
                    <th>{{ __('ui.admin.audit_actor') }}</th>
                    <th>{{ __('ui.admin.audit_detail') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    <tr>
                        <td class="mono" data-label="{{ __('ui.admin.audit_time') }}">{{ $log->created_at?->timezone(config('app.timezone'))->format('Y/m/d H:i') }}</td>
                        <td data-label="{{ __('ui.admin.audit_action') }}">{{ $log->label() }}</td>
                        <td data-label="{{ __('ui.admin.audit_actor') }}">{{ $log->user->name ?? __('ui.admin.system') }}</td>
                        <td class="mono" data-label="{{ __('ui.admin.audit_detail') }}">{{ $log->properties ? json_encode($log->properties, JSON_UNESCAPED_UNICODE) : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
@endsection
