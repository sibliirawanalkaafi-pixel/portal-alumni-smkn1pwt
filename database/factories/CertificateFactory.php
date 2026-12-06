<?php

namespace Database\Factories;

use App\Enums\CertificateIssuerType;
use App\Enums\VerificationStatus;
use App\Models\Certificate;
use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_profile_id' => StudentProfile::factory(),
            'title' => 'Sertifikat Kompetensi Klaster Web',
            'issuer_name' => 'LSP P1 SMK Negeri 1',
            'issuer_type' => CertificateIssuerType::Lsp,
            'credential_number' => 'LSP-'.fake()->numerify('2026-####'),
            'issued_at' => '2026-03-10',
            'expires_at' => null,
            'document_path' => null,
            'verification_status' => VerificationStatus::Pending,
            'verified_by' => null,
            'verified_at' => null,
            'is_locked' => false,
            'show_on_public_profile' => true,
        ];
    }
}
