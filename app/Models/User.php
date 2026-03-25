<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Role helpers
    public function isAdmin(): bool { return $this->role === 'super_admin'; }
    public function isOfficer(): bool { return $this->role === 'procurement_officer'; }
    public function isEvaluator(): bool { return $this->role === 'evaluator'; }
    public function isSupplier(): bool { return $this->role === 'supplier'; }
    public function canManageTenders(): bool { return in_array($this->role, ['super_admin', 'procurement_officer']); }

    // Relationships
    public function supplier()
    {
        return $this->hasOne(Supplier::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'evaluator_id');
    }

    public function createdTenders()
    {
        return $this->hasMany(Tender::class, 'created_by');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
