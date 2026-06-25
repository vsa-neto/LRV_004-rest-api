<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Создание одного конкретного пользователя для тестирования в Postman
        User::updateOrCreate(
            ['email' => 'user@example.com'], // Проверка на дубликат по email
            [
                'name' => 'Test User',
                'password' => Hash::make('some_password'), // Пароль обязательно хешируем
            ]
        );

        // Альтернатива (опционально): если нужно создать еще 10 случайных пользователей
        // User::factory(10)->create();
    }
}