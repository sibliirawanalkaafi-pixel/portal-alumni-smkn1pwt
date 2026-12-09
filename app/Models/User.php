<?php

namespace App\Models;

use App\Enums\LifecycleStatus;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'nisn',
    'password',
    'role',
    'email_verified_at',
    'is_active',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function assignedMajors(): BelongsToMany
    {
        return $this->belongsToMany(Major::class, 'teacher_major');
    }

    public function reviewedPortfolios(): HasMany
    {
        return $this->hasMany(PortfolioItem::class, 'reviewed_by');
    }

    public function verifiedCertificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'verified_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'actor_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isTeacher(): bool
    {
        return $this->role === UserRole::Teacher;
    }

    public function isStudent(): bool
    {
        return $this->role === UserRole::Student;
    }

    public function teachesMajor(int $majorId): bool
    {
        if (! $this->isTeacher()) {
            return false;
        }

        if ($this->relationLoaded('assignedMajors')) {
            return $this->assignedMajors->contains('id', $majorId);
        }

        return $this->assignedMajors()->where('majors.id', $majorId)->exists();
    }

    public function needsPersonalEmailBinding(): bool
    {
        if (! $this->isStudent()) {
            return false;
        }

        $profile = $this->studentProfile;

        return $profile !== null
            && $profile->lifecycle_status === LifecycleStatus::Graduated
            && $profile->personal_email_bound_at === null;
    }
}
