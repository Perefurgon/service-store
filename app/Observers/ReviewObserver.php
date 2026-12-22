<?php

namespace App\Observers;

use App\Models\Review;
use App\Services\RatingService;

/**
 * Паттерн «Наблюдатель»: контроллеры только сохраняют и удаляют отзывы,
 * а рейтинг сервиса пересчитывается здесь.
 */
class ReviewObserver
{
    public function __construct(private readonly RatingService $ratings) {}

    /** Срабатывает и при создании, и при изменении отзыва. */
    public function saved(Review $review): void
    {
        $this->ratings->recalculate($review->service_id);
    }

    public function deleted(Review $review): void
    {
        $this->ratings->recalculate($review->service_id);
    }
}
