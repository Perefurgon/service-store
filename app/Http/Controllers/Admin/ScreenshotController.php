<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ScreenshotRequest;
use App\Models\Screenshot;
use App\Models\Service;
use App\Services\ScreenshotService;
use Illuminate\Http\RedirectResponse;

/** Скриншоты сервиса. */
class ScreenshotController extends Controller
{
    public function __construct(private readonly ScreenshotService $screenshots) {}

    public function store(ScreenshotRequest $request, Service $service): RedirectResponse
    {
        $this->screenshots->add($service, $request->file('file'), $request->validated('caption'));

        return $this->back($service->id)->with('success', 'Скриншот загружен');
    }

    public function destroy(Screenshot $screenshot): RedirectResponse
    {
        $this->screenshots->delete($screenshot);

        return $this->back($screenshot->service_id)->with('success', 'Скриншот удалён');
    }

    private function back(int $serviceId): RedirectResponse
    {
        return redirect()->to(route('admin.services.edit', $serviceId).'#screenshots');
    }
}
