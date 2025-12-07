<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Ismael Hussein',
            'email' => 'ismael@dmhub.dev',
            'password' => Hash::make('password123'), 
            'mail_username' => 'ismael@dmhub.dev', 
            'mail_password_encrypted' => 'Nasra1@ismail', 
            'mail_enabled' => true,
        ]);

        // User 2
        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password123'),
            'mail_username' => 'jane@yourdomain.com',
            'mail_password_encrypted' => 'janemailpass',
            'mail_enabled' => true,
        ]);
    }
}
