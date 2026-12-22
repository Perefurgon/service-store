<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Модерация отзывов. */
class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews', [
            'reviews' => Review::with(['service', 'user'])->latest()->orderByDesc('id')->paginate(20),
        ]);
    }

    public function toggle(Review $review): RedirectResponse
    {
        $review->hidden = ! $review->hidden;
        $review->timestamps = false; // скрытие не считается правкой отзыва
        $review->save();

        return back()->with('success', 'Видимость отзыва изменена');
    }
}
