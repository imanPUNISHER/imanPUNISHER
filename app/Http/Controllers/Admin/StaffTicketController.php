<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\CannedReply;
use App\Models\Ticket;
use App\Models\User;
use App\Services\AuditLogger;
use App\Support\StoredFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StaffTicketController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim(str_replace(['%', '_'], '', $request->string('q')->toString()));
        $status = $request->string('status')->toString();
        $priority = $request->string('priority')->toString();
        $category = $request->string('category')->toString();

        $tickets = Ticket::query()
            ->with(['user', 'assignee'])
            ->withCount('messages')
            ->when(in_array($status, TicketStatus::values(), true), fn ($query) => $query->where('status', $status))
            ->when(in_array($priority, TicketPriority::values(), true), fn ($query) => $query->where('priority', $priority))
            ->when(in_array($category, TicketCategory::values(), true), fn ($query) => $query->where('category', $category))
            ->when($request->boolean('queue'), fn ($query) => $query->where('awaiting_staff', true))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('subject', 'like', '%'.$q.'%')
                        ->orWhere('number', 'like', '%'.$q.'%')
                        ->orWhereHas('user', function ($users) use ($q) {
                            $users->where('name', 'like', '%'.$q.'%')
                                ->orWhere('email', 'like', '%'.$q.'%');
                        });
                });
            })
            ->orderByDesc('awaiting_staff')
            ->orderByDesc('last_reply_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.tickets.index', [
            'tickets' => $tickets,
            'statuses' => TicketStatus::cases(),
            'priorities' => TicketPriority::cases(),
            'categories' => TicketCategory::cases(),
        ]);
    }

    public function show(Ticket $ticket): View
    {
        $messages = $ticket->messages()->with(['user', 'attachments'])->orderBy('id')->get();

        return view('admin.tickets.show', [
            'ticket' => $ticket->load(['user', 'assignee']),
            'messages' => $messages,
            'staff' => User::query()->whereIn('role', [Role::Admin->value, Role::Support->value])->orderBy('name')->get(),
            'canned' => CannedReply::query()->orderBy('sort_order')->orderBy('id')->get(),
            'statuses' => TicketStatus::cases(),
            'priorities' => TicketPriority::cases(),
        ]);
    }

    public function reply(Request $request, Ticket $ticket, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'is_internal' => ['nullable', 'boolean'],
            'attachments' => ['nullable', 'array', 'max:3'],
            'attachments.*' => ['file', 'max:2048', 'mimes:jpg,jpeg,png,webp,pdf'],
        ]);

        $internal = $request->boolean('is_internal');

        DB::transaction(function () use ($request, $ticket, $data, $internal, $audit): void {
            $message = $ticket->messages()->create([
                'user_id' => $request->user()->id,
                'body' => trim($data['body']),
                'is_internal' => $internal,
            ]);

            foreach (is_array($request->file('attachments', [])) ? $request->file('attachments', []) : [] as $file) {
                if ($file instanceof UploadedFile) {
                    StoredFile::keep($message, $file);
                }
            }

            if ($internal) {
                $ticket->forceFill(['last_reply_at' => now()])->save();
            } else {
                $ticket->forceFill([
                    'awaiting_staff' => false,
                    'awaiting_user' => true,
                    'last_reply_at' => now(),
                    'status' => TicketStatus::Answered,
                    'closed_at' => null,
                ])->save();
            }

            $audit->log('ticket.replied', $ticket, [
                'number' => $ticket->number,
                'internal' => $internal,
            ]);
        });

        return back()->with('status', $internal ? __('ui.flash.internal_saved') : __('ui.flash.reply_sent'));
    }

    public function update(Request $request, Ticket $ticket, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(TicketStatus::class)],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $assigneeId = $data['assignee_id'] ?? null;
        if ($assigneeId) {
            $assignee = User::query()->find($assigneeId);
            if (! $assignee || ! $assignee->isStaff()) {
                throw ValidationException::withMessages([
                    'assignee_id' => __('ui.flash.assignee_staff'),
                ]);
            }
        }

        $status = TicketStatus::from($data['status']);
        $ticket->status = $status;
        $ticket->priority = TicketPriority::from($data['priority']);
        $ticket->assignee_id = $assigneeId;

        if ($status === TicketStatus::Closed) {
            $ticket->closed_at = $ticket->closed_at ?? now();
            $ticket->awaiting_staff = false;
            $ticket->awaiting_user = false;
        } else {
            $ticket->closed_at = null;
            if ($status === TicketStatus::Answered) {
                $ticket->awaiting_staff = false;
                $ticket->awaiting_user = true;
            } else {
                $ticket->awaiting_staff = true;
                $ticket->awaiting_user = false;
            }
        }

        $ticket->save();
        $audit->log('ticket.updated', $ticket, [
            'number' => $ticket->number,
            'status' => $status->value,
            'priority' => $ticket->priority->value,
        ]);

        return back()->with('status', __('ui.flash.ticket_status_saved'));
    }
}
