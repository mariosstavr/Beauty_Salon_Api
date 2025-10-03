<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Specialist;
use App\Models\Service;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * List available slots for all specialists and services.
     */
    public function listSlots(Request $request)
    {
        // Example: list next 5 days slots for simplicity
        $days = 5;
        $slots = [];

        $specialists = Specialist::all();
        $services = Service::all();

        foreach ($specialists as $specialist) {
            foreach ($services as $service) {
                $slots[$specialist->id][$service->id] = $this->generateSlots($specialist, $service, $days);
            }
        }

        return response()->json($slots);
    }

    public function bookAppointment(Request $request)
{
    // Validate the request
    $request->validate([
        'specialist_id' => 'required|exists:specialists,id',
        'service_id' => 'required|exists:services,id',
        'client_name' => 'required|string',
        'start_time' => 'required|date_format:Y-m-d H:i:s',
        'end_time' => 'required|date_format:Y-m-d H:i:s|after:start_time',
    ]);

    // Check for overlapping appointments
    $conflict = Appointment::where('specialist_id', $request->specialist_id)
    ->where(function ($q) use ($request) {
        $q->whereBetween('appointment_time', [$request->start_time, $request->end_time])
          ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
    })
    ->exists();

    if ($conflict) {
        return response()->json(['message' => 'The selected slot is already booked.'], 409);
    }

    // Create the appointment
    $appointment = Appointment::create([
    'specialist_id' => $request->specialist_id,
    'service_id' => $request->service_id,
    'client_name' => $request->client_name,
    'appointment_time' => $request->start_time,
     'end_time' => $request->end_time ?? $request->appointment_end_time,
]);

    // Return the created appointment
    return response()->json($appointment, 201);
}



    /**
     * Cancel an appointment.
     */
    public function cancelAppointment($id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json(['message' => 'Appointment not found.'], 404);
        }

        $appointment->delete();

        return response()->json(['message' => 'Appointment canceled.']);
    }

    /**
     * Helper to generate time slots for a specialist and service.
     */
    private function generateSlots($specialist, $service, $days)
    {
        $slots = [];
        $startHour = 9; // 9:00 AM
        $endHour = 17;  // 5:00 PM
        $duration = $service->duration ?? 30; // minutes

        for ($d = 0; $d < $days; $d++) {
            $date = Carbon::today()->addDays($d);

            for ($h = $startHour; $h < $endHour; $h++) {
                $slotStart = $date->copy()->setHour($h)->setMinute(0)->setSecond(0);
                $slotEnd = $slotStart->copy()->addMinutes($duration);

                // Check if slot is free
                $isFree = !Appointment::where('specialist_id', $specialist->id)
                    ->where(function ($q) use ($slotStart, $slotEnd) {
                        $q->whereBetween('appointment_time', [$slotStart, $slotEnd])
                          ->orWhereBetween('appointment_end_time', [$slotStart, $slotEnd]);
                    })
                    ->exists();

                if ($isFree) {
                    $slots[] = [
                        'start_time' => $slotStart->toDateTimeString(),
                        'appointment_end_time' => $slotEnd->toDateTimeString(),
                    ];
                }
            }
        }

        return $slots;
    }
}
