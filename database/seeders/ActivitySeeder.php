<?php

namespace Database\Seeders;

use App\Enums\FeedbackStatus;
use App\Models\Feedback;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Отзывы и обращения. Рейтинг сервисов при этом считает ReviewObserver. */
class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $serviceIds = Service::pluck('id', 'slug');
        $userIds = User::pluck('id', 'username');

        foreach (require __DIR__.'/data/reviews.php' as $i => [$service, $username, $rating, $text]) {
            $review = new Review(compact('rating', 'text'));
            $review->service_id = $serviceIds[$service];
            $review->user_id = $userIds[$username];
            $review->created_at = $review->updated_at = now()->subDays(1 + $i * 7 % 90);
            $review->save();
        }

        $this->feedback('Мария', 'maria@example.com', 'Предложение сервиса',
            'Добавьте, пожалуйста, в каталог сервис Kaiten.', FeedbackStatus::New);
        $this->feedback('Павел', 'pavel@example.com', 'Ошибка в описании',
            'У Zoom указана устаревшая цена.', FeedbackStatus::Read);
    }

    private function feedback(string $name, string $email, string $subject, string $message, FeedbackStatus $status): void
    {
        $feedback = new Feedback(compact('name', 'email', 'subject', 'message'));
        $feedback->status = $status;
        $feedback->save();
    }
}
