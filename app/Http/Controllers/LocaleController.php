<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, ['fa', 'en'], true), 404);

        $target = $request->headers->get('referer');
        $base = rtrim(url('/'), '/');
        $safe = is_string($target) && ($target === $base || str_starts_with($target, $base.'/'))
            ? $target
            : route('home');

        return redirect()
            ->to($safe)
            ->withCookie(cookie('locale', $locale, 60 * 24 * 400))
            ->withCookie(cookie('locale_manual', '1', 60 * 24 * 400));
    }
}
