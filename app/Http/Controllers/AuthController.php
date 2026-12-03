<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower($data['email']);
        $key = $email.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => __('ui.flash.too_many', ['seconds' => $seconds]),
            ]);
        }

        if (! Auth::attempt(['email' => $email, 'password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages([
                'email' => __('ui.flash.bad_login'),
            ]);
        }

        $user = $request->user();
        if ($user && $user->isBanned()) {
            Auth::logout();
            $request->session()->regenerateToken();
            throw ValidationException::withMessages([
                'email' => __('ui.flash.banned'),
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user?->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        return redirect()->intended($user && $user->isStaff() ? route('admin.home') : route('account.home'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        if ($request->filled('company_website')) {
            return redirect()->route('login')->with('status', __('ui.flash.registered_quietly'));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'regex:/^[\p{L}\p{N}\s._-]+$/u'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms' => ['accepted'],
        ]);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => Str::lower($data['email']),
            'password' => $data['password'],
            'role' => Role::User,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('account.home')->with('status', __('ui.flash.registered'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
