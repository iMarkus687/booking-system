<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::create([
            'name' => 'Laravel oktatás',
            'duration' => 90,
            'price' => 15000,
        ]);

        Service::create([
            'name' => 'Weboldal konzultáció',
            'duration' => 60,
            'price' => 10000,
        ]);

        Service::create([
            'name' => 'PHP mentorálás',
            'duration' => 45,
            'price' => 8000,
        ]);
    }
}
