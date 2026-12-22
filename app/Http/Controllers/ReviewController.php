<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/** Отзывы: добавить, изменить и удалить свой. Права проверяет ReviewPolicy. */
class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Service $service): RedirectResponse
    {
        if ($request->user()->reviews()->whereBelongsTo($service)->exists()) {
            return $this->back($service)
                ->with('error', 'Вы уже оставили отзыв об этом сервисе. Его можно отредактировать.');
        }

        $review = new Review($request->validated());
        $review->service()->associate($service);
        $review->user()->associate($request->user());
        $review->save();

        return $this->back($service)->with('success', 'Спасибо! Отзыв опубликован.');
    }

    public function update(ReviewRequest $request, Review $review): RedirectResponse
    {
        $review->update($request->validated());

        return $this->back($review->service)->with('success', 'Отзыв обновлён');
    }

    public function destroy(Review $review): RedirectResponse
    {
        Gate::authorize('delete', $review);
        $service = $review->service;
        $review->delete();

        return $this->back($service)->with('success', 'Отзыв удалён');
    }

    private function back(Service $service): RedirectResponse
    {
        return redirect()->to(route('services.show', $service->slug).'#reviews');
    }
}
