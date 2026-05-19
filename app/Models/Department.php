<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'code', 'location', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function appointmentTypes()
    {
        return $this->hasMany(AppointmentType::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}