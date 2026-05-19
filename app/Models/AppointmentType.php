<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentType extends Model
{
    protected $fillable = [
        'department_id',
        'name',
        'description',
        'duration_minutes',
        'requires_docs',
        'is_active',
    ];

    protected $casts = [
        'requires_docs' => 'boolean',
        'is_active'     => 'boolean',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}