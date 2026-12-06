<?php

namespace App\Observers;

use App\Models\GraduationRecord;
use Illuminate\Auth\Access\AuthorizationException;

class GraduationRecordObserver
{
    public function updating(GraduationRecord $record): void
    {
        if ($record->getOriginal('locked_at') !== null) {
            $dirty = array_diff(array_keys($record->getDirty()), ['updated_at']);
            $disallowed = array_diff($dirty, ['published_at']);

            if ($disallowed !== []) {
                throw new AuthorizationException('Catatan kelulusan yang sudah dikunci bersifat permanen.');
            }
        }
    }

    public function deleting(GraduationRecord $record): void
    {
        if ($record->locked_at !== null) {
            throw new AuthorizationException('Catatan kelulusan yang sudah dikunci tidak dapat dihapus.');
        }
    }
}
