<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@feane.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Default Categories
        $categories = ['Burger', 'Pizza', 'Pasta', 'Fries'];
        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }

        // Create Default Settings
        $settings = [
            'site_name' => 'Feane',
            'contact_phone' => '+01 1234567890',
            'contact_email' => 'demo@gmail.com',
            'contact_address' => 'Location',
            'opening_hours' => 'Everyday 10:00 AM - 10:00 PM',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
