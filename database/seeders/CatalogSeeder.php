<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use App\Models\Tag;
use Illuminate\Database\Seeder;

/** Категории, теги, сервисы и скриншоты. Сами данные лежат в database/seeders/data. */
class CatalogSeeder extends Seeder
{
    /** Подписи скриншотов; файлы: public/uploads/demo/{slug}-{номер}.png */
    private const SCREENSHOTS = [
        'notion' => ['Рабочее пространство', 'База знаний команды', 'Канбан проектов'],
        'figma' => ['Макет главной страницы', 'Компоненты интерфейса', 'Прототип мобильного приложения'],
        'trello' => ['Доска спринта', 'Карточка задачи', 'Календарь'],
        'github' => ['Репозиторий проекта', 'Pull request и ревью', 'GitHub Actions'],
    ];

    public function run(): void
    {
        foreach (require __DIR__.'/data/categories.php' as [$name, $slug, $description]) {
            Category::create(compact('name', 'slug', 'description'));
        }
        foreach (require __DIR__.'/data/tags.php' as [$name, $slug]) {
            Tag::create(compact('name', 'slug'));
        }

        $categoryIds = Category::pluck('id', 'slug');
        $tagIds = Tag::pluck('id', 'slug');

        foreach (require __DIR__.'/data/services.php' as $row) {
            $service = new Service([
                'category_id' => $categoryIds[$row['category']],
                'name' => $row['name'],
                'slug' => $row['slug'],
                'short_description' => $row['short_description'],
                'description' => $row['name'].': '.$row['short_description'].".\n\n"
                    .'Подходит как для небольших команд, так и для компаний покрупнее. '
                    .'Подробности о тарифах и возможностях смотрите на официальном сайте.',
                'website_url' => $row['website_url'],
                'logo_url' => 'https://www.google.com/s2/favicons?domain='.$row['logo_domain'].'&sz=128',
                'pricing_model' => $row['pricing_model'],
                'price_from' => $row['price_from'],
            ]);
            $service->created_at = now()->subDays($row['days_ago']);
            $service->save();
            $service->tags()->attach($tagIds->only($row['tags']));

            foreach (self::SCREENSHOTS[$row['slug']] ?? [] as $i => $caption) {
                $service->screenshots()->create([
                    'file_path' => sprintf('demo/%s-%d.png', $row['slug'], $i + 1),
                    'caption' => $caption,
                    'sort_order' => $i,
                ]);
            }
        }
    }
}
