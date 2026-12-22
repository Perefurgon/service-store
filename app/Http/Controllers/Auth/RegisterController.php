<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Регистрация нового пользователя. */
class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        // Транзакция: пользователь без роли в базе не останется
        DB::transaction(function () use ($request) {
            $user = User::create($request->safe()->only(['username', 'email', 'password']));
            $user->roles()->attach(Role::firstOrCreate(['name' => Role::USER]));
        });

        return redirect()->route('login')->with('success', 'Регистрация прошла успешно. Теперь войдите.');
    }
}
