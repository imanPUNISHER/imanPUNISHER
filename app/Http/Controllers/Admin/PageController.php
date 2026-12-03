<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::query()->orderBy('id')->get(),
        ]);
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:20000'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'title_en' => ['nullable', 'string', 'max:160'],
            'body_en' => ['nullable', 'string', 'max:20000'],
            'meta_title_en' => ['nullable', 'string', 'max:160'],
            'meta_description_en' => ['nullable', 'string', 'max:300'],
        ]);

        $page->fill($data);
        $page->updated_by = $request->user()->id;
        $page->save();
        $audit->log('page.updated', $page, ['slug' => $page->slug]);

        return back()->with('status', __('ui.flash.page_saved'));
    }
}
