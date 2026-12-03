@extends('layouts.public')

@section('title', $page->localized('meta_title') ?: $page->localized('title'))
@section('description', $page->localized('meta_description') ?: $page->localized('title'))

@section('content')
    <article class="page-intro prose">
        <p class="eyebrow">{{ __('ui.pages.kicker') }}</p>
        <h1>{{ $page->localized('title') }}</h1>
        {!! $html !!}
    </article>
@endsection
