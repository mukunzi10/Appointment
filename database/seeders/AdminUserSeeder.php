<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin',
            'role' => 'admin',
            'password' => bcrypt('admin123'), // password
            'email_verified_at' => now(),
        ]);

            
    }
}
