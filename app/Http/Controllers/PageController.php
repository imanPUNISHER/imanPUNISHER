<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\PlainText;
use Illuminate\View\View;

class PageController extends Controller
{
    public function terms(): View
    {
        return $this->render('terms');
    }

    public function agreement(): View
    {
        return $this->render('agreement');
    }

    private function render(string $slug): View
    {
        $page = Page::query()->where('slug', $slug)->firstOrFail();

        return view('pages.show', [
            'page' => $page,
            'html' => PlainText::toHtml($page->localized('body')),
        ]);
    }
}
