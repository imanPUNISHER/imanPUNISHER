@extends('layouts.panel')

@section('title', __('ui.panel.portfolio'))
@section('actions')
    <a class="btn btn-primary" href="{{ route('admin.portfolio.create') }}">{{ __('ui.admin.new_project') }}</a>
@endsection

@section('content')
    <div class="table-wrap card">
        <table class="responsive-table">
            <thead>
                <tr>
                    <th>{{ __('ui.admin.title') }}</th>
                    <th>{{ __('ui.admin.client_col') }}</th>
                    <th>{{ __('ui.admin.state_col') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td data-label="{{ __('ui.admin.title') }}">
                            <strong>{{ $project->title }}</strong>
                            <div class="mono">{{ $project->slug }}</div>
                        </td>
                        <td data-label="{{ __('ui.admin.client_col') }}">{{ $project->client_name }}</td>
                        <td data-label="{{ __('ui.admin.state_col') }}">
                            @if($project->is_published)
                                <span class="pill open">{{ __('ui.admin.published_pill') }}</span>
                            @else
                                <span class="pill closed">{{ __('ui.admin.draft') }}</span>
                            @endif
                            @if($project->is_featured)
                                <span class="pill answered">{{ __('ui.admin.featured_pill') }}</span>
                            @endif
                        </td>
                        <td class="row-actions" data-label="{{ __('ui.admin.actions') }}">
                            <a class="btn btn-ghost btn-small" href="{{ route('admin.portfolio.edit', $project) }}">{{ __('ui.admin.edit') }}</a>
                            <a class="btn btn-ghost btn-small" href="{{ route('portfolio.show', $project) }}">{{ __('ui.admin.show') }}</a>
                            <form method="post" action="{{ route('admin.portfolio.destroy', $project) }}" data-confirm="{{ __('ui.admin.confirm_project') }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-small" type="submit">{{ __('ui.admin.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">{{ __('ui.admin.no_projects') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $projects->links() }}
@endsection
