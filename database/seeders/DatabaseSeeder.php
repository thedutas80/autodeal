<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
        ]);

        if (app()->environment('local')) {
            \App\Models\Car::factory(12)->create();
        }
    }
}
