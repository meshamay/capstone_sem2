<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create 10 random user accounts (Factory handles age now)
        User::factory()->count(10)->create();

        // 2. Create default Admin account
        User::create([
            'last_name' => 'Admin',
            'first_name' => 'System',
            'birthdate' => '1990-01-01',
            
            'age' => 35, // <--- ADDED THIS
            
            'place_of_birth' => 'Manila',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'citizenship' => 'Filipino',
            'email' => 'admin@barangay.test',
            'contact_number' => '09171234567',
            'address' => 'Barangay Admin Office',
            'username' => 'admin',
            'password' => Hash::make('Admin@123'),
            'user_type' => 'admin',
            'resident_id' => 'RS-ADMIN01', // Optional: added for consistency
        ]);

        // 3. Create default Super Admin account
        User::create([
            'last_name' => 'Super',
            'first_name' => 'Admin',
            'birthdate' => '1985-01-01',
            
            'age' => 40, // <--- ADDED THIS
            
            'place_of_birth' => 'Quezon City',
            'gender' => 'Female',
            'civil_status' => 'Married',
            'citizenship' => 'Filipino',
            'email' => 'superadmin@barangay.test',
            'contact_number' => '09181234567',
            'address' => 'Barangay Main Office',
            'username' => 'superadmin',
            'password' => Hash::make('Super@123'),
            'user_type' => 'super admin',
            'resident_id' => 'RS-SUPER01', // Optional: added for consistency
        ]);
    }
}