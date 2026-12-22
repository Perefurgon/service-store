<?php

namespace App\Http\Controllers;

use App\Enums\PricingModel;
use App\Models\Category;
use App\Models\Service;
use App\Models\Tag;
use App\Support\CatalogFilter;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Каталог: список с фильтрами, страница категории и страница сервиса. */
class CatalogController extends Controller
{
    private const PER_PAGE = 12;

    private const REVIEWS_PER_PAGE = 5;

    public function index(Request $request): View
    {
        return $this->list($request);
    }

    public function category(Request $request, Category $category): View
    {
        return $this->list($request, $category);
    }

    public function show(Request $request, Service $service): View
    {
        $service->load(['category', 'tags', 'screenshots']);
        $user = $request->user();

        return view('services.show', [
            'service' => $service,
            'reviews' => $service->reviews()->visible()->with('user')->latest()->orderByDesc('id')
                ->paginate(self::REVIEWS_PER_PAGE, pageName: 'reviewPage')->fragment('reviews'),
            'ownReview' => $user?->reviews()->whereBelongsTo($service)->first(),
            'isFavorite' => (bool) $user?->favorites()->whereKey($service->id)->exists(),
        ]);
    }

    private function list(Request $request, ?Category $category = null): View
    {
        $filter = CatalogFilter::fromRequest($request, $category?->slug);

        return view('services.index', [
            'filter' => $filter,
            'category' => $category,
            // with('category') загружает категории одним запросом (нет проблемы N+1)
            'services' => $filter->apply(Service::with('category'))->paginate(self::PER_PAGE)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'pricingModels' => PricingModel::cases(),
        ]);
    }
}
