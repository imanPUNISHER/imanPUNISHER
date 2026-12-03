<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Skill;
use App\Services\SiteSettings;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $skills = Skill::visible();
        $projects = Portfolio::query()
            ->where('is_published', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $site = app(SiteSettings::class)->all();

        return view('home', [
            'skills' => $skills,
            'projects' => $projects,
            'projectCount' => Portfolio::query()->where('is_published', true)->count(),
            'schema' => array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Person',
                'name' => SiteSettings::text($site, 'site_name'),
                'alternateName' => 'Iman Arabi',
                'jobTitle' => SiteSettings::text($site, 'tagline'),
                'url' => route('home'),
                'email' => $site['contact_email'] ?: null,
                'description' => SiteSettings::text($site, 'meta_description'),
                'knowsAbout' => $skills->pluck('name')->values()->all(),
            ]),
        ]);
    }
}
