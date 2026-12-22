<?php

namespace App\Services;

use App\Models\Review;
use App\Models\Service;

/** Считает средний рейтинг и количество видимых отзывов сервиса. */
class RatingService
{
    public function recalculate(int $serviceId): void
    {
        $visible = Review::visible()->where('service_id', $serviceId);

        // toBase(): обновляем только эти два поля, не меняя updated_at сервиса
        Service::whereKey($serviceId)->toBase()->update([
            'reviews_count' => $visible->count(),
            'avg_rating' => round((float) $visible->avg('rating'), 2),
        ]);
    }
}
