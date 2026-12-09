<?php

namespace App\Models;

use App\Enums\CareerStatus;
use App\Enums\LifecycleStatus;
use App\Enums\ProfileVisibility;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'major_id',
    'cohort_year',
    'current_grade',
    'lifecycle_status',
    'public_slug',
    'headline',
    'bio_narrative',
    'avatar_path',
    'career_status',
    'current_company_or_campus',
    'current_role_or_major',
    'external_links',
    'visibility',
    'consent_given_at',
    'consent_by_guardian',
    'seo_indexable',
    'birth_date',
    'personal_email_bound_at',
])]
class StudentProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'cohort_year' => 'integer',
            'lifecycle_status' => LifecycleStatus::class,
            'career_status' => CareerStatus::class,
            'external_links' => 'array',
            'visibility' => ProfileVisibility::class,
            'consent_given_at' => 'datetime',
            'consent_by_guardian' => 'boolean',
            'seo_indexable' => 'boolean',
            'birth_date' => 'date',
            'personal_email_bound_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'student_skill')
            ->withPivot('is_verified');
    }

    public function portfolioItems(): HasMany
    {
        return $this->hasMany(PortfolioItem::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function graduationRecord(): HasOne
    {
        return $this->hasOne(GraduationRecord::class);
    }

    public function bioWordCount(): int
    {
        return self::countWords((string) $this->bio_narrative);
    }

    public static function countWords(string $text): int
    {
        $clean = trim(preg_replace('/\s+/u', ' ', strip_tags($text)) ?? '');
        if ($clean === '') {
            return 0;
        }

        return count(explode(' ', $clean));
    }

    public static function generateUniqueSlug(string $name, string $majorSlug, int $cohortYear, ?int $ignoreProfileId = null): string
    {
        $base = Str::slug("{$name}-{$majorSlug}-{$cohortYear}");
        $candidate = $base;
        $suffix = 2;

        while (
            self::withTrashed()
                ->where('public_slug', $candidate)
                ->when($ignoreProfileId, fn ($q) => $q->where('id', '!=', $ignoreProfileId))
                ->exists()
        ) {
            $candidate = "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }
}
