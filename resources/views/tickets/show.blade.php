@extends('layouts.panel')

@section('title', $ticket->number)

@section('content')
    <p class="mono">{{ $ticket->number }} · {{ $ticket->category->label() }}</p>
    <h2>{{ $ticket->subject }}</h2>
    <div class="cluster">
        <span class="pill {{ $ticket->status->value }}">{{ $ticket->status->label() }}</span>
        <span class="pill {{ $ticket->priority->value }}">{{ $ticket->priority->label() }}</span>
    </div>
    <section class="thread">
        @foreach($messages as $message)
            <article class="message {{ $message->user && $message->user->isStaff() ? 'staff' : '' }}">
                <header>
                    <strong>{{ $message->user->name ?? __('ui.tickets.deleted_user') }}</strong>
                    <time datetime="{{ $message->created_at?->toAtomString() }}">{{ $message->created_at?->timezone(config('app.timezone'))->format('Y/m/d H:i') }}</time>
                </header>
                <p>{{ $message->body }}</p>
                @if($message->attachments->isNotEmpty())
                    <div class="files">
                        @foreach($message->attachments as $file)
                            <a href="{{ route('attachments.show', $file) }}">{{ $file->original_name }}</a>
                        @endforeach
                    </div>
                @endif
            </article>
        @endforeach
    </section>
    @can('reply', $ticket)
        <form class="card stack reply-form" method="post" action="{{ route('tickets.reply', $ticket) }}" enctype="multipart/form-data">
            @csrf
            <label class="field">
                <span>{{ __('ui.tickets.reply') }}</span>
                <textarea id="reply-body" name="body" required maxlength="5000">{{ old('body') }}</textarea>
            </label>
            <label class="field">
                <span>{{ __('ui.tickets.attachment') }}</span>
                <input type="file" name="attachments[]" accept=".jpg,.jpeg,.png,.webp,.pdf" multiple>
            </label>
            <button class="btn btn-primary" type="submit">{{ __('ui.tickets.send') }}</button>
        </form>
    @endcan
    <div class="cluster">
        @can('close', $ticket)
            <form method="post" action="{{ route('tickets.close', $ticket) }}">
                @csrf
                <button class="btn btn-ghost" type="submit">{{ __('ui.tickets.close') }}</button>
            </form>
        @endcan
        @can('reopen', $ticket)
            <form method="post" action="{{ route('tickets.reopen', $ticket) }}">
                @csrf
                <button class="btn btn-primary" type="submit">{{ __('ui.tickets.reopen') }}</button>
            </form>
        @endcan
    </div>
@endsection
