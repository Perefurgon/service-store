<?php

namespace App\Models;

use App\Observers\ReviewObserver;
use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Отзыв о сервисе. После любого изменения ReviewObserver пересчитывает рейтинг. */
#[ObservedBy(ReviewObserver::class)]
class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    protected $fillable = ['rating', 'text'];

    protected $attributes = ['hidden' => false];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'hidden' => 'boolean',
        ];
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Только отзывы, которые не скрыты модератором: Review::visible(). */
    public function scopeVisible(Builder $query): void
    {
        $query->where('hidden', false);
    }

    public function wasEdited(): bool
    {
        return $this->updated_at->gt($this->created_at);
    }
}
