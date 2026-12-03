@extends('layouts.panel')

@section('title', $portfolio->exists ? __('ui.admin.edit_project') : __('ui.admin.new_project'))

@section('content')
    <form class="card stack narrow" method="post" action="{{ $portfolio->exists ? route('admin.portfolio.update', $portfolio) : route('admin.portfolio.store') }}" enctype="multipart/form-data">
        @csrf
        @if($portfolio->exists)
            @method('PUT')
        @endif
        <h2>{{ $portfolio->exists ? __('ui.admin.edit_project') : __('ui.admin.new_project') }}</h2>
        <label class="field">
            <span>{{ __('ui.admin.title') }}</span>
            <input type="text" name="title" value="{{ old('title', $portfolio->title) }}" required>
        </label>
        <label class="field">
            <span>{{ __('ui.admin.slug') }}</span>
            <input type="text" name="slug" value="{{ old('slug', $portfolio->slug) }}" placeholder="project-name">
        </label>
        <label class="field">
            <span>{{ __('ui.admin.client') }}</span>
            <input type="text" name="client_name" value="{{ old('client_name', $portfolio->client_name) }}" required>
        </label>
        <label class="field">
            <span>{{ __('ui.admin.excerpt') }}</span>
            <input type="text" name="excerpt" value="{{ old('excerpt', $portfolio->excerpt) }}" maxlength="300">
        </label>
        <label class="field">
            <span>{{ __('ui.admin.description') }}</span>
            <textarea name="description" required>{{ old('description', $portfolio->description) }}</textarea>
        </label>
        <div class="lang-fields">
            <h3>{{ __('ui.admin.english') }}</h3>
            <p class="muted">{{ __('ui.admin.english_hint') }}</p>
            <label class="field">
                <span>{{ __('ui.admin.title_en') }}</span>
                <input type="text" name="title_en" value="{{ old('title_en', $portfolio->title_en) }}">
            </label>
            <label class="field">
                <span>{{ __('ui.admin.client_en') }}</span>
                <input type="text" name="client_name_en" value="{{ old('client_name_en', $portfolio->client_name_en) }}">
            </label>
            <label class="field">
                <span>{{ __('ui.admin.excerpt_en') }}</span>
                <input type="text" name="excerpt_en" value="{{ old('excerpt_en', $portfolio->excerpt_en) }}" maxlength="300">
            </label>
            <label class="field">
                <span>{{ __('ui.admin.description_en') }}</span>
                <textarea name="description_en">{{ old('description_en', $portfolio->description_en) }}</textarea>
            </label>
        </div>
        <label class="field">
            <span>{{ __('ui.admin.project_url') }}</span>
            <input type="url" name="project_url" value="{{ old('project_url', $portfolio->project_url) }}" placeholder="https://">
        </label>
        <label class="field">
            <span>{{ __('ui.admin.technologies') }}</span>
            <input type="text" name="technologies" value="{{ old('technologies', implode(', ', $portfolio->technologies ?? [])) }}">
        </label>
        <label class="field">
            <span>{{ __('ui.admin.completed') }}</span>
            <input type="date" name="completed_on" value="{{ old('completed_on', $portfolio->completed_on?->format('Y-m-d')) }}">
        </label>
        <label class="field">
            <span>{{ __('ui.admin.order') }}</span>
            <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $portfolio->sort_order ?? 0) }}">
        </label>
        <label class="field">
            <span>{{ __('ui.admin.cover') }}</span>
            <input type="file" name="cover" accept=".jpg,.jpeg,.png,.webp">
        </label>
        @if($portfolio->coverUrl())
            <img src="{{ $portfolio->coverUrl() }}" alt="" class="cover-preview">
        @endif
        <label class="check">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $portfolio->is_featured ? '1' : '0') == '1')>
            {{ __('ui.admin.featured') }}
        </label>
        <label class="check">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $portfolio->is_published ? '1' : '0') == '1')>
            {{ __('ui.admin.publish') }}
        </label>
        <button class="btn btn-primary" type="submit">{{ __('ui.admin.save') }}</button>
    </form>
@endsection
