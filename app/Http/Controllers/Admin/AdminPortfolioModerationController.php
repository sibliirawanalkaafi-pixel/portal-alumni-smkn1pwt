<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Major;
use App\Models\PortfolioComment;
use App\Models\PortfolioItem;
use App\Support\PublicPortalCache;
use App\Support\SitemapCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminPortfolioModerationController extends Controller
{
    public function index(Request $request): View
    {
        $query = PortfolioItem::with(['studentProfile.user', 'studentProfile.major', 'takenDownBy'])
            ->withCount('comments')
            ->latest();

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('keywords', 'like', "%{$search}%")
                    ->orWhereHas('studentProfile.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($majorSlug = $request->string('jurusan')->trim()->value()) {
            $query->whereHas('studentProfile.major', fn ($q) => $q->where('slug', $majorSlug));
        }

        $status = $request->string('status')->trim()->value();
        if ($status === 'taken_down') {
            $query->whereNotNull('taken_down_at');
        } elseif ($status === 'active') {
            $query->whereNull('taken_down_at');
        } elseif ($status !== '' && $status !== 'all') {
            $query->where('approval_status', $status);
        }

        $items = $query->paginate(15)->withQueryString();
        $recentComments = PortfolioComment::with('portfolioItem:id,title,slug')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.portfolios.index', [
            'items' => $items,
            'majors' => Major::orderBy('name')->get(),
            'recentComments' => $recentComments,
            'stats' => [
                'total' => PortfolioItem::count(),
                'taken_down' => PortfolioItem::whereNotNull('taken_down_at')->count(),
                'comments' => PortfolioComment::count(),
            ],
        ]);
    }

    public function takeDown(Request $request, PortfolioItem $portfolio): RedirectResponse
    {
        $validated = $request->validate([
            'taken_down_reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        DB::table('portfolio_items')
            ->where('id', $portfolio->id)
            ->update([
                'taken_down_at' => now(),
                'taken_down_by' => $request->user()->id,
                'taken_down_reason' => trim($validated['taken_down_reason']),
                'updated_at' => now(),
            ]);

        SitemapCache::invalidate();
        PublicPortalCache::invalidate();

        AuditLog::record($request->user()->id, 'portfolio.take_down', PortfolioItem::class, $portfolio->id, [
            'title' => $portfolio->title,
            'reason' => $validated['taken_down_reason'],
        ]);

        return back()->with('status', "Karya \"{$portfolio->title}\" berhasil di-take down dari tampilan publik.");
    }

    public function restore(Request $request, PortfolioItem $portfolio): RedirectResponse
    {
        DB::table('portfolio_items')
            ->where('id', $portfolio->id)
            ->update([
                'taken_down_at' => null,
                'taken_down_by' => null,
                'taken_down_reason' => null,
                'updated_at' => now(),
            ]);

        SitemapCache::invalidate();
        PublicPortalCache::invalidate();

        AuditLog::record($request->user()->id, 'portfolio.restore', PortfolioItem::class, $portfolio->id, [
            'title' => $portfolio->title,
        ]);

        return back()->with('status', "Karya \"{$portfolio->title}\" dipulihkan ke tampilan publik.");
    }

    public function destroyComment(Request $request, PortfolioComment $comment): RedirectResponse
    {
        $author = $comment->author_name;
        $comment->delete();

        AuditLog::record($request->user()->id, 'portfolio_comment.deleted', PortfolioComment::class, null, [
            'author_name' => $author,
        ]);

        return back()->with('status', 'Komentar berhasil dihapus oleh Admin TU.');
    }
}
