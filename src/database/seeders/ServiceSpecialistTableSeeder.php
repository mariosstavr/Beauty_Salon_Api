<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSpecialistTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
{
    DB::table('service_specialist')->insert([
        // Specialist A: Haircut, Hairstyling
        ['specialist_id' => 1, 'service_id' => 1, 'created_at' => now(), 'updated_at' => now()],
        ['specialist_id' => 1, 'service_id' => 2, 'created_at' => now(), 'updated_at' => now()],

        // Specialist B: Haircut, Manicure
        ['specialist_id' => 2, 'service_id' => 1, 'created_at' => now(), 'updated_at' => now()],
        ['specialist_id' => 2, 'service_id' => 3, 'created_at' => now(), 'updated_at' => now()],

        // Specialist C: Hairstyling, Manicure
        ['specialist_id' => 3, 'service_id' => 2, 'created_at' => now(), 'updated_at' => now()],
        ['specialist_id' => 3, 'service_id' => 3, 'created_at' => now(), 'updated_at' => now()],
    ]);
}
}
