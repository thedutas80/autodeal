<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Alex Morgan',
            'email' => 'admin@autodeals.com',
            'password' => bcrypt('password'),
        ]);
    }
}
