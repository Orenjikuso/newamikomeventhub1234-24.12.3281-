<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin EventHub',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User EventHub',
                'email' => 'user@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $konser = Category::updateOrCreate(['name' => 'Konser']);
        $seminar = Category::updateOrCreate(['name' => 'Seminar']);
        $olahraga = Category::updateOrCreate(['name' => 'Olahraga']);

        Event::updateOrCreate(
            ['title' => 'Night Festival 2026'],
            [
                'category_id' => $konser->id,
                'description' => 'Festival musik malam dengan lineup terbaik.',
                'image' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=900&q=80',
                'location' => 'Jakarta Convention Center',
                'event_date' => now()->addDays(10)->setTime(19, 0),
                'price' => 250000,
                'stock' => 100,
            ]
        );

        Event::updateOrCreate(
            ['title' => 'Startup Summit 2026'],
            [
                'category_id' => $seminar->id,
                'description' => 'Seminar untuk founder dan startup enthusiast.',
                'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=80',
                'location' => 'Bandung',
                'event_date' => now()->addDays(20)->setTime(9, 0),
                'price' => 150000,
                'stock' => 80,
            ]
        );

        Event::updateOrCreate(
            ['title' => 'Pride Run 2026'],
            [
                'category_id' => $olahraga->id,
                'description' => 'Lomba lari santai sehat untuk semua usia.',
                'image' => 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=900&q=80',
                'location' => 'Surabaya',
                'event_date' => now()->addDays(15)->setTime(6, 30),
                'price' => 90000,
                'stock' => 120,
            ]
        );
    }
}
