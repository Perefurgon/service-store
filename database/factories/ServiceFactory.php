<?php

namespace Database\Factories;

use App\Enums\PricingModel;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Service> */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->unique()->lexify('Сервис ??????'),
            'slug' => fake()->unique()->lexify('service-??????'),
            'short_description' => 'Описание тестового сервиса',
            'pricing_model' => PricingModel::Freemium,
        ];
    }
}
