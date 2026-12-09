<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Major;
use App\Support\SitemapCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminMajorController extends Controller
{
    public function index(): View
    {
        $majors = Major::withCount(['studentProfiles', 'teachers'])
            ->orderBy('name')
            ->get();

        return view('admin.majors.index', [
            'majors' => $majors,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:majors,code'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'competency_summary' => ['nullable', 'string', 'max:2000'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $slug = $this->generateUniqueSlug($validated['name']);

        $major = Major::create([
            'code' => $code,
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'competency_summary' => $validated['competency_summary'] ?? null,
        ]);

        AuditLog::record($request->user()->id, 'admin.major_created', Major::class, $major->id, [
            'code' => $major->code,
            'name' => $major->name,
        ]);

        SitemapCache::invalidate();

        return redirect()->route('admin.majors.index')
            ->with('status', "Jurusan '{$major->code} - {$major->name}' berhasil ditambahkan.");
    }

    public function update(Request $request, Major $major): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('majors', 'code')->ignore($major->id)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'competency_summary' => ['nullable', 'string', 'max:2000'],
        ]);

        $slug = $major->name !== trim($validated['name'])
            ? $this->generateUniqueSlug($validated['name'], $major->id)
            : $major->slug;

        $major->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'competency_summary' => $validated['competency_summary'] ?? null,
        ]);

        AuditLog::record($request->user()->id, 'admin.major_updated', Major::class, $major->id, [
            'code' => $major->code,
            'name' => $major->name,
        ]);

        SitemapCache::invalidate();

        return redirect()->route('admin.majors.index')
            ->with('status', "Jurusan '{$major->code} - {$major->name}' berhasil diperbarui.");
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'jurusan';
        $candidate = $base;
        $suffix = 2;

        while (
            Major::query()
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
