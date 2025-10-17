<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], // unique constraint
            [
                'name'        => 'System Admin',
                'employee_id' => 'EMP-0001',    // if you added this field
                'phone_number'=> '09171234567', // optional
                'address'     => 'HQ Office',
                'role'        => 'admin',
                'hire_date'   => now(),
                'password'    => Hash::make('password123'), // change this
            ]
        );
    }
}
