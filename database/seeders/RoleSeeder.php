<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::query()->updateOrCreate(['code' => Role::MODERATOR], ['name' => 'Модератор']);
        $reader = Role::query()->updateOrCreate(['code' => Role::READER], ['name' => 'Читатель']);

        User::query()->whereNull('role_id')->update(['role_id' => $reader->getKey()]);
    }
}
