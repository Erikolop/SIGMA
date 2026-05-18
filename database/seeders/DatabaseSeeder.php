<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Item;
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
        // User::factory(10)->create();

        User::create([
            'name' => 'Erik',
            'email' => 'erik1@gmail.com',
            'password' => bcrypt('admin123'),
            'role' => 'Admin'
        ]);
        User::create([
            'name' => 'Erghy',
            'email' => 'erghy@gmail.com',
            'password' => bcrypt('123'),
            'role' => 'Staff',
        ]);

        User::factory()->count(10)->create();

        Kategori::create([
            'nama_kategori'=>'Makanan'
        ]);

       
    }
}
