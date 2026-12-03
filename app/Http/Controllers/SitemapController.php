<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Portfolio;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $build = function (): string {
            $urls = [
                ['loc' => route('home'), 'lastmod' => null],
                ['loc' => route('portfolio.index'), 'lastmod' => null],
                ['loc' => route('terms'), 'lastmod' => optional(Page::query()->where('slug', 'terms')->first())->updated_at?->toAtomString()],
                ['loc' => route('agreement'), 'lastmod' => optional(Page::query()->where('slug', 'agreement')->first())->updated_at?->toAtomString()],
            ];

            Portfolio::query()
                ->where('is_published', true)
                ->orderBy('id')
                ->get(['slug', 'updated_at'])
                ->each(function (Portfolio $project) use (&$urls): void {
                    $urls[] = [
                        'loc' => route('portfolio.show', $project),
                        'lastmod' => $project->updated_at?->toAtomString(),
                    ];
                });

            $xml = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            foreach ($urls as $url) {
                $xml .= '<url><loc>'.htmlspecialchars($url['loc'], ENT_XML1).'</loc>';
                if (! empty($url['lastmod'])) {
                    $xml .= '<lastmod>'.htmlspecialchars($url['lastmod'], ENT_XML1).'</lastmod>';
                }
                $xml .= '</url>';
            }
            $xml .= '</urlset>';

            return $xml;
        };

        $xml = app()->runningUnitTests() ? $build() : Cache::remember('site.sitemap', 600, $build);

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /account',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            'Disallow: /attachments',
            '',
            'Sitemap: '.route('sitemap'),
            '',
        ];

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
