<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Specialist;

class SpecialistsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
{
    Specialist::insert([
        ['name' => 'A', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'B', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'C', 'created_at' => now(), 'updated_at' => now()],
    ]);
}}
