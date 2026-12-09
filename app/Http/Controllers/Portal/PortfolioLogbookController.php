<?php

namespace App\Http\Controllers\Portal;

use App\Actions\Media\ProcessPortfolioImageAction;
use App\Actions\Seo\RecalculateSeoIndexabilityAction;
use App\Enums\ApprovalStatus;
use App\Enums\LifecycleStatus;
use App\Enums\PortfolioCategory;
use App\Enums\PortfolioSourceType;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PortfolioItem;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioLogbookController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->studentProfile()
            ->with(['portfolioItems.skills'])
            ->firstOrFail();

        return view('portal.portfolios.index', [
            'profile' => $profile,
            'items' => $profile->portfolioItems()->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $profile = $request->user()->studentProfile()->firstOrFail();

        return view('portal.portfolios.form', [
            'profile' => $profile,
            'item' => new PortfolioItem(),
            'categories' => PortfolioCategory::cases(),
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function store(
        Request $request,
        ProcessPortfolioImageAction $imageAction,
        RecalculateSeoIndexabilityAction $recalculateSeo
    ): RedirectResponse {
        Gate::authorize('create', PortfolioItem::class);

        $user = $request->user();
        $profile = $user->studentProfile()->firstOrFail();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'category' => ['required', Rule::enum(PortfolioCategory::class)],
            'period_label' => ['nullable', 'string', 'max:100'],
            'organization_name' => ['nullable', 'string', 'max:191'],
            'problem_statement' => ['required', 'string', 'max:5000'],
            'process_and_role' => ['required', 'string', 'max:5000'],
            'outcome_summary' => ['required', 'string', 'max:5000'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'submit_now' => ['nullable', 'boolean'],
        ]);

        $coverPath = null;
        $galleryPaths = [];
        if ($request->hasFile('cover_image')) {
            $processed = $imageAction->execute($request->file('cover_image'), $profile->id);
            $coverPath = $processed['image_path'];
            $galleryPaths = [$processed['thumb_path']];
        }

        $isAlumni = $profile->lifecycle_status === LifecycleStatus::Graduated;
        $sourceType = $isAlumni ? PortfolioSourceType::AlumniSelf : PortfolioSourceType::SchoolLogbook;
        $approvalStatus = $isAlumni
            ? ApprovalStatus::Approved
            : ($request->boolean('submit_now') ? ApprovalStatus::Submitted : ApprovalStatus::Draft);

        $item = PortfolioItem::create([
            'student_profile_id' => $profile->id,
            'title' => $validated['title'],
            'slug' => PortfolioItem::generateUniqueSlug($validated['title']),
            'category' => $validated['category'],
            'source_type' => $sourceType,
            'period_label' => $validated['period_label'] ?? null,
            'organization_name' => $validated['organization_name'] ?? null,
            'problem_statement' => $validated['problem_statement'],
            'process_and_role' => $validated['process_and_role'],
            'outcome_summary' => $validated['outcome_summary'],
            'demo_url' => $validated['demo_url'] ?? null,
            'repo_url' => $validated['repo_url'] ?? null,
            'cover_image_path' => $coverPath,
            'keywords' => $validated['keywords'] ?? null,
            'gallery_paths' => $galleryPaths,
            'approval_status' => $approvalStatus,
            'is_locked' => false,
            'is_hidden_by_owner' => false,
        ]);

        $item->skills()->sync($validated['skills'] ?? []);
        $recalculateSeo->execute($profile);

        AuditLog::record($user->id, 'portfolio.created', PortfolioItem::class, $item->id, [
            'source_type' => $sourceType->value,
            'approval_status' => $approvalStatus->value,
        ]);

        return redirect()->route('portal.portfolios.index')
            ->with('status', 'Karya berhasil disimpan.');
    }

    public function edit(Request $request, PortfolioItem $portfolio): View
    {
        Gate::authorize('update', $portfolio);

        $portfolio->load('skills');

        return view('portal.portfolios.form', [
            'profile' => $request->user()->studentProfile,
            'item' => $portfolio,
            'categories' => PortfolioCategory::cases(),
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function update(
        Request $request,
        PortfolioItem $portfolio,
        ProcessPortfolioImageAction $imageAction,
        RecalculateSeoIndexabilityAction $recalculateSeo
    ): RedirectResponse {
        Gate::authorize('update', $portfolio);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'category' => ['required', Rule::enum(PortfolioCategory::class)],
            'period_label' => ['nullable', 'string', 'max:100'],
            'organization_name' => ['nullable', 'string', 'max:191'],
            'problem_statement' => ['required', 'string', 'max:5000'],
            'process_and_role' => ['required', 'string', 'max:5000'],
            'outcome_summary' => ['required', 'string', 'max:5000'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'submit_now' => ['nullable', 'boolean'],
        ]);

        $coverPath = $portfolio->cover_image_path;
        $galleryPaths = $portfolio->gallery_paths ?? [];
        if ($request->hasFile('cover_image')) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $processed = $imageAction->execute($request->file('cover_image'), $portfolio->student_profile_id);
            $coverPath = $processed['image_path'];
            $galleryPaths = [$processed['thumb_path']];
        }

        $nextStatus = $portfolio->approval_status;
        if ($portfolio->source_type === PortfolioSourceType::SchoolLogbook) {
            if ($request->boolean('submit_now')) {
                $nextStatus = ApprovalStatus::Submitted;
            } elseif ($portfolio->approval_status === ApprovalStatus::Approved) {
                // Require teacher re-review if an approved school logbook item is modified before graduation lock.
                $nextStatus = ApprovalStatus::Draft;
            }
        }

        $portfolio->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'period_label' => $validated['period_label'] ?? null,
            'organization_name' => $validated['organization_name'] ?? null,
            'problem_statement' => $validated['problem_statement'],
            'process_and_role' => $validated['process_and_role'],
            'outcome_summary' => $validated['outcome_summary'],
            'demo_url' => $validated['demo_url'] ?? null,
            'repo_url' => $validated['repo_url'] ?? null,
            'cover_image_path' => $coverPath,
            'keywords' => $validated['keywords'] ?? null,
            'gallery_paths' => $galleryPaths,
            'approval_status' => $nextStatus,
        ]);

        $portfolio->skills()->sync($validated['skills'] ?? []);
        $recalculateSeo->execute($portfolio->studentProfile);

        return redirect()->route('portal.portfolios.index')
            ->with('status', 'Karya berhasil diperbarui.');
    }

    public function submit(PortfolioItem $portfolio, RecalculateSeoIndexabilityAction $recalculateSeo): RedirectResponse
    {
        Gate::authorize('update', $portfolio);

        $portfolio->update([
            'approval_status' => ApprovalStatus::Submitted,
        ]);

        $recalculateSeo->execute($portfolio->studentProfile);

        return redirect()->route('portal.portfolios.index')
            ->with('status', 'Karya berhasil diajukan untuk review Guru Produktif.');
    }

    public function toggleHidden(PortfolioItem $portfolio, RecalculateSeoIndexabilityAction $recalculateSeo): RedirectResponse
    {
        Gate::authorize('toggleVisibility', $portfolio);

        $portfolio->update([
            'is_hidden_by_owner' => ! $portfolio->is_hidden_by_owner,
        ]);

        $recalculateSeo->execute($portfolio->studentProfile);

        return redirect()->route('portal.portfolios.index')
            ->with('status', 'Visibilitas karya berhasil diperbarui.');
    }

    public function destroy(PortfolioItem $portfolio, RecalculateSeoIndexabilityAction $recalculateSeo): RedirectResponse
    {
        Gate::authorize('delete', $portfolio);

        $profile = $portfolio->studentProfile;
        $portfolio->delete();

        $recalculateSeo->execute($profile);

        return redirect()->route('portal.portfolios.index')
            ->with('status', 'Karya berhasil dihapus.');
    }
}
