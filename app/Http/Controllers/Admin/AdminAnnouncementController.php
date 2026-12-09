<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AnnouncementCategory;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SchoolAnnouncement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = SchoolAnnouncement::with('author:id,name')
            ->orderByDesc('is_pinned')
            ->latest('updated_at')
            ->paginate(15);

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'categories' => AnnouncementCategory::cases(),
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.form', [
            'announcement' => null,
            'categories' => AnnouncementCategory::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::enum(AnnouncementCategory::class)],
            'summary' => ['required', 'string', 'max:320'],
            'body' => ['required', 'string'],
            'is_pinned' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $announcement = SchoolAnnouncement::create([
            'title' => $validated['title'],
            'slug' => SchoolAnnouncement::generateUniqueSlug($validated['title']),
            'category' => $validated['category'],
            'summary' => $validated['summary'],
            'body' => $validated['body'],
            'is_pinned' => (bool) ($validated['is_pinned'] ?? false),
            'published_at' => $validated['published_at'] ?? null,
            'author_id' => $request->user()->id,
        ]);

        AuditLog::record($request->user()->id, 'admin.announcement_created', SchoolAnnouncement::class, $announcement->id, [
            'title' => $announcement->title,
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('status', "Pengumuman '{$announcement->title}' berhasil dibuat.");
    }

    public function edit(SchoolAnnouncement $announcement): View
    {
        return view('admin.announcements.form', [
            'announcement' => $announcement,
            'categories' => AnnouncementCategory::cases(),
        ]);
    }

    public function update(Request $request, SchoolAnnouncement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::enum(AnnouncementCategory::class)],
            'summary' => ['required', 'string', 'max:320'],
            'body' => ['required', 'string'],
            'is_pinned' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $slug = $announcement->title !== $validated['title']
            ? SchoolAnnouncement::generateUniqueSlug($validated['title'], $announcement->id)
            : $announcement->slug;

        $announcement->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'summary' => $validated['summary'],
            'body' => $validated['body'],
            'is_pinned' => (bool) ($validated['is_pinned'] ?? false),
            'published_at' => $validated['published_at'] ?? null,
        ]);

        AuditLog::record($request->user()->id, 'admin.announcement_updated', SchoolAnnouncement::class, $announcement->id, [
            'title' => $announcement->title,
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('status', "Pengumuman '{$announcement->title}' berhasil diperbarui.");
    }

    public function destroy(Request $request, SchoolAnnouncement $announcement): RedirectResponse
    {
        $title = $announcement->title;
        $id = $announcement->id;
        $announcement->delete();

        AuditLog::record($request->user()->id, 'admin.announcement_deleted', SchoolAnnouncement::class, $id, [
            'title' => $title,
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('status', "Pengumuman '{$title}' berhasil dihapus.");
    }
}
