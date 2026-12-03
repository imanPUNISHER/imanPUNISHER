@extends('layouts.panel')

@section('title', __('ui.panel.settings'))

@section('content')
    <form class="card stack narrow" method="post" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')
        <h2>{{ __('ui.admin.settings_title') }}</h2>
        @foreach([
            'site_name' => __('ui.admin.fields.site_name'),
            'tagline' => __('ui.admin.fields.tagline'),
            'hero_title' => __('ui.admin.fields.hero_title'),
            'availability' => __('ui.admin.fields.availability'),
            'response_time' => __('ui.admin.fields.response_time'),
            'contact_email' => __('ui.admin.fields.contact_email'),
            'github_url' => __('ui.admin.fields.github_url'),
            'telegram_url' => __('ui.admin.fields.telegram_url'),
            'instagram_url' => __('ui.admin.fields.instagram_url'),
        ] as $key => $label)
            <label class="field">
                <span>{{ $label }}</span>
                <input type="text" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}">
            </label>
        @endforeach
        <label class="field">
            <span>{{ __('ui.admin.hero_text') }}</span>
            <textarea name="hero_text">{{ old('hero_text', $values['hero_text'] ?? '') }}</textarea>
        </label>
        <label class="field">
            <span>{{ __('ui.admin.about') }}</span>
            <textarea name="about" class="tall">{{ old('about', $values['about'] ?? '') }}</textarea>
        </label>
        <label class="field">
            <span>{{ __('ui.admin.meta') }}</span>
            <textarea name="meta_description" maxlength="300">{{ old('meta_description', $values['meta_description'] ?? '') }}</textarea>
        </label>
        <label class="field">
            <span>{{ __('ui.admin.keywords') }}</span>
            <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $values['meta_keywords'] ?? '') }}">
        </label>
        <div class="lang-fields">
            <h3>{{ __('ui.admin.english') }}</h3>
            <p class="muted">{{ __('ui.admin.english_hint') }}</p>
            @foreach([
                'site_name_en' => __('ui.admin.fields.site_name_en'),
                'tagline_en' => __('ui.admin.fields.tagline_en'),
                'hero_title_en' => __('ui.admin.fields.hero_title_en'),
                'availability_en' => __('ui.admin.fields.availability_en'),
                'response_time_en' => __('ui.admin.fields.response_time_en'),
            ] as $key => $label)
                <label class="field">
                    <span>{{ $label }}</span>
                    <input type="text" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}">
                </label>
            @endforeach
            <label class="field">
                <span>{{ __('ui.admin.hero_text_en') }}</span>
                <textarea name="hero_text_en">{{ old('hero_text_en', $values['hero_text_en'] ?? '') }}</textarea>
            </label>
            <label class="field">
                <span>{{ __('ui.admin.about_en') }}</span>
                <textarea name="about_en" class="tall">{{ old('about_en', $values['about_en'] ?? '') }}</textarea>
            </label>
            <label class="field">
                <span>{{ __('ui.admin.meta_en') }}</span>
                <textarea name="meta_description_en" maxlength="300">{{ old('meta_description_en', $values['meta_description_en'] ?? '') }}</textarea>
            </label>
            <label class="field">
                <span>{{ __('ui.admin.keywords_en') }}</span>
                <input type="text" name="meta_keywords_en" value="{{ old('meta_keywords_en', $values['meta_keywords_en'] ?? '') }}">
            </label>
        </div>
        <button class="btn btn-primary" type="submit">{{ __('ui.admin.save_settings') }}</button>
    </form>
@endsection
