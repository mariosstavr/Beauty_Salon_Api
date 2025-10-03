<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;

class AppointmentsTableSeeder extends Seeder
{
    public function run(): void
    {
        $appointments = [
            // Specialist A
            ['specialist_id' => 1, 'service_id' => 1, 'client_name' => 'Client 1', 'appointment_time' => '2025-09-25 09:00:00', 'appointment_end_time' => '2025-09-25 09:50:00'],
            ['specialist_id' => 1, 'service_id' => 2, 'client_name' => 'Client 2', 'appointment_time' => '2025-09-25 10:00:00', 'appointment_end_time' => '2025-09-25 11:10:00'],
            ['specialist_id' => 1, 'service_id' => 1, 'client_name' => 'Client 3', 'appointment_time' => '2025-09-25 11:30:00', 'appointment_end_time' => '2025-09-25 12:20:00'],

            // Specialist B
            ['specialist_id' => 2, 'service_id' => 1, 'client_name' => 'Client 4', 'appointment_time' => '2025-09-25 09:00:00', 'appointment_end_time' => '2025-09-25 09:50:00'],
            ['specialist_id' => 2, 'service_id' => 3, 'client_name' => 'Client 5', 'appointment_time' => '2025-09-25 10:00:00', 'appointment_end_time' => '2025-09-25 10:25:00'],
            ['specialist_id' => 2, 'service_id' => 1, 'client_name' => 'Client 6', 'appointment_time' => '2025-09-25 10:40:00', 'appointment_end_time' => '2025-09-25 11:30:00'],

            // Specialist C
            ['specialist_id' => 3, 'service_id' => 2, 'client_name' => 'Client 7', 'appointment_time' => '2025-09-25 09:00:00', 'appointment_end_time' => '2025-09-25 10:10:00'],
            ['specialist_id' => 3, 'service_id' => 3, 'client_name' => 'Client 8', 'appointment_time' => '2025-09-25 10:20:00', 'appointment_end_time' => '2025-09-25 10:45:00'],
            ['specialist_id' => 3, 'service_id' => 2, 'client_name' => 'Client 9', 'appointment_time' => '2025-09-25 11:00:00', 'appointment_end_time' => '2025-09-25 12:10:00'],
        ];

        foreach ($appointments as $appt) {
            Appointment::create($appt);
        }
    }
}
