<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Prevent duplicate seeding
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name'         => 'System Admin',
                'employee_id'  => 'EMP-0001',
                'email'        => 'admin@example.com',
                'phone_number' => '09123456789',
                'address'      => 'HQ',
                'role'         => 'admin',
                'hire_date'    => now(),
                'password'     => Hash::make('password123'), // 👈 change this
            ]);
        }
    }
}
