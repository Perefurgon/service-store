<?php

namespace App\Services;

use App\Models\Screenshot;
use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Загрузка и удаление скриншотов. Файлы лежат на диске uploads (каталог public/uploads). */
class ScreenshotService
{
    private const DIR = 'screenshots';

    public function add(Service $service, UploadedFile $file, ?string $caption): Screenshot
    {
        return $service->screenshots()->create([
            'file_path' => $file->store(self::DIR, 'uploads'), // имя файла генерируется случайно
            'caption' => $caption,
            'sort_order' => (int) $service->screenshots()->max('sort_order') + 1,
        ]);
    }

    public function delete(Screenshot $screenshot): void
    {
        $screenshot->delete();
        $this->deleteFile($screenshot->file_path);
    }

    /** Удаляет сервис; записи о скриншотах уйдут каскадно, а файлы удаляем сами. */
    public function deleteServiceWithFiles(Service $service): void
    {
        $paths = $service->screenshots()->pluck('file_path');
        $service->delete();
        $paths->each(fn (string $path) => $this->deleteFile($path));
    }

    private function deleteFile(string $path): void
    {
        // демо-картинки (uploads/demo) входят в репозиторий, их не трогаем
        if (str_starts_with($path, self::DIR.'/')) {
            Storage::disk('uploads')->delete($path);
        }
    }
}
