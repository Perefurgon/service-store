<?php

namespace App\Http\Requests\Admin;

use App\Enums\PricingModel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Проверка формы сервиса в админке. */
class ServiceRequest extends FormRequest
{
    /** Цену можно ввести и с запятой: 9,99. */
    protected function prepareForValidation(): void
    {
        if (is_string($this->price_from)) {
            $this->merge(['price_from' => str_replace(',', '.', $this->price_from)]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/',
                Rule::unique('services')->ignore($this->route('service'))],
            'short_description' => ['required', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:20000'],
            'website_url' => ['nullable', 'string', 'url:http,https', 'max:500'],
            'logo_url' => ['nullable', 'string', 'url:http,https', 'max:500'],
            'pricing_model' => ['required', Rule::enum(PricingModel::class)],
            'price_from' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'tags' => ['array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }
}
