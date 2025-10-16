<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // User::create([
        // 'name' => 'user1',a
        // 'email' => 'user@gmail.com',
        // 'password' => bcrypt('123456789'),
        // 'point' => 10000,
        // ]);
        
        Admin::create([
        'name' => 'admin',
        'username' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('123456789'),
    ]);


    }
}
