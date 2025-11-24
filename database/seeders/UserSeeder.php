<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 random user accounts (for testing)
        User::factory()->count(10)->create();

        // Create default Admin account
        User::create([
            'last_name' => 'Admin',
            'first_name' => 'System',
            'birthdate' => '1990-01-01',
            'place_of_birth' => 'Manila',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'citizenship' => 'Filipino',
            'email' => 'admin@barangay.test',
            'contact_number' => '09171234567',
            'address' => 'Barangay Admin Office',
            'username' => 'admin',
            'password' => Hash::make('Admin@123'), // ✅ Hash manually for security
            'user_type' => 'admin',
        ]);

        // Create default Super Admin account
        User::create([
            'last_name' => 'Super',
            'first_name' => 'Admin',
            'birthdate' => '1985-01-01',
            'place_of_birth' => 'Quezon City',
            'gender' => 'Female',
            'civil_status' => 'Married',
            'citizenship' => 'Filipino',
            'email' => 'superadmin@barangay.test',
            'contact_number' => '09181234567',
            'address' => 'Barangay Main Office',
            'username' => 'superadmin',
            'password' => Hash::make('Super@123'), // ✅ Hashed properly
            'user_type' => 'super admin',
        ]);
    }
}
