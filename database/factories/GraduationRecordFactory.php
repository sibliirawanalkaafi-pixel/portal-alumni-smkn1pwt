<?php

namespace Database\Factories;

use App\Enums\GraduationStatus;
use App\Models\GraduationRecord;
use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<GraduationRecord>
 */
class GraduationRecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_profile_id' => StudentProfile::factory(),
            'graduation_year' => 2026,
            'skl_number' => '421.5/'.fake()->unique()->numerify('###').'/SMK/2026',
            'graduation_status' => GraduationStatus::Passed,
            'predicate' => 'Sangat Memuaskan',
            'access_pin_hash' => Hash::make('123456'),
            'verification_code' => (string) Str::ulid(),
            'published_at' => now()->subDay(),
            'immutable_snapshot' => null,
            'locked_at' => null,
            'locked_by' => null,
        ];
    }
}
