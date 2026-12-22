<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_are_returned_as_json(): void
    {
        Service::factory()->count(13)->for(Category::factory())->create();
        Service::factory()->create(['name' => 'Notion', 'slug' => 'notion']);

        $this->getJson('/api/services')->assertOk()->assertJsonCount(12, 'data')->assertJsonPath('meta.total', 14);
        $this->getJson('/api/services?q=notion')->assertOk()->assertJsonPath('data.0.slug', 'notion');
        $this->getJson('/api/services/notion')->assertOk()->assertJsonPath('data.pricing_model', 'FREEMIUM');
        $this->getJson('/api/categories')->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_errors_are_json_and_writing_is_not_allowed(): void
    {
        $this->getJson('/api/services/unknown')->assertNotFound()->assertJsonStructure(['message']);
        $this->postJson('/api/services', [])->assertMethodNotAllowed();
    }
}
