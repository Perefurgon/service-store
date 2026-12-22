<?php

namespace App\Providers;

use App\Services\CategoryMenu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** Регистрация в сервис-контейнере: один объект CategoryMenu на запрос. */
    public function register(): void
    {
        $this->app->singleton(CategoryMenu::class);
    }

    public function boot(): void
    {
        // Вне production проблема N+1 (ленивая загрузка в цикле) сразу даёт ошибку
        Model::preventLazyLoading(! $this->app->isProduction());

        Paginator::defaultView('partials.pagination');

        // Данные, которые нужны базовому макету на каждой странице
        View::composer('layouts.main', function ($view) {
            $theme = request()->cookie('theme');
            $view->with([
                'theme' => in_array($theme, ['light', 'dark'], true) ? $theme : null,
                'menuCategories' => $this->app->make(CategoryMenu::class)->items(),
            ]);
        });
    }
}
