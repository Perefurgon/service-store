<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Проверка личных данных в профиле. */
class ProfileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'display_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($this->user())],
        ];
    }
}
