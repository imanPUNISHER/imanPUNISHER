@extends('layouts.panel')

@section('title', __('ui.panel.canned'))

@section('content')
    <form class="card stack narrow" method="post" action="{{ route('admin.canned.store') }}">
        @csrf
        <h2>{{ __('ui.admin.canned_title') }}</h2>
        <p class="muted">{{ __('ui.admin.canned_help') }}</p>
        <label class="field"><span>{{ __('ui.admin.title') }}</span><input type="text" name="title" required maxlength="80"></label>
        <label class="field"><span>{{ __('ui.admin.text') }}</span><textarea name="body" required></textarea></label>
        <label class="field"><span>{{ __('ui.admin.order_label') }}</span><input type="number" name="sort_order" value="0" min="0"></label>
        <button class="btn btn-primary" type="submit">{{ __('ui.admin.save') }}</button>
    </form>
    @foreach($replies as $reply)
        <article class="card canned-card">
            <header class="section-head">
                <h3>{{ $reply->title }}</h3>
                <form method="post" action="{{ route('admin.canned.destroy', $reply) }}" data-confirm="{{ __('ui.admin.confirm_delete') }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-small" type="submit">{{ __('ui.admin.delete') }}</button>
                </form>
            </header>
            <p class="muted pre">{{ $reply->body }}</p>
        </article>
    @endforeach
@endsection
