<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Courier;

class CourierSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 20 data dummy kurir
        Courier::factory(20)->create();
    }
}