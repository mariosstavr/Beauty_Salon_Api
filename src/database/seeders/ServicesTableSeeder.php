<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServicesTableSeeder extends Seeder

{
    public function run(): void
    {
        $services = [
            ['name' => 'Haircut', 'duration' => 30],
            ['name' => 'Manicure', 'duration' => 45],
            ['name' => 'Facial', 'duration' => 60],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
