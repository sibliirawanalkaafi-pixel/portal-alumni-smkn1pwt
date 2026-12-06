<?php

namespace App\Models;

use App\Enums\CertificateIssuerType;
use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_profile_id',
    'title',
    'issuer_name',
    'issuer_type',
    'credential_number',
    'issued_at',
    'expires_at',
    'document_path',
    'verification_status',
    'verified_by',
    'verified_at',
    'is_locked',
    'show_on_public_profile',
])]
class Certificate extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'issuer_type' => CertificateIssuerType::class,
            'issued_at' => 'date',
            'expires_at' => 'date',
            'verification_status' => VerificationStatus::class,
            'verified_at' => 'datetime',
            'is_locked' => 'boolean',
            'show_on_public_profile' => 'boolean',
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
