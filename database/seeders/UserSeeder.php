<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin users
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@miningcompany.com',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Admin Cabang',
            'email' => 'admin2@miningcompany.com',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Approver Level 1
        User::create([
            'name' => 'Approver Level 1 - Supervisor',
            'email' => 'approver1@miningcompany.com',
            'password' => Hash::make('Approver123!'),
            'role' => 'approver',
            'is_active' => true,
        ]);

        // Approver Level 2
        User::create([
            'name' => 'Approver Level 2 - Manager',
            'email' => 'approver2@miningcompany.com',
            'password' => Hash::make('Approver123!'),
            'role' => 'approver',
            'is_active' => true,
        ]);

        // Additional approvers
        User::create([
            'name' => 'Approver Level 1 - Koordinator',
            'email' => 'approver3@miningcompany.com',
            'password' => Hash::make('Approver123!'),
            'role' => 'approver',
            'is_active' => true,
        ]);
    }
}
