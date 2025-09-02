<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Admin User');
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD', 'password'); // hashed via User::$casts

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'first_name' => 'Admin',
                'last_name' => 'User',
                'role' => 'Admin',
                'user_type' => 'Super Admin',
                'level' => 'HQ',
                'active_status' => true,
            ]
        );
    }
}

