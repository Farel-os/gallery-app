<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'NamaLengkap' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
            'username' => 'admin',
            'alamat' => 'Admin Street, Admin City',
            'role' => 'admin',
        ]);
    }
}
