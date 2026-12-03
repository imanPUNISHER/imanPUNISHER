<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $projects = Portfolio::query()
            ->where('is_published', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(9);

        return view('portfolio.index', compact('projects'));
    }

    public function show(Request $request, Portfolio $portfolio): View
    {
        if (! $portfolio->is_published && ! $request->user()?->isAdmin()) {
            abort(404);
        }

        return view('portfolio.show', compact('portfolio'));
    }
}
