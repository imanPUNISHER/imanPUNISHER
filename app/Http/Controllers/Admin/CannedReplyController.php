<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CannedReply;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CannedReplyController extends Controller
{
    public function index(): View
    {
        return view('admin.canned.index', [
            'replies' => CannedReply::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $reply = CannedReply::query()->create([
            'title' => $data['title'],
            'body' => $data['body'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
        $audit->log('canned.saved', $reply, ['title' => $reply->title]);

        return back()->with('status', __('ui.flash.canned_saved'));
    }

    public function destroy(CannedReply $cannedReply, AuditLogger $audit): RedirectResponse
    {
        $audit->log('canned.deleted', $cannedReply, ['title' => $cannedReply->title]);
        $cannedReply->delete();

        return back()->with('status', __('ui.flash.canned_deleted'));
    }
}
