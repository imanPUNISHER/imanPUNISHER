<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class IpCountry
{
    public function code(?string $ip): ?string
    {
        $ip = trim((string) $ip);
        if ($ip === '' || ! filter_var($ip, FILTER_VALIDATE_IP)) {
            return 'IR';
        }

        if ($this->isLocal($ip)) {
            return 'IR';
        }

        $cacheKey = 'geo.country.'.hash('sha256', $ip);
        $cached = Cache::get($cacheKey);
        if (is_string($cached) && preg_match('/^[A-Z]{2}$/', $cached) === 1) {
            return $cached === 'XX' ? null : $cached;
        }

        try {
            $response = Http::timeout(2)
                ->connectTimeout(2)
                ->acceptJson()
                ->get('https://ipwho.is/'.rawurlencode($ip));

            $country = strtoupper((string) $response->json('country_code'));
            if ($response->ok() && preg_match('/^[A-Z]{2}$/', $country) === 1) {
                Cache::put($cacheKey, $country, now()->addDay());

                return $country;
            }
        } catch (\Throwable) {
            // A failed lookup must not change the page language for visitors we cannot place.
        }

        Cache::put($cacheKey, 'XX', now()->addMinutes(10));

        return null;
    }

    private function isLocal(string $ip): bool
    {
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) === false;
    }
}
