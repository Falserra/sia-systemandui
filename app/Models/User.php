<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'role_id',
        'school_id',
        'email',
        'password_hash',
        'first_name',
        'last_name',
        'middle_name',
        'phone',
        'is_active',
        'is_verified',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'is_verified'      => 'boolean',
        'last_login_at'    => 'datetime',
        'email_verified_at'=> 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getRoleNameAttribute(): string
    {
        return $this->role?->name ?? 'student';
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    public function hasRole(string|array $roles): bool
    {
        $roles = is_array($roles) ? $roles : [$roles];
        return in_array(strtolower($this->role_name), array_map('strtolower', $roles));
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(['admin', 'registrar']);
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

}