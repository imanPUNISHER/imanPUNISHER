<?php

namespace App\Http\Controllers;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Services\AuditLogger;
use App\Support\StoredFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = Ticket::query()
            ->where('user_id', $request->user()->id)
            ->latest('last_reply_at')
            ->paginate(12);

        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        return view('tickets.create', [
            'categories' => TicketCategory::cases(),
            'priorities' => TicketPriority::cases(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        if ($request->filled('company_website')) {
            return redirect()->route('tickets.index')->with('status', __('ui.flash.request_saved'));
        }

        $data = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'category' => ['required', Rule::enum(TicketCategory::class)],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
            'body' => ['required', 'string', 'max:5000'],
            'attachments' => ['nullable', 'array', 'max:3'],
            'attachments.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf'],
        ]);

        $ticket = DB::transaction(function () use ($request, $data, $audit) {
            $ticket = Ticket::openFor($request->user(), $data);
            $message = $ticket->messages()->create([
                'user_id' => $request->user()->id,
                'body' => trim($data['body']),
                'is_internal' => false,
            ]);
            $this->storeFiles($message, $request->file('attachments', []));
            $audit->log('ticket.created', $ticket, ['number' => $ticket->number]);

            return $ticket;
        });

        return redirect()->route('tickets.show', $ticket)->with('status', __('ui.flash.ticket_created', ['number' => $ticket->number]));
    }

    public function show(Request $request, Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        if ($ticket->user_id === $request->user()->id && $ticket->awaiting_user) {
            $ticket->forceFill(['awaiting_user' => false])->save();
        }

        $messages = $ticket->messages()
            ->with(['user', 'attachments'])
            ->when(! $request->user()->isStaff(), fn ($query) => $query->where('is_internal', false))
            ->orderBy('id')
            ->get();

        return view('tickets.show', compact('ticket', 'messages'));
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('reply', $ticket);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'attachments' => ['nullable', 'array', 'max:3'],
            'attachments.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf'],
        ]);

        DB::transaction(function () use ($request, $ticket, $data): void {
            $message = $ticket->messages()->create([
                'user_id' => $request->user()->id,
                'body' => trim($data['body']),
                'is_internal' => false,
            ]);
            $this->storeFiles($message, $request->file('attachments', []));
            $ticket->forceFill([
                'awaiting_staff' => true,
                'awaiting_user' => false,
                'last_reply_at' => now(),
                'status' => TicketStatus::Open,
                'closed_at' => null,
            ])->save();
        });

        return back()->with('status', __('ui.flash.reply_saved'));
    }

    public function close(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('close', $ticket);
        $ticket->forceFill([
            'status' => TicketStatus::Closed,
            'closed_at' => now(),
            'awaiting_staff' => false,
            'awaiting_user' => false,
        ])->save();

        return back()->with('status', __('ui.flash.ticket_closed'));
    }

    public function reopen(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('reopen', $ticket);
        $ticket->forceFill([
            'status' => TicketStatus::Open,
            'closed_at' => null,
            'awaiting_staff' => true,
            'awaiting_user' => false,
            'last_reply_at' => now(),
        ])->save();

        return back()->with('status', __('ui.flash.ticket_reopened'));
    }

    private function storeFiles(TicketMessage $message, mixed $files): void
    {
        foreach (is_array($files) ? $files : [] as $file) {
            if ($file instanceof UploadedFile) {
                StoredFile::keep($message, $file);
            }
        }
    }
}
