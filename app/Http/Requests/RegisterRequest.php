<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Проверка формы регистрации. Логин и пароль могут совпадать: это учебный проект. */
class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9_.-]+$/', 'unique:users'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            // confirmed: значение должно совпасть с полем password_confirmation
            'password' => ['required', 'string', 'min:3', 'max:72', 'confirmed'],
        ];
    }
}
