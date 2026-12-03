<nav class="lang-switch" aria-label="{{ __('ui.lang.label') }}">
    <a href="{{ route('locale.switch', 'fa') }}" hreflang="fa" lang="fa" @if(app()->getLocale() === 'fa') aria-current="true" @endif>{{ __('ui.lang.fa') }}</a>
    <a href="{{ route('locale.switch', 'en') }}" hreflang="en" lang="en" @if(app()->getLocale() === 'en') aria-current="true" @endif>{{ __('ui.lang.en') }}</a>
</nav>
