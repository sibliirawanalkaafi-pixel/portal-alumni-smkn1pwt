<?php

namespace App\Models;

use App\Enums\GraduationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_profile_id',
    'graduation_year',
    'skl_number',
    'graduation_status',
    'predicate',
    'access_pin_hash',
    'verification_code',
    'published_at',
    'immutable_snapshot',
    'locked_at',
    'locked_by',
])]
#[Hidden(['access_pin_hash'])]
class GraduationRecord extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'graduation_status' => GraduationStatus::class,
            'published_at' => 'datetime',
            'immutable_snapshot' => 'array',
            'locked_at' => 'datetime',
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function lockedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    public function isLocked(): bool
    {
        return $this->locked_at !== null;
    }
}
