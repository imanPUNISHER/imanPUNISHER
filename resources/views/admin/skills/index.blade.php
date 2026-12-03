@extends('layouts.panel')

@section('title', __('ui.panel.skills'))

@section('content')
    <form class="card stack" method="post" action="{{ route('admin.skills.store') }}">
        @csrf
        <h2>{{ __('ui.admin.new_skill') }}</h2>
        <div class="filters">
            <input type="text" name="name" placeholder="{{ __('ui.admin.skill_name') }}" required maxlength="40">
            <input type="number" name="level" min="0" max="100" value="80" required>
            <input type="number" name="sort_order" min="0" value="0">
            <input type="hidden" name="is_visible" value="0">
            <label class="check"><input type="checkbox" name="is_visible" value="1" checked> {{ __('ui.admin.visible') }}</label>
            <button class="btn btn-primary btn-small" type="submit">{{ __('ui.admin.add') }}</button>
        </div>
    </form>
    @foreach($skills as $skill)
        <div class="card skill-row">
            <form class="filters" method="post" action="{{ route('admin.skills.update', $skill) }}">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $skill->name }}" required>
                <input type="number" name="level" min="0" max="100" value="{{ $skill->level }}" required>
                <input type="number" name="sort_order" min="0" value="{{ $skill->sort_order }}">
                <input type="hidden" name="is_visible" value="0">
                <label class="check"><input type="checkbox" name="is_visible" value="1" @checked($skill->is_visible)> {{ __('ui.admin.visible') }}</label>
                <button class="btn btn-ghost btn-small" type="submit">{{ __('ui.admin.save') }}</button>
            </form>
            <form method="post" action="{{ route('admin.skills.destroy', $skill) }}" data-confirm="{{ __('ui.admin.confirm_skill') }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-small" type="submit">{{ __('ui.admin.delete') }}</button>
            </form>
        </div>
    @endforeach
@endsection
