<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Избранные сервисы пользователя. */
class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        return view('profile.favorites', [
            'services' => $request->user()->favorites()->with('category')
                ->orderByPivot('created_at', 'desc')->orderBy('services.id')->paginate(12),
        ]);
    }

    public function toggle(Request $request, Service $service): RedirectResponse
    {
        $changes = $request->user()->favorites()->toggle($service);

        return redirect()->route('services.show', $service->slug)->with('success',
            $changes['attached'] ? 'Сервис добавлен в избранное' : 'Сервис убран из избранного');
    }
}
