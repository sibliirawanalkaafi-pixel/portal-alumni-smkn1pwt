<?php

namespace App\Observers;

use App\Models\Certificate;
use App\Support\SitemapCache;
use Illuminate\Auth\Access\AuthorizationException;

class CertificateObserver
{
    public function updating(Certificate $certificate): void
    {
        if ($certificate->getOriginal('is_locked')) {
            $dirtyKeys = array_diff(array_keys($certificate->getDirty()), ['updated_at']);
            $disallowed = array_diff($dirtyKeys, ['show_on_public_profile']);

            if ($disallowed !== []) {
                throw new AuthorizationException('Sertifikat yang sudah dikunci saat kelulusan bersifat permanen dan tidak dapat diubah.');
            }
        }
    }

    public function deleting(Certificate $certificate): void
    {
        if ($certificate->is_locked) {
            throw new AuthorizationException('Sertifikat yang sudah dikunci tidak dapat dihapus.');
        }
    }

    public function saved(Certificate $certificate): void
    {
        SitemapCache::invalidate();
    }

    public function deleted(Certificate $certificate): void
    {
        SitemapCache::invalidate();
    }
}
