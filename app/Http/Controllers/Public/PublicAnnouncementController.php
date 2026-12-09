<?php

namespace App\Http\Controllers\Public;

use App\Enums\AnnouncementCategory;
use App\Http\Controllers\Controller;
use App\Models\SchoolAnnouncement;
use App\Support\JsonLd;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicAnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $query = SchoolAnnouncement::published();

        $activeCategory = null;
        if ($categoryValue = $request->string('kategori')->trim()->value()) {
            $activeCategory = AnnouncementCategory::tryFrom($categoryValue);
            if ($activeCategory) {
                $query->where('category', $activeCategory->value);
            }
        }

        $announcements = $query->paginate(10)->withQueryString();

        $jsonLd = JsonLd::encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    'name' => 'Pengumuman Sekolah & Info BKK SMK Negeri 1 Nusantara',
                    'url' => route('public.pengumuman.index'),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pengumuman', 'item' => route('public.pengumuman.index')],
                    ],
                ],
            ],
        ]);

        return view('public.pengumuman-index', [
            'announcements' => $announcements,
            'categories' => AnnouncementCategory::cases(),
            'activeCategory' => $activeCategory,
            'robotsContent' => 'index, follow',
            'jsonLd' => $jsonLd,
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = SchoolAnnouncement::with('author:id,name')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $authorName = $announcement->author?->name ?: 'Tata Usaha SMK Negeri 1 Nusantara';

        $jsonLd = JsonLd::encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Article',
                    'headline' => $announcement->title,
                    'description' => $announcement->summary,
                    'datePublished' => $announcement->published_at?->toIso8601String(),
                    'dateModified' => $announcement->updated_at?->toIso8601String(),
                    'url' => route('public.pengumuman.show', $announcement->slug),
                    'author' => [
                        '@type' => 'Organization',
                        'name' => 'SMK Negeri 1 Nusantara',
                    ],
                    'publisher' => [
                        '@type' => 'EducationalOrganization',
                        'name' => 'SMK Negeri 1 Nusantara',
                        'url' => url('/'),
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pengumuman', 'item' => route('public.pengumuman.index')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $announcement->title, 'item' => route('public.pengumuman.show', $announcement->slug)],
                    ],
                ],
            ],
        ]);

        return view('public.pengumuman-show', [
            'announcement' => $announcement,
            'authorName' => $authorName,
            'robotsContent' => 'index, follow',
            'jsonLd' => $jsonLd,
        ]);
    }
}
