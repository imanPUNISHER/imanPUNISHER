<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->string('role')->toString();
        $q = trim(str_replace(['%', '_'], '', $request->string('q')->toString()));

        $users = User::query()
            ->when(in_array($role, Role::values(), true), fn ($query) => $query->where('role', $role))
            ->when($request->boolean('banned'), fn ($query) => $query->whereNotNull('banned_at'))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%');
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::cases(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'regex:/^[\p{L}\p{N}\s._-]+$/u'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
            'role' => ['required', Rule::enum(Role::class)],
        ]);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => Str::lower($data['email']),
            'password' => $data['password'],
            'role' => $data['role'],
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $audit->log('user.created', $user, ['role' => $user->role->value]);

        return back()->with('status', __('ui.flash.user_created'));
    }

    public function update(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::enum(Role::class)],
        ]);

        $next = Role::from($data['role']);
        $this->guardLastAdmin($user, $next, false);

        $from = $user->role->value;
        if ($from !== $next->value) {
            $user->role = $next;
            $user->save();
            $audit->log('user.updated', $user, ['from' => $from, 'to' => $next->value]);
        }

        return back()->with('status', __('ui.flash.role_updated'));
    }

    public function ban(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'ban_reason' => ['nullable', 'string', 'max:200'],
        ]);

        if ($user->is($request->user())) {
            throw ValidationException::withMessages([
                'role' => __('ui.flash.cannot_ban_self'),
            ]);
        }

        $this->guardLastAdmin($user, null, true);

        $user->forceFill([
            'banned_at' => now(),
            'ban_reason' => $data['ban_reason'] ?? null,
        ])->save();

        DB::table('sessions')->where('user_id', $user->id)->delete();
        $audit->log('user.banned', $user, ['reason' => $user->ban_reason]);

        return back()->with('status', __('ui.flash.user_banned'));
    }

    public function unban(User $user, AuditLogger $audit): RedirectResponse
    {
        $user->forceFill([
            'banned_at' => null,
            'ban_reason' => null,
        ])->save();
        $audit->log('user.unbanned', $user);

        return back()->with('status', __('ui.flash.user_unbanned'));
    }

    public function destroy(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        if ($user->is($request->user())) {
            throw ValidationException::withMessages([
                'role' => __('ui.flash.cannot_delete_self'),
            ]);
        }

        $this->guardLastAdmin($user, null, true);
        $audit->log('user.deleted', $user, ['email' => $user->email, 'role' => $user->role->value]);
        DB::table('sessions')->where('user_id', $user->id)->delete();
        $user->delete();

        return back()->with('status', __('ui.flash.user_deleted'));
    }

    private function guardLastAdmin(User $user, ?Role $nextRole, bool $removing): void
    {
        if ($user->role !== Role::Admin) {
            return;
        }

        $demoting = $nextRole !== null && $nextRole !== Role::Admin;
        if (! $demoting && ! $removing) {
            return;
        }

        $others = User::query()
            ->where('role', Role::Admin->value)
            ->whereKeyNot($user->id)
            ->whereNull('banned_at')
            ->count();

        if ($others === 0) {
            throw ValidationException::withMessages([
                'role' => __('ui.flash.last_admin'),
            ]);
        }
    }
}
