<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Court;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 3 fake users
    $users = User::factory(3)->create();

    // Create 20 fake courts and spread them across those 3 users
    Court::factory(20)
        ->recycle($users)
        ->create();

    User::create([
            'email' => 'manager@manager.com',
            'password' => bcrypt('password'),
            'name' => 'The Manager',
            'is_manager' => true,
        ]);
    }
}
