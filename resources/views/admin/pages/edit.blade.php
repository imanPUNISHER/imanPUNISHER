@extends('layouts.panel')

@section('title', $page->title)

@section('content')
    <form class="card stack narrow" method="post" action="{{ route('admin.pages.update', $page) }}">
        @csrf
        @method('PUT')
        <h2>{{ $page->title }}</h2>
        <label class="field">
            <span>{{ __('ui.admin.title') }}</span>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" required>
        </label>
        <label class="field">
            <span>{{ __('ui.admin.seo_title') }}</span>
            <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}">
        </label>
        <label class="field">
            <span>{{ __('ui.admin.seo_text') }}</span>
            <textarea name="meta_description" maxlength="300">{{ old('meta_description', $page->meta_description) }}</textarea>
        </label>
        <label class="field">
            <span>{{ __('ui.admin.page_body') }}</span>
            <textarea name="body" required class="tall">{{ old('body', $page->body) }}</textarea>
        </label>
        <div class="lang-fields">
            <h3>{{ __('ui.admin.english') }}</h3>
            <p class="muted">{{ __('ui.admin.english_hint') }}</p>
            <label class="field">
                <span>{{ __('ui.admin.title_en_page') }}</span>
                <input type="text" name="title_en" value="{{ old('title_en', $page->title_en) }}">
            </label>
            <label class="field">
                <span>{{ __('ui.admin.seo_title_en') }}</span>
                <input type="text" name="meta_title_en" value="{{ old('meta_title_en', $page->meta_title_en) }}">
            </label>
            <label class="field">
                <span>{{ __('ui.admin.seo_text_en') }}</span>
                <textarea name="meta_description_en" maxlength="300">{{ old('meta_description_en', $page->meta_description_en) }}</textarea>
            </label>
            <label class="field">
                <span>{{ __('ui.admin.body_en') }}</span>
                <textarea name="body_en" class="tall">{{ old('body_en', $page->body_en) }}</textarea>
            </label>
        </div>
        <button class="btn btn-primary" type="submit">{{ __('ui.admin.save') }}</button>
    </form>
@endsection
