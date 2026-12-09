<?php

namespace App\Http\Controllers\Public;

use App\Enums\ApprovalStatus;
use App\Enums\ProfileVisibility;
use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\PortfolioItem;
use App\Models\SchoolAnnouncement;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Support\SitemapCache;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    private const CHUNK_SIZE = 1000;

    public function index(): Response
    {
        $urls = $this->getCachedUrls();

        if (count($urls) > self::CHUNK_SIZE) {
            $chunks = (int) ceil(count($urls) / self::CHUNK_SIZE);
            $xml = $this->renderSitemapIndex($chunks);
        } else {
            $xml = $this->renderUrlSet($urls);
        }

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    public function chunk(int $page): Response
    {
        $urls = $this->getCachedUrls();
        $chunks = array_chunk($urls, self::CHUNK_SIZE);

        abort_if(! isset($chunks[$page - 1]), 404);

        return response($this->renderUrlSet($chunks[$page - 1]), 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /portal',
            'Disallow: /teacher',
            'Disallow: /cek-kelulusan',
            'Disallow: /skl',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    /**
     * @return array<int, array{loc: string, lastmod: string, priority: string}>
     */
    private function getCachedUrls(): array
    {
        return Cache::remember(SitemapCache::CACHE_KEY, now()->addHours(6), function (): array {
            $urls = [
                ['loc' => url('/'), 'lastmod' => now()->toDateString(), 'priority' => '1.0'],
                ['loc' => route('public.alumni.index'), 'lastmod' => now()->toDateString(), 'priority' => '0.9'],
                ['loc' => route('public.karya.index'), 'lastmod' => now()->toDateString(), 'priority' => '0.8'],
                ['loc' => route('public.pengumuman.index'), 'lastmod' => now()->toDateString(), 'priority' => '0.8'],
            ];

            foreach (Major::all(['slug', 'updated_at']) as $major) {
                $urls[] = [
                    'loc' => route('public.jurusan.show', $major->slug),
                    'lastmod' => ($major->updated_at ?? now())->toDateString(),
                    'priority' => '0.8',
                ];
            }

            $cohorts = StudentProfile::where('seo_indexable', true)
                ->selectRaw('cohort_year, MAX(updated_at) as last_updated')
                ->groupBy('cohort_year')
                ->get();

            foreach ($cohorts as $cohort) {
                $urls[] = [
                    'loc' => route('public.angkatan.show', $cohort->cohort_year),
                    'lastmod' => substr((string) $cohort->last_updated, 0, 10) ?: now()->toDateString(),
                    'priority' => '0.7',
                ];
            }

            $skills = Skill::withCount([
                'studentProfiles' => fn ($q) => $q->where('seo_indexable', true),
                'portfolioItems' => fn ($q) => $q
                    ->where('approval_status', ApprovalStatus::Approved)
                    ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
                    ->whereHas('studentProfile', fn ($pq) => $pq->where('visibility', ProfileVisibility::Public)),
            ])->get();

            foreach ($skills as $skill) {
                if (($skill->student_profiles_count + $skill->portfolio_items_count) >= 2) {
                    $urls[] = [
                        'loc' => route('public.keahlian.show', $skill->slug),
                        'lastmod' => ($skill->updated_at ?? now())->toDateString(),
                        'priority' => '0.7',
                    ];
                }
            }

            $profiles = StudentProfile::where('seo_indexable', true)
                ->where('visibility', ProfileVisibility::Public)
                ->get(['public_slug', 'updated_at']);

            foreach ($profiles as $profile) {
                $urls[] = [
                    'loc' => route('public.alumni.show', $profile->public_slug),
                    'lastmod' => ($profile->updated_at ?? now())->toDateString(),
                    'priority' => '0.8',
                ];
            }

            $works = PortfolioItem::where('approval_status', ApprovalStatus::Approved)
                ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
                ->whereHas('studentProfile', fn ($q) => $q->where('visibility', ProfileVisibility::Public))
                ->get(['slug', 'problem_statement', 'process_and_role', 'outcome_summary', 'updated_at']);

            foreach ($works as $work) {
                if ($work->combinedNarrativeWordCount() >= 120) {
                    $urls[] = [
                        'loc' => route('public.karya.show', $work->slug),
                        'lastmod' => ($work->updated_at ?? now())->toDateString(),
                        'priority' => '0.7',
                    ];
                }
            }

            $announcements = SchoolAnnouncement::published()->get(['slug', 'updated_at', 'published_at']);
            foreach ($announcements as $announcement) {
                $urls[] = [
                    'loc' => route('public.pengumuman.show', $announcement->slug),
                    'lastmod' => ($announcement->updated_at ?? $announcement->published_at ?? now())->toDateString(),
                    'priority' => '0.7',
                ];
            }

            return $urls;
        });
    }

    /**
     * @param  array<int, array{loc: string, lastmod: string, priority: string}>  $urls
     */
    private function renderUrlSet(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $loc = htmlspecialchars($url['loc'], ENT_XML1, 'UTF-8');
            $lastmod = htmlspecialchars($url['lastmod'], ENT_XML1, 'UTF-8');
            $priority = htmlspecialchars($url['priority'], ENT_XML1, 'UTF-8');
            $xml .= "  <url><loc>{$loc}</loc><lastmod>{$lastmod}</lastmod><priority>{$priority}</priority></url>\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }

    private function renderSitemapIndex(int $chunks): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        for ($i = 1; $i <= $chunks; $i++) {
            $loc = htmlspecialchars(route('sitemap.chunk', $i), ENT_XML1, 'UTF-8');
            $xml .= "  <sitemap><loc>{$loc}</loc></sitemap>\n";
        }

        $xml .= '</sitemapindex>';

        return $xml;
    }
}
