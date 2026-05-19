<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalAppointments' => Appointment::count(),
            'pendingAppointments' => Appointment::where('status', 'pending')->count(),
            'confirmedAppointments' => Appointment::where('status', 'confirmed')->count(),
            'completedAppointments' => Appointment::where('status', 'completed')->count(),
            'totalUsers' => User::count(),
        ];

        $todayAppointments = Appointment::with(['user', 'appointmentType'])
            ->where('appointment_date', '>=', now()->toDateString())
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'todayAppointments'
        ));
    }
}