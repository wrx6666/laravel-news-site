<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class ModeratorSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::query()->where('code', Role::MODERATOR)->firstOrFail();
        $email = Str::lower((string) config('site.moderator.email'));
        $existing = User::query()->where('email', $email)->first();

        if ($existing) {
            if (! $existing->role?->is($role)) {
                throw new RuntimeException('Адрес модератора уже занят. Укажи другой MODERATOR_EMAIL.');
            }

            return;
        }

        $configuredPassword = (string) config('site.moderator.password');
        $password = $configuredPassword === '' ? Str::random(24) : $configuredPassword;

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)
            || mb_strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
            throw new RuntimeException('Проверь MODERATOR_EMAIL и MODERATOR_PASSWORD в настройках окружения.');
        }

        $role->users()->create(['name' => 'Модератор', 'email' => $email, 'password' => $password]);

        if ($configuredPassword === '') {
            $this->command?->info("Создан модератор {$email}. Пароль: {$password}");
        }
    }
}
