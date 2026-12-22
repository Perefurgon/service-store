<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Review;
use App\Models\Service;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = ['', '/services', '/services/create', '/categories', '/tags', '/reviews', '/feedback', '/users'];

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        return $admin;
    }

    public function test_only_admin_can_open_admin_pages(): void
    {
        foreach (self::PAGES as $page) {
            $this->get('/admin'.$page)->assertRedirect('/login');
        }
        $this->actingAs(User::factory()->create());
        foreach (self::PAGES as $page) {
            $this->get('/admin'.$page)->assertForbidden();
        }
        $this->seed();
        $this->actingAsAdmin();
        foreach (self::PAGES as $page) {
            $this->get('/admin'.$page)->assertOk();
        }
    }

    public function test_service_can_be_created_updated_and_deleted(): void
    {
        $this->actingAsAdmin();
        $form = [
            'name' => 'Miro', 'slug' => 'miro', 'short_description' => 'Онлайн-доска', 'pricing_model' => 'PAID',
            'price_from' => '9,99', 'category_id' => Category::factory()->create()->id,
            'tags' => [Tag::factory()->create()->id],
        ];

        $this->post('/admin/services', $form)->assertSessionHasNoErrors();
        $service = Service::firstWhere('slug', 'miro');
        $this->assertSame('9.99', $service->price_from);
        $this->assertCount(1, $service->tags);
        $this->get("/admin/services/{$service->id}/edit")->assertOk();

        // без отмеченных тегов связь очищается
        unset($form['tags']);
        $this->put("/admin/services/{$service->id}", ['name' => 'Miro 2'] + $form)->assertSessionHasNoErrors();
        $this->assertSame('Miro 2', $service->refresh()->name);
        $this->assertCount(0, $service->tags);

        $this->delete("/admin/services/{$service->id}")->assertRedirect('/admin/services');
        $this->assertModelMissing($service);
    }

    public function test_service_form_is_validated(): void
    {
        $this->actingAsAdmin();

        $this->post('/admin/services', [
            'name' => '', 'slug' => 'Плохой адрес', 'website_url' => 'javascript:alert(1)',
            'pricing_model' => 'WRONG', 'price_from' => '-1', 'category_id' => 999,
        ])->assertSessionHasErrors([
            'name', 'slug', 'short_description', 'website_url', 'pricing_model', 'price_from', 'category_id',
        ]);
    }

    public function test_category_with_services_cannot_be_deleted(): void
    {
        $this->actingAsAdmin();
        $service = Service::factory()->create();
        $empty = Category::factory()->create();

        $this->delete("/admin/categories/{$service->category_id}")->assertSessionHas('error');
        $this->delete("/admin/categories/{$empty->id}")->assertSessionHas('success');

        $this->assertModelExists($service->category);
        $this->assertModelMissing($empty);
    }

    public function test_new_category_appears_in_cached_menu(): void
    {
        $this->actingAsAdmin();
        $this->get('/about')->assertDontSee('Бухгалтерия'); // меню попало в кэш

        $this->post('/admin/categories', ['name' => 'Бухгалтерия', 'slug' => 'accounting'])->assertSessionHasNoErrors();

        $this->get('/about')->assertSee('Бухгалтерия'); // CategoryObserver сбросил кэш
    }

    public function test_tags_can_be_managed(): void
    {
        $this->actingAsAdmin();

        $this->post('/admin/tags', ['name' => 'Новый', 'slug' => 'new'])->assertSessionHasNoErrors();
        $tag = Tag::firstWhere('slug', 'new');
        $this->get("/admin/tags/{$tag->id}/edit")->assertOk();
        // прежний slug у самого себя не считается занятым
        $this->put("/admin/tags/{$tag->id}", ['name' => 'Другой', 'slug' => 'new'])->assertSessionHasNoErrors();
        $this->assertSame('Другой', $tag->refresh()->name);
        $this->delete("/admin/tags/{$tag->id}");
        $this->assertModelMissing($tag);
    }

    public function test_screenshot_is_uploaded_and_deleted(): void
    {
        Storage::fake('uploads');
        $this->actingAsAdmin();
        $service = Service::factory()->create();

        $this->post("/admin/services/{$service->id}/screenshots", ['file' => UploadedFile::fake()->create('virus.php', 1)])
            ->assertSessionHasErrors('file');
        $this->post("/admin/services/{$service->id}/screenshots", [
            'file' => UploadedFile::fake()->image('screen.png'), 'caption' => 'Главный экран',
        ])->assertSessionHasNoErrors();

        $shot = $service->screenshots()->sole();
        Storage::disk('uploads')->assertExists($shot->file_path);

        $this->delete("/admin/screenshots/{$shot->id}");
        Storage::disk('uploads')->assertMissing($shot->file_path);
        $this->assertModelMissing($shot);
    }

    public function test_hidden_review_is_not_shown_or_counted(): void
    {
        $this->actingAsAdmin();
        $review = Review::factory()->create(['text' => 'Текст для модерации']);
        $url = '/services/'.$review->service->slug;
        $this->get($url)->assertSee('Текст для модерации');

        $this->patch("/admin/reviews/{$review->id}/visibility");

        $this->get($url)->assertDontSee('Текст для модерации');
        $this->assertSame(0, $review->service->refresh()->reviews_count);
    }

    public function test_feedback_status_can_be_changed(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $this->patch('/admin/feedback/1', ['status' => 'DONE'])->assertSessionHas('success');
        $this->patch('/admin/feedback/1', ['status' => 'WRONG'])->assertSessionHasErrors('status');

        $this->assertDatabaseHas('feedback', ['id' => 1, 'status' => 'DONE']);
        $this->get('/admin/feedback?status=DONE')->assertOk()->assertSee('Предложение сервиса');
    }

    public function test_admin_manages_users_but_not_self(): void
    {
        $admin = $this->actingAsAdmin();
        $user = User::factory()->create();

        $this->patch("/admin/users/{$user->id}/enabled");
        $this->patch("/admin/users/{$user->id}/admin");
        $user = $user->fresh();
        $this->assertFalse($user->enabled);
        $this->assertTrue($user->isAdmin());

        $this->patch("/admin/users/{$admin->id}/enabled")->assertSessionHas('error');
        $this->patch("/admin/users/{$admin->id}/admin")->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->isAdmin());
    }
}
