<?php

namespace App\Support;

use App\Enums\PricingModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/** Фильтры каталога из адресной строки. Неизвестные значения игнорируются. */
final readonly class CatalogFilter
{
    public function __construct(
        public ?string $q = null,
        public ?string $category = null,
        public ?string $tag = null,
        public ?PricingModel $pricing = null,
        public string $sort = 'name',
    ) {}

    /** @param string|null $category slug категории, если открыта страница категории */
    public static function fromRequest(Request $request, ?string $category = null): self
    {
        // защита от адресов вида ?q[]=1: берём только строки
        $get = function (string $key) use ($request): ?string {
            $value = $request->query($key);

            return is_string($value) && trim($value) !== '' ? trim($value) : null;
        };

        return new self(
            q: $get('q'),
            category: $category ?? $get('category'),
            tag: $get('tag'),
            pricing: PricingModel::tryFrom($get('pricing') ?? ''),
            sort: in_array($get('sort'), ['rating', 'new'], true) ? $get('sort') : 'name',
        );
    }

    public function isActive(): bool
    {
        return $this->q !== null || $this->category !== null || $this->tag !== null || $this->pricing !== null;
    }

    /** Добавляет к запросу Eloquent условия и сортировку. */
    public function apply(Builder $query): Builder
    {
        return $query
            ->when($this->q, function (Builder $query, string $q) {
                // экранируем % и _, чтобы они искались как обычные символы
                $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q).'%';
                $query->where(fn (Builder $w) => $w
                    ->whereRaw("name LIKE ? ESCAPE '!'", [$like])
                    ->orWhereRaw("short_description LIKE ? ESCAPE '!'", [$like]));
            })
            ->when($this->category, fn (Builder $query, string $slug) => $query
                ->whereHas('category', fn (Builder $c) => $c->where('slug', $slug)))
            ->when($this->tag, fn (Builder $query, string $slug) => $query
                ->whereHas('tags', fn (Builder $t) => $t->where('slug', $slug)))
            ->when($this->pricing, fn (Builder $query, PricingModel $pricing) => $query
                ->where('pricing_model', $pricing))
            ->when($this->sort === 'rating', fn (Builder $query) => $query
                ->orderByDesc('avg_rating')->orderByDesc('reviews_count'))
            ->when($this->sort === 'new', fn (Builder $query) => $query->orderByDesc('created_at'))
            ->orderBy('name')
            ->orderBy('id');
    }
}
