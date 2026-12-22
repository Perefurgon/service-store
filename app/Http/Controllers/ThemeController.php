<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Переключение темы без JavaScript: сохраняет выбор в cookie на год. */
class ThemeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $theme = $request->input('theme') === 'dark' ? 'dark' : 'light';

        return back()->withCookie(cookie('theme', $theme, 60 * 24 * 365, httpOnly: false));
    }
}
