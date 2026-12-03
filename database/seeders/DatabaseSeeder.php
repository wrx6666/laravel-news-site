<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;


    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([RoleSeeder::class, ModeratorSeeder::class]);

        DB::transaction(function (): void {
            if (Article::query()->doesntExist()) {
                Article::factory()->count(12)->create();
            }
        });
    }
}
