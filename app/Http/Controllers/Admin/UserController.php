<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Пользователи: блокировка и роль администратора. */
class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users', [
            'users' => User::with('roles')->orderBy('id')->paginate(20),
        ]);
    }

    public function toggleEnabled(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Нельзя заблокировать самого себя');
        }
        $user->enabled = ! $user->enabled;
        $user->save();

        return back()->with('success', 'Статус пользователя изменён');
    }

    public function toggleAdmin(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Нельзя изменить собственную роль');
        }
        $user->roles()->toggle(Role::firstOrCreate(['name' => Role::ADMIN]));

        return back()->with('success', 'Роль пользователя изменена');
    }
}
