<?php

namespace Database\Factories;

use App\Enums\ApprovalStatus;
use App\Enums\PortfolioCategory;
use App\Enums\PortfolioSourceType;
use App\Models\PortfolioItem;
use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PortfolioItem>
 */
class PortfolioItemFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'student_profile_id' => StudentProfile::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'category' => PortfolioCategory::Project,
            'source_type' => PortfolioSourceType::SchoolLogbook,
            'period_label' => 'Semester Genap 2025/2026',
            'organization_name' => 'SMK Negeri 1 Nusantara',
            'problem_statement' => fake()->words(50, true),
            'process_and_role' => fake()->words(50, true),
            'outcome_summary' => fake()->words(40, true),
            'demo_url' => null,
            'repo_url' => null,
            'cover_image_path' => null,
            'gallery_paths' => [],
            'approval_status' => ApprovalStatus::Draft,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'teacher_endorsement_note' => null,
            'is_locked' => false,
            'is_hidden_by_owner' => false,
        ];
    }
}
