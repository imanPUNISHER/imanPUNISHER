@extends('layouts.panel')

@section('title', __('ui.admin.pages_title'))

@section('content')
    <p class="muted">{{ __('ui.admin.pages_help') }}</p>
    <div class="stack">
        @foreach($pages as $page)
            <a class="card" href="{{ route('admin.pages.edit', $page) }}">
                <strong>{{ $page->title }}</strong>
                <div class="mono">/{{ $page->slug === 'terms' ? 'terms' : 'agreement' }}</div>
            </a>
        @endforeach
    </div>
@endsection
