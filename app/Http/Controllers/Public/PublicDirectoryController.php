<?php

namespace App\Http\Controllers\Public;

use App\Enums\ApprovalStatus;
use App\Enums\CareerStatus;
use App\Enums\LifecycleStatus;
use App\Enums\PortfolioCategory;
use App\Enums\ProfileVisibility;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\PortfolioComment;
use App\Models\PortfolioItem;
use App\Models\SchoolAnnouncement;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Support\JsonLd;
use App\Support\PublicPortalCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicDirectoryController extends Controller
{
    public function home(): View
    {
        $majors = Major::withCount([
            'studentProfiles' => fn ($q) => $q->where('seo_indexable', true),
            'portfolioItems' => fn ($q) => $q
                ->where('approval_status', ApprovalStatus::Approved)
                ->where('is_hidden_by_owner', false)
                ->whereNull('taken_down_at')
                ->whereHas('studentProfile', fn ($pq) => $pq->where('visibility', ProfileVisibility::Public)),
        ])->orderBy('name')->get();

        $cohorts = StudentProfile::where('seo_indexable', true)
            ->selectRaw('cohort_year, COUNT(*) as total')
            ->groupBy('cohort_year')
            ->orderByDesc('cohort_year')
            ->get();

        $skills = Skill::withCount([
            'studentProfiles' => fn ($q) => $q->where('seo_indexable', true),
        ])->orderByDesc('student_profiles_count')->limit(12)->get();

        $announcements = SchoolAnnouncement::published()->limit(3)->get();

        $cached = PublicPortalCache::rememberHome(function () use ($majors): array {
            $featuredAlumni = StudentProfile::with(['user', 'major', 'skills'])
                ->where('seo_indexable', true)
                ->latest('updated_at')
                ->limit(6)
                ->get()
                ->map(fn (StudentProfile $p) => $this->toPublicProfileCard($p))
                ->all();

            $careerCounts = StudentProfile::where('lifecycle_status', LifecycleStatus::Graduated)
                ->selectRaw('career_status, COUNT(*) as total')
                ->groupBy('career_status')
                ->pluck('total', 'career_status');

            $workingCount = (int) ($careerCounts[CareerStatus::Working->value] ?? 0);
            $studyingCount = (int) ($careerCounts[CareerStatus::Studying->value] ?? 0);
            $entrepreneurCount = (int) ($careerCounts[CareerStatus::Entrepreneur->value] ?? 0);

            $schoolStats = [
                'majors_count' => $majors->count(),
                'alumni_count' => (int) $careerCounts->sum(),
                'works_count' => PortfolioItem::where('approval_status', ApprovalStatus::Approved)
                    ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
                    ->whereHas('studentProfile', fn ($q) => $q->where('visibility', ProfileVisibility::Public))
                    ->count(),
                'tracer_absorbed_count' => $workingCount + $studyingCount + $entrepreneurCount,
                'working_count' => $workingCount,
                'studying_count' => $studyingCount,
                'entrepreneur_count' => $entrepreneurCount,
            ];

            $featuredWorks = PortfolioItem::with(['studentProfile.user', 'studentProfile.major', 'skills'])
                ->where('approval_status', ApprovalStatus::Approved)
                ->where('is_hidden_by_owner', false)
                ->whereNull('taken_down_at')
                ->whereHas('studentProfile', fn ($q) => $q->where('visibility', ProfileVisibility::Public))
                ->latest()
                ->limit(3)
                ->get()
                ->map(fn (PortfolioItem $w) => $this->toPublicWorkCard($w))
                ->all();

            $jsonLd = JsonLd::encode([
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'WebSite',
                        'name' => config('app.name', 'Portal Alumni SMK'),
                        'url' => url('/'),
                        'potentialAction' => [
                            '@type' => 'SearchAction',
                            'target' => url('/alumni').'?q={search_term_string}',
                            'query-input' => 'required name=search_term_string',
                        ],
                    ],
                    [
                        '@type' => 'EducationalOrganization',
                        'name' => 'SMK Negeri 1 Purwokerto',
                        'url' => url('/'),
                        'description' => 'Portal resmi kelulusan, logbook karya siswa, dan direktori alumni terverifikasi SMK Negeri 1 Purwokerto.',
                    ],
                ],
            ]);

            return [
                'featuredAlumni' => $featuredAlumni,
                'schoolStats' => $schoolStats,
                'featuredWorks' => $featuredWorks,
                'robotsContent' => 'index, follow',
                'jsonLd' => $jsonLd,
            ];
        });

        return view('public.home', [
            'majors' => $majors,
            'cohorts' => $cohorts,
            'skills' => $skills,
            'announcements' => $announcements,
            'featuredAlumni' => collect($cached['featuredAlumni']),
            'schoolStats' => $cached['schoolStats'],
            'featuredWorks' => collect($cached['featuredWorks']),
            'robotsContent' => $cached['robotsContent'],
            'jsonLd' => $cached['jsonLd'],
        ]);
    }

    public function karyaIndex(Request $request): View
    {
        $query = PortfolioItem::with(['studentProfile.user', 'studentProfile.major', 'skills'])
            ->withCount(['comments' => fn ($q) => $q->where('is_approved', true)])
            ->where('approval_status', ApprovalStatus::Approved)
            ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
            ->whereHas('studentProfile', fn ($q) => $q->where('visibility', ProfileVisibility::Public));

        if ($majorSlug = $request->string('jurusan')->trim()->value()) {
            $query->whereHas('studentProfile.major', fn ($q) => $q->where('slug', $majorSlug));
        }

        if ($categoryValue = $request->string('kategori')->trim()->value()) {
            $category = PortfolioCategory::tryFrom($categoryValue);
            if ($category) {
                $query->where('category', $category->value);
            }
        }

        if ($search = $request->string('q')->trim()->value()) {
            $useFullText = mb_strlen($search) >= 3 && DB::getDriverName() === 'mysql';
            $query->where(function ($q) use ($search, $useFullText): void {
                if ($useFullText) {
                    $q->whereFullText(['title', 'problem_statement', 'outcome_summary'], $search)
                        ->orWhere('title', 'like', "%{$search}%");
                } else {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('keywords', 'like', "%{$search}%")
                        ->orWhere('problem_statement', 'like', "%{$search}%")
                        ->orWhere('outcome_summary', 'like', "%{$search}%");
                }

                $q->orWhere('keywords', 'like', "%{$search}%")
                    ->orWhereHas('studentProfile.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('skills', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        $works = $query->latest()->paginate(12)->withQueryString();
        $works->setCollection(
            $works->getCollection()->map(fn (PortfolioItem $w) => $this->toPublicWorkCard($w))
        );

        $jsonLd = JsonLd::encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    'name' => 'Galeri Karya & Portofolio Siswa SMK Negeri 1 Nusantara',
                    'url' => route('public.karya.index'),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Galeri Karya', 'item' => route('public.karya.index')],
                    ],
                ],
            ],
        ]);

        return view('public.karya-index', [
            'works' => $works,
            'majors' => Major::orderBy('name')->get(),
            'categories' => PortfolioCategory::cases(),
            'robotsContent' => 'index, follow',
            'jsonLd' => $jsonLd,
        ]);
    }

    public function alumniIndex(Request $request): View
    {
        $query = StudentProfile::with(['user', 'major', 'skills'])
            ->where('seo_indexable', true);

        if ($majorSlug = $request->string('jurusan')->trim()->value()) {
            $query->whereHas('major', fn ($q) => $q->where('slug', $majorSlug));
        }

        if ($cohort = $request->integer('angkatan')) {
            $query->where('cohort_year', $cohort);
        }

        if ($career = $request->string('karir')->trim()->value()) {
            $query->where('career_status', $career);
        }

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search): void {
                $q->whereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhere('headline', 'like', "%{$search}%")
                    ->orWhereHas('skills', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        $profiles = $query->latest('updated_at')->paginate(12)->withQueryString();
        $cards = $profiles->getCollection()->map(fn (StudentProfile $p) => $this->toPublicProfileCard($p));
        $profiles->setCollection($cards);

        $jsonLd = JsonLd::encode([
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Direktori Alumni & Talenta SMK',
            'url' => route('public.alumni.index'),
        ]);

        return view('public.alumni-index', [
            'profiles' => $profiles,
            'majors' => Major::orderBy('name')->get(),
            'cohorts' => StudentProfile::where('seo_indexable', true)->distinct()->orderByDesc('cohort_year')->pluck('cohort_year'),
            'robotsContent' => 'index, follow',
            'jsonLd' => $jsonLd,
        ]);
    }

    public function alumniShow(string $slug): Response
    {
        $profile = StudentProfile::with([
            'user',
            'major',
            'skills',
            'portfolioItems' => fn ($q) => $q
                ->where('approval_status', ApprovalStatus::Approved)
                ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
                ->with('skills')
                ->latest(),
            'certificates' => fn ($q) => $q
                ->where('verification_status', VerificationStatus::Verified)
                ->where('show_on_public_profile', true)
                ->latest(),
        ])->where('public_slug', $slug)->firstOrFail();

        if ($profile->visibility === ProfileVisibility::Private) {
            abort(404);
        }

        $isUnlisted = $profile->visibility === ProfileVisibility::Unlisted;
        $isIndexable = $profile->visibility === ProfileVisibility::Public && $profile->seo_indexable;

        $robotsContent = match (true) {
            $isUnlisted => 'noindex, nofollow',
            $isIndexable => 'index, follow',
            default => 'noindex, follow',
        };

        $vm = $this->toPublicProfileDetail($profile);

        $credentials = collect($vm['certificates'])->map(fn (array $cert) => [
            '@type' => 'EducationalOccupationalCredential',
            'name' => $cert['title'],
            'credentialCategory' => $cert['issuer_type'],
            'recognizedBy' => [
                '@type' => 'Organization',
                'name' => $cert['issuer_name'],
            ],
        ])->values()->all();

        $jsonLd = JsonLd::encode([
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            'url' => route('public.alumni.show', $vm['public_slug']),
            'mainEntity' => [
                '@type' => 'Person',
                'name' => $vm['name'],
                'jobTitle' => $vm['headline'] ?: $vm['major_name'],
                'description' => str($vm['bio_narrative'])->limit(240)->value(),
                'alumniOf' => [
                    '@type' => 'EducationalOrganization',
                    'name' => 'SMK Negeri 1 Nusantara',
                ],
                'knowsAbout' => collect($vm['skills'])->pluck('name')->values()->all(),
                'hasCredential' => $credentials,
            ],
        ]);

        $response = response()->view('public.alumni-show', [
            'profile' => $vm,
            'robotsContent' => $robotsContent,
            'jsonLd' => $jsonLd,
        ]);

        if (! $isIndexable) {
            $response->headers->set('X-Robots-Tag', $robotsContent);
        }

        return $response;
    }

    public function portfolioShow(Request $request, string $slug): Response
    {
        $item = PortfolioItem::with([
            'studentProfile.user',
            'studentProfile.major',
            'skills',
            'comments' => fn ($q) => $q->where('is_approved', true)->latest(),
        ])
            ->where('slug', $slug)
            ->where('approval_status', ApprovalStatus::Approved)
            ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
            ->firstOrFail();

        $owner = $item->studentProfile;
        if ($owner->visibility === ProfileVisibility::Private) {
            abort(404);
        }

        $viewedIds = $request->session()->get('viewed_portfolios', []);
        $viewsCount = (int) $item->views_count;
        if (! in_array($item->id, $viewedIds, true)) {
            DB::table('portfolio_items')->where('id', $item->id)->increment('views_count');
            $viewedIds[] = $item->id;
            $request->session()->put('viewed_portfolios', $viewedIds);
            $viewsCount++;
        }

        $likedIds = $request->session()->get('liked_portfolios', []);
        $isLikedByVisitor = in_array($item->id, $likedIds, true);

        $isOwnerPublic = $owner->visibility === ProfileVisibility::Public;
        $isIndexable = $isOwnerPublic && $item->combinedNarrativeWordCount() >= 120;
        $robotsContent = $isIndexable
            ? 'index, follow'
            : ($owner->visibility === ProfileVisibility::Unlisted ? 'noindex, nofollow' : 'noindex, follow');

        $keywords = $item->keywordList();

        $vm = [
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'category_label' => $item->category->label(),
            'period_label' => $item->period_label,
            'organization_name' => $item->organization_name,
            'problem_statement' => $item->problem_statement,
            'process_and_role' => $item->process_and_role,
            'outcome_summary' => $item->outcome_summary,
            'demo_url' => $item->demo_url,
            'repo_url' => $item->repo_url,
            'cover_image_url' => $item->coverImageUrl(),
            'keywords' => $keywords,
            'views_count' => $viewsCount,
            'likes_count' => (int) $item->likes_count,
            'liked_by_visitor' => $isLikedByVisitor,
            'comments_count' => $item->comments->count(),
            'published_at_label' => ($item->reviewed_at ?? $item->created_at)?->translatedFormat('d M Y'),
            'teacher_endorsement_note' => $item->teacher_endorsement_note,
            'skills' => $item->skills->map(fn ($s) => ['name' => $s->name, 'slug' => $s->slug])->all(),
            'owner_name' => $owner->user->name,
            'owner_slug' => $owner->public_slug,
            'owner_headline' => $owner->headline,
            'owner_avatar_url' => $owner->avatar_path ? asset('storage/'.$owner->avatar_path) : null,
            'owner_career_label' => $owner->career_status->label(),
            'owner_company' => $owner->current_company_or_campus,
            'major_name' => $owner->major->name,
            'major_code' => $owner->major->code,
            'major_slug' => $owner->major->slug,
            'cohort_year' => $owner->cohort_year,
        ];

        $comments = $item->comments->map(fn (PortfolioComment $comment) => [
            'author_name' => $comment->author_name,
            'author_role' => $comment->author_role ?: 'Pengunjung',
            'body' => $comment->body,
            'created_at_human' => $comment->created_at?->diffForHumans() ?? 'Baru saja',
        ])->all();

        $relatedWorks = PortfolioItem::with(['studentProfile.user', 'studentProfile.major', 'skills'])
            ->withCount(['comments' => fn ($q) => $q->where('is_approved', true)])
            ->where('id', '!=', $item->id)
            ->where('approval_status', ApprovalStatus::Approved)
            ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
            ->whereHas('studentProfile', fn ($q) => $q->where('visibility', ProfileVisibility::Public))
            ->orderByRaw('CASE WHEN EXISTS (SELECT 1 FROM student_profiles sp WHERE sp.id = portfolio_items.student_profile_id AND sp.major_id = ?) THEN 0 ELSE 1 END', [$owner->major_id])
            ->latest('views_count')
            ->limit(3)
            ->get()
            ->map(fn (PortfolioItem $w) => $this->toPublicWorkCard($w))
            ->all();

        $jsonLd = JsonLd::encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CreativeWork',
                    'name' => $vm['title'],
                    'url' => route('public.karya.show', $vm['slug']),
                    'description' => str($vm['outcome_summary'])->limit(200)->value(),
                    'author' => [
                        '@type' => 'Person',
                        'name' => $vm['owner_name'],
                        'url' => route('public.alumni.show', $vm['owner_slug']),
                    ],
                    'keywords' => implode(', ', $keywords),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $vm['major_name'], 'item' => route('public.jurusan.show', $vm['major_slug'])],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $vm['owner_name'], 'item' => route('public.alumni.show', $vm['owner_slug'])],
                        ['@type' => 'ListItem', 'position' => 4, 'name' => $vm['title'], 'item' => route('public.karya.show', $vm['slug'])],
                    ],
                ],
            ],
        ]);

        $response = response()->view('public.karya-show', [
            'work' => $vm,
            'comments' => $comments,
            'relatedWorks' => $relatedWorks,
            'robotsContent' => $robotsContent,
            'jsonLd' => $jsonLd,
        ]);

        if (! $isIndexable) {
            $response->headers->set('X-Robots-Tag', $robotsContent);
        }

        return $response;
    }

    public function togglePortfolioLike(Request $request, string $slug): RedirectResponse|JsonResponse
    {
        $item = PortfolioItem::where('slug', $slug)
            ->where('approval_status', ApprovalStatus::Approved)
            ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
            ->firstOrFail();

        $likedIds = $request->session()->get('liked_portfolios', []);
        $alreadyLiked = in_array($item->id, $likedIds, true);

        if ($alreadyLiked) {
            $likedIds = array_values(array_diff($likedIds, [$item->id]));
            DB::table('portfolio_items')
                ->where('id', $item->id)
                ->where('likes_count', '>', 0)
                ->decrement('likes_count');
            $liked = false;
        } else {
            $likedIds[] = $item->id;
            DB::table('portfolio_items')
                ->where('id', $item->id)
                ->increment('likes_count');
            $liked = true;
        }

        $request->session()->put('liked_portfolios', $likedIds);
        $likesCount = (int) DB::table('portfolio_items')->where('id', $item->id)->value('likes_count');

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => $liked,
                'likes_count' => $likesCount,
            ]);
        }

        return back();
    }

    public function storePortfolioComment(Request $request, string $slug): RedirectResponse
    {
        $item = PortfolioItem::where('slug', $slug)
            ->where('approval_status', ApprovalStatus::Approved)
            ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
            ->firstOrFail();

        $validated = $request->validate([
            'author_name' => $request->user() ? ['nullable', 'string', 'max:100'] : ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $user = $request->user();
        $authorName = $user?->name ?? trim((string) $validated['author_name']);
        $authorRole = $user ? match ($user->role->value) {
            'teacher' => 'Guru Pembimbing',
            'admin' => 'Admin Sekolah',
            default => 'Siswa / Alumni',
        } : 'Pengunjung';

        PortfolioComment::create([
            'portfolio_item_id' => $item->id,
            'user_id' => $user?->id,
            'author_name' => $authorName,
            'author_role' => $authorRole,
            'body' => trim((string) $validated['body']),
            'is_approved' => true,
        ]);

        return redirect()->to(route('public.karya.show', $slug).'#komentar')
            ->with('comment_status', 'Komentar Anda berhasil dipublikasikan.');
    }

    public function cohortHub(int $tahun): View
    {
        $profiles = StudentProfile::with(['user', 'major', 'skills'])
            ->where('seo_indexable', true)
            ->where('cohort_year', $tahun)
            ->latest('updated_at')
            ->get()
            ->map(fn (StudentProfile $p) => $this->toPublicProfileCard($p));

        $robotsContent = $profiles->isNotEmpty() ? 'index, follow' : 'noindex, follow';

        $jsonLd = JsonLd::encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    'name' => "Alumni & Siswa Angkatan {$tahun}",
                    'url' => route('public.angkatan.show', $tahun),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => "Angkatan {$tahun}", 'item' => route('public.angkatan.show', $tahun)],
                    ],
                ],
            ],
        ]);

        return view('public.hub-angkatan', [
            'year' => $tahun,
            'profiles' => $profiles,
            'robotsContent' => $robotsContent,
            'jsonLd' => $jsonLd,
        ]);
    }

    public function majorHub(string $slug): View
    {
        $major = Major::where('slug', $slug)->firstOrFail();

        $profiles = StudentProfile::with(['user', 'major', 'skills'])
            ->where('seo_indexable', true)
            ->where('major_id', $major->id)
            ->latest('updated_at')
            ->get()
            ->map(fn (StudentProfile $p) => $this->toPublicProfileCard($p));

        $jsonLd = JsonLd::encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    'name' => "Talenta & Alumni {$major->name}",
                    'url' => route('public.jurusan.show', $major->slug),
                ],
                [
                    '@type' => 'EducationalOrganization',
                    'name' => "SMK Negeri 1 Nusantara — {$major->name}",
                    'description' => $major->description,
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $major->name, 'item' => route('public.jurusan.show', $major->slug)],
                    ],
                ],
            ],
        ]);

        return view('public.hub-jurusan', [
            'major' => $major,
            'profiles' => $profiles,
            'robotsContent' => 'index, follow',
            'jsonLd' => $jsonLd,
        ]);
    }

    public function skillHub(string $slug): View
    {
        $skill = Skill::where('slug', $slug)->firstOrFail();

        $profiles = StudentProfile::with(['user', 'major', 'skills'])
            ->where('seo_indexable', true)
            ->whereHas('skills', fn ($q) => $q->where('skills.id', $skill->id))
            ->latest('updated_at')
            ->get()
            ->map(fn (StudentProfile $p) => $this->toPublicProfileCard($p));

        $works = PortfolioItem::with(['studentProfile.user', 'studentProfile.major'])
            ->where('approval_status', ApprovalStatus::Approved)
            ->where('is_hidden_by_owner', false)
                    ->whereNull('taken_down_at')
            ->whereHas('studentProfile', fn ($q) => $q->where('visibility', ProfileVisibility::Public))
            ->whereHas('skills', fn ($q) => $q->where('skills.id', $skill->id))
            ->latest()
            ->get()
            ->map(fn (PortfolioItem $w) => [
                'title' => $w->title,
                'slug' => $w->slug,
                'category_label' => $w->category->label(),
                'owner_name' => $w->studentProfile->user->name,
                'owner_slug' => $w->studentProfile->public_slug,
            ]);

        $totalPublished = $profiles->count() + $works->count();
        $robotsContent = $totalPublished >= 2 ? 'index, follow' : 'noindex, follow';

        $jsonLd = JsonLd::encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    'name' => "Portofolio Keahlian {$skill->name}",
                    'url' => route('public.keahlian.show', $skill->slug),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $skill->name, 'item' => route('public.keahlian.show', $skill->slug)],
                    ],
                ],
            ],
        ]);

        return view('public.hub-keahlian', [
            'skill' => $skill,
            'profiles' => $profiles,
            'works' => $works,
            'robotsContent' => $robotsContent,
            'jsonLd' => $jsonLd,
        ]);
    }

    /**
     * Strict Public Work Card DTO — NEVER includes NISN, birth_date, email, or SKL number.
     *
     * @return array<string, mixed>
     */
    private function toPublicWorkCard(PortfolioItem $work): array
    {
        $owner = $work->studentProfile;

        return [
            'title' => $work->title,
            'slug' => $work->slug,
            'category_value' => $work->category->value,
            'category_label' => $work->category->label(),
            'period_label' => $work->period_label,
            'organization_name' => $work->organization_name,
            'outcome_excerpt' => str((string) $work->outcome_summary)->limit(140)->value(),
            'cover_image_url' => $work->coverImageUrl(),
            'keywords' => $work->keywordList(),
            'views_count' => (int) $work->views_count,
            'likes_count' => (int) $work->likes_count,
            'comments_count' => (int) ($work->comments_count ?? $work->comments()->where('is_approved', true)->count()),
            'teacher_endorsement_note' => $work->teacher_endorsement_note,
            'owner_name' => $owner->user->name,
            'owner_slug' => $owner->public_slug,
            'major_name' => $owner->major->name,
            'major_code' => $owner->major->code,
            'major_slug' => $owner->major->slug,
            'cohort_year' => $owner->cohort_year,
            'skills' => $work->skills->map(fn ($s) => [
                'name' => $s->name,
                'slug' => $s->slug,
            ])->all(),
        ];
    }

    /**
     * Strict Public Card DTO — NEVER includes NISN, birth_date, email, or SKL number.
     *
     * @return array<string, mixed>
     */
    private function toPublicProfileCard(StudentProfile $profile): array
    {
        return [
            'name' => $profile->user->name,
            'public_slug' => $profile->public_slug,
            'headline' => $profile->headline,
            'major_name' => $profile->major->name,
            'major_code' => $profile->major->code,
            'major_slug' => $profile->major->slug,
            'cohort_year' => $profile->cohort_year,
            'current_grade' => $profile->current_grade,
            'career_status_label' => $profile->career_status->label(),
            'current_company_or_campus' => $profile->current_company_or_campus,
            'avatar_url' => $profile->avatar_path ? asset('storage/'.$profile->avatar_path) : null,
            'skills' => $profile->skills->map(fn ($s) => [
                'name' => $s->name,
                'slug' => $s->slug,
                'is_verified' => (bool) $s->pivot->is_verified,
            ])->all(),
        ];
    }

    /**
     * Strict Public Detail DTO — NEVER includes NISN, birth_date, email, or SKL number.
     *
     * @return array<string, mixed>
     */
    private function toPublicProfileDetail(StudentProfile $profile): array
    {
        return array_merge($this->toPublicProfileCard($profile), [
            'bio_narrative' => (string) $profile->bio_narrative,
            'current_role_or_major' => $profile->current_role_or_major,
            'external_links' => $profile->external_links ?? [],
            'works' => $profile->portfolioItems->map(fn (PortfolioItem $w) => [
                'title' => $w->title,
                'slug' => $w->slug,
                'category_label' => $w->category->label(),
                'period_label' => $w->period_label,
                'outcome_excerpt' => str((string) $w->outcome_summary)->limit(160)->value(),
                'cover_image_url' => $w->cover_image_path ? asset('storage/'.$w->cover_image_path) : null,
                'teacher_endorsement_note' => $w->teacher_endorsement_note,
                'skills' => $w->skills->map(fn ($s) => ['name' => $s->name, 'slug' => $s->slug])->all(),
            ])->all(),
            'certificates' => $profile->certificates->map(fn ($c) => [
                'title' => $c->title,
                'issuer_name' => $c->issuer_name,
                'issuer_type' => $c->issuer_type->label(),
                'issued_at' => $c->issued_at?->format('Y-m-d'),
            ])->all(),
        ]);
    }
}
