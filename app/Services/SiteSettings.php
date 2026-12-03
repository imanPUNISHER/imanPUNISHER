<?php

namespace App\Services;

use App\Models\Setting;
use App\Support\EnglishContent;
use App\Support\Localized;
use Illuminate\Support\Facades\Cache;

class SiteSettings
{
    /**
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'ایمان عربی',
            'tagline' => 'توسعه‌دهنده نرم‌افزار',
            'hero_title' => 'نرم‌افزار آرام، سریع و قابل اتکا.',
            'hero_text' => 'پایتون، لوا و وب را برای محصول‌هایی می‌سازم که باید دقیق کار کنند. گفتگو درباره پروژه از یک تیکت شروع می‌شود و همان‌جا پیش می‌رود.',
            'about' => 'من ایمان عربی هستم. بیشتر وقتم را صرف ساختن ابزار، وب‌سایت و اسکریپت‌هایی می‌کنم که شلوغ نیستند و بعد از تحویل هم می‌شود نگه‌شان داشت. اگر پروژه‌ای دارید، در تیکت همان جزئیاتی را بنویسید که برای فهمیدن محدوده کار لازم است.',
            'availability' => 'آماده همکاری',
            'response_time' => 'کمتر از ۲۴ ساعت',
            'meta_description' => 'معرفی ایمان عربی، توسعه‌دهنده پایتون، لوا، HTML، CSS و PHP. نمونه‌کارها، مهارت‌ها و سامانه تیکت برای شروع همکاری.',
            'meta_keywords' => 'ایمان عربی, Iman Arabi, توسعه دهنده, پایتون, لوا, PHP, HTML, CSS',
            'contact_email' => 'admin@imanarabi.local',
            'github_url' => '',
            'telegram_url' => '',
            'instagram_url' => '',
        ] + EnglishContent::settings();
    }

    public static function text(array $site, string $key): string
    {
        return Localized::pick($site[$key] ?? '', $site[$key.'_en'] ?? '');
    }

    /**
     * @return array<string, string>
     */
    public function all(): array
    {
        try {
            $resolve = function (): array {
                $stored = Setting::query()->pluck('value', 'key')
                    ->map(fn ($value) => $value ?? '')
                    ->all();

                return $this->clean(array_merge(self::defaults(), $stored));
            };

            if (app()->runningUnitTests()) {
                return $resolve();
            }

            return Cache::remember('site.settings', 3600, $resolve);
        } catch (\Throwable) {
            return $this->clean(self::defaults());
        }
    }

    public function flush(): void
    {
        Cache::forget('site.settings');
    }

    /**
     * @param  array<string, string>  $values
     * @return array<string, string>
     */
    private function clean(array $values): array
    {
        foreach (['github_url', 'telegram_url', 'instagram_url'] as $key) {
            $url = (string) ($values[$key] ?? '');
            $values[$key] = preg_match('#^https?://#i', $url) ? $url : '';
        }

        $email = (string) ($values['contact_email'] ?? '');
        $values['contact_email'] = filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';

        return $values;
    }
}
