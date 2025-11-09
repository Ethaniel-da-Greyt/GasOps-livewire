<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FuelRequest; // ✅ import your model

class FuelRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FuelRequest::factory(10)->create();
    }
}
