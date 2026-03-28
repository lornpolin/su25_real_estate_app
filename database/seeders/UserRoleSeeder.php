<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'super-admin',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'agent@gmail.com'],
            [
                'name' => 'Agent User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'agent',
            ]
        );
    }
}
