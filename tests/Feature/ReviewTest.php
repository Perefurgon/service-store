<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $service = Service::factory()->create();

        $this->post("/services/{$service->slug}/reviews", ['rating' => 5, 'text' => 'Отличный сервис'])
            ->assertRedirect('/login');
        $this->assertDatabaseEmpty('reviews');
    }

    public function test_review_is_saved_once_and_changes_rating(): void
    {
        $service = Service::factory()->create();
        Review::factory()->for($service)->create(['rating' => 2]);
        $this->actingAs(User::factory()->create());

        $form = ['rating' => 5, 'text' => 'Отличный сервис, рекомендую'];
        $this->post("/services/{$service->slug}/reviews", $form)->assertSessionHas('success');
        $this->post("/services/{$service->slug}/reviews", $form)->assertSessionHas('error');

        // рейтинг пересчитал ReviewObserver
        $this->assertSame(2, $service->refresh()->reviews_count);
        $this->assertSame(3.5, $service->avg_rating);
        $this->get("/services/{$service->slug}")->assertOk()->assertSee('Ваш отзыв');
    }

    public function test_review_is_validated(): void
    {
        $service = Service::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post("/services/{$service->slug}/reviews", ['rating' => 9, 'text' => 'мало'])
            ->assertSessionHasErrors(['rating', 'text']);
    }

    public function test_only_author_can_edit_review(): void
    {
        $review = Review::factory()->create();
        $form = ['rating' => 1, 'text' => 'Теперь всё сломалось'];

        $this->actingAs(User::factory()->create())->put("/reviews/{$review->id}", $form)->assertForbidden();
        $this->actingAs($review->user)->put("/reviews/{$review->id}", $form)->assertRedirect();

        $this->assertSame(1, $review->refresh()->rating);
    }

    public function test_author_and_admin_can_delete_review(): void
    {
        [$first, $second] = Review::factory()->count(2)->create();

        $this->actingAs(User::factory()->create())->delete("/reviews/{$first->id}")->assertForbidden();
        $this->actingAs($first->user)->delete("/reviews/{$first->id}")->assertRedirect();
        $this->actingAs(User::factory()->admin()->create())->delete("/reviews/{$second->id}")->assertRedirect();

        $this->assertDatabaseEmpty('reviews');
        $this->assertSame(0, $first->service->refresh()->reviews_count);
    }

    public function test_favorites_are_toggled(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();
        $this->actingAs($user);

        $this->post("/services/{$service->slug}/favorite");
        $this->assertTrue($user->favorites()->whereKey($service->id)->exists());
        $this->get('/favorites')->assertOk()->assertSee($service->name);

        $this->post("/services/{$service->slug}/favorite");
        $this->assertDatabaseEmpty('favorites');
    }
}
