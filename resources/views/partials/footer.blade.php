<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">IA</span>
                    <span>
                        <strong>{{ \App\Services\SiteSettings::text($site, 'site_name') }}</strong>
                        <small>Iman Arabi</small>
                    </span>
                </a>
                <p class="muted">{{ \App\Services\SiteSettings::text($site, 'tagline') }}</p>
            </div>
            <div>
                <p class="footer-label">{{ __('ui.footer.explore') }}</p>
                <nav class="footer-links" aria-label="{{ __('ui.nav.footer') }}">
                    <a href="{{ route('portfolio.index') }}">{{ __('ui.nav.portfolio') }}</a>
                    <a href="{{ route('terms') }}">{{ __('ui.nav.terms') }}</a>
                    <a href="{{ route('agreement') }}">{{ __('ui.footer.purchase') }}</a>
                    <a href="{{ route('register') }}">{{ __('ui.footer.start') }}</a>
                </nav>
            </div>
            <div>
                <p class="footer-label">{{ __('ui.footer.contact') }}</p>
                <div class="socials">
                    @if($site['contact_email'])
                        <a href="mailto:{{ $site['contact_email'] }}">{{ $site['contact_email'] }}</a>
                    @endif
                    @if($site['github_url'])
                        <a href="{{ $site['github_url'] }}" rel="me noopener noreferrer" target="_blank">GitHub</a>
                    @endif
                    @if($site['telegram_url'])
                        <a href="{{ $site['telegram_url'] }}" rel="noopener noreferrer" target="_blank">Telegram</a>
                    @endif
                    @if($site['instagram_url'])
                        <a href="{{ $site['instagram_url'] }}" rel="noopener noreferrer" target="_blank">Instagram</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>{{ __('ui.footer.rights', ['year' => now()->year, 'name' => \App\Services\SiteSettings::text($site, 'site_name')]) }}</span>
        </div>
    </div>
</footer>
