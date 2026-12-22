<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Роли и демо-пользователи. Для простоты пароль каждого совпадает с логином: admin / admin. */
class UserSeeder extends Seeder
{
    private const USERS = [
        'admin' => 'Администратор',
        'alexey' => 'Алексей Петров',
        'olga' => 'Ольга Смирнова',
        'sergey' => 'Сергей Ковалёв',
        'anna' => 'Анна Новик',
        'dmitry' => 'Дмитрий Жук',
    ];

    public function run(): void
    {
        $userRole = Role::firstOrCreate(['name' => Role::USER]);
        $adminRole = Role::firstOrCreate(['name' => Role::ADMIN]);

        foreach (self::USERS as $username => $displayName) {
            $user = User::create([
                'username' => $username,
                'email' => $username.'@example.com',
                'password' => $username, // хэшируется моделью
                'display_name' => $displayName,
            ]);
            $user->roles()->attach($username === 'admin' ? [$userRole->id, $adminRole->id] : $userRole);
        }
    }
}
