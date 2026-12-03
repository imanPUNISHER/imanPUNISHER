<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Portfolio;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (! auth()->user()->isAdmin()) {
            return redirect()->route('admin.tickets.index');
        }

        return view('admin.dashboard', [
            'stats' => [
                'users' => User::query()->count(),
                'clients' => User::query()->where('role', Role::Client)->whereNull('banned_at')->count(),
                'queue' => Ticket::query()->where('awaiting_staff', true)->count(),
                'open' => Ticket::query()->where('status', '!=', TicketStatus::Closed)->count(),
                'projects' => Portfolio::query()->where('is_published', true)->count(),
            ],
            'recentTickets' => Ticket::query()->with('user')->latest('last_reply_at')->limit(6)->get(),
            'recentAudits' => AuditLog::query()->with('user')->latest()->limit(8)->get(),
        ]);
    }
}
