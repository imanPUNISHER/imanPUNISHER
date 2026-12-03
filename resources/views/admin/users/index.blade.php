@extends('layouts.panel')

@section('title', __('ui.panel.users'))

@section('content')
    <form class="card stack" method="post" action="{{ route('admin.users.store') }}">
        @csrf
        <h2>{{ __('ui.admin.new_user') }}</h2>
        <div class="filters">
            <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ __('ui.auth.name') }}" required>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('ui.auth.email') }}" required>
            <input type="password" name="password" placeholder="{{ __('ui.admin.password') }}" required autocomplete="new-password">
            <select name="role" required>
                @foreach($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary btn-small" type="submit">{{ __('ui.admin.create') }}</button>
        </div>
        <p class="muted">{{ __('ui.admin.role_help') }}</p>
    </form>

    <form class="filters" method="get">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.admin.search_users') }}">
        <select name="role">
            <option value="">{{ __('ui.admin.all_roles') }}</option>
            @foreach($roles as $role)
                <option value="{{ $role->value }}" @selected(request('role') === $role->value)>{{ $role->label() }}</option>
            @endforeach
        </select>
        <label class="check"><input type="checkbox" name="banned" value="1" @checked(request()->boolean('banned'))> {{ __('ui.admin.banned_only') }}</label>
        <button class="btn btn-ghost btn-small" type="submit">{{ __('ui.admin.search') }}</button>
    </form>

    <div class="table-wrap card">
        <table class="responsive-table">
            <thead>
                <tr>
                    <th>{{ __('ui.admin.name') }}</th>
                    <th>{{ __('ui.admin.role') }}</th>
                    <th>{{ __('ui.admin.state') }}</th>
                    <th>{{ __('ui.admin.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td data-label="{{ __('ui.admin.name') }}">
                            <strong>{{ $user->name }}</strong>
                            <div class="mono">{{ $user->email }}</div>
                        </td>
                        <td data-label="{{ __('ui.admin.role') }}">
                            <form method="post" action="{{ route('admin.users.update', $user) }}" class="row-actions">
                                @csrf
                                @method('PUT')
                                <select name="role">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-ghost btn-small" type="submit">{{ __('ui.admin.change_role') }}</button>
                            </form>
                        </td>
                        <td data-label="{{ __('ui.admin.state') }}">
                            @if($user->banned_at)
                                <span class="pill urgent">{{ __('ui.admin.banned') }}</span>
                                <div class="muted">{{ $user->ban_reason }}</div>
                            @else
                                <span class="pill open">{{ __('ui.admin.active') }}</span>
                            @endif
                        </td>
                        <td class="row-actions" data-label="{{ __('ui.admin.actions') }}">
                            @if($user->banned_at)
                                <form method="post" action="{{ route('admin.users.unban', $user) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost btn-small" type="submit">{{ __('ui.admin.unban') }}</button>
                                </form>
                            @else
                                <form method="post" action="{{ route('admin.users.ban', $user) }}" class="row-actions">
                                    @csrf
                                    <input type="text" name="ban_reason" placeholder="{{ __('ui.admin.reason') }}" maxlength="200">
                                    <button class="btn btn-danger btn-small" type="submit">{{ __('ui.admin.ban') }}</button>
                                </form>
                            @endif
                            <form method="post" action="{{ route('admin.users.destroy', $user) }}" data-confirm="{{ __('ui.admin.confirm_user') }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-small" type="submit">{{ __('ui.admin.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
@endsection
