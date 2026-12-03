<?php

namespace App\Http\Middleware;

use App\Models\Ticket;
use App\Models\User;
use App\Services\SiteSettings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareSiteContext
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $site = app(SiteSettings::class)->all();
            $clientCount = User::clientCount();
            $user = $request->user();
            $staffQueue = $user && $user->isStaff()
                ? Ticket::query()->where('awaiting_staff', true)->count()
                : 0;
            $userQueue = $user && ! $user->isStaff()
                ? Ticket::query()->where('user_id', $user->id)->where('awaiting_user', true)->count()
                : 0;
        } catch (\Throwable) {
            $site = app(SiteSettings::class)->all();
            $clientCount = 0;
            $staffQueue = 0;
            $userQueue = 0;
        }

        View::share('site', $site);
        View::share('clientCount', $clientCount);
        View::share('staffQueue', $staffQueue);
        View::share('userQueue', $userQueue);

        return $next($request);
    }
}
