<?php

namespace App\Observers;

use App\Services\CategoryMenu;

/** Сбрасывает кэш меню категорий, когда категорию изменили в админке. */
class CategoryObserver
{
    public function __construct(private readonly CategoryMenu $menu) {}

    public function saved(): void
    {
        $this->menu->forget();
    }

    public function deleted(): void
    {
        $this->menu->forget();
    }
}
