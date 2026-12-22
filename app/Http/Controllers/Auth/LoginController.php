<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** Вход и выход. Аутентификация хранится в сессии. */
class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // enabled: заблокированный пользователь войти не сможет
        if (! Auth::attempt([...$credentials, 'enabled' => true], $request->boolean('remember'))) {
            return back()->withInput($request->only('username'))
                ->with('error', 'Неверный логин или пароль, либо аккаунт заблокирован.');
        }

        // Новый идентификатор сессии защищает от её фиксации
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
