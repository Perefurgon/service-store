<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Проверка загружаемого скриншота. Тип определяется по содержимому файла, а не по имени. */
class ScreenshotRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // до 5 МБ
            'caption' => ['nullable', 'string', 'max:200'],
        ];
    }
}
