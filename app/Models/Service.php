<?php

namespace App\Models;

use App\Enums\PricingModel;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Облачный сервис - главная сущность каталога. */
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    // avg_rating и reviews_count сюда не входят: их считает RatingService
    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description', 'description',
        'website_url', 'logo_url', 'pricing_model', 'price_from',
    ];

    protected $attributes = ['avg_rating' => 0, 'reviews_count' => 0];

    protected function casts(): array
    {
        return [
            'pricing_model' => PricingModel::class,
            'price_from' => 'decimal:2',
            'avg_rating' => 'float',
        ];
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsToMany<Tag, $this> */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->orderBy('name');
    }

    /** @return HasMany<Screenshot, $this> */
    public function screenshots(): HasMany
    {
        return $this->hasMany(Screenshot::class)->orderBy('sort_order')->orderBy('id');
    }

    /** @return HasMany<Review, $this> */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
