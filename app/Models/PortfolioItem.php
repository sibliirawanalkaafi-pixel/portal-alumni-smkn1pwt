<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use App\Enums\PortfolioCategory;
use App\Enums\PortfolioSourceType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable([
    'student_profile_id',
    'title',
    'slug',
    'category',
    'source_type',
    'period_label',
    'organization_name',
    'problem_statement',
    'process_and_role',
    'outcome_summary',
    'demo_url',
    'repo_url',
    'cover_image_path',
    'gallery_paths',
    'approval_status',
    'reviewed_by',
    'reviewed_at',
    'teacher_endorsement_note',
    'is_locked',
    'is_hidden_by_owner',
])]
class PortfolioItem extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'category' => PortfolioCategory::class,
            'source_type' => PortfolioSourceType::class,
            'gallery_paths' => 'array',
            'approval_status' => ApprovalStatus::class,
            'reviewed_at' => 'datetime',
            'is_locked' => 'boolean',
            'is_hidden_by_owner' => 'boolean',
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'portfolio_skill');
    }

    public function combinedNarrativeWordCount(): int
    {
        $combined = trim(implode(' ', [
            (string) $this->problem_statement,
            (string) $this->process_and_role,
            (string) $this->outcome_summary,
        ]));

        return StudentProfile::countWords($combined);
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'karya';
        $candidate = $base;
        $suffix = 2;

        while (
            self::withTrashed()
                ->where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }
}
