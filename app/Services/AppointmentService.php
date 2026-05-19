<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class AppointmentService
{
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {

            // Validate date
            if (Carbon::parse($data['appointment_date'])->isBefore(today())) {
                throw new Exception('Invalid appointment date.');
            }

            // Prevent duplicate appointment
            $existing = Appointment::where('user_id', $data['user_id'])
                ->where('appointment_date', $data['appointment_date'])
                ->whereIn('status', ['pending', 'confirmed'])
                ->exists();

            if ($existing) {
                throw new Exception(
                    'You already have an appointment on this date.'
                );
            }

            // Check slot capacity with lock
            $slotCount = Appointment::where('appointment_date', $data['appointment_date'])
                ->where('start_time', $data['start_time'])
                ->where('department_id', $data['department_id'])
                ->whereIn('status', ['pending', 'confirmed'])
                ->lockForUpdate()
                ->count();

            if ($slotCount >= 5) {
                throw new Exception(
                    'This time slot is already full.'
                );
            }

            // Generate reference number
            $reference = 'SRAS-' . strtoupper(bin2hex(random_bytes(3)));

            // Create appointment
            $appointment = Appointment::create([
                'user_id' => $data['user_id'],
                'appointment_type_id' => $data['appointment_type_id'],
                'department_id' => $data['department_id'],
                'reference_no' => $reference,
                'appointment_date' => $data['appointment_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'status' => 'pending',
            ]);

            return [
                'success' => true,
                'reference_no' => $reference,
                'appointment_id' => $appointment->id
            ];
        });
    }
}