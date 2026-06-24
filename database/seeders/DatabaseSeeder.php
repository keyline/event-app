<?php

namespace Database\Seeders;

use App\Models\User;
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
        User::updateOrCreate(['email' => 'superadmin@example.com'], [
            'name' => 'Super Admin',
            'phone' => '9999999999',
            'password' => 'password123',
            'role' => 'super_admin',
            'status' => 'active',
        ]);
    }
}
