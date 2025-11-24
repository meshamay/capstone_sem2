<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BarangayOfficial;

class BarangayOfficials extends Seeder
{
    public function run(): void
    {
        BarangayOfficials::factory()->count(5)->create();
    }
}
