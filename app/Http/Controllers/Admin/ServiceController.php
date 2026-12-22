<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PricingModel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Category;
use App\Models\Service;
use App\Models\Tag;
use App\Services\ScreenshotService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Управление сервисами каталога. */
class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::with('category')->orderBy('name')->orderBy('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Service);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        return $this->save($request, new Service, 'Сервис создан');
    }

    public function edit(Service $service): View
    {
        return $this->form($service->load(['tags', 'screenshots']));
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        return $this->save($request, $service, 'Изменения сохранены');
    }

    /** Laravel сам создаст ScreenshotService через сервис-контейнер. */
    public function destroy(Service $service, ScreenshotService $screenshots): RedirectResponse
    {
        $screenshots->deleteServiceWithFiles($service);

        return redirect()->route('admin.services.index')->with('success', 'Сервис удалён');
    }

    private function form(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'pricingModels' => PricingModel::cases(),
        ]);
    }

    private function save(ServiceRequest $request, Service $service, string $message): RedirectResponse
    {
        DB::transaction(function () use ($request, $service) {
            $service->fill($request->safe()->except('tags'))->save();
            $service->tags()->sync($request->validated('tags', []));
        });

        return redirect()->route('admin.services.edit', $service)->with('success', $message);
    }
}
