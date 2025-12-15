<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;


    public function run(): void
    {

        $users = [
            [
                'name' => 'Admin Demo',
                'email' => 'admin@gmail.com',
                'role' => 'admin',
            ],
            [
                'name' => 'User Demo',
                'email' => 'user@gmail.com',
                'role' => 'user',
            ],
            [
                'name' => 'Reviewer Demo',
                'email' => 'reviewer@gmail.com',
                'role' => 'reviewer',
            ],
            [
                'name' => 'Approver Demo',
                'email' => 'approver@gmail.com',
                'role' => 'approver',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'password' => Hash::make('password'),
                    'status' => true,
                ]
            );
        }

    }
}
