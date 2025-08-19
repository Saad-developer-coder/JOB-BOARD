<?php

namespace Database\Seeders;

use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('users')->truncate();
     User::factory()->create([
            'name' => 'Admin user',
            'email' => 'amazing@boss.com',
            'role' => 'admin',
            'password'=>Hash::make('12345678'),
        ]);
          User::factory()->create([
            'name' => 'Editor Man',
            'email' => 'editor@boss.com',
            'role' => 'editor',
            'password'=>Hash::make('12345678'),
        ]);

         User::factory()->create([
            'name' => 'Editor Women',
            'email' => 'women@boss.com',
            'role' => 'editor',
            'password'=>Hash::make('12345678'),
        ]);
    }
}
