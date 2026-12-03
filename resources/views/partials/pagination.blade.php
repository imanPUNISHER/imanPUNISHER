@if ($paginator->hasPages())
    <nav class="pager" aria-label="{{ __('ui.pager.label') }}">
        @if ($paginator->onFirstPage())
            <span>{{ __('ui.pager.previous') }}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">{{ __('ui.pager.previous') }}</a>
        @endif
        <span>{{ __('ui.pager.status', ['current' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">{{ __('ui.pager.next') }}</a>
        @else
            <span>{{ __('ui.pager.next') }}</span>
        @endif
    </nav>
@endif
