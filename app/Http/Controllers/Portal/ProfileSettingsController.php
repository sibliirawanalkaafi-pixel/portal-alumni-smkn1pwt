<?php

namespace App\Http\Controllers\Portal;

use App\Actions\Media\ProcessPortfolioImageAction;
use App\Actions\Seo\RecalculateSeoIndexabilityAction;
use App\Enums\CareerStatus;
use App\Enums\ProfileVisibility;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Skill;
use App\Models\StudentProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileSettingsController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = $request->user()->studentProfile()
            ->with(['major', 'skills'])
            ->firstOrFail();

        return view('portal.profile-edit', [
            'profile' => $profile,
            'allSkills' => Skill::orderBy('category')->orderBy('name')->get(),
            'careerStatuses' => CareerStatus::cases(),
            'visibilities' => ProfileVisibility::cases(),
        ]);
    }

    public function update(
        Request $request,
        ProcessPortfolioImageAction $imageAction,
        RecalculateSeoIndexabilityAction $recalculateSeo
    ): RedirectResponse {
        $user = $request->user();
        /** @var StudentProfile $profile */
        $profile = $user->studentProfile()->with('skills')->firstOrFail();

        $validated = $request->validate([
            'headline' => ['nullable', 'string', 'max:191'],
            'bio_narrative' => ['nullable', 'string', 'max:5000'],
            'career_status' => ['required', Rule::enum(CareerStatus::class)],
            'current_company_or_campus' => ['nullable', 'string', 'max:191'],
            'current_role_or_major' => ['nullable', 'string', 'max:191'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'visibility' => ['required', Rule::enum(ProfileVisibility::class)],
            'consent_by_guardian' => ['nullable', 'boolean'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $avatarPath = $profile->avatar_path;
        if ($request->hasFile('avatar')) {
            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }
            $avatarPath = $imageAction->processAvatar($request->file('avatar'), $profile->id);
        }

        $consentChecked = $request->boolean('consent_by_guardian');
        $externalLinks = array_filter([
            'github' => $validated['github_url'] ?? null,
            'linkedin' => $validated['linkedin_url'] ?? null,
            'website' => $validated['website_url'] ?? null,
        ]);

        $profile->update([
            'headline' => $validated['headline'] ?? null,
            'bio_narrative' => $validated['bio_narrative'] ?? null,
            'avatar_path' => $avatarPath,
            'career_status' => $validated['career_status'],
            'current_company_or_campus' => $validated['current_company_or_campus'] ?? null,
            'current_role_or_major' => $validated['current_role_or_major'] ?? null,
            'external_links' => $externalLinks,
            'visibility' => $validated['visibility'],
            'consent_by_guardian' => $consentChecked,
            'consent_given_at' => $consentChecked ? ($profile->consent_given_at ?? now()) : null,
        ]);

        $existingVerified = $profile->skills->pluck('pivot.is_verified', 'id')->all();
        $syncSkills = [];
        foreach ($validated['skills'] ?? [] as $skillId) {
            $syncSkills[(int) $skillId] = [
                'is_verified' => (bool) ($existingVerified[$skillId] ?? false),
            ];
        }
        $profile->skills()->sync($syncSkills);

        $recalculateSeo->execute($profile->fresh());

        AuditLog::record($user->id, 'profile.updated', StudentProfile::class, $profile->id, [
            'visibility' => $profile->visibility->value,
            'consent_by_guardian' => $profile->consent_by_guardian,
            'seo_indexable' => $profile->fresh()->seo_indexable,
        ]);

        return redirect()->route('portal.profile.edit')
            ->with('status', 'Profil dan pengaturan privasi berhasil diperbarui.');
    }
}
