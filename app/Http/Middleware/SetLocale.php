<?php

namespace App\Http\Middleware;

use App\Services\IpCountry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function __construct(private IpCountry $countries) {}

    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($this->resolve($request));

        return $next($request);
    }

    private function resolve(Request $request): string
    {
        $chosen = (string) $request->cookie('locale');
        if ($request->cookie('locale_manual') === '1' && $this->supported($chosen)) {
            return $chosen;
        }

        $ip = $this->clientIp($request);
        if ($request->hasSession()
            && $request->session()->get('geo_ip') === $ip
            && $this->supported((string) $request->session()->get('geo_locale'))) {
            return (string) $request->session()->get('geo_locale');
        }

        $locale = $this->localeForCountry($this->country($request, $ip));

        if ($request->hasSession()) {
            $request->session()->put('geo_ip', $ip);
            $request->session()->put('geo_locale', $locale);
        }

        return $locale;
    }

    private function country(Request $request, string $ip): ?string
    {
        $header = strtoupper(trim((string) $request->headers->get('CF-IPCountry')));
        if (preg_match('/^[A-Z]{2}$/', $header) === 1 && ! in_array($header, ['XX', 'T1'], true)) {
            return $header;
        }

        return $this->countries->code($ip);
    }

    private function localeForCountry(?string $country): string
    {
        if ($country === null || $country === 'IR') {
            return 'fa';
        }

        return 'en';
    }

    private function clientIp(Request $request): string
    {
        $cloudflare = $request->headers->get('CF-Connecting-IP');
        if (is_string($cloudflare) && filter_var($cloudflare, FILTER_VALIDATE_IP)) {
            return $cloudflare;
        }

        return (string) $request->ip();
    }

    private function supported(string $locale): bool
    {
        return in_array($locale, ['fa', 'en'], true);
    }
}
