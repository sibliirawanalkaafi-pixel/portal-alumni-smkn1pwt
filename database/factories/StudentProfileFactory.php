<?php

namespace Database\Factories;

use App\Enums\CareerStatus;
use App\Enums\LifecycleStatus;
use App\Enums\ProfileVisibility;
use App\Models\Major;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudentProfile>
 */
class StudentProfileFactory extends Factory
{
    public function definition(): array
    {
        $cohortYear = (int) fake()->randomElement([2024, 2025, 2026]);

        return [
            'user_id' => User::factory()->student(),
            'major_id' => Major::factory(),
            'cohort_year' => $cohortYear,
            'current_grade' => 'XII',
            'lifecycle_status' => LifecycleStatus::Active,
            'public_slug' => Str::slug(fake()->unique()->name().'-'.$cohortYear.'-'.Str::random(4)),
            'headline' => 'Calon Lulusan SMK Siap Kerja',
            'bio_narrative' => fake()->paragraphs(2, true),
            'avatar_path' => null,
            'career_status' => CareerStatus::Unspecified,
            'current_company_or_campus' => null,
            'current_role_or_major' => null,
            'external_links' => [],
            'visibility' => ProfileVisibility::Private,
            'consent_given_at' => null,
            'consent_by_guardian' => false,
            'seo_indexable' => false,
            'birth_date' => '2008-05-14',
            'personal_email_bound_at' => now(),
        ];
    }
}
