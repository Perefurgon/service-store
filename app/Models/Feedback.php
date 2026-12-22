<?php

namespace App\Models;

use App\Enums\FeedbackStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Обращение из формы обратной связи. */
class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = ['name', 'email', 'subject', 'message'];

    protected $attributes = ['status' => 'NEW'];

    protected function casts(): array
    {
        return ['status' => FeedbackStatus::class];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
