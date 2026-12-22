<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

/** Права на отзывы: изменить может только автор, удалить - автор или администратор. */
class ReviewPolicy
{
    public function update(User $user, Review $review): bool
    {
        return $review->user_id === $user->id;
    }

    public function delete(User $user, Review $review): bool
    {
        return $review->user_id === $user->id || $user->isAdmin();
    }
}
