<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditLogger;
use App\Services\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(SiteSettings $settings): View
    {
        return view('admin.settings.edit', ['values' => $settings->all()]);
    }

    public function update(Request $request, SiteSettings $settings, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'tagline' => ['required', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_text' => ['required', 'string', 'max:500'],
            'about' => ['required', 'string', 'max:2000'],
            'availability' => ['required', 'string', 'max:80'],
            'response_time' => ['required', 'string', 'max:80'],
            'meta_description' => ['required', 'string', 'max:300'],
            'meta_keywords' => ['nullable', 'string', 'max:300'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'telegram_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'site_name_en' => ['nullable', 'string', 'max:80'],
            'tagline_en' => ['nullable', 'string', 'max:120'],
            'hero_title_en' => ['nullable', 'string', 'max:180'],
            'hero_text_en' => ['nullable', 'string', 'max:500'],
            'about_en' => ['nullable', 'string', 'max:2000'],
            'availability_en' => ['nullable', 'string', 'max:80'],
            'response_time_en' => ['nullable', 'string', 'max:80'],
            'meta_description_en' => ['nullable', 'string', 'max:300'],
            'meta_keywords_en' => ['nullable', 'string', 'max:300'],
        ]);

        foreach (array_keys(SiteSettings::defaults()) as $key) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $data[$key] ?? '']
            );
        }

        $settings->flush();
        $audit->log('settings.updated');

        return back()->with('status', __('ui.flash.settings_saved'));
    }
}
