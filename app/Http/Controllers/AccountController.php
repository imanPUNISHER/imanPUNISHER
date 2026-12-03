<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function home(Request $request): View
    {
        $user = $request->user();
        $tickets = Ticket::query()
            ->where('user_id', $user->id)
            ->latest('last_reply_at')
            ->limit(5)
            ->get();

        return view('account.home', [
            'tickets' => $tickets,
            'openCount' => Ticket::query()
                ->where('user_id', $user->id)
                ->where('status', '!=', TicketStatus::Closed->value)
                ->count(),
        ]);
    }

    public function edit(Request $request): View
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'regex:/^[\p{L}\p{N}\s._-]+$/u'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->name = $data['name'];
        $user->email = Str::lower($data['email']);
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return back()->with('status', __('ui.flash.profile_saved'));
    }
}
