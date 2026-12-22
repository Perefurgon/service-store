<?php

namespace App\Http\Requests;

use App\Models\Review;
use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

/** Проверка отзыва: и нового, и при редактировании. */
class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        $review = $this->route('review');

        // при создании отзыва параметра review в маршруте нет
        return ! $review instanceof Review || $this->user()->can('update', $review);
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'text' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /** При ошибке возвращаем пользователя к форме отзыва, а не к началу страницы. */
    protected function getRedirectUrl(): string
    {
        /** @var Service $service */
        $service = $this->route('service') ?? $this->route('review')->service;

        return route('services.show', $service->slug).'#review-form';
    }
}
