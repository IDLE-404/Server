<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminDispatcherManagerSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'approved_at' => now(), // подтверждён
            ],
            [
                'name' => 'Dispatcher User',
                'email' => 'dispatcher@example.com',
                'password' => Hash::make('dispatcher123'),
                'role' => 'dispatcher',
                'approved_at' => now(),
            ],
            [
                'name' => 'Head Teacher',
                'email' => 'head_teacher@example.com',
                'password' => Hash::make('headteacher123'),
                'role' => 'head_teacher',
                'approved_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }

}
