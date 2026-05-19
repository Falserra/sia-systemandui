<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['user', 'appointmentType', 'department'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->get();

        return view('admin.appointments.index', compact('appointments'));
    }

    // CONFIRM
    public function confirm($id)
    {
        Appointment::findOrFail($id)
            ->update([
                'status' => 'confirmed'
            ]);

        return redirect()
            ->route('admin.appointments.index')
            ->with('success','Appointment confirmed.');
    }


    // COMPLETE
    public function complete($id)
    {
        Appointment::findOrFail($id)
            ->update([
                'status' => 'completed'
            ]);

        return redirect()
            ->route('admin.appointments.index')
            ->with('success','Appointment completed.');
    }


    // CANCEL
    public function cancel($id)
    {
        Appointment::findOrFail($id)
            ->update([
                'status' => 'cancelled'
            ]);

        return redirect()
            ->route('admin.appointments.index')
            ->with('success','Appointment cancelled.');
    }
}