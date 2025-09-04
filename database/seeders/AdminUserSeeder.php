<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Admin User');
        $email = env('ADMIN_EMAIL', 'admin@opsmanager.com');
        $password = env('ADMIN_PASSWORD', 'password'); // hashed via User::$casts

        User::updateOrCreate(
            ['email' => $email],
            [
                'middle_name' => $name,
                'password' => $password,
                'first_name' => 'Admin',
                'last_name' => 'User',
                'role' => 'Admin',
                'level' => 'HQ',
                'active_status' => 1,
            ]
        );

    }
}
