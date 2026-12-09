<?php

namespace App\Observers;

use App\Models\PortfolioItem;
use App\Support\PublicPortalCache;
use App\Support\SitemapCache;
use Illuminate\Auth\Access\AuthorizationException;

class PortfolioItemObserver
{
    public function updating(PortfolioItem $item): void
    {
        if ($item->getOriginal('is_locked')) {
            $dirtyKeys = array_diff(array_keys($item->getDirty()), ['updated_at']);
            $disallowed = array_diff($dirtyKeys, ['is_hidden_by_owner']);

            if ($disallowed !== []) {
                throw new AuthorizationException('Karya sekolah yang sudah dikunci saat kelulusan bersifat permanen dan tidak dapat diubah.');
            }
        }
    }

    public function deleting(PortfolioItem $item): void
    {
        if ($item->is_locked) {
            throw new AuthorizationException('Karya sekolah yang sudah dikunci tidak dapat dihapus.');
        }
    }

    public function saved(PortfolioItem $item): void
    {
        SitemapCache::invalidate();
        PublicPortalCache::invalidate();
    }

    public function deleted(PortfolioItem $item): void
    {
        SitemapCache::invalidate();
        PublicPortalCache::invalidate();
    }
}
