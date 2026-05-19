<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $appointments = Appointment::with(['appointmentType', 'department'])
            ->where('user_id', $user->id)
            ->orderByDesc('appointment_date')
            ->limit(10)
            ->get();

        $stats = Appointment::where('user_id', $user->id)
            ->selectRaw("
                COUNT(*) as total,
                SUM(status = 'pending')   as pending,
                SUM(status = 'confirmed') as confirmed,
                SUM(status = 'completed') as completed
            ")
            ->first();

        return view('dashboard', compact('user', 'appointments', 'stats'));
    }
}