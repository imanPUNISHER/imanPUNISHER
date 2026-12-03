@extends('layouts.panel')

@section('title', __('ui.tickets.new'))

@section('content')
    <form class="card stack narrow" method="post" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
        @csrf
        <h2>{{ __('ui.tickets.new') }}</h2>
        <label class="hp" aria-hidden="true">{{ __('ui.auth.honeypot') }}<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label>
        <label class="field">
            <span>{{ __('ui.tickets.subject') }}</span>
            <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="160">
        </label>
        <label class="field">
            <span>{{ __('ui.tickets.category') }}</span>
            <select name="category" required>
                @foreach($categories as $category)
                    <option value="{{ $category->value }}" @selected(old('category') === $category->value)>{{ $category->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="field">
            <span>{{ __('ui.tickets.priority') }}</span>
            <select name="priority" required>
                @foreach($priorities as $priority)
                    <option value="{{ $priority->value }}" @selected(old('priority', 'normal') === $priority->value)>{{ $priority->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="field">
            <span>{{ __('ui.tickets.body') }}</span>
            <textarea name="body" required maxlength="5000">{{ old('body') }}</textarea>
        </label>
        <label class="field">
            <span>{{ __('ui.tickets.attachments') }}</span>
            <input type="file" name="attachments[]" accept=".jpg,.jpeg,.png,.webp,.pdf" multiple>
        </label>
        <button class="btn btn-primary" type="submit">{{ __('ui.tickets.submit') }}</button>
    </form>
@endsection
