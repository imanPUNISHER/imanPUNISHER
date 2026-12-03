@extends('layouts.panel')

@section('title', $ticket->number)

@section('content')
    <div class="split">
        <div>
            <p class="mono">{{ $ticket->number }} · {{ $ticket->user->name ?? __('ui.tickets.deleted_user') }} · {{ $ticket->user->email ?? '' }}</p>
            <h2>{{ $ticket->subject }}</h2>
            <p class="muted">{{ $ticket->category->label() }}</p>
            <section class="thread">
                @foreach($messages as $message)
                    <article class="message {{ $message->is_internal ? 'note' : ($message->user && $message->user->isStaff() ? 'staff' : '') }}">
                        <header>
                            <strong>{{ $message->user->name ?? __('ui.tickets.deleted_user') }} @if($message->is_internal) · {{ __('ui.admin.internal') }} @endif</strong>
                            <time>{{ $message->created_at?->timezone(config('app.timezone'))->format('Y/m/d H:i') }}</time>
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
            <form class="card stack reply-form" method="post" action="{{ route('admin.tickets.reply', $ticket) }}" enctype="multipart/form-data">
                @csrf
                <h3>{{ __('ui.admin.reply_title') }}</h3>
                <div class="cluster">
                    @foreach($canned as $reply)
                        <template id="canned-{{ $reply->id }}">{{ $reply->body }}</template>
                        <button class="chip" type="button" data-insert="canned-{{ $reply->id }}" data-target="#reply-body">{{ $reply->title }}</button>
                    @endforeach
                </div>
                <label class="field">
                    <span>{{ __('ui.admin.text') }}</span>
                    <textarea id="reply-body" name="body" required maxlength="5000">{{ old('body') }}</textarea>
                </label>
                <label class="check">
                    <input type="checkbox" name="is_internal" value="1" @checked(old('is_internal'))>
                    {{ __('ui.admin.internal_hint') }}
                </label>
                <label class="field">
                    <span>{{ __('ui.tickets.attachment') }}</span>
                    <input type="file" name="attachments[]" accept=".jpg,.jpeg,.png,.webp,.pdf" multiple>
                </label>
                <button class="btn btn-primary" type="submit">{{ __('ui.admin.save') }}</button>
            </form>
        </div>
        <form class="card stack" method="post" action="{{ route('admin.tickets.update', $ticket) }}">
            @csrf
            @method('PATCH')
            <h3>{{ __('ui.admin.manage') }}</h3>
            <label class="field">
                <span>{{ __('ui.tickets.status') }}</span>
                <select name="status">
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $ticket->status->value) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field">
                <span>{{ __('ui.tickets.priority') }}</span>
                <select name="priority">
                    @foreach($priorities as $priority)
                        <option value="{{ $priority->value }}" @selected(old('priority', $ticket->priority->value) === $priority->value)>{{ $priority->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field">
                <span>{{ __('ui.admin.assignee') }}</span>
                <select name="assignee_id">
                    <option value="">{{ __('ui.admin.no_assignee') }}</option>
                    @foreach($staff as $member)
                        <option value="{{ $member->id }}" @selected((string) old('assignee_id', $ticket->assignee_id) === (string) $member->id)>{{ $member->name }}</option>
                    @endforeach
                </select>
            </label>
            <button class="btn btn-ghost" type="submit">{{ __('ui.admin.save_status') }}</button>
        </form>
    </div>
@endsection
