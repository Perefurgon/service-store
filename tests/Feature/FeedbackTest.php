<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackTest extends TestCase
{
    use RefreshDatabase;

    private const FORM = [
        'name' => 'Мария',
        'email' => 'maria@example.com',
        'subject' => 'Новый сервис',
        'message' => 'Добавьте, пожалуйста, новый сервис',
    ];

    public function test_guest_and_user_can_send_message(): void
    {
        $this->post('/feedback', self::FORM)->assertRedirect('/feedback')->assertSessionHas('success');
        $this->assertDatabaseHas('feedback', ['subject' => 'Новый сервис', 'status' => 'NEW', 'user_id' => null]);

        $user = User::factory()->create();
        $this->actingAs($user)->post('/feedback', self::FORM);
        $this->assertDatabaseHas('feedback', ['user_id' => $user->id]);
    }

    public function test_errors_are_shown_in_russian_and_input_is_kept(): void
    {
        $this->followingRedirects()->from('/feedback')
            ->post('/feedback', ['name' => '', 'email' => 'wrong', 'subject' => 'Моя тема', 'message' => 'мало'])
            ->assertSee('Заполните поле «Имя».')
            ->assertSee('Некорректный адрес e-mail.')
            ->assertSee('не менее 10 символов')
            ->assertSee('Моя тема');

        $this->assertDatabaseEmpty('feedback');
    }
}
