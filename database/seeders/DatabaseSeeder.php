<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Демо-данные. Запуск: php artisan migrate:fresh --seed (таблицы создаются заново). */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CatalogSeeder::class,
            ActivitySeeder::class,
        ]);
    }
}
