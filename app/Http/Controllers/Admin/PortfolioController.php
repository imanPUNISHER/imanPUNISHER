<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $projects = Portfolio::query()->orderBy('sort_order')->orderByDesc('id')->paginate(20);

        return view('admin.portfolio.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.portfolio.form', ['portfolio' => new Portfolio]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $portfolio = new Portfolio($this->validated($request));
        $portfolio->slug = Portfolio::uniqueSlug($portfolio->title, $request->input('slug'));
        if ($request->hasFile('cover')) {
            $portfolio->cover_path = $request->file('cover')->store('portfolios', 'public');
        }
        $portfolio->save();
        $audit->log('portfolio.saved', $portfolio, ['slug' => $portfolio->slug]);

        return redirect()->route('admin.portfolio.index')->with('status', __('ui.flash.project_saved'));
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolio.form', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio, AuditLogger $audit): RedirectResponse
    {
        $previous = $portfolio->cover_path;
        $portfolio->fill($this->validated($request));
        $portfolio->slug = Portfolio::uniqueSlug($portfolio->title, $request->input('slug'), $portfolio->id);
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('portfolios', 'public');
            if (! is_string($path)) {
                abort(500, __('ui.flash.cover_failed'));
            }
            $portfolio->cover_path = $path;
        }
        $portfolio->save();

        if (is_string($previous) && $previous !== '' && $previous !== $portfolio->cover_path) {
            Storage::disk('public')->delete($previous);
        }

        $audit->log('portfolio.saved', $portfolio, ['slug' => $portfolio->slug]);

        return redirect()->route('admin.portfolio.index')->with('status', __('ui.flash.project_updated'));
    }

    public function destroy(Portfolio $portfolio, AuditLogger $audit): RedirectResponse
    {
        $audit->log('portfolio.deleted', $portfolio, ['slug' => $portfolio->slug]);
        $portfolio->delete();

        return back()->with('status', __('ui.flash.project_deleted'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:160', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'description' => ['required', 'string', 'max:5000'],
            'client_name' => ['required', 'string', 'max:120'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'technologies' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'completed_on' => ['nullable', 'date'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'title_en' => ['nullable', 'string', 'max:160'],
            'excerpt_en' => ['nullable', 'string', 'max:300'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'client_name_en' => ['nullable', 'string', 'max:120'],
        ]);

        return [
            'title' => $data['title'],
            'title_en' => $data['title_en'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'excerpt_en' => $data['excerpt_en'] ?? null,
            'description' => $data['description'],
            'description_en' => $data['description_en'] ?? null,
            'client_name' => $data['client_name'],
            'client_name_en' => $data['client_name_en'] ?? null,
            'project_url' => $data['project_url'] ?? null,
            'technologies' => collect(explode(',', (string) ($data['technologies'] ?? '')))
                ->map(fn ($item) => trim($item))
                ->filter()
                ->unique()
                ->take(12)
                ->values()
                ->all(),
            'sort_order' => $data['sort_order'] ?? 0,
            'completed_on' => $data['completed_on'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
