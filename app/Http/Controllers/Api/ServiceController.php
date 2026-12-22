<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Support\CatalogFilter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** API каталога: те же фильтры, что и на сайте, но ответ в JSON. */
class ServiceController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = CatalogFilter::fromRequest($request)->apply(Service::with(['category', 'tags']));

        return ServiceResource::collection($query->paginate(12)->withQueryString());
    }

    public function show(Service $service): ServiceResource
    {
        return new ServiceResource($service->load(['category', 'tags']));
    }
}
