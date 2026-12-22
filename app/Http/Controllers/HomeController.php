<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\View\View;

/** Главная страница. */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'servicesCount' => Service::count(),
            'categories' => Category::withCount('services')->orderBy('name')->get(),
            'topRated' => Service::with('category')->where('reviews_count', '>', 0)
                ->orderByDesc('avg_rating')->orderByDesc('reviews_count')->orderBy('id')->limit(6)->get(),
            'newest' => Service::with('category')->latest()->orderByDesc('id')->limit(6)->get(),
        ]);
    }
}
