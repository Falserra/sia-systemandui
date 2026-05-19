<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'appointment_type_id',
        'department_id',
        'assigned_staff_id',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'purpose',
        'student_notes',
        'cancellation_reason',
        'reference_no',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    // ── Boot ───────────────────────────────────────────────────────────────────

    protected static function boot()
    {
        parent::boot();

        // Auto-generate reference number on create
        static::creating(function ($appointment) {
            $appointment->reference_no = 'SRAS-' . strtoupper(Str::random(8));
        });
    }

    // ── Relationships ──────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointmentType()
    {
        return $this->belongsTo(AppointmentType::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedStaff()
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }

    public function history()
    {
        return $this->hasMany(AppointmentHistory::class);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    public function isCancellable(): bool
    {
        if (!in_array($this->status, ['pending', 'confirmed'])) {
            return false;
        }

        $cutoff = config('sras.cancellation_cutoff_hours', 4);
        $apptTime = \Carbon\Carbon::parse(
            $this->appointment_date->toDateString() . ' ' . $this->start_time
        );

        return $apptTime->isAfter(now()->addHours($cutoff));
    }
}