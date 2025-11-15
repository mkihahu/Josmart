<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            'username' => 'Kihahu',
            'email' => 'admin@josmart.co.ke',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);
    }
}
