<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_open(): void
    {
        foreach (['/', '/services', '/about', '/faq', '/privacy', '/feedback', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_unknown_pages_return_404(): void
    {
        foreach (['/no-such-page', '/services/no-such-service', '/categories/no-such-category'] as $url) {
            $this->get($url)->assertNotFound()->assertSee('Страница не найдена');
        }
    }

    public function test_list_is_split_into_pages(): void
    {
        Service::factory()->count(15)->for(Category::factory())->create();

        $this->get('/services')->assertViewHas('services', fn ($page) => $page->count() === 12 && $page->total() === 15);
        $this->get('/services?page=2')->assertViewHas('services', fn ($page) => $page->count() === 3);
    }

    public function test_search_and_filters(): void
    {
        $notion = Service::factory()->create(['name' => 'Notion', 'pricing_model' => 'FREEMIUM']);
        Service::factory()->create(['name' => 'Trello', 'pricing_model' => 'PAID']);
        $notion->tags()->attach(Tag::factory()->create(['slug' => 'api']));

        foreach (['q=noti', 'tag=api', 'pricing=FREEMIUM', 'category='.$notion->category->slug] as $query) {
            $this->get('/services?'.$query)
                ->assertViewHas('services', fn ($page) => $page->pluck('name')->all() === ['Notion']);
        }
        // знак % ищется как обычный символ, а не как «любой текст»
        $this->get('/services?q=%25')->assertViewHas('services', fn ($page) => $page->isEmpty());
    }

    public function test_category_page_shows_only_its_services(): void
    {
        $service = Service::factory()->create();
        Service::factory()->create();

        $this->get('/categories/'.$service->category->slug)
            ->assertOk()
            ->assertViewHas('services', fn ($page) => $page->pluck('id')->all() === [$service->id]);
    }

    public function test_service_page_escapes_html(): void
    {
        $service = Service::factory()->create(['description' => '<script>alert(1)</script>']);

        $this->get('/services/'.$service->slug)
            ->assertOk()
            ->assertSee('<script>alert(1)</script>')            // экранированный текст
            ->assertDontSee('<script>alert(1)</script>', false); // настоящего тега нет
    }

    public function test_theme_is_saved_in_cookie(): void
    {
        $this->post('/theme', ['theme' => 'dark'])->assertRedirect()->assertPlainCookie('theme', 'dark');
        $this->withUnencryptedCookie('theme', 'dark')->get('/')->assertSee('data-theme="dark"', false);
    }

    public function test_demo_data_is_loaded(): void
    {
        $this->seed();

        $this->assertDatabaseCount('services', 38);
        $this->assertDatabaseCount('reviews', 100);
        $this->get('/')->assertOk()->assertSee('CRM и продажи');
        $this->get('/services/notion')->assertOk()->assertSee('uploads/demo/notion-1.png');
        $this->post('/login', ['username' => 'admin', 'password' => 'admin']);
        $this->assertAuthenticated();
    }
}
