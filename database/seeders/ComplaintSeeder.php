<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all existing users, or create new ones if none exist
        $users = User::all();
        if ($users->isEmpty()) {
            $users = User::factory(10)->create();
        }

        // Create 20 complaints and assign them to existing users
        Complaint::factory()->count(20)->recycle($users)->create();
    }
}