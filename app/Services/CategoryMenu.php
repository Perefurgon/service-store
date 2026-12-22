<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;

/** Список категорий для меню в шапке. Он нужен на каждой странице, поэтому кэшируется. */
class CategoryMenu
{
    private const KEY = 'menu.categories';

    /** @return array<string, string> slug => название */
    public function items(): array
    {
        return Cache::remember(self::KEY, now()->addHour(),
            fn (): array => Category::orderBy('name')->pluck('name', 'slug')->all());
    }

    public function forget(): void
    {
        Cache::forget(self::KEY);
    }
}
