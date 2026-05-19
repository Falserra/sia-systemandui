<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // ── Index ──────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $user   = auth()->user();
        $filter = $request->get('status', 'all');

        $allowed = ['all', 'pending', 'confirmed', 'completed', 'cancelled'];
        if (!in_array($filter, $allowed)) $filter = 'all';

        $query = Appointment::with(['appointmentType', 'department'])
            ->where('user_id', $user->id)
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time');

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        $appointments = $query->get();

        return view('appointments.index', compact('appointments', 'filter'));
    }

    // ── Create / Book ──────────────────────────────────────────────────────────

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $types       = AppointmentType::where('is_active', true)
            ->orderBy('department_id')
            ->orderBy('name')
            ->get();

        return view('appointments.book', compact('departments', 'types'));
    }

    // ── Store ──────────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'department_id'       => ['required', 'integer', 'exists:departments,id'],
            'appointment_type_id' => ['required', 'integer', 'exists:appointment_types,id'],
            'appointment_date'    => [
                'required',
                'date',
                'after:today',
                'before:' . now()->addDays(config('sras.max_future_days', 30))->toDateString(),
            ],
            'start_time'    => ['required'],
            'purpose'       => ['nullable', 'string', 'max:1000'],
            'student_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Check max active appointments
        $activeCount = Appointment::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $max = config('sras.max_active_appointments', 2);
        if ($activeCount >= $max) {
            return back()->withErrors([
                'general' => "You already have {$max} active appointments. Please complete or cancel one first.",
            ])->withInput();
        }

        // Calculate end time
        $type     = AppointmentType::findOrFail($validated['appointment_type_id']);
        $end_time = Carbon::parse($validated['start_time'])
            ->addMinutes($type->duration_minutes)
            ->format('H:i:s');

        Appointment::create([
            'user_id'              => $user->id,
            'appointment_type_id'  => $validated['appointment_type_id'],
            'department_id'        => $validated['department_id'],
            'appointment_date'     => $validated['appointment_date'],
            'start_time'           => $validated['start_time'],
            'end_time'             => $end_time,
            'purpose'              => $validated['purpose'] ?? null,
            'student_notes'        => $validated['student_notes'] ?? null,
            'status'               => 'pending',
        ]);

        return redirect()->route('appointments.index')
            ->with('flash', ['type' => 'success', 'message' => 'Appointment booked successfully!']);
    }

    // ── Show ───────────────────────────────────────────────────────────────────

    public function show($id)
    {
        $user = auth()->user();

        $appointment = Appointment::with(['appointmentType', 'department', 'assignedStaff'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return view('appointments.show', compact('appointment'));
    }

    // ── Cancel ─────────────────────────────────────────────────────────────────

    public function cancel(Request $request, $id)
    {
        $user        = auth()->user();
        $appointment = Appointment::where('user_id', $user->id)->findOrFail($id);

        if (!$appointment->isCancellable()) {
            return back()->with('flash', [
                'type'    => 'error',
                'message' => 'This appointment cannot be cancelled (too close to appointment time or already completed).',
            ]);
        }

        $appointment->update([
            'status'              => 'cancelled',
            'cancellation_reason' => 'Cancelled by student',
        ]);

        return redirect()->route('appointments.index')
            ->with('flash', ['type' => 'success', 'message' => 'Appointment cancelled successfully.']);
    }

    // ── Get available slots (AJAX) ─────────────────────────────────────────────

    public function getSlots(Request $request)
    {
        $date   = $request->get('date');
        $deptId = (int) $request->get('dept_id');

        if (!$date || !$deptId) {
            return response()->json([]);
        }

        $booked = Appointment::where('department_id', $deptId)
            ->where('appointment_date', $date)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->pluck('start_time')
            ->map(fn($t) => substr($t, 0, 5))  // HH:MM
            ->values();

        return response()->json($booked);
    }
}